<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Item;
use App\Models\Inward;
use App\Models\InwardItem;
use App\Models\Consumption;
use App\Models\ConsumptionDetail;
use App\Models\JobCard;
use App\Models\Quotation;
use App\Models\Vehicle;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the professional admin inventory dashboard.
     */
    public function index()
    {
        // 1. KPI Cards data
        $totalItems = Item::where('status', 'Active')->count();
        $totalVendors = Vendor::where('status', 'Active')->count();
        $totalCustomers = Customer::where('status', 'Active')->count();
        $totalVehicles = Vehicle::where('status', 'Active')->count();

        $totalCurrentStock = Item::where('type', 'Material')
            ->where('status', 'Active')
            ->sum('current_stock');

        $lowStockCount = Item::where('type', 'Material')
            ->where('status', 'Active')
            ->whereColumn('current_stock', '<=', 'minimum_stock')
            ->count();

        $outOfStockCount = Item::where('type', 'Material')
            ->where('status', 'Active')
            ->where('current_stock', '<=', 0)
            ->count();

        $todayInwardsCount = Inward::whereDate('inward_date', today())->count();
        $todayConsumptionsCount = Consumption::whereDate('consumption_date', today())->count();
        $todayJobCardsCount = JobCard::whereDate('job_card_date', today())->count();

        $pendingQuotationsCount = Quotation::where('status', 'Pending Approval')->count();
        $completedJobsCount = JobCard::where('status', 'Completed')->count();

        // FIFO Inventory Asset Value
        $totalInventoryValue = InwardItem::sum(DB::raw('remaining_qty * purchase_rate'));

        // 2. Tables list data
        $latestInwards = Inward::with(['vendor'])->latest()->take(5)->get();
        $latestJobCards = JobCard::with(['customer', 'vehicle'])->latest()->take(5)->get();
        $lowStockItems = Item::where('type', 'Material')
            ->where('status', 'Active')
            ->whereColumn('current_stock', '<=', 'minimum_stock')
            ->latest()
            ->take(5)
            ->get();
        $pendingQuotations = Quotation::with(['customer', 'vehicle'])->where('status', 'Pending Approval')->latest()->take(5)->get();

        // 3. Chart data - Monthly Purchases (last 6 months)
        $monthlyPurchases = Inward::select(
                DB::raw("DATE_FORMAT(inward_date, '%b %Y') as month"),
                DB::raw('SUM(total_amount) as total')
            )
            ->groupBy(DB::raw("DATE_FORMAT(inward_date, '%Y-%m'), DATE_FORMAT(inward_date, '%b %Y')"))
            ->orderBy(DB::raw("DATE_FORMAT(inward_date, '%Y-%m')"), 'asc')
            ->take(6)
            ->get();

        // Monthly Consumption (last 6 months)
        $monthlyConsumptions = ConsumptionDetail::select(
                DB::raw("DATE_FORMAT(consumption_details.created_at, '%b %Y') as month"),
                DB::raw('SUM(consumption_details.quantity) as total')
            )
            ->join('consumptions', 'consumption_details.consumption_id', '=', 'consumptions.id')
            ->groupBy(DB::raw("DATE_FORMAT(consumption_details.created_at, '%Y-%m'), DATE_FORMAT(consumption_details.created_at, '%b %Y')"))
            ->orderBy(DB::raw("DATE_FORMAT(consumption_details.created_at, '%Y-%m')"), 'asc')
            ->take(6)
            ->get();

        // Top 10 Fast Moving Items
        $fastMovingItems = ConsumptionDetail::select(
                'items.item_name as name',
                DB::raw('SUM(consumption_details.quantity) as total')
            )
            ->join('items', 'consumption_details.item_id', '=', 'items.id')
            ->groupBy('items.id', 'items.item_name')
            ->orderBy('total', 'desc')
            ->take(10)
            ->get();

        // Top Vendors
        $topVendors = Inward::select(
                'vendors.company_name as name',
                DB::raw('SUM(inwards.total_amount) as total')
            )
            ->join('vendors', 'inwards.vendor_id', '=', 'vendors.id')
            ->groupBy('vendors.id', 'vendors.company_name')
            ->orderBy('total', 'desc')
            ->take(5)
            ->get();

        // 4. Compile Recent Activities
        $activities = collect();

        // Inward activities
        Inward::latest()->take(5)->get()->each(function ($inw) use ($activities) {
            $activities->push((object)[
                'type' => 'inward',
                'title' => 'Inward Logged',
                'desc' => "Receipt {$inw->inward_no} posted for ₹" . number_format($inw->total_amount, 2),
                'time' => $inw->created_at,
                'icon' => 'bi-box-arrow-in-right',
                'color' => 'text-primary'
            ]);
        });

        // Consumption activities
        Consumption::with('jobCard')->latest()->take(5)->get()->each(function ($con) use ($activities) {
            $activities->push((object)[
                'type' => 'consumption',
                'title' => 'Material Issued',
                'desc' => "Stock issue {$con->consumption_no} posted for Job Card " . ($con->jobCard->job_card_no ?? 'N/A'),
                'time' => $con->created_at,
                'icon' => 'bi-box-arrow-right',
                'color' => 'text-info'
            ]);
        });

        // Job Card activities
        JobCard::latest()->take(5)->get()->each(function ($jc) use ($activities) {
            $activities->push((object)[
                'type' => 'jobcard',
                'title' => 'Job Card Opened',
                'desc' => "Job order {$jc->job_card_no} registered under status: {$jc->status}",
                'time' => $jc->created_at,
                'icon' => 'bi-card-checklist',
                'color' => 'text-warning'
            ]);
        });

        // Quotation activities
        Quotation::latest()->take(5)->get()->each(function ($qut) use ($activities) {
            $activities->push((object)[
                'type' => 'quotation',
                'title' => 'Quotation Sent',
                'desc' => "Estimation quote {$qut->quotation_no} generated for value ₹" . number_format($qut->grand_total, 2),
                'time' => $qut->created_at,
                'icon' => 'bi-chat-square-quote',
                'color' => 'text-success'
            ]);
        });

        // Sort unified timeline chronologically and take latest 10
        $recentActivities = $activities->sortByDesc('time')->take(10);

        return view('admin.dashboard.index', compact(
            'totalItems',
            'totalVendors',
            'totalCustomers',
            'totalVehicles',
            'totalCurrentStock',
            'lowStockCount',
            'outOfStockCount',
            'todayInwardsCount',
            'todayConsumptionsCount',
            'todayJobCardsCount',
            'pendingQuotationsCount',
            'completedJobsCount',
            'totalInventoryValue',
            'latestInwards',
            'latestJobCards',
            'lowStockItems',
            'pendingQuotations',
            'monthlyPurchases',
            'monthlyConsumptions',
            'fastMovingItems',
            'topVendors',
            'recentActivities'
        ));
    }
}

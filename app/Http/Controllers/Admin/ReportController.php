<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inward;
use App\Models\InwardItem;
use App\Models\Item;
use App\Models\StockLedger;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Handle multi-tab ERP Reports and Ledgers.
     */
    public function index(Request $request)
    {
        $tab = $request->input('tab', 'inward');

        // Dropdown filter resources
        $vendors = Vendor::where('status', 'Active')->get();
        $itemsList = Item::where('status', 'Active')->get();

        // 1. Filter variables
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');
        $vendorId = $request->input('vendor_id');
        $itemId = $request->input('item_id');
        $purpose = $request->input('inward_purpose');
        $search = $request->input('search');
        $sort = $request->input('sort', 'newest');

        // Data arrays to pass
        $reportData = [];

        switch ($tab) {
            case 'stock':
                // Query Stock levels and transactions
                $query = Item::query()->with('creator');

                if ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('item_name', 'like', "%{$search}%")
                          ->orWhere('item_code', 'like', "%{$search}%")
                          ->orWhere('brand', 'like', "%{$search}%");
                    });
                }

                if ($itemId) {
                    $query->where('id', $itemId);
                }

                // Sorting
                if ($sort === 'oldest') {
                    $query->orderBy('created_at', 'asc');
                } elseif ($sort === 'name') {
                    $query->orderBy('item_name', 'asc');
                } else {
                    $query->orderBy('created_at', 'desc');
                }

                $reportData = $query->paginate(15)->withQueryString();

                // Fetch recent ledger postings for the ledger history sub-panel
                $ledgerQuery = StockLedger::with(['item', 'inward', 'creator']);
                if ($itemId) {
                    $ledgerQuery->where('item_id', $itemId);
                }
                if ($dateFrom) {
                    $ledgerQuery->whereDate('created_at', '>=', $dateFrom);
                }
                if ($dateTo) {
                    $ledgerQuery->whereDate('created_at', '<=', $dateTo);
                }
                $ledgers = $ledgerQuery->latest()->take(30)->get();
                view()->share('recentLedgers', $ledgers);
                break;

            case 'vendor':
                // Group purchases by Vendor
                $query = DB::table('inwards')
                    ->join('vendors', 'inwards.vendor_id', '=', 'vendors.id')
                    ->select(
                        'vendors.company_name',
                        'vendors.vendor_for',
                        'vendors.contact_no',
                        DB::raw('count(inwards.id) as total_invoices'),
                        DB::raw('sum(inwards.total_amount) as total_spent'),
                        DB::raw('max(inwards.inward_date) as last_purchase_date')
                    )
                    ->whereNull('inwards.deleted_at');

                if ($vendorId) {
                    $query->where('vendors.id', $vendorId);
                }
                if ($dateFrom) {
                    $query->where('inwards.inward_date', '>=', $dateFrom);
                }
                if ($dateTo) {
                    $query->where('inwards.inward_date', '<=', $dateTo);
                }
                if ($search) {
                    $query->where('vendors.company_name', 'like', "%{$search}%");
                }

                $query->groupBy('vendors.id', 'vendors.company_name', 'vendors.vendor_for', 'vendors.contact_no');

                if ($sort === 'spent') {
                    $query->orderBy('total_spent', 'desc');
                } else {
                    $query->orderBy('vendors.company_name', 'asc');
                }

                $reportData = $query->paginate(15)->withQueryString();
                break;

            case 'item':
                // Group purchases by Item
                $query = DB::table('inward_items')
                    ->join('inwards', 'inward_items.inward_id', '=', 'inwards.id')
                    ->join('items', 'inward_items.item_id', '=', 'items.id')
                    ->select(
                        'items.item_name',
                        'items.item_code',
                        'items.brand',
                        'items.type',
                        DB::raw('sum(inward_items.quantity) as total_qty'),
                        DB::raw('avg(inward_items.purchase_rate) as avg_rate'),
                        DB::raw('sum(inward_items.purchase_value) as total_value'),
                        DB::raw('max(inwards.inward_date) as last_inward_date')
                    )
                    ->whereNull('inwards.deleted_at');

                if ($itemId) {
                    $query->where('items.id', $itemId);
                }
                if ($dateFrom) {
                    $query->where('inwards.inward_date', '>=', $dateFrom);
                }
                if ($dateTo) {
                    $query->where('inwards.inward_date', '<=', $dateTo);
                }
                if ($search) {
                    $query->where('items.item_name', 'like', "%{$search}%");
                }

                $query->groupBy('items.id', 'items.item_name', 'items.item_code', 'items.brand', 'items.type');

                if ($sort === 'qty') {
                    $query->orderBy('total_qty', 'desc');
                } elseif ($sort === 'value') {
                    $query->orderBy('total_value', 'desc');
                } else {
                    $query->orderBy('items.item_name', 'asc');
                }

                $reportData = $query->paginate(15)->withQueryString();
                break;

            case 'date_wise':
                // Group purchases by Date
                $query = DB::table('inwards')
                    ->select(
                        'inward_date',
                        DB::raw('count(id) as total_invoices'),
                        DB::raw('sum(total_amount) as total_amount')
                    )
                    ->whereNull('deleted_at');

                if ($dateFrom) {
                    $query->where('inward_date', '>=', $dateFrom);
                }
                if ($dateTo) {
                    $query->where('inward_date', '<=', $dateTo);
                }
                if ($purpose) {
                    $query->where('inward_purpose', $purpose);
                }

                $query->groupBy('inward_date');

                if ($sort === 'oldest') {
                    $query->orderBy('inward_date', 'asc');
                } else {
                    $query->orderBy('inward_date', 'desc');
                }

                $reportData = $query->paginate(15)->withQueryString();
                break;

            case 'inward':
            default:
                // Full Inward Entries Report
                $query = Inward::query()->with(['vendor', 'vehicle', 'creator']);

                if ($dateFrom) {
                    $query->whereDate('inward_date', '>=', $dateFrom);
                }
                if ($dateTo) {
                    $query->whereDate('inward_date', '<=', $dateTo);
                }
                if ($vendorId) {
                    $query->where('vendor_id', $vendorId);
                }
                if ($purpose) {
                    $query->where('inward_purpose', $purpose);
                }
                if ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('inward_no', 'like', "%{$search}%")
                          ->orWhere('bill_no', 'like', "%{$search}%")
                          ->orWhereHas('vendor', function ($qv) use ($search) {
                              $qv->where('company_name', 'like', "%{$search}%");
                          })
                          ->orWhereHas('vehicle', function ($qv) use ($search) {
                              $qv->where('registration_no', 'like', "%{$search}%");
                          });
                    });
                }

                // Sorting
                if ($sort === 'oldest') {
                    $query->orderBy('inward_date', 'asc');
                } elseif ($sort === 'vendor') {
                    $query->join('vendors', 'inwards.vendor_id', '=', 'vendors.id')
                          ->orderBy('vendors.company_name', 'asc')
                          ->select('inwards.*');
                } else {
                    $query->orderBy('inward_date', 'desc');
                }

                $reportData = $query->paginate(15)->withQueryString();
                break;
        }

        return view('admin.reports.index', compact('tab', 'vendors', 'itemsList', 'reportData'));
    }
}

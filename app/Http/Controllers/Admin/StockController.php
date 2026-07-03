<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\InwardItem;
use App\Models\JobCardItem;
use App\Models\StockAdjustmentBatchLog;
use App\Models\ConsumptionDetail;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    /**
     * Display stock status and parameters for all inventory materials.
     */
    public function index(Request $request)
    {
        $query = Item::where('type', 'Material');

        // Apply Search (Item Code, Item Name)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('item_name', 'like', "%{$search}%")
                  ->orWhere('item_code', 'like', "%{$search}%");
            });
        }

        // Filter: Brand
        if ($request->filled('brand')) {
            $query->where('brand', $request->input('brand'));
        }

        // Filter: Status (Active/Inactive)
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter: Low Stock
        if ($request->has('low_stock')) {
            $query->whereColumn('current_stock', '<=', 'minimum_stock');
        }

        // Filter: Out of Stock
        if ($request->has('out_of_stock')) {
            $query->where('current_stock', '<=', 0);
        }

        // Filter: Vendor (Filter items sourced from this vendor)
        if ($request->filled('vendor_id')) {
            $vendorId = $request->input('vendor_id');
            $query->whereHas('creator', function () {} ) // dummy check or join via Inwards
                ->whereExists(function ($q) use ($vendorId) {
                    $q->select(DB::raw(1))
                      ->from('inward_items')
                      ->join('inwards', 'inward_items.inward_id', '=', 'inwards.id')
                      ->whereColumn('inward_items.item_id', 'items.id')
                      ->where('inwards.vendor_id', $vendorId);
                });
        }

        $items = $query->paginate(15)->withQueryString();

        // Calculate additional parameters for items on page
        foreach ($items as $item) {
            // 1. Reserved Stock: Job Cards not completed/delivered/cancelled
            $item->reserved_stock = (float) JobCardItem::where('item_id', $item->id)
                ->whereHas('jobCard', function ($q) {
                    $q->whereIn('status', [
                        'Open', 
                        'Assigned', 
                        'Waiting For Approval', 
                        'Waiting For Parts', 
                        'Work In Progress', 
                        'Quality Check'
                    ]);
                })
                ->sum('quantity');

            // 2. Available Stock
            $item->available_stock = $item->current_stock - $item->reserved_stock;

            // 3. Average Purchase Rate
            $item->average_rate = (float) InwardItem::where('item_id', $item->id)
                ->whereHas('inward', function ($q) {
                    $q->where('inward_purpose', 'Stock');
                })
                ->avg('purchase_rate') ?? 0.00;

            // 4. Last Purchase Rate
            $lastInwardItem = InwardItem::where('item_id', $item->id)
                ->whereHas('inward', function ($q) {
                    $q->where('inward_purpose', 'Stock');
                })
                ->latest('created_at')
                ->first();
            $item->last_rate = $lastInwardItem ? (float) $lastInwardItem->purchase_rate : 0.00;

            // 5. FIFO Inventory Valuation
            $item->inventory_value = (float) InwardItem::where('item_id', $item->id)
                ->where('remaining_qty', '>', 0)
                ->whereHas('inward', function ($q) {
                    $q->where('inward_purpose', 'Stock');
                })
                ->sum(DB::raw('remaining_qty * purchase_rate'));
        }

        // Fetch brands, vendors for dropdown lists
        $brands = Item::where('type', 'Material')->whereNotNull('brand')->distinct()->pluck('brand');
        $vendors = Vendor::where('status', 'Active')->get();

        return view('admin.stocks.index', compact('items', 'brands', 'vendors'));
    }

    /**
     * View purchase inward history for a specific item.
     */
    public function purchaseHistory(Item $item)
    {
        $history = InwardItem::with(['inward.vendor'])
            ->where('item_id', $item->id)
            ->latest()
            ->paginate(15);

        return view('admin.stocks.purchase_history', compact('item', 'history'));
    }

    /**
     * View consumption history for a specific item.
     */
    public function consumptionHistory(Item $item)
    {
        // Combined list of consumption details and stock adjustment deductions
        $consumptions = ConsumptionDetail::with(['consumption.jobCard.customer'])
            ->where('item_id', $item->id)
            ->latest()
            ->paginate(15);

        return view('admin.stocks.consumption_history', compact('item', 'consumptions'));
    }
}

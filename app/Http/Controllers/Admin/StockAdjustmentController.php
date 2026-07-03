<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStockAdjustmentRequest;
use App\Models\Inward;
use App\Models\InwardItem;
use App\Models\Item;
use App\Models\StockAdjustment;
use App\Models\StockLedger;
use App\Models\Vendor;
use App\Services\FIFOService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockAdjustmentController extends Controller
{
    /**
     * Display a listing of adjustments with search & reports options.
     */
    public function index(Request $request)
    {
        $query = StockAdjustment::with(['item', 'creator']);

        // Search Filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('adjustment_no', 'like', "%{$search}%")
                  ->orWhere('reason', 'like', "%{$search}%")
                  ->orWhere('remarks', 'like', "%{$search}%")
                  ->orWhereHas('item', function ($qi) use ($search) {
                      $qi->where('item_name', 'like', "%{$search}%")
                        ->orWhere('item_code', 'like', "%{$search}%");
                  });
            });
        }

        // Reason Filter
        if ($request->filled('reason')) {
            $query->where('reason', $request->input('reason'));
        }

        // Type Filter
        if ($request->filled('adjustment_type')) {
            $query->where('adjustment_type', $request->input('adjustment_type'));
        }

        $adjustments = $query->latest()->paginate(15)->withQueryString();

        return view('admin.stocks.adjustments_index', compact('adjustments'));
    }

    /**
     * Show the form for creating a new stock adjustment.
     */
    public function create(Request $request)
    {
        $selectedItem = null;
        if ($request->filled('item_id')) {
            $selectedItem = Item::where('type', 'Material')->find($request->input('item_id'));
        }

        $items = Item::where('type', 'Material')->where('status', 'Active')->get();

        return view('admin.stocks.adjustments_create', compact('items', 'selectedItem'));
    }

    /**
     * Store a newly created stock adjustment in database.
     */
    public function store(StoreStockAdjustmentRequest $request)
    {
        $validated = $request->validated();

        try {
            $adjustment = DB::transaction(function () use ($validated) {
                $itemId = $validated['item_id'];
                $qty = floatval($validated['quantity']);
                $type = $validated['adjustment_type'];
                
                $item = Item::lockForUpdate()->find($itemId);
                if (!$item) {
                    throw new \Exception('Inventory material not found.');
                }
                
                $previousStock = $item->current_stock;
                $virtualInward = null;

                if ($type === 'Increase') {
                    // Create virtual inward batch
                    $vendor = Vendor::where('status', 'Active')->first();
                    if (!$vendor) {
                        throw new \Exception('Stock addition requires at least one active Vendor in the database to link the batch.');
                    }
                    
                    $virtualInward = Inward::create([
                        'inward_no' => 'INW-ADJ-' . time(),
                        'vendor_id' => $vendor->id,
                        'inward_purpose' => 'Stock',
                        'bill_no' => 'ADJUSTMENT',
                        'bill_date' => $validated['adjustment_date'],
                        'inward_date' => $validated['adjustment_date'],
                        'remarks' => "Virtual Inward generated for Stock Adjustment: {$validated['reason']} - " . ($validated['remarks'] ?? ''),
                        'total_amount' => $qty * floatval($validated['rate'] ?? 0.00),
                        'created_by' => auth()->id(),
                    ]);

                    $inwardItem = InwardItem::create([
                        'inward_id' => $virtualInward->id,
                        'item_id' => $itemId,
                        'quantity' => $qty,
                        'remaining_qty' => $qty,
                        'mrp' => floatval($validated['rate'] ?? 0.00),
                        'purchase_rate' => floatval($validated['rate'] ?? 0.00),
                        'purchase_value' => $qty * floatval($validated['rate'] ?? 0.00),
                    ]);

                    $item->current_stock += $qty;
                    $item->save();
                } else {
                    // Decrease Stock
                    $item->current_stock -= $qty;
                    $item->save();
                }

                // Create stock adjustment entry
                $adjustment = StockAdjustment::create([
                    'adjustment_date' => $validated['adjustment_date'],
                    'item_id' => $itemId,
                    'adjustment_type' => $type,
                    'quantity' => $qty,
                    'rate' => floatval($validated['rate'] ?? 0.00),
                    'reason' => $validated['reason'],
                    'remarks' => $validated['remarks'] ?? null,
                    'virtual_inward_id' => $virtualInward ? $virtualInward->id : null,
                    'created_by' => auth()->id(),
                ]);

                if ($type === 'Decrease') {
                    // Deduct from FIFO batches
                    FIFOService::consumeItemForAdjustment($itemId, $qty, $adjustment->id);
                }

                // Log in stock ledger
                StockLedger::create([
                    'item_id' => $itemId,
                    'stock_adjustment_id' => $adjustment->id,
                    'transaction_type' => $type === 'Increase' ? 'IN' : 'OUT',
                    'quantity' => $qty,
                    'previous_stock' => $previousStock,
                    'current_stock' => $item->current_stock,
                    'remarks' => "Stock Adjustment {$adjustment->adjustment_no} ({$validated['reason']}): " . ($validated['remarks'] ?? ''),
                    'created_by' => auth()->id(),
                ]);

                return $adjustment;
            });

            return redirect()->route('admin.stock-adjustments.index')
                ->with('success', 'Stock adjustment ' . $adjustment->adjustment_no . ' posted successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Adjustment failed: ' . $e->getMessage());
        }
    }

    /**
     * Revert / delete the specified stock adjustment.
     */
    public function destroy(StockAdjustment $stockAdjustment)
    {
        try {
            DB::transaction(function () use ($stockAdjustment) {
                $itemId = $stockAdjustment->item_id;
                $qty = $stockAdjustment->quantity;
                $type = $stockAdjustment->adjustment_type;
                
                $item = Item::lockForUpdate()->find($itemId);
                if (!$item) {
                    throw new \Exception('Material item not found.');
                }

                if ($type === 'Increase') {
                    // Revert Increase
                    if ($stockAdjustment->virtual_inward_id) {
                        $inwardItem = InwardItem::where('inward_id', $stockAdjustment->virtual_inward_id)->first();
                        if ($inwardItem && $inwardItem->remaining_qty < $inwardItem->quantity) {
                            throw new \Exception('Cannot delete adjustment addition: stock from this batch has already been consumed.');
                        }
                        
                        // Decrement stock
                        $item->current_stock -= $qty;
                        $item->save();
                        
                        // Delete inward item & virtual inward
                        if ($inwardItem) {
                            $inwardItem->delete();
                        }
                        $stockAdjustment->virtualInward()->delete();
                    }
                } else {
                    // Revert Decrease
                    FIFOService::restoreItemForAdjustment($stockAdjustment->id);
                    
                    // Increment stock
                    $item->current_stock += $qty;
                    $item->save();
                }

                // Delete ledger logs
                StockLedger::where('stock_adjustment_id', $stockAdjustment->id)->delete();

                // Soft delete adjustment
                $stockAdjustment->delete();
            });

            return redirect()->route('admin.stock-adjustments.index')
                ->with('success', 'Stock adjustment reversed successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to reverse adjustment: ' . $e->getMessage());
        }
    }
}

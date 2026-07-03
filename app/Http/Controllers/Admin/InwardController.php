<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreInwardRequest;
use App\Http\Requests\Admin\UpdateInwardRequest;
use App\Models\Inward;
use App\Models\InwardItem;
use App\Models\Item;
use App\Models\StockLedger;
use App\Models\Vehicle;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InwardController extends Controller
{
    /**
     * Display a listing of the inward transactions with search filters.
     */
    public function index(Request $request)
    {
        $query = Inward::query()->with(['vendor', 'vehicle', 'creator']);

        // Apply filters
        if ($request->filled('inward_no')) {
            $query->where('inward_no', 'like', '%' . $request->input('inward_no') . '%');
        }
        if ($request->filled('vendor_id')) {
            $query->where('vendor_id', $request->input('vendor_id'));
        }
        if ($request->filled('inward_purpose')) {
            $query->where('inward_purpose', $request->input('inward_purpose'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Apply general search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('inward_no', 'like', "%{$search}%")
                  ->orWhere('bill_no', 'like', "%{$search}%")
                  ->orWhereHas('vendor', function ($qv) use ($search) {
                      $qv->where('company_name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('vehicle', function ($qvh) use ($search) {
                      $qvh->where('registration_no', 'like', "%{$search}%");
                  });
            });
        }

        // Pagination
        $inwards = $query->latest()->paginate(10)->withQueryString();

        $vendors = Vendor::where('status', 'Active')->get();

        return view('admin.inward.index', compact('inwards', 'vendors'));
    }

    /**
     * Show the form for creating a new inward entry.
     */
    public function create()
    {
        $inward = new Inward();
        $vendors = Vendor::where('status', 'Active')->get();
        
        // Fetch active vehicles with customer information for Specific purpose
        $vehicles = Vehicle::where('status', 'Active')->with('customer')->get();
        
        // Fetch active items for dynamic row selection
        $items = Item::where('status', 'Active')->get();

        return view('admin.inward.create', compact('inward', 'vendors', 'vehicles', 'items'));
    }

    /**
     * Store a newly created inward entry in database.
     */
    public function store(StoreInwardRequest $request)
    {
        $validated = $request->validated();
        
        // Wrap in transaction
        DB::transaction(function () use ($validated) {
            $totalAmount = 0.00;
            $itemsData = [];

            // Calculate purchase values and total amount
            foreach ($validated['items'] as $itemRow) {
                $purchaseValue = $itemRow['quantity'] * $itemRow['purchase_rate'];
                $totalAmount += $purchaseValue;

                $itemsData[] = [
                    'item_id' => $itemRow['item_id'],
                    'quantity' => $itemRow['quantity'],
                    'mrp' => $itemRow['mrp'],
                    'purchase_rate' => $itemRow['purchase_rate'],
                    'purchase_value' => $purchaseValue
                ];
            }

            // Create Inward
            $inwardData = [
                'vendor_id' => $validated['vendor_id'],
                'inward_purpose' => $validated['inward_purpose'],
                'vehicle_id' => $validated['inward_purpose'] === 'Specific' ? $validated['vehicle_id'] : null,
                'bill_no' => $validated['bill_no'],
                'bill_date' => $validated['bill_date'],
                'inward_date' => $validated['inward_date'],
                'remarks' => $validated['remarks'] ?? null,
                'total_amount' => $totalAmount,
                'status' => $validated['status'],
                'created_by' => auth()->id()
            ];

            $inward = Inward::create($inwardData);

            // Save relationship items and update stocks if Stock
            foreach ($itemsData as $row) {
                $inward->items()->create($row);

                if ($validated['inward_purpose'] === 'Stock') {
                    $item = Item::lockForUpdate()->find($row['item_id']);
                    $prevStock = $item->current_stock;
                    $item->current_stock += $row['quantity'];
                    $item->save();

                    // Create Stock Ledger Entry
                    StockLedger::create([
                        'item_id' => $item->id,
                        'inward_id' => $inward->id,
                        'transaction_type' => 'IN',
                        'quantity' => $row['quantity'],
                        'previous_stock' => $prevStock,
                        'current_stock' => $item->current_stock,
                        'remarks' => 'Inward Purchase (' . $inward->inward_no . ')',
                        'created_by' => auth()->id()
                    ]);
                }
            }
        });

        return redirect()->route('admin.inwards.index')
            ->with('success', 'Inward entry registered successfully.');
    }

    /**
     * Display the specified inward details.
     */
    public function show(Inward $inward)
    {
        $inward->load(['vendor', 'vehicle', 'items.item', 'creator']);
        return view('admin.inward.show', compact('inward'));
    }

    /**
     * Show the form for editing the specified inward entry.
     */
    public function edit(Inward $inward)
    {
        $inward->load('items');
        $vendors = Vendor::where('status', 'Active')->get();
        $vehicles = Vehicle::where('status', 'Active')->with('customer')->get();
        $items = Item::where('status', 'Active')->get();

        return view('admin.inward.edit', compact('inward', 'vendors', 'vehicles', 'items'));
    }

    /**
     * Update the specified inward entry in database.
     */
    public function update(UpdateInwardRequest $request, Inward $inward)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $inward) {
            // 1. Revert previous stock changes if old purpose was Stock
            if ($inward->inward_purpose === 'Stock') {
                foreach ($inward->items as $oldItem) {
                    $item = Item::lockForUpdate()->find($oldItem->item_id);
                    $item->current_stock -= $oldItem->quantity;
                    $item->save();
                }
                // Delete previous stock ledger logs for this inward
                StockLedger::where('inward_id', $inward->id)->delete();
            }

            // 2. Re-calculate totals
            $totalAmount = 0.00;
            $itemsData = [];

            foreach ($validated['items'] as $itemRow) {
                $purchaseValue = $itemRow['quantity'] * $itemRow['purchase_rate'];
                $totalAmount += $purchaseValue;

                $itemsData[] = [
                    'item_id' => $itemRow['item_id'],
                    'quantity' => $itemRow['quantity'],
                    'mrp' => $itemRow['mrp'],
                    'purchase_rate' => $itemRow['purchase_rate'],
                    'purchase_value' => $purchaseValue
                ];
            }

            // 3. Update Inward Header
            $inward->update([
                'vendor_id' => $validated['vendor_id'],
                'inward_purpose' => $validated['inward_purpose'],
                'vehicle_id' => $validated['inward_purpose'] === 'Specific' ? $validated['vehicle_id'] : null,
                'bill_no' => $validated['bill_no'],
                'bill_date' => $validated['bill_date'],
                'inward_date' => $validated['inward_date'],
                'remarks' => $validated['remarks'] ?? null,
                'total_amount' => $totalAmount,
                'status' => $validated['status']
            ]);

            // 4. Rebuild item lines
            $inward->items()->delete();
            
            foreach ($itemsData as $row) {
                $inward->items()->create($row);

                // 5. Apply new stock changes if new purpose is Stock
                if ($validated['inward_purpose'] === 'Stock') {
                    $item = Item::lockForUpdate()->find($row['item_id']);
                    $prevStock = $item->current_stock;
                    $item->current_stock += $row['quantity'];
                    $item->save();

                    // Create Stock Ledger Entry
                    StockLedger::create([
                        'item_id' => $item->id,
                        'inward_id' => $inward->id,
                        'transaction_type' => 'IN',
                        'quantity' => $row['quantity'],
                        'previous_stock' => $prevStock,
                        'current_stock' => $item->current_stock,
                        'remarks' => 'Inward Purchase Update (' . $inward->inward_no . ')',
                        'created_by' => auth()->id()
                    ]);
                }
            }
        });

        return redirect()->route('admin.inwards.index')
            ->with('success', 'Inward entry updated successfully.');
    }

    /**
     * Remove the specified inward entry (Soft Delete).
     */
    public function destroy(Inward $inward)
    {
        DB::transaction(function () use ($inward) {
            // Revert stock changes if purpose was Stock
            if ($inward->inward_purpose === 'Stock') {
                foreach ($inward->items as $row) {
                    $item = Item::lockForUpdate()->find($row->item_id);
                    $item->current_stock -= $row->quantity;
                    $item->save();
                }
                // Delete stock ledger postings
                StockLedger::where('inward_id', $inward->id)->delete();
            }

            $inward->delete();
        });

        return redirect()->route('admin.inwards.index')
            ->with('success', 'Inward entry soft deleted successfully.');
    }

    /**
     * AJAX action to fetch item specifications from Item Master.
     */
    public function getItemDetails(Request $request)
    {
        $itemId = $request->input('item_id');
        $item = Item::find($itemId);

        if ($item) {
            return response()->json([
                'id' => $item->id,
                'item_name' => $item->item_name,
                'item_code' => $item->item_code,
                'type' => $item->type,
                'brand' => $item->brand
            ]);
        }

        return response()->json(['error' => 'Item not found'], 404);
    }
}

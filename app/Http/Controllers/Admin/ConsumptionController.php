<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreConsumptionRequest;
use App\Models\Consumption;
use App\Models\ConsumptionDetail;
use App\Models\Item;
use App\Models\JobCard;
use App\Models\Quotation;
use App\Models\StockLedger;
use App\Services\FIFOService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsumptionController extends Controller
{
    /**
     * Display a listing of consumptions.
     */
    public function index(Request $request)
    {
        $query = Consumption::query()->with(['jobCard.customer', 'jobCard.vehicle', 'creator']);

        // Search filters
        if ($request->filled('job_card_no')) {
            $jobNo = $request->input('job_card_no');
            $query->whereHas('jobCard', function ($q) use ($jobNo) {
                $q->where('job_card_no', 'like', '%' . $jobNo . '%');
            });
        }
        
        if ($request->filled('consumption_no')) {
            $query->where('consumption_no', 'like', '%' . $request->input('consumption_no') . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('consumption_no', 'like', "%{$search}%")
                  ->orWhereHas('jobCard', function ($qj) use ($search) {
                      $qj->where('job_card_no', 'like', "%{$search}%")
                         ->orWhereHas('customer', function ($qc) use ($search) {
                             $qc->where('customer_name', 'like', "%{$search}%");
                         });
                  });
            });
        }

        $consumptions = $query->latest()->paginate(10)->withQueryString();

        return view('admin.consumptions.index', compact('consumptions'));
    }

    /**
     * Show the form for creating a new consumption.
     */
    public function create(Request $request)
    {
        $consumption = new Consumption();
        $consumption->consumption_date = date('Y-m-d');

        // Rule 3: Consumption can be created ONLY after Quotation is APPROVED
        $jobCards = JobCard::whereHas('quotations', function ($q) {
            $q->where('status', 'Approved');
        })->with(['customer', 'vehicle'])->get();

        $selectedJobCard = null;
        $selectedQuotation = null;
        $itemsToConsume = [];

        // Prepopulate if job_card_id is supplied
        if ($request->filled('job_card_id')) {
            $selectedJobCard = JobCard::find($request->input('job_card_id'));
            
            if ($selectedJobCard) {
                // Find approved quotation for this Job Card
                $selectedQuotation = Quotation::where('job_card_id', $selectedJobCard->id)
                    ->where('status', 'Approved')
                    ->with('items.item')
                    ->first();

                if (!$selectedQuotation) {
                    return redirect()->route('admin.job-cards.show', $selectedJobCard->id)
                        ->with('error', 'Consumption can only be created for Job Cards with an APPROVED Quotation.');
                }

                $consumption->job_card_id = $selectedJobCard->id;
                
                // Fetch required parts from the approved quotation (final parts list)
                foreach ($selectedQuotation->items as $qItem) {
                    if ($qItem->is_external) {
                        $itemsToConsume[] = [
                            'item_id' => null,
                            'is_external' => true,
                            'item_name' => $qItem->part_name,
                            'item_code' => $qItem->hsn_code ?? 'EXT-PART',
                            'unit' => 'Nos',
                            'current_stock' => 0.00,
                            'quantity' => $qItem->quantity,
                            'brand' => $qItem->brand,
                            'hsn_code' => $qItem->hsn_code,
                            'purchase_rate' => $qItem->purchase_rate,
                            'rate' => $qItem->rate,
                            'gst_percentage' => $qItem->gst_percentage,
                            'vendor_name' => $qItem->vendor_name,
                            'remarks' => $qItem->remarks,
                        ];
                    } else {
                        $itemsToConsume[] = [
                            'item_id' => $qItem->item_id,
                            'is_external' => false,
                            'item_name' => $qItem->item->item_name,
                            'item_code' => $qItem->item->item_code,
                            'unit' => $qItem->item->unit,
                            'current_stock' => $qItem->item->current_stock,
                            'quantity' => $qItem->quantity,
                        ];
                    }
                }
            }
        }

        // All active material items for dropdown select
        $allItems = Item::where('status', 'Active')->where('type', 'Material')->get();

        return view('admin.consumptions.create', compact(
            'consumption',
            'jobCards',
            'selectedJobCard',
            'selectedQuotation',
            'itemsToConsume',
            'allItems'
        ));
    }

    /**
     * Store a newly created consumption in database (Draft/Pending Approval state - NO stock deduction yet).
     */
    public function store(StoreConsumptionRequest $request)
    {
        $validated = $request->validated();

        try {
            $consumption = DB::transaction(function () use ($validated) {
                // 1. Create Consumption Header (Defaults to Pending Approval to follow workflow)
                $consumption = Consumption::create([
                    'consumption_date' => $validated['consumption_date'],
                    'job_card_id' => $validated['job_card_id'],
                    'status' => 'Pending Approval',
                    'remarks' => $validated['remarks'] ?? null,
                    'created_by' => auth()->id(),
                ]);

                // 2. Save Details only (Stock is NOT deducted until approved)
                foreach ($validated['items'] as $itemRow) {
                    $isExt = !empty($itemRow['is_external']);
                    ConsumptionDetail::create([
                        'consumption_id' => $consumption->id,
                        'item_id' => $isExt ? null : $itemRow['item_id'],
                        'quantity' => floatval($itemRow['quantity']),
                        'is_external' => $isExt,
                        'part_name' => $isExt ? $itemRow['part_name'] : null,
                        'brand' => $isExt ? ($itemRow['brand'] ?? null) : null,
                        'hsn_code' => $isExt ? ($itemRow['hsn_code'] ?? null) : null,
                        'purchase_rate' => $isExt ? floatval($itemRow['purchase_rate'] ?? 0.00) : 0.00,
                        'rate' => $isExt ? floatval($itemRow['rate'] ?? 0.00) : 0.00,
                        'gst_percentage' => $isExt ? floatval($itemRow['gst_percentage'] ?? 18.00) : 18.00,
                        'vendor_name' => $isExt ? ($itemRow['vendor_name'] ?? null) : null,
                        'remarks' => $isExt ? ($itemRow['remarks'] ?? null) : null,
                    ]);
                }

                return $consumption;
            });

            return redirect()->route('admin.consumptions.show', $consumption->id)
                ->with('success', 'Consumption request posted. Stock will be deducted once Approved.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to save consumption: ' . $e->getMessage());
        }
    }

    /**
     * Approve Consumption (Rule 4: Execute FIFO batch stock deductions upon approval).
     */
    public function approve(Consumption $consumption)
    {
        \Illuminate\Support\Facades\Gate::authorize('approve-consumption');

        if ($consumption->status !== 'Pending Approval') {
            return redirect()->back()->with('error', 'Only consumptions pending approval can be approved.');
        }

        try {
            DB::transaction(function () use ($consumption) {
                $consumption->load('details.item');

                // 1. Deduct Stock using FIFO batches
                foreach ($consumption->details as $detail) {
                    if ($detail->is_external) {
                        continue;
                    }
                    $item = Item::lockForUpdate()->find($detail->item_id);

                    if (!$item) {
                        throw new \Exception("Item not found: ID " . $detail->item_id);
                    }

                    if ($item->current_stock < $detail->quantity) {
                        throw new \Exception("Insufficient stock for item: {$item->item_name}. Available: {$item->current_stock}, Required: {$detail->quantity}");
                    }

                    // Deduct from FIFO batches
                    FIFOService::consumeItem($detail->item_id, $detail->quantity, $detail->id);

                    // Update Current Stock on Item model
                    $previousStock = $item->current_stock;
                    $item->current_stock -= $detail->quantity;
                    $item->save();

                    // Log in Stock Ledger
                    StockLedger::create([
                        'item_id' => $detail->item_id,
                        'consumption_id' => $consumption->id,
                        'transaction_type' => 'OUT',
                        'quantity' => $detail->quantity,
                        'previous_stock' => $previousStock,
                        'current_stock' => $item->current_stock,
                        'remarks' => 'Material Consumption approved for Job Card: ' . $consumption->jobCard->job_card_no,
                        'created_by' => auth()->id(),
                    ]);
                }

                // 2. Set status to Approved
                $consumption->update(['status' => 'Approved']);

                // 3. Automatically transition Job Card status to Completed
                $consumption->jobCard->update(['status' => 'Completed']);
            });

            return redirect()->route('admin.consumptions.show', $consumption->id)
                ->with('success', 'Consumption approved. Stock deducted and Job Card marked as Completed.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Approval failed: ' . $e->getMessage());
        }
    }

    /**
     * Reject Consumption.
     */
    public function reject(Consumption $consumption)
    {
        \Illuminate\Support\Facades\Gate::authorize('approve-consumption');

        if ($consumption->status !== 'Pending Approval') {
            return redirect()->back()->with('error', 'Only consumptions pending approval can be rejected.');
        }

        $consumption->update(['status' => 'Rejected']);

        return redirect()->route('admin.consumptions.show', $consumption->id)
            ->with('success', 'Consumption request rejected.');
    }

    /**
     * Display the specified consumption.
     */
    public function show(Consumption $consumption)
    {
        $consumption->load([
            'jobCard.customer',
            'jobCard.vehicle',
            'details.item',
            'details.batchLogs.inwardItem.inward',
            'creator'
        ]);

        return view('admin.consumptions.show', compact('consumption'));
    }

    /**
     * Remove the specified consumption (Reverts FIFO batches only if approved).
     */
    public function destroy(Consumption $consumption)
    {
        try {
            DB::transaction(function () use ($consumption) {
                $consumption->load('details.item');

                // Revert FIFO batches only if it was already Approved (which deducted the stock)
                if ($consumption->status === 'Approved') {
                    foreach ($consumption->details as $detail) {
                        // 1. Revert FIFO batches
                        FIFOService::restoreItem($detail->id);

                        // 2. Increment current stock
                        $item = Item::lockForUpdate()->find($detail->item_id);
                        if ($item) {
                            $item->current_stock += $detail->quantity;
                            $item->save();
                        }
                    }

                    // 3. Remove stock ledger logs
                    StockLedger::where('consumption_id', $consumption->id)->delete();
                }

                // 4. Soft delete consumption
                $consumption->delete();
            });

            return redirect()->route('admin.consumptions.index')
                ->with('success', 'Consumption entry deleted successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete consumption: ' . $e->getMessage());
        }
    }

    /**
     * AJAX Helper: Get Job Card reserved parts.
     */
    public function getJobCardItems(Request $request)
    {
        $request->validate([
            'job_card_id' => ['required', 'exists:job_cards,id']
        ]);

        $jobCard = JobCard::find($request->input('job_card_id'));
        if (!$jobCard) {
            return response()->json([], 404);
        }

        // Find approved quotation for this Job Card
        $quotation = Quotation::where('job_card_id', $jobCard->id)
            ->where('status', 'Approved')
            ->with('items.item')
            ->first();

        if (!$quotation) {
            return response()->json([], 400);
        }

        $items = [];
        foreach ($quotation->items as $qItem) {
            $items[] = [
                'item_id' => $qItem->item_id,
                'is_external' => $qItem->is_external,
                'item_name' => $qItem->is_external ? $qItem->part_name : $qItem->item->item_name,
                'item_code' => $qItem->is_external ? ($qItem->hsn_code ?? 'EXT-PART') : $qItem->item->item_code,
                'unit' => $qItem->is_external ? 'Nos' : $qItem->item->unit,
                'current_stock' => $qItem->is_external ? 0.00 : $qItem->item->current_stock,
                'quantity' => $qItem->quantity,
                'brand' => $qItem->brand,
                'hsn_code' => $qItem->hsn_code,
                'purchase_rate' => $qItem->purchase_rate,
                'rate' => $qItem->rate,
                'gst_percentage' => $qItem->gst_percentage,
                'vendor_name' => $qItem->vendor_name,
                'remarks' => $qItem->remarks,
            ];
        }

        return response()->json($items);
    }

    /**
     * Update Consumption status inline from the index view.
     */
    public function updateStatusInline(Request $request, Consumption $consumption)
    {
        $request->validate([
            'status' => ['required', 'string']
        ]);

        $status = $request->input('status');

        try {
            DB::transaction(function () use ($consumption, $status) {
                if ($status === 'Approved') {
                    \Illuminate\Support\Facades\Gate::authorize('approve-consumption');
                }

                $consumption->status = $status;
                $consumption->save();

                if ($status === 'Approved') {
                    event(new \App\Events\ConsumptionApproved($consumption));
                }
            });

            $msg = "Consumption status updated to {$status}.";
            if ($status === 'Approved') {
                $msg = "Consumption Approved. Stock Deducted & Invoice Generated Successfully.";
            }

            return response()->json([
                'success' => true,
                'message' => $msg
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Status update failed: ' . $e->getMessage()
            ], 500);
        }
    }
}

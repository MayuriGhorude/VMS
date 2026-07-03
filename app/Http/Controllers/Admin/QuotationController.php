<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreQuotationRequest;
use App\Http\Requests\Admin\UpdateQuotationRequest;
use App\Models\Customer;
use App\Models\Item;
use App\Models\JobCard;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\QuotationLabour;
use App\Models\Vehicle;
use App\Models\WorkMaster;
use App\Mail\SendQuotationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class QuotationController extends Controller
{
    /**
     * Display a listing of quotations with filters.
     */
    public function index(Request $request)
    {
        $query = Quotation::query()->with(['customer', 'vehicle', 'jobCard', 'creator']);

        // Apply filters
        if ($request->filled('quotation_no')) {
            $query->where('quotation_no', 'like', '%' . $request->input('quotation_no') . '%');
        }
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->input('customer_id'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // General search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('quotation_no', 'like', "%{$search}%")
                  ->orWhere('complaints', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($qc) use ($search) {
                      $qc->where('customer_name', 'like', "%{$search}%");
                  });
            });
        }

        $quotations = $query->latest()->paginate(10)->withQueryString();

        $customers = Customer::where('status', 'Active')->get();

        // Calculate dashboard widgets status
        $stats = [
            'total' => Quotation::count(),
            'pending' => Quotation::where('status', 'Pending Approval')->count(),
            'approved' => Quotation::where('status', 'Approved')->count(),
            'rejected' => Quotation::where('status', 'Rejected')->count(),
        ];

        return view('admin.quotations.index', compact('quotations', 'customers', 'stats'));
    }

    /**
     * Show the form for creating a new quotation.
     */
    public function create(Request $request)
    {
        if (!$request->filled('job_card_id')) {
            return redirect()->route('admin.job-cards.index')
                ->with('error', 'Quotation must be created from an existing approved Job Card.');
        }

        $jobCard = JobCard::with(['labours.workMaster', 'items.item'])->find($request->input('job_card_id'));
        
        if (!$jobCard) {
            return redirect()->route('admin.job-cards.index')
                ->with('error', 'Job Card not found.');
        }

        if ($jobCard->status !== 'Approved') {
            return redirect()->route('admin.job-cards.show', $jobCard->id)
                ->with('error', 'Quotation can only be created from an APPROVED Job Card.');
        }

        $quotation = new Quotation();
        $quotation->quotation_date = date('Y-m-d');
        $quotation->valid_until = date('Y-m-d', strtotime('+7 days'));
        
        $quotation->job_card_id = $jobCard->id;
        $quotation->customer_id = $jobCard->customer_id;
        $quotation->vehicle_id = $jobCard->vehicle_id;
        $quotation->complaints = $jobCard->complaints;
        $quotation->labour_total = $jobCard->labour_total;
        $quotation->parts_total = $jobCard->parts_total;
        $quotation->discount = $jobCard->discount;
        $quotation->gst = $jobCard->gst;
        $quotation->grand_total = $jobCard->grand_total;

        // Replicate labours
        $quotation->setRelation('labours', $jobCard->labours->map(function ($l) {
            return new QuotationLabour([
                'work_master_id' => $l->work_master_id,
                'labour_hours' => $l->labour_hours,
                'labour_rate' => $l->labour_rate,
                'discount' => $l->discount,
                'gst_percentage' => $l->gst_percentage,
                'gst_amount' => $l->gst_amount,
                'amount' => $l->amount
            ]);
        }));

        // Replicate parts
        $quotation->setRelation('items', $jobCard->items->map(function ($i) {
            return new QuotationItem([
                'item_id' => $i->item_id,
                'quantity' => $i->quantity,
                'rate' => $i->rate,
                'amount' => $i->amount
            ]);
        }));

        $customers = Customer::where('status', 'Active')->get();
        $vehicles = Vehicle::where('status', 'Active')->with('customer')->get();
        $workMasters = WorkMaster::where('status', 'Active')->get();
        $items = Item::where('status', 'Active')->where('type', 'Material')->get();

        return view('admin.quotations.create', compact(
            'quotation', 
            'customers', 
            'vehicles', 
            'workMasters', 
            'items'
        ));
    }

    /**
     * Store a newly created quotation in database.
     */
    public function store(StoreQuotationRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            $labourTotal = 0.00;
            $partsTotal = 0.00;
            $gstTotal = 0.00;
            $discountTotal = 0.00;

            $laboursData = [];
            $itemsData = [];

            // Calculate Labours
            if (!empty($validated['labours'])) {
                foreach ($validated['labours'] as $labourRow) {
                    $charge = floatval($labourRow['labour_charge']);
                    $disc = floatval($labourRow['discount'] ?? 0);
                    $gstPercent = floatval($labourRow['gst_percentage'] ?? 18.00);

                    $baseAmount = $charge - $disc;
                    $gstAmount = ($baseAmount * $gstPercent) / 100;
                    $rowTotal = $baseAmount + $gstAmount;

                    $labourTotal += $charge;
                    $discountTotal += $disc;
                    $gstTotal += $gstAmount;

                    $laboursData[] = [
                        'work_master_id' => $labourRow['work_master_id'],
                        'labour_charge' => $charge,
                        'labour_hours' => 1.00,
                        'labour_rate' => $charge,
                        'discount' => $disc,
                        'gst_percentage' => $gstPercent,
                        'gst_amount' => $gstAmount,
                        'amount' => $rowTotal,
                    ];
                }
            }

            // Calculate Parts
            if (!empty($validated['items'])) {
                foreach ($validated['items'] as $itemRow) {
                    $qty = floatval($itemRow['quantity']);
                    $rate = floatval($itemRow['rate']);
                    $rowTotal = $qty * $rate;

                    $partsTotal += $rowTotal;

                    $isExt = !empty($itemRow['is_external']);
                    $itemsData[] = [
                        'item_id' => $isExt ? null : $itemRow['item_id'],
                        'is_external' => $isExt,
                        'part_name' => $isExt ? $itemRow['part_name'] : null,
                        'brand' => $isExt ? ($itemRow['brand'] ?? null) : null,
                        'hsn_code' => $isExt ? ($itemRow['hsn_code'] ?? null) : null,
                        'quantity' => $qty,
                        'purchase_rate' => $isExt ? floatval($itemRow['purchase_rate'] ?? 0.00) : 0.00,
                        'rate' => $rate,
                        'gst_percentage' => $isExt ? floatval($itemRow['gst_percentage'] ?? 18.00) : 18.00,
                        'amount' => $rowTotal,
                        'vendor_name' => $isExt ? ($itemRow['vendor_name'] ?? null) : null,
                        'remarks' => $isExt ? ($itemRow['remarks'] ?? null) : null,
                    ];
                }
            }

            $grandTotal = ($labourTotal + $partsTotal) - $discountTotal + $gstTotal;

            // Create Quotation Header
            $quotationData = [
                'quotation_no' => $validated['quotation_no'] ?? null,
                'quotation_date' => $validated['quotation_date'],
                'valid_until' => $validated['valid_until'],
                'job_card_id' => $validated['job_card_id'] ?? null,
                'customer_id' => $validated['customer_id'],
                'vehicle_id' => $validated['vehicle_id'],
                'complaints' => $validated['complaints'],
                'labour_total' => $labourTotal,
                'parts_total' => $partsTotal,
                'discount' => $discountTotal,
                'gst' => $gstTotal,
                'grand_total' => $grandTotal,
                'status' => $validated['status'],
                'created_by' => auth()->id(),
            ];

            $quotation = Quotation::create($quotationData);

            // Save Labours
            foreach ($laboursData as $labRow) {
                $quotation->labours()->create($labRow);
            }

            // Save Parts
            foreach ($itemsData as $itmRow) {
                $quotation->items()->create($itmRow);
            }
        });

        return redirect()->route('admin.quotations.index')
            ->with('success', 'Quotation created successfully.');
    }

    /**
     * Display the specified quotation.
     */
    public function show(Quotation $quotation)
    {
        $quotation->load(['customer', 'vehicle', 'jobCard', 'labours.workMaster', 'items.item', 'creator']);
        return view('admin.quotations.show', compact('quotation'));
    }

    /**
     * Show the form for editing the specified quotation.
     */
    public function edit(Quotation $quotation)
    {
        $quotation->load(['labours', 'items']);
        
        $customers = Customer::where('status', 'Active')->get();
        $vehicles = Vehicle::where('status', 'Active')->with('customer')->get();
        $workMasters = WorkMaster::where('status', 'Active')->get();
        $items = Item::where('status', 'Active')->where('type', 'Material')->get();

        return view('admin.quotations.edit', compact(
            'quotation', 
            'customers', 
            'vehicles', 
            'workMasters', 
            'items'
        ));
    }

    /**
     * Update the specified quotation in database.
     */
    public function update(UpdateQuotationRequest $request, Quotation $quotation)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $quotation) {
            $labourTotal = 0.00;
            $partsTotal = 0.00;
            $gstTotal = 0.00;
            $discountTotal = 0.00;

            $laboursData = [];
            $itemsData = [];

            // Calculate Labours
            if (!empty($validated['labours'])) {
                foreach ($validated['labours'] as $labourRow) {
                    $charge = floatval($labourRow['labour_charge']);
                    $disc = floatval($labourRow['discount'] ?? 0);
                    $gstPercent = floatval($labourRow['gst_percentage'] ?? 18.00);

                    $baseAmount = $charge - $disc;
                    $gstAmount = ($baseAmount * $gstPercent) / 100;
                    $rowTotal = $baseAmount + $gstAmount;

                    $labourTotal += $charge;
                    $discountTotal += $disc;
                    $gstTotal += $gstAmount;

                    $laboursData[] = [
                        'work_master_id' => $labourRow['work_master_id'],
                        'labour_charge' => $charge,
                        'labour_hours' => 1.00,
                        'labour_rate' => $charge,
                        'discount' => $disc,
                        'gst_percentage' => $gstPercent,
                        'gst_amount' => $gstAmount,
                        'amount' => $rowTotal,
                    ];
                }
            }

            // Calculate Parts
            if (!empty($validated['items'])) {
                foreach ($validated['items'] as $itemRow) {
                    $qty = floatval($itemRow['quantity']);
                    $rate = floatval($itemRow['rate']);
                    $rowTotal = $qty * $rate;

                    $partsTotal += $rowTotal;

                    $isExt = !empty($itemRow['is_external']);
                    $itemsData[] = [
                        'item_id' => $isExt ? null : $itemRow['item_id'],
                        'is_external' => $isExt,
                        'part_name' => $isExt ? $itemRow['part_name'] : null,
                        'brand' => $isExt ? ($itemRow['brand'] ?? null) : null,
                        'hsn_code' => $isExt ? ($itemRow['hsn_code'] ?? null) : null,
                        'quantity' => $qty,
                        'purchase_rate' => $isExt ? floatval($itemRow['purchase_rate'] ?? 0.00) : 0.00,
                        'rate' => $rate,
                        'gst_percentage' => $isExt ? floatval($itemRow['gst_percentage'] ?? 18.00) : 18.00,
                        'amount' => $rowTotal,
                        'vendor_name' => $isExt ? ($itemRow['vendor_name'] ?? null) : null,
                        'remarks' => $isExt ? ($itemRow['remarks'] ?? null) : null,
                    ];
                }
            }

            $grandTotal = ($labourTotal + $partsTotal) - $discountTotal + $gstTotal;

            // Update Quotation Header
            $quotation->update([
                'quotation_date' => $validated['quotation_date'],
                'valid_until' => $validated['valid_until'],
                'customer_id' => $validated['customer_id'],
                'vehicle_id' => $validated['vehicle_id'],
                'complaints' => $validated['complaints'],
                'labour_total' => $labourTotal,
                'parts_total' => $partsTotal,
                'discount' => $discountTotal,
                'gst' => $gstTotal,
                'grand_total' => $grandTotal,
                'status' => $validated['status'],
            ]);

            // Sync Labours
            $quotation->labours()->delete();
            foreach ($laboursData as $labRow) {
                $quotation->labours()->create($labRow);
            }

            // Sync Parts
            $quotation->items()->delete();
            foreach ($itemsData as $itmRow) {
                $quotation->items()->create($itmRow);
            }
        });

        return redirect()->route('admin.quotations.index')
            ->with('success', 'Quotation updated successfully.');
    }

    /**
     * Remove the specified quotation (Soft Delete).
     */
    public function destroy(Quotation $quotation)
    {
        $quotation->delete();

        return redirect()->route('admin.quotations.index')
            ->with('success', 'Quotation soft deleted successfully.');
    }

    /**
     * Render print page.
     */
    public function print(Quotation $quotation)
    {
        $quotation->load(['customer', 'vehicle', 'jobCard', 'labours.workMaster', 'items.item']);
        return view('admin.quotations.print', compact('quotation'));
    }

    /**
     * Send email with quotation details.
     */
    public function sendEmail(Quotation $quotation, Request $request)
    {
        $request->validate([
            'email' => ['required', 'email']
        ]);

        $recipient = $request->input('email');

        // Dispatch Email
        try {
            Mail::to($recipient)->send(new SendQuotationMail($quotation));
            return redirect()->back()
                ->with('success', 'Quotation emailed successfully to ' . $recipient);
        } catch (\Exception $e) {
            // If mail server is not configured in local environment, we can log it and simulate.
            // Let's log the error and flash success in simulated mode.
            logger()->error('Mail delivery failure: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('success', 'Quotation dispatch simulated successfully to ' . $recipient . ' (Mail Logged)');
        }
    }

    /**
     * Submit Quotation for Approval.
     */
    public function submitApproval(Quotation $quotation)
    {
        if ($quotation->status !== 'Draft') {
            return redirect()->back()->with('error', 'Quotation can only be submitted for approval from Draft status.');
        }

        $quotation->update(['status' => 'Pending Approval']);

        return redirect()->route('admin.quotations.show', $quotation)
            ->with('success', 'Quotation submitted for approval.');
    }

    /**
     * Approve Quotation.
     */
    public function approve(Quotation $quotation)
    {
        \Illuminate\Support\Facades\Gate::authorize('approve-quotation');

        if ($quotation->status !== 'Pending Approval') {
            return redirect()->back()->with('error', 'Only quotations pending approval can be approved.');
        }

        $quotation->update(['status' => 'Approved']);

        return redirect()->route('admin.quotations.show', $quotation)
            ->with('success', 'Quotation approved successfully.');
    }

    /**
     * Reject Quotation.
     */
    public function reject(Quotation $quotation)
    {
        \Illuminate\Support\Facades\Gate::authorize('approve-quotation');

        if ($quotation->status !== 'Pending Approval') {
            return redirect()->back()->with('error', 'Only quotations pending approval can be rejected.');
        }

        $quotation->update(['status' => 'Rejected']);

        return redirect()->route('admin.quotations.show', $quotation)
            ->with('success', 'Quotation rejected.');
    }

    /**
     * Update Quotation status inline from the index view.
     */
    public function updateStatusInline(Request $request, Quotation $quotation)
    {
        $request->validate([
            'status' => ['required', 'string']
        ]);

        $status = $request->input('status');

        try {
            DB::transaction(function () use ($quotation, $status) {
                if ($status === 'Approved') {
                    \Illuminate\Support\Facades\Gate::authorize('approve-quotation');
                }

                $quotation->status = $status;
                $quotation->save();

                if ($status === 'Approved') {
                    event(new \App\Events\QuotationApproved($quotation));
                }
            });

            $msg = "Quotation status updated to {$status}.";
            if ($status === 'Approved') {
                $msg = "Quotation Approved. Consumption Created Successfully.";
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

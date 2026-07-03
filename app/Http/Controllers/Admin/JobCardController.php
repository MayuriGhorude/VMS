<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreJobCardRequest;
use App\Http\Requests\Admin\UpdateJobCardRequest;
use App\Models\Customer;
use App\Models\Item;
use App\Models\JobCard;
use App\Models\JobCardItem;
use App\Models\JobCardLabour;
use App\Models\ServiceAdvisor;
use App\Models\Technician;
use App\Models\Vehicle;
use App\Models\WorkMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JobCardController extends Controller
{
    /**
     * Display a listing of the job cards with search filters.
     */
    public function index(Request $request)
    {
        $query = JobCard::query()->with(['customer', 'vehicle', 'serviceAdvisor', 'technician', 'creator']);

        // Apply filters
        if ($request->filled('job_card_no')) {
            $query->where('job_card_no', 'like', '%' . $request->input('job_card_no') . '%');
        }
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->input('customer_id'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->input('priority'));
        }

        // Apply general search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('job_card_no', 'like', "%{$search}%")
                  ->orWhere('complaints', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($qc) use ($search) {
                      $qc->where('customer_name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('vehicle', function ($qv) use ($search) {
                      $qv->where('registration_no', 'like', "%{$search}%");
                  });
            });
        }

        // Pagination
        $jobCards = $query->latest()->paginate(10)->withQueryString();

        $customers = Customer::where('status', 'Active')->get();

        // Calculate some dashboard widget statistics
        $stats = [
            'total' => JobCard::count(),
            'open' => JobCard::where('status', 'Open')->count(),
            'wip' => JobCard::where('status', 'Work In Progress')->count(),
            'completed' => JobCard::where('status', 'Completed')->count(),
        ];

        return view('admin.job_cards.index', compact('jobCards', 'customers', 'stats'));
    }

    /**
     * Show the form for creating a new job card.
     */
    public function create()
    {
        $jobCard = new JobCard();
        
        $customers = Customer::where('status', 'Active')->get();
        $vehicles = Vehicle::where('status', 'Active')->with('customer')->get();
        $serviceAdvisors = ServiceAdvisor::where('status', 'Active')->get();
        $technicians = Technician::where('status', 'Active')->get();
        $workMasters = WorkMaster::where('status', 'Active')->get();
        $items = Item::where('status', 'Active')->where('type', 'Material')->get();

        return view('admin.job_cards.create', compact(
            'jobCard', 
            'customers', 
            'vehicles', 
            'serviceAdvisors', 
            'technicians', 
            'workMasters', 
            'items'
        ));
    }

    /**
     * Store a newly created job card in database.
     */
    public function store(StoreJobCardRequest $request)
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

            // Calculate Parts (No stock deduction, only reservation)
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

            // Create Job Card Header
            $jobCardData = [
                'job_card_date' => $validated['job_card_date'],
                'customer_id' => $validated['customer_id'],
                'vehicle_id' => $validated['vehicle_id'],
                'service_advisor_id' => $validated['service_advisor_id'],
                'technician_id' => $validated['technician_id'],
                'odometer_reading' => $validated['odometer_reading'],
                'fuel_level' => $validated['fuel_level'],
                'expected_delivery_date' => $validated['expected_delivery_date'],
                'complaints' => $validated['complaints'],
                'customer_instructions' => $validated['customer_instructions'] ?? null,
                'priority' => $validated['priority'],
                'status' => $validated['status'],
                'labour_total' => $labourTotal,
                'parts_total' => $partsTotal,
                'discount' => $discountTotal,
                'gst' => $gstTotal,
                'grand_total' => $grandTotal,
                'created_by' => auth()->id(),
            ];

            $jobCard = JobCard::create($jobCardData);

            // Save Labours
            foreach ($laboursData as $labRow) {
                $jobCard->labours()->create($labRow);
            }

            // Save Parts
            foreach ($itemsData as $itmRow) {
                $jobCard->items()->create($itmRow);
            }
        });

        return redirect()->route('admin.job-cards.index')
            ->with('success', 'Job Card created successfully.');
    }

    /**
     * Display the specified job card.
     */
    public function show(JobCard $jobCard)
    {
        $jobCard->load(['customer', 'vehicle', 'serviceAdvisor', 'technician', 'labours.workMaster', 'items.item', 'creator', 'invoice']);
        return view('admin.job_cards.show', compact('jobCard'));
    }

    /**
     * Show the form for editing the specified job card.
     */
    public function edit(JobCard $jobCard)
    {
        $jobCard->load(['labours', 'items']);
        
        $customers = Customer::where('status', 'Active')->get();
        // Fetch active vehicles with customer information
        $vehicles = Vehicle::where('status', 'Active')->with('customer')->get();
        $serviceAdvisors = ServiceAdvisor::where('status', 'Active')->get();
        $technicians = Technician::where('status', 'Active')->get();
        $workMasters = WorkMaster::where('status', 'Active')->get();
        $items = Item::where('status', 'Active')->where('type', 'Material')->get();

        return view('admin.job_cards.edit', compact(
            'jobCard', 
            'customers', 
            'vehicles', 
            'serviceAdvisors', 
            'technicians', 
            'workMasters', 
            'items'
        ));
    }

    /**
     * Update the specified job card in database.
     */
    public function update(UpdateJobCardRequest $request, JobCard $jobCard)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $jobCard) {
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

            // Update Job Card Header
            $jobCard->update([
                'job_card_date' => $validated['job_card_date'],
                'customer_id' => $validated['customer_id'],
                'vehicle_id' => $validated['vehicle_id'],
                'service_advisor_id' => $validated['service_advisor_id'],
                'technician_id' => $validated['technician_id'],
                'odometer_reading' => $validated['odometer_reading'],
                'fuel_level' => $validated['fuel_level'],
                'expected_delivery_date' => $validated['expected_delivery_date'],
                'complaints' => $validated['complaints'],
                'customer_instructions' => $validated['customer_instructions'] ?? null,
                'priority' => $validated['priority'],
                'status' => $validated['status'],
                'labour_total' => $labourTotal,
                'parts_total' => $partsTotal,
                'discount' => $discountTotal,
                'gst' => $gstTotal,
                'grand_total' => $grandTotal,
            ]);

            // Sync Labours (Delete old ones and save new ones)
            $jobCard->labours()->delete();
            foreach ($laboursData as $labRow) {
                $jobCard->labours()->create($labRow);
            }

            // Sync Parts (Delete old ones and save new ones)
            $jobCard->items()->delete();
            foreach ($itemsData as $itmRow) {
                $jobCard->items()->create($itmRow);
            }
        });

        return redirect()->route('admin.job-cards.index')
            ->with('success', 'Job Card updated successfully.');
    }

    /**
     * Remove the specified job card (Soft Delete).
     */
    public function destroy(JobCard $jobCard)
    {
        $jobCard->delete();

        return redirect()->route('admin.job-cards.index')
            ->with('success', 'Job Card soft deleted successfully.');
    }

    /**
     * Render print page layout.
     */
    public function print(JobCard $jobCard)
    {
        $jobCard->load(['customer', 'vehicle', 'serviceAdvisor', 'technician', 'labours.workMaster', 'items.item']);
        return view('admin.job_cards.print', compact('jobCard'));
    }

    /**
     * AJAX endpoint: Fetch vehicles associated with a customer.
     */
    public function getVehicleDetails(Request $request)
    {
        $customerId = $request->input('customer_id');
        $vehicles = Vehicle::where('customer_id', $customerId)
            ->where('status', 'Active')
            ->get(['id', 'registration_no']);

        return response()->json($vehicles);
    }

    /**
     * AJAX endpoint: Fetch specific details for a labor task.
     */
    public function getLabourDetails(Request $request)
    {
        $workMasterId = $request->input('work_master_id');
        $workMaster = WorkMaster::find($workMasterId);

        if (!$workMaster) {
            return response()->json(['error' => 'Work master not found'], 404);
        }

        return response()->json([
            'labour_charge' => $workMaster->labour_charge,
            'gst_percentage' => $workMaster->gst_percentage,
        ]);
    }

    /**
     * AJAX endpoint: Fetch item parameters (current stock level, price).
     */
    public function getItemDetails(Request $request)
    {
        $itemId = $request->input('item_id');
        $item = Item::find($itemId);

        if (!$item) {
            return response()->json(['error' => 'Item not found'], 404);
        }

        // We assume standard item pricing or vendor inward rates. We can fetch MRP/Purchase rate here.
        // Let's check how we did it in Inward Controller. Let's send MRP or rate if available.
        // If there's no set selling rate inside items, let's look up the latest InwardItem MRP for this item,
        // or just return 0.00 as default rate. Let's see what's cleaner. Let's lookup latest Inward MRP.
        $latestInwardItem = DB::table('inward_items')
            ->where('item_id', $itemId)
            ->latest('created_at')
            ->first();

        $rate = $latestInwardItem ? $latestInwardItem->mrp : 0.00;

        return response()->json([
            'item_code' => $item->item_code,
            'item_name' => $item->item_name,
            'brand' => $item->brand,
            'current_stock' => $item->current_stock ?? 0.00,
            'rate' => $rate,
            'unit' => $item->unit ?? 'Nos',
        ]);
    }

    /**
     * Submit Job Card for Approval.
     */
    public function submitApproval(JobCard $jobCard)
    {
        if (!in_array($jobCard->status, ['Draft', 'Open', 'Assigned'])) {
            return redirect()->back()->with('error', 'Job Card cannot be submitted for approval from status: ' . $jobCard->status);
        }

        $jobCard->update(['status' => 'Waiting For Approval']);

        return redirect()->route('admin.job-cards.show', $jobCard)
            ->with('success', 'Job Card submitted for approval.');
    }

    /**
     * Approve Job Card.
     */
    public function approve(JobCard $jobCard)
    {
        \Illuminate\Support\Facades\Gate::authorize('approve-jobcard');

        if ($jobCard->status !== 'Waiting For Approval') {
            return redirect()->back()->with('error', 'Only Job Cards waiting for approval can be approved.');
        }

        $jobCard->update(['status' => 'Approved']);

        return redirect()->route('admin.job-cards.show', $jobCard)
            ->with('success', 'Job Card approved successfully.');
    }

    /**
     * Reject Job Card.
     */
    public function reject(JobCard $jobCard)
    {
        \Illuminate\Support\Facades\Gate::authorize('approve-jobcard');

        if ($jobCard->status !== 'Waiting For Approval') {
            return redirect()->back()->with('error', 'Only Job Cards waiting for approval can be rejected.');
        }

        $jobCard->update(['status' => 'Draft']);

        return redirect()->route('admin.job-cards.show', $jobCard)
            ->with('success', 'Job Card rejected and reverted to Draft.');
    }

    /**
     * Update Job Card status inline from the index view.
     */
    public function updateStatusInline(Request $request, JobCard $jobCard)
    {
        $request->validate([
            'status' => ['required', 'string']
        ]);

        $status = $request->input('status');

        try {
            DB::transaction(function () use ($jobCard, $status) {
                if ($status === 'Approved') {
                    \Illuminate\Support\Facades\Gate::authorize('approve-jobcard');
                }

                $jobCard->status = $status;
                $jobCard->save();

                if ($status === 'Approved') {
                    event(new \App\Events\JobCardApproved($jobCard));
                }
            });

            $msg = "Job Card status updated to {$status}.";
            if ($status === 'Approved') {
                $msg = "Job Card Approved. Quotation Created Successfully.";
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

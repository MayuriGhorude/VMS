<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobCard;
use App\Models\JobCardLabour;
use App\Models\Technician;
use App\Models\WorkMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JobCardWorkController extends Controller
{
    /**
     * Store a new work detail (Labour row) on a Job Card.
     */
    public function store(Request $request, JobCard $jobCard)
    {
        $request->validate([
            'work_master_id' => ['required', 'exists:work_masters,id'],
            'labour_hours' => ['required', 'numeric', 'min:0.01'],
            'labour_rate' => ['required', 'numeric', 'min:0.00'],
            'discount' => ['nullable', 'numeric', 'min:0.00'],
            'gst_percentage' => ['nullable', 'numeric', 'min:0.00'],
            'technician_id' => ['nullable', 'exists:technicians,id'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            DB::transaction(function () use ($request, $jobCard) {
                $hours = floatval($request->input('labour_hours'));
                $rate = floatval($request->input('labour_rate'));
                $disc = floatval($request->input('discount', 0));
                $gstPercent = floatval($request->input('gst_percentage', 18.00));

                $baseAmount = ($hours * $rate) - $disc;
                $gstAmount = ($baseAmount * $gstPercent) / 100;
                $totalAmount = $baseAmount + $gstAmount;

                $jobCard->labours()->create([
                    'work_master_id' => $request->input('work_master_id'),
                    'status' => $request->filled('technician_id') ? 'Assigned' : 'Pending',
                    'technician_id' => $request->input('technician_id'),
                    'labour_hours' => $hours,
                    'labour_rate' => $rate,
                    'discount' => $disc,
                    'gst_percentage' => $gstPercent,
                    'gst_amount' => $gstAmount,
                    'amount' => $totalAmount,
                    'remarks' => $request->input('remarks'),
                ]);

                // Recalculate Job Card totals
                $this->recalculateJobCardTotals($jobCard);
            });

            return redirect()->route('admin.job-cards.show', $jobCard->id)
                ->with('success', 'Work detail added to Job Card successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to add work: ' . $e->getMessage());
        }
    }

    /**
     * Update a work detail's estimates.
     */
    public function update(Request $request, JobCardLabour $work)
    {
        $request->validate([
            'labour_hours' => ['required', 'numeric', 'min:0.01'],
            'labour_rate' => ['required', 'numeric', 'min:0.00'],
            'discount' => ['nullable', 'numeric', 'min:0.00'],
            'gst_percentage' => ['nullable', 'numeric', 'min:0.00'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            DB::transaction(function () use ($request, $work) {
                $hours = floatval($request->input('labour_hours'));
                $rate = floatval($request->input('labour_rate'));
                $disc = floatval($request->input('discount', 0));
                $gstPercent = floatval($request->input('gst_percentage', 18.00));

                $baseAmount = ($hours * $rate) - $disc;
                $gstAmount = ($baseAmount * $gstPercent) / 100;
                $totalAmount = $baseAmount + $gstAmount;

                $work->update([
                    'labour_hours' => $hours,
                    'labour_rate' => $rate,
                    'discount' => $disc,
                    'gst_percentage' => $gstPercent,
                    'gst_amount' => $gstAmount,
                    'amount' => $totalAmount,
                    'remarks' => $request->input('remarks'),
                ]);

                // Recalculate Job Card totals
                $this->recalculateJobCardTotals($work->jobCard);
            });

            return redirect()->route('admin.job-cards.show', $work->job_card_id)
                ->with('success', 'Work detail updated successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update work: ' . $e->getMessage());
        }
    }

    /**
     * Delete a work detail.
     */
    public function destroy(JobCardLabour $work)
    {
        try {
            $jobCard = $work->jobCard;
            
            DB::transaction(function () use ($work, $jobCard) {
                $work->delete();
                $this->recalculateJobCardTotals($jobCard);
            });

            return redirect()->route('admin.job-cards.show', $jobCard->id)
                ->with('success', 'Work detail deleted successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete work: ' . $e->getMessage());
        }
    }

    /**
     * Assign a technician to a work detail.
     */
    public function assignTechnician(Request $request, JobCardLabour $work)
    {
        $request->validate([
            'technician_id' => ['required', 'exists:technicians,id'],
        ]);

        $work->update([
            'technician_id' => $request->input('technician_id'),
            'status' => 'Assigned',
        ]);

        return redirect()->route('admin.job-cards.show', $work->job_card_id)
            ->with('success', 'Technician assigned successfully.');
    }

    /**
     * Change work detail operational status, logging timestamps.
     */
    public function updateStatus(Request $request, JobCardLabour $work)
    {
        \Illuminate\Support\Facades\Gate::authorize('update-work-status');

        $request->validate([
            'status' => ['required', 'in:Pending,Assigned,Started,Paused,Completed,Cancelled'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $status = $request->input('status');
        $updateData = [
            'status' => $status,
            'remarks' => $request->input('remarks') ?: $work->remarks,
        ];

        if ($status === 'Started') {
            $updateData['start_time'] = now();
        } elseif ($status === 'Completed') {
            $updateData['end_time'] = now();
            $updateData['completed_at'] = now();
        }

        $work->update($updateData);

        // Optional: transition Job Card overall status to "Work In Progress" if any work task is started
        $jobCard = $work->jobCard;
        if ($status === 'Started' && !in_array($jobCard->status, ['Work In Progress', 'Completed'])) {
            $jobCard->update(['status' => 'Work In Progress']);
        }

        return redirect()->route('admin.job-cards.show', $work->job_card_id)
            ->with('success', "Work status updated to {$status}.");
    }

    /**
     * Helper method to recalculate Job Card header financial totals.
     */
    private function recalculateJobCardTotals(JobCard $jobCard)
    {
        $labourTotal = $jobCard->labours()->sum(DB::raw('labour_hours * labour_rate'));
        $discountTotal = $jobCard->labours()->sum('discount');
        $gstTotal = $jobCard->labours()->sum('gst_amount');
        
        $partsTotal = $jobCard->items()->sum('amount');
        $grandTotal = ($labourTotal + $partsTotal) - $discountTotal + $gstTotal;

        $jobCard->update([
            'labour_total' => $labourTotal,
            'discount' => $discountTotal,
            'gst' => $gstTotal,
            'parts_total' => $partsTotal,
            'grand_total' => $grandTotal,
        ]);
    }
}

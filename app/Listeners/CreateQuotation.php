<?php

namespace App\Listeners;

use App\Events\JobCardApproved;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\QuotationLabour;
use Illuminate\Support\Facades\Log;

class CreateQuotation
{
    /**
     * Handle the event.
     */
    public function handle(JobCardApproved $event): void
    {
        $jobCard = $event->jobCard;

        // Check if quotation already exists for this Job Card
        $existing = Quotation::where('job_card_id', $jobCard->id)->first();
        if ($existing) {
            Log::info("Quotation already exists for Job Card ID: {$jobCard->id}");
            return;
        }

        // Create Quotation in Draft status
        $quotation = Quotation::create([
            'quotation_date' => date('Y-m-d'),
            'valid_until' => date('Y-m-d', strtotime('+7 days')),
            'job_card_id' => $jobCard->id,
            'customer_id' => $jobCard->customer_id,
            'vehicle_id' => $jobCard->vehicle_id,
            'complaints' => $jobCard->complaints ?? 'Estimated from Job Card',
            'labour_total' => $jobCard->labour_total,
            'parts_total' => $jobCard->parts_total,
            'discount' => $jobCard->discount,
            'gst' => $jobCard->gst,
            'grand_total' => $jobCard->grand_total,
            'status' => 'Draft',
            'created_by' => auth()->id() ?? $jobCard->created_by,
        ]);

        // Copy Labour Details
        foreach ($jobCard->labours as $labour) {
            QuotationLabour::create([
                'quotation_id' => $quotation->id,
                'work_master_id' => $labour->work_master_id,
                'labour_charge' => $labour->labour_charge,
                'labour_hours' => $labour->labour_hours,
                'labour_rate' => $labour->labour_rate,
                'discount' => $labour->discount,
                'gst_percentage' => $labour->gst_percentage,
                'gst_amount' => $labour->gst_amount,
                'amount' => $labour->amount,
            ]);
        }

        // Copy Material Details
        foreach ($jobCard->items as $item) {
            QuotationItem::create([
                'quotation_id' => $quotation->id,
                'item_id' => $item->item_id,
                'is_external' => $item->is_external,
                'part_name' => $item->part_name,
                'brand' => $item->brand,
                'hsn_code' => $item->hsn_code,
                'quantity' => $item->quantity,
                'purchase_rate' => $item->purchase_rate,
                'rate' => $item->rate,
                'gst_percentage' => $item->gst_percentage,
                'amount' => $item->amount,
                'vendor_name' => $item->vendor_name,
                'remarks' => $item->remarks,
            ]);
        }

        Log::info("Auto-generated Quotation ID: {$quotation->id} for Job Card ID: {$jobCard->id}");
    }
}

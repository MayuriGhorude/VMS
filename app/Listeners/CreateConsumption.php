<?php

namespace App\Listeners;

use App\Events\QuotationApproved;
use App\Models\Consumption;
use App\Models\ConsumptionDetail;
use Illuminate\Support\Facades\Log;

class CreateConsumption
{
    /**
     * Handle the event.
     */
    public function handle(QuotationApproved $event): void
    {
        $quotation = $event->quotation;

        if (!$quotation->job_card_id) {
            Log::warning("Cannot create Consumption for Quotation ID: {$quotation->id} because it lacks a Job Card ID.");
            return;
        }

        // Check if consumption already exists for this Job Card
        $existing = Consumption::where('job_card_id', $quotation->job_card_id)->first();
        if ($existing) {
            Log::info("Consumption already exists for Job Card ID: {$quotation->job_card_id}");
            return;
        }

        // Create Consumption in Draft status
        $consumption = Consumption::create([
            'consumption_date' => date('Y-m-d'),
            'job_card_id' => $quotation->job_card_id,
            'status' => 'Draft',
            'remarks' => "Automatically generated from approved Quotation " . $quotation->quotation_no,
            'created_by' => auth()->id() ?? $quotation->created_by,
        ]);

        // Copy required parts (Material items) from Quotation items
        foreach ($quotation->items as $qItem) {
            ConsumptionDetail::create([
                'consumption_id' => $consumption->id,
                'item_id' => $qItem->item_id,
                'is_external' => $qItem->is_external,
                'part_name' => $qItem->part_name,
                'brand' => $qItem->brand,
                'hsn_code' => $qItem->hsn_code,
                'quantity' => $qItem->quantity,
                'purchase_rate' => $qItem->purchase_rate,
                'rate' => $qItem->rate,
                'gst_percentage' => $qItem->gst_percentage,
                'vendor_name' => $qItem->vendor_name,
                'remarks' => $qItem->remarks,
            ]);
        }

        Log::info("Auto-generated Consumption ID: {$consumption->id} for Quotation ID: {$quotation->id}");
    }
}

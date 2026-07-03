<?php

namespace App\Listeners;

use App\Events\ConsumptionApproved;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Item;
use App\Models\Quotation;
use App\Models\StockLedger;
use App\Services\FIFOService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CreateInvoiceAndDeductStock
{
    /**
     * Handle the event.
     */
    public function handle(ConsumptionApproved $event): void
    {
        $consumption = $event->consumption;
        $jobCard = $consumption->jobCard;

        if (!$jobCard) {
            Log::warning("Cannot process ConsumptionApproved for Consumption ID: {$consumption->id} because it lacks a Job Card.");
            return;
        }

        $customer = $jobCard->customer;
        $vehicle = $jobCard->vehicle;

        // 1. Deduct Stock using FIFO batches (if not already done)
        // Note: Inline status change will trigger this in a database transaction.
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
                'remarks' => 'Material Consumption approved for Job Card: ' . $jobCard->job_card_no,
                'created_by' => auth()->id() ?? $consumption->created_by,
            ]);
        }

        // 2. Check if Invoice already exists
        $existingInvoice = Invoice::where('job_card_id', $jobCard->id)->first();
        if ($existingInvoice) {
            Log::info("Invoice already exists for Job Card ID: {$jobCard->id}");
            return;
        }

        // Determine GST Tax Type: default local workshop state to Maharashtra
        $localState = 'Maharashtra';
        $customerState = $customer->state ?? '';
        $isLocal = strcasecmp(trim($localState), trim($customerState)) === 0;
        $taxType = $isLocal ? 'Intrastate' : 'Interstate';

        // Prepare calculations
        $labourAmount = 0.00;
        $partsAmount = 0.00;
        $discountTotal = 0.00;
        $cgstTotal = 0.00;
        $sgstTotal = 0.00;
        $igstTotal = 0.00;
        $itemsData = [];

        // 1. Process Labours from Job Card
        foreach ($jobCard->labours as $labour) {
            $qty = floatval($labour->labour_hours);
            $rate = floatval($labour->labour_rate);
            $disc = floatval($labour->discount ?? 0);
            $gstPercent = floatval($labour->gst_percentage ?? 18.00);

            $baseAmount = ($qty * $rate) - $disc;
            $labourAmount += ($qty * $rate);
            $discountTotal += $disc;

            // split GST
            $cgstPercent = 0.00;
            $sgstPercent = 0.00;
            $igstPercent = 0.00;
            $cgstAmount = 0.00;
            $sgstAmount = 0.00;
            $igstAmount = 0.00;

            if ($taxType === 'Intrastate') {
                $cgstPercent = $gstPercent / 2;
                $sgstPercent = $gstPercent / 2;
                $cgstAmount = ($baseAmount * $cgstPercent) / 100;
                $sgstAmount = ($baseAmount * $sgstPercent) / 100;
                $cgstTotal += $cgstAmount;
                $sgstTotal += $sgstAmount;
            } else {
                $igstPercent = $gstPercent;
                $igstAmount = ($baseAmount * $igstPercent) / 100;
                $igstTotal += $igstAmount;
            }

            $rowAmount = $baseAmount + $cgstAmount + $sgstAmount + $igstAmount;

            $itemsData[] = [
                'type' => 'Labour',
                'reference_id' => $labour->work_master_id,
                'description' => $labour->workMaster->work_name ?? 'Labour Service',
                'hsn_sac' => $labour->workMaster->hsn_sac ?? 'SAC-998729',
                'quantity' => $qty,
                'rate' => $rate,
                'discount' => $disc,
                'gst_percentage' => $gstPercent,
                'cgst_percentage' => $cgstPercent,
                'cgst_amount' => $cgstAmount,
                'sgst_percentage' => $sgstPercent,
                'sgst_amount' => $sgstAmount,
                'igst_percentage' => $igstPercent,
                'igst_amount' => $igstAmount,
                'amount' => $rowAmount,
            ];
        }

        // 2. Process Consumed Parts from Consumption
        $jcItems = $jobCard->items->keyBy(function($item) {
            return $item->is_external ? 'ext_' . $item->part_name : 'int_' . $item->item_id;
        });

        foreach ($consumption->details as $detail) {
            $qty = floatval($detail->quantity);
            
            if ($detail->is_external) {
                $key = 'ext_' . $detail->part_name;
                $rate = isset($jcItems[$key]) ? floatval($jcItems[$key]->rate) : floatval($detail->rate ?? 0.00);
                $disc = 0.00;
                $gstPercent = floatval($detail->gst_percentage ?? 18.00);
            } else {
                $key = 'int_' . $detail->item_id;
                $rate = isset($jcItems[$key]) ? floatval($jcItems[$key]->rate) : 0.00;
                $disc = 0.00;
                $gstPercent = 18.00;
            }

            $baseAmount = ($qty * $rate) - $disc;
            $partsAmount += ($qty * $rate);

            // split GST
            $cgstPercent = 0.00;
            $sgstPercent = 0.00;
            $igstPercent = 0.00;
            $cgstAmount = 0.00;
            $sgstAmount = 0.00;
            $igstAmount = 0.00;

            if ($taxType === 'Intrastate') {
                $cgstPercent = $gstPercent / 2;
                $sgstPercent = $gstPercent / 2;
                $cgstAmount = ($baseAmount * $cgstPercent) / 100;
                $sgstAmount = ($baseAmount * $sgstPercent) / 100;
                $cgstTotal += $cgstAmount;
                $sgstTotal += $sgstAmount;
            } else {
                $igstPercent = $gstPercent;
                $igstAmount = ($baseAmount * $igstPercent) / 100;
                $igstTotal += $igstAmount;
            }

            $rowAmount = $baseAmount + $cgstAmount + $sgstAmount + $igstAmount;

            $itemsData[] = [
                'type' => $detail->is_external ? 'External Part' : 'Part',
                'reference_id' => $detail->item_id,
                'is_external' => $detail->is_external,
                'description' => $detail->is_external ? $detail->part_name : ($detail->item->item_name ?? 'Spare Part'),
                'hsn_sac' => $detail->is_external ? ($detail->hsn_code ?? 'HSN-8708') : ($detail->item->hsn_code ?? 'HSN-8708'),
                'quantity' => $qty,
                'rate' => $rate,
                'discount' => $disc,
                'gst_percentage' => $gstPercent,
                'cgst_percentage' => $cgstPercent,
                'cgst_amount' => $cgstAmount,
                'sgst_percentage' => $sgstPercent,
                'sgst_amount' => $sgstAmount,
                'igst_percentage' => $igstPercent,
                'igst_amount' => $igstAmount,
                'amount' => $rowAmount,
            ];
        }

        $taxableAmount = ($labourAmount + $partsAmount) - $discountTotal;
        $grandTotalWithDecimals = $taxableAmount + $cgstTotal + $sgstTotal + $igstTotal;
        $roundedTotal = round($grandTotalWithDecimals);
        $roundOff = $roundedTotal - $grandTotalWithDecimals;

        // Create GST Invoice in Draft status
        $invoice = Invoice::create([
            'invoice_date' => date('Y-m-d'),
            'status' => 'Draft',
            'job_card_id' => $jobCard->id,
            'customer_id' => $jobCard->customer_id,
            'vehicle_id' => $jobCard->vehicle_id,
            'payment_mode' => 'Cash',
            'payment_status' => 'Unpaid',
            'labour_amount' => $labourAmount,
            'parts_amount' => $partsAmount,
            'discount' => $discountTotal,
            'taxable_amount' => $taxableAmount,
            'cgst' => $cgstTotal,
            'sgst' => $sgstTotal,
            'igst' => $igstTotal,
            'round_off' => $roundOff,
            'grand_total' => $roundedTotal,
            'created_by' => auth()->id() ?? $consumption->created_by,
        ]);

        // Create Invoice Items
        foreach ($itemsData as $itemRow) {
            $invoice->items()->create($itemRow);
        }

        // Set Job Card status to Completed since repairs and billing are finalized
        $jobCard->update(['status' => 'Completed']);

        Log::info("Auto-generated Invoice ID: {$invoice->id} in Draft status for Job Card ID: {$jobCard->id}");
    }
}

<?php

namespace App\Services;

use App\Models\InwardItem;
use App\Models\ConsumptionBatchLog;
use Illuminate\Support\Facades\DB;

class FIFOService
{
    /**
     * Consume item stock using FIFO batch rules.
     * Locks records for update to prevent concurrent race conditions.
     *
     * @param int $itemId
     * @param float $qtyNeeded
     * @param int $consumptionDetailId
     * @return array
     * @throws \Exception
     */
    public static function consumeItem(int $itemId, float $qtyNeeded, int $consumptionDetailId): array
    {
        // Fetch eligible stock batches sorted oldest first (FIFO)
        $batches = InwardItem::where('item_id', $itemId)
            ->where('remaining_qty', '>', 0)
            ->whereHas('inward', function ($q) {
                $q->where('inward_purpose', 'Stock');
            })
            ->join('inwards', 'inward_items.inward_id', '=', 'inwards.id')
            ->select('inward_items.*')
            ->orderBy('inwards.inward_date', 'asc')
            ->orderBy('inward_items.id', 'asc')
            ->lockForUpdate()
            ->get();

        $remainingToConsume = $qtyNeeded;
        $logs = [];

        foreach ($batches as $batch) {
            if ($remainingToConsume <= 0) {
                break;
            }

            $consumeQty = min((float)$batch->remaining_qty, $remainingToConsume);
            
            // Decrement batch remaining quantity
            $batch->remaining_qty -= $consumeQty;
            $batch->save();

            // Store trace log
            $logs[] = ConsumptionBatchLog::create([
                'consumption_detail_id' => $consumptionDetailId,
                'inward_item_id' => $batch->id,
                'quantity' => $consumeQty,
            ]);

            $remainingToConsume -= $consumeQty;
        }

        // If after checking all batches we still have positive requirements, throw error
        if ($remainingToConsume > 0) {
            throw new \Exception("Insufficient batch stock to consume requested quantity. Missing quantity: " . $remainingToConsume);
        }

        return $logs;
    }

    /**
     * Revert / restore batch stock quantities when consumption is rolled back or deleted.
     *
     * @param int $consumptionDetailId
     * @return void
     */
    public static function restoreItem(int $consumptionDetailId): void
    {
        $logs = ConsumptionBatchLog::where('consumption_detail_id', $consumptionDetailId)->get();

        foreach ($logs as $log) {
            $batch = InwardItem::lockForUpdate()->find($log->inward_item_id);
            if ($batch) {
                $batch->remaining_qty += $log->quantity;
                $batch->save();
            }
            $log->delete();
        }
    }

    /**
     * Consume item stock for a stock adjustment deduction.
     */
    public static function consumeItemForAdjustment(int $itemId, float $qtyNeeded, int $adjustmentId): array
    {
        $batches = InwardItem::where('item_id', $itemId)
            ->where('remaining_qty', '>', 0)
            ->whereHas('inward', function ($q) {
                $q->where('inward_purpose', 'Stock');
            })
            ->join('inwards', 'inward_items.inward_id', '=', 'inwards.id')
            ->select('inward_items.*')
            ->orderBy('inwards.inward_date', 'asc')
            ->orderBy('inward_items.id', 'asc')
            ->lockForUpdate()
            ->get();

        $remainingToConsume = $qtyNeeded;
        $logs = [];

        foreach ($batches as $batch) {
            if ($remainingToConsume <= 0) {
                break;
            }

            $consumeQty = min((float)$batch->remaining_qty, $remainingToConsume);
            
            $batch->remaining_qty -= $consumeQty;
            $batch->save();

            $logs[] = \App\Models\StockAdjustmentBatchLog::create([
                'stock_adjustment_id' => $adjustmentId,
                'inward_item_id' => $batch->id,
                'quantity' => $consumeQty,
            ]);

            $remainingToConsume -= $consumeQty;
        }

        if ($remainingToConsume > 0) {
            throw new \Exception("Insufficient batch stock to consume requested quantity. Missing quantity: " . $remainingToConsume);
        }

        return $logs;
    }

    /**
     * Restore batch stock quantities when a deduction adjustment is deleted.
     */
    public static function restoreItemForAdjustment(int $adjustmentId): void
    {
        $logs = \App\Models\StockAdjustmentBatchLog::where('stock_adjustment_id', $adjustmentId)->get();

        foreach ($logs as $log) {
            $batch = InwardItem::lockForUpdate()->find($log->inward_item_id);
            if ($batch) {
                $batch->remaining_qty += $log->quantity;
                $batch->save();
            }
            $log->delete();
        }
    }
}

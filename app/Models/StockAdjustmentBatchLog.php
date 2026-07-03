<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockAdjustmentBatchLog extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'stock_adjustment_batch_logs';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'stock_adjustment_id',
        'inward_item_id',
        'quantity',
    ];

    /**
     * Relationship: Batch Log belongs to an Adjustment.
     */
    public function stockAdjustment(): BelongsTo
    {
        return $this->belongsTo(StockAdjustment::class, 'stock_adjustment_id');
    }

    /**
     * Relationship: Batch Log references an Inward Item.
     */
    public function inwardItem(): BelongsTo
    {
        return $this->belongsTo(InwardItem::class, 'inward_item_id');
    }
}

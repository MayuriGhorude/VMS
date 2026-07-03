<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsumptionBatchLog extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'consumption_batch_logs';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'consumption_detail_id',
        'inward_item_id',
        'quantity',
    ];

    /**
     * Relationship: Batch Log belongs to a Consumption Detail line.
     */
    public function detail(): BelongsTo
    {
        return $this->belongsTo(ConsumptionDetail::class, 'consumption_detail_id');
    }

    /**
     * Relationship: Batch Log references the inward item batch.
     */
    public function inwardItem(): BelongsTo
    {
        return $this->belongsTo(InwardItem::class, 'inward_item_id');
    }
}

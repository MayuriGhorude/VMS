<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConsumptionDetail extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'consumption_details';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'consumption_id',
        'item_id',
        'is_external',
        'part_name',
        'brand',
        'hsn_code',
        'quantity',
        'purchase_rate',
        'rate',
        'gst_percentage',
        'vendor_name',
        'remarks',
    ];

    /**
     * Relationship: Detail belongs to a Consumption.
     */
    public function consumption(): BelongsTo
    {
        return $this->belongsTo(Consumption::class, 'consumption_id');
    }

    /**
     * Relationship: Detail references a master Item.
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    /**
     * Relationship: Detail has many Batch Logs (FIFO Trace).
     */
    public function batchLogs(): HasMany
    {
        return $this->hasMany(ConsumptionBatchLog::class, 'consumption_detail_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockAdjustment extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'stock_adjustments';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'adjustment_no',
        'adjustment_date',
        'item_id',
        'adjustment_type',
        'quantity',
        'rate',
        'reason',
        'remarks',
        'virtual_inward_id',
        'created_by',
    ];

    /**
     * Boot logic to generate adjustment number automatically.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->adjustment_no)) {
                $latest = self::withTrashed()->orderBy('id', 'desc')->first();
                $seq = $latest ? intval(substr($latest->adjustment_no, -5)) + 1 : 1;
                $model->adjustment_no = 'ADJ-' . date('Y') . '-' . str_pad($seq, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * Relationship: Adjustment belongs to an Item.
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    /**
     * Relationship: Adjustment belongs to creator User.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relationship: Adjustment belongs to a virtual Inward document.
     */
    public function virtualInward(): BelongsTo
    {
        return $this->belongsTo(Inward::class, 'virtual_inward_id');
    }

    /**
     * Relationship: Adjustment has many batch logs (for Deduction).
     */
    public function batchLogs(): HasMany
    {
        return $this->hasMany(StockAdjustmentBatchLog::class, 'stock_adjustment_id');
    }
}

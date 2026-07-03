<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InwardItem extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'inward_id',
        'item_id',
        'quantity',
        'remaining_qty',
        'mrp',
        'purchase_rate',
        'purchase_value',
    ];

    /**
     * Boot logic to auto-fill remaining_qty from quantity.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if ($model->remaining_qty === null || $model->remaining_qty == 0.00) {
                $model->remaining_qty = $model->quantity;
            }
        });
    }

    /**
     * Relationship: An inward item belongs to an inward document.
     */
    public function inward(): BelongsTo
    {
        return $this->belongsTo(Inward::class, 'inward_id');
    }

    /**
     * Relationship: An inward item references a master item.
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}

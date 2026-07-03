<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockLedger extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'item_id',
        'inward_id',
        'consumption_id',
        'stock_adjustment_id',
        'transaction_type',
        'quantity',
        'previous_stock',
        'current_stock',
        'remarks',
        'created_by',
    ];

    /**
     * Relationship: A ledger entry belongs to an item.
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    /**
     * Relationship: A ledger entry can optionally belong to an inward document.
     */
    public function inward(): BelongsTo
    {
        return $this->belongsTo(Inward::class, 'inward_id');
    }

    /**
     * Relationship: A ledger entry can optionally belong to a consumption document.
     */
    public function consumption(): BelongsTo
    {
        return $this->belongsTo(Consumption::class, 'consumption_id');
    }

    /**
     * Relationship: A ledger entry can optionally belong to a stock adjustment.
     */
    public function stockAdjustment(): BelongsTo
    {
        return $this->belongsTo(StockAdjustment::class, 'stock_adjustment_id');
    }

    /**
     * Relationship: A ledger entry belongs to the user who posted it.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

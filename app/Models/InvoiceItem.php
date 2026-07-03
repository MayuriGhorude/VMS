<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceItem extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'invoice_items';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'invoice_id',
        'type',
        'reference_id',
        'is_external',
        'description',
        'hsn_sac',
        'quantity',
        'rate',
        'discount',
        'gst_percentage',
        'cgst_percentage',
        'cgst_amount',
        'sgst_percentage',
        'sgst_amount',
        'igst_percentage',
        'igst_amount',
        'amount',
    ];

    /**
     * Relationship: InvoiceItem belongs to an Invoice.
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    /**
     * Polymorphic reference helpers.
     */
    public function workMaster(): BelongsTo
    {
        return $this->belongsTo(WorkMaster::class, 'reference_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'reference_id');
    }
}

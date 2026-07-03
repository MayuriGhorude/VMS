<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobCardItem extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'job_card_items';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'job_card_id',
        'item_id',
        'is_external',
        'part_name',
        'brand',
        'hsn_code',
        'quantity',
        'purchase_rate',
        'rate',
        'gst_percentage',
        'amount',
        'vendor_name',
        'remarks',
    ];

    /**
     * Relationship: Reserved Item belongs to a Job Card.
     */
    public function jobCard(): BelongsTo
    {
        return $this->belongsTo(JobCard::class, 'job_card_id');
    }

    /**
     * Relationship: Reserved Item references an Item.
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}

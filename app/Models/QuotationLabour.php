<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuotationLabour extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'quotation_labours';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'quotation_id',
        'work_master_id',
        'labour_charge',
        'labour_hours',
        'labour_rate',
        'discount',
        'gst_percentage',
        'gst_amount',
        'amount',
    ];

    /**
     * Relationship: Labour belongs to a Quotation.
     */
    public function quotation(): BelongsTo
    {
        return $this->belongsTo(Quotation::class, 'quotation_id');
    }

    /**
     * Relationship: Labour references a Work Master.
     */
    public function workMaster(): BelongsTo
    {
        return $this->belongsTo(WorkMaster::class, 'work_master_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobCardLabour extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'job_card_labours';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'job_card_id',
        'work_master_id',
        'status',
        'technician_id',
        'start_time',
        'end_time',
        'completed_at',
        'remarks',
        'labour_charge',
        'labour_hours',
        'labour_rate',
        'discount',
        'gst_percentage',
        'gst_amount',
        'amount',
    ];

    /**
     * Relationship: Labour belongs to a Job Card.
     */
    public function jobCard(): BelongsTo
    {
        return $this->belongsTo(JobCard::class, 'job_card_id');
    }

    /**
     * Relationship: Labour references a Work Master labor task.
     */
    public function workMaster(): BelongsTo
    {
        return $this->belongsTo(WorkMaster::class, 'work_master_id');
    }

    /**
     * Relationship: Work detail references an assigned Technician.
     */
    public function technician(): BelongsTo
    {
        return $this->belongsTo(Technician::class, 'technician_id');
    }
}

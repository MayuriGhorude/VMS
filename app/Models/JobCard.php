<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobCard extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'job_cards';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'job_card_no',
        'job_card_date',
        'customer_id',
        'vehicle_id',
        'service_advisor_id',
        'technician_id',
        'odometer_reading',
        'fuel_level',
        'expected_delivery_date',
        'complaints',
        'customer_instructions',
        'priority',
        'status',
        'labour_total',
        'parts_total',
        'discount',
        'gst',
        'grand_total',
        'created_by',
    ];

    /**
     * Boot function to generate job card number automatically if not set.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->job_card_no)) {
                $latest = self::withTrashed()->orderBy('id', 'desc')->first();
                $seq = $latest ? intval(substr($latest->job_card_no, -5)) + 1 : 1;
                $model->job_card_no = 'JC-' . date('Y') . '-' . str_pad($seq, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * Relationship: Job Card belongs to a Customer.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Relationship: Job Card belongs to a Vehicle.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    /**
     * Relationship: Job Card belongs to a Service Advisor.
     */
    public function serviceAdvisor(): BelongsTo
    {
        return $this->belongsTo(ServiceAdvisor::class, 'service_advisor_id');
    }

    /**
     * Relationship: Job Card belongs to a Technician.
     */
    public function technician(): BelongsTo
    {
        return $this->belongsTo(Technician::class, 'technician_id');
    }

    /**
     * Relationship: Job Card belongs to creator User.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relationship: Job Card has many Labour Rows.
     */
    public function labours(): HasMany
    {
        return $this->hasMany(JobCardLabour::class, 'job_card_id');
    }

    /**
     * Relationship: Job Card has many Item Rows.
     */
    public function items(): HasMany
    {
        return $this->hasMany(JobCardItem::class, 'job_card_id');
    }

    /**
     * Relationship: Job Card has one Invoice.
     */
    public function invoice()
    {
        return $this->hasOne(Invoice::class, 'job_card_id');
    }

    /**
     * Relationship: Job Card has many Quotations.
     */
    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class, 'job_card_id');
    }

    /**
     * Relationship: Job Card has many Consumptions.
     */
    public function consumptions(): HasMany
    {
        return $this->hasMany(Consumption::class, 'job_card_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Quotation extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'quotations';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'quotation_no',
        'quotation_date',
        'valid_until',
        'job_card_id',
        'customer_id',
        'vehicle_id',
        'complaints',
        'labour_total',
        'parts_total',
        'discount',
        'gst',
        'grand_total',
        'status',
        'created_by',
    ];

    /**
     * Boot function to generate quotation number automatically.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->quotation_no)) {
                $latest = self::withTrashed()->orderBy('id', 'desc')->first();
                $seq = $latest ? intval(substr($latest->quotation_no, -5)) + 1 : 1;
                $model->quotation_no = 'QT-' . date('Y') . '-' . str_pad($seq, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * Relationship: Quotation belongs to a Job Card (if created from it).
     */
    public function jobCard(): BelongsTo
    {
        return $this->belongsTo(JobCard::class, 'job_card_id');
    }

    /**
     * Relationship: Quotation belongs to a Customer.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Relationship: Quotation belongs to a Vehicle.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    /**
     * Relationship: Quotation belongs to creator User.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relationship: Quotation has many Labour Rows.
     */
    public function labours(): HasMany
    {
        return $this->hasMany(QuotationLabour::class, 'quotation_id');
    }

    /**
     * Relationship: Quotation has many Item Rows.
     */
    public function items(): HasMany
    {
        return $this->hasMany(QuotationItem::class, 'quotation_id');
    }
}

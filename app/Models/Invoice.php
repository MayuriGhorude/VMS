<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'invoices';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'invoice_no',
        'invoice_date',
        'status',
        'job_card_id',
        'customer_id',
        'vehicle_id',
        'payment_mode',
        'payment_status',
        'labour_amount',
        'parts_amount',
        'discount',
        'taxable_amount',
        'cgst',
        'sgst',
        'igst',
        'round_off',
        'grand_total',
        'created_by',
    ];

    /**
     * Boot logic to generate invoice number automatically.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->invoice_no)) {
                $latest = self::withTrashed()->orderBy('id', 'desc')->first();
                $seq = $latest ? intval(substr($latest->invoice_no, -5)) + 1 : 1;
                $model->invoice_no = 'INV-' . date('Y') . '-' . str_pad($seq, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * Relationship: Invoice belongs to a Job Card.
     */
    public function jobCard(): BelongsTo
    {
        return $this->belongsTo(JobCard::class, 'job_card_id');
    }

    /**
     * Relationship: Invoice belongs to a Customer.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Relationship: Invoice belongs to a Vehicle.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    /**
     * Relationship: Invoice belongs to creator User.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relationship: Invoice has many Detail Items.
     */
    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class, 'invoice_id');
    }
}

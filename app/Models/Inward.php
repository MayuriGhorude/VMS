<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inward extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'inward_no',
        'vendor_id',
        'vehicle_id',
        'inward_purpose',
        'bill_no',
        'bill_date',
        'inward_date',
        'remarks',
        'total_amount',
        'status',
        'created_by',
    ];

    /**
     * Auto-generate inward number on creation.
     */
    protected static function booted()
    {
        static::creating(function ($inward) {
            $latest = self::withTrashed()->orderBy('id', 'desc')->first();
            $nextId = $latest ? $latest->id + 1 : 1;
            $inward->inward_no = 'INW-' . date('Y') . '-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);
        });
    }

    /**
     * Relationship: An inward belongs to a vendor.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    /**
     * Relationship: An inward can belong to a specific vehicle (optional).
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    /**
     * Relationship: An inward has many item lines.
     */
    public function items(): HasMany
    {
        return $this->hasMany(InwardItem::class, 'inward_id');
    }

    /**
     * Relationship: An inward belongs to a user who logged it.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

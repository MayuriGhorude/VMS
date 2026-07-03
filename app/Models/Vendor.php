<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'company_name',
        'vendor_for',
        'address',
        'city',
        'pincode',
        'contact_no',
        'email',
        'gst_no',
        'point_of_contact',
        'person_name',
        'person_mobile',
        'person_email',
        'bank_name',
        'branch',
        'account_type',
        'account_number',
        'ifsc_code',
        'status',
        'created_by',
    ];

    /**
     * Relationship: A vendor belongs to a user who registered it.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'customer_id',
        'car_company_id',
        'car_model_id',
        'car_sub_model_id',
        'registration_no',
        'engine_no',
        'chassis_no',
        'vehicle_color',
        'manufacturing_year',
        'fuel_type',
        'transmission',
        'insurance_company',
        'insurance_policy_no',
        'insurance_expiry_date',
        'rc_number',
        'registration_date',
        'status',
        'created_by',
    ];

    /**
     * Relationship: A vehicle belongs to a customer.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Relationship: A vehicle belongs to a car brand/company.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(CarCompany::class, 'car_company_id');
    }

    /**
     * Relationship: A vehicle belongs to a car model.
     */
    public function model(): BelongsTo
    {
        return $this->belongsTo(CarModel::class, 'car_model_id');
    }

    /**
     * Relationship: A vehicle belongs to a car sub model.
     */
    public function subModel(): BelongsTo
    {
        return $this->belongsTo(CarSubModel::class, 'car_sub_model_id');
    }

    /**
     * Relationship: A vehicle was registered by an admin user.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

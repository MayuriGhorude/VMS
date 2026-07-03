<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CarModel extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'car_company_id',
        'model_name',
        'status',
        'created_by',
    ];

    /**
     * Relationship: A car model belongs to a company.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(CarCompany::class, 'car_company_id');
    }

    /**
     * Relationship: A car model has many sub models.
     */
    public function subModels(): HasMany
    {
        return $this->hasMany(CarSubModel::class, 'car_model_id');
    }

    /**
     * Relationship: A car model belongs to the user who created it.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

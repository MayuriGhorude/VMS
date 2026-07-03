<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Consumption extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'consumptions';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'consumption_no',
        'consumption_date',
        'job_card_id',
        'status',
        'remarks',
        'created_by',
    ];

    /**
     * Boot logic to generate consumption number automatically.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->consumption_no)) {
                $latest = self::withTrashed()->orderBy('id', 'desc')->first();
                $seq = $latest ? intval(substr($latest->consumption_no, -5)) + 1 : 1;
                $model->consumption_no = 'CON-' . date('Y') . '-' . str_pad($seq, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * Relationship: Consumption belongs to a Job Card.
     */
    public function jobCard(): BelongsTo
    {
        return $this->belongsTo(JobCard::class, 'job_card_id');
    }

    /**
     * Relationship: Consumption belongs to creator User.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relationship: Consumption has many Details.
     */
    public function details(): HasMany
    {
        return $this->hasMany(ConsumptionDetail::class, 'consumption_id');
    }
}

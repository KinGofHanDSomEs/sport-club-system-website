<?php

namespace App\Models;

use Database\Factories\UserPlanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @mixin Builder
 */
#[Fillable(['user_id', 'plan_id', 'expires_at', 'visits_left', 'is_suspended'])]
class UserPlan extends Model
{
    /** @use HasFactory<UserPlanFactory> */
    use HasFactory, SoftDeletes;

    public $timestamps = false;


    protected function casts(): array
    {
        return [
            'expires_at' => 'date',
            'visits_left' => 'integer',
            'is_suspended' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class)->withTrashed();
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}

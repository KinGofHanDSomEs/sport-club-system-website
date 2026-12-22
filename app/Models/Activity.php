<?php

namespace App\Models;

use Database\Factories\ActivityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @mixin Builder
 */
#[Fillable(['name'])]
class Activity extends Model
{
    /** @use HasFactory<ActivityFactory> */
    use HasFactory, SoftDeletes;

    public $timestamps = false;

    public function plans(): BelongsToMany
    {
        return $this->belongsToMany(Plan::class, 'plan_activities')->using(PlanActivity::class)
            ->wherePivotNull('deleted_at');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
}

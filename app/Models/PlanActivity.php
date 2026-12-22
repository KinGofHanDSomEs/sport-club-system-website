<?php

namespace App\Models;

use Database\Factories\PlanActivityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @mixin Builder
 */
#[Fillable(['plan_id', 'activity_id'])]
class PlanActivity extends Pivot
{
    /** @use HasFactory<PlanActivityFactory> */
    use HasFactory, SoftDeletes;

    public $timestamps = false;

    protected $table = 'plan_activities';

    protected $foreignKey = 'plan_id';

    protected $relatedKey = 'activity_id';

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }
}

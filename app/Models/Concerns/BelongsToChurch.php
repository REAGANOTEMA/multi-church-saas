<?php

namespace App\Models\Concerns;

use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait BelongsToChurch
{
    protected static function bootBelongsToChurch(): void
    {
        static::addGlobalScope('church', function (Builder $builder): void {
            $context = app(TenantContext::class);
            if ($context->bypassing()) {
                return;
            }

            $church = $context->current();
            if ($church) {
                $builder->where($builder->getModel()->qualifyColumn('church_id'), $church->id);
                return;
            }

            $user = Auth::user();
            if ($user) {
                if ($user->isSuperAdmin()) {
                    return;
                }
                if ($user->church_id) {
                    $builder->where($builder->getModel()->qualifyColumn('church_id'), $user->church_id);
                }
            }
        });

        static::creating(function ($model): void {
            $context = app(TenantContext::class);
            if (! $model->church_id && $context->id()) {
                $model->church_id = $context->id();
            }
        });
    }

    public function scopeForChurch(Builder $query, int $churchId): Builder
    {
        return $query->withoutGlobalScope('church')->where('church_id', $churchId);
    }

    public function scopeAllChurches(Builder $query): Builder
    {
        return $query->withoutGlobalScope('church');
    }
}

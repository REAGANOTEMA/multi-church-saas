<?php

namespace App\Models\Concerns;

use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

trait BelongsToChurch
{
    protected static function bootBelongsToChurch(): void
    {
        static::addGlobalScope('church', function (Builder $builder): void {
            $context = app(TenantContext::class);
            if ($context->bypassing()) {
                return;
            }

            $churchId = $context->trustedId();
            if (! $churchId) {
                $builder->whereRaw('1=0');

                return;
            }

            $builder->where($builder->getModel()->qualifyColumn('church_id'), $churchId);
        });

        static::creating(function ($model): void {
            $context = app(TenantContext::class);
            if ($context->bypassing()) {
                return;
            }

            $churchId = $context->trustedId();
            $modelChurchId = $model->church_id;

            if ($modelChurchId && ! $churchId) {
                throw ValidationException::withMessages([
                    'church_id' => 'A trusted church context is required.',
                ]);
            }

            if ($modelChurchId && (int) $modelChurchId !== $churchId) {
                throw ValidationException::withMessages([
                    'church_id' => 'The church does not match the active church context.',
                ]);
            }

            if (! $modelChurchId && ! $churchId) {
                throw ValidationException::withMessages([
                    'church_id' => 'A trusted church context is required.',
                ]);
            }

            if (! $modelChurchId) {
                $model->church_id = $churchId;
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

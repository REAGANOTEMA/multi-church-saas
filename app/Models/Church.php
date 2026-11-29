<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Church extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'legal_name', 'email', 'phone', 'website', 'address', 'city', 'region', 'country',
        'timezone', 'currency', 'locale', 'logo_path', 'primary_color', 'secondary_color', 'banner_path',
        'tagline', 'description', 'history', 'vision', 'mission', 'service_times', 'social_links',
        'custom_domain', 'status', 'verified_at', 'approved_by', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
            'social_links' => 'array',
            'deleted_at' => 'datetime',
        ];
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscription(): ?Subscription
    {
        return $this->subscriptions()
            ->whereIn('status', ['trial', 'active', 'grace'])
            ->latest('id')
            ->get()
            ->first(fn (Subscription $subscription): bool => $subscription->isUsable());
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function members()
    {
        return $this->hasMany(Member::class);
    }

    public function branches()
    {
        return $this->hasMany(Branch::class);
    }

    public function themeVariables(): array
    {
        return [
            '--church-primary' => $this->primary_color ?: '#0B1F3A',
            '--church-secondary' => $this->secondary_color ?: '#C9A227',
        ];
    }

    public function logoUrl(): ?string
    {
        return $this->safeAssetUrl($this->logo_path);
    }

    public function bannerUrl(): ?string
    {
        return $this->safeAssetUrl($this->banner_path);
    }

    protected function safeAssetUrl(mixed $path): ?string
    {
        if (! is_string($path) || $path === '') {
            return null;
        }

        $normalised = ltrim(str_replace('\\', '/', $path), '/');

        if (str_contains($normalised, '..') || ! preg_match('/^church-assets\/[A-Za-z0-9\/._-]+$/', $normalised)) {
            return null;
        }

        return asset($normalised);
    }
}

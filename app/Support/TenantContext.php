<?php

namespace App\Support;

use App\Models\Church;
use Illuminate\Support\Facades\Auth;

class TenantContext
{
    protected ?Church $church = null;

    protected bool $bypass = false;

    public function set(?Church $church): void
    {
        $this->church = $church;
    }

    public function current(): ?Church
    {
        return $this->church;
    }

    public function id(): ?int
    {
        return $this->church?->id;
    }

    public function bypass(bool $value = true): void
    {
        $this->bypass = $value;
    }

    public function bypassing(): bool
    {
        return $this->bypass;
    }

    public function clear(): void
    {
        $this->church = null;
        $this->bypass = false;
    }

    public function isPlatformAdmin(): bool
    {
        return Auth::user()?->isSuperAdmin() === true;
    }

    public function resolveFromRequest(): ?Church
    {
        $request = request();
        $user = Auth::user();

        $routeChurch = $request->route('church');
        if ($routeChurch instanceof Church) {
            return $routeChurch;
        }

        if (is_string($routeChurch) && $routeChurch !== '') {
            return Church::where('slug', $routeChurch)
                ->orWhere('custom_domain', $routeChurch)
                ->first();
        }

        $host = strtolower((string) $request->getHost());
        if ($host && $host !== config('app.central_host')) {
            $domainChurch = Church::where('custom_domain', $host)->first();
            if ($domainChurch) {
                return $domainChurch;
            }

            $parts = explode('.', $host);
            $centralHost = config('app.central_host');
            if ($centralHost && str_ends_with($host, '.'.$centralHost) && count($parts) > 2) {
                $subdomainChurch = Church::where('slug', $parts[0])->first();
                if ($subdomainChurch) {
                    return $subdomainChurch;
                }
            }
        }

        if ($user) {
            if ($user->isSuperAdmin()) {
                $headerSlug = $request->header('X-Church-Slug') ?: $request->query('church');
                if (is_string($headerSlug) && $headerSlug !== '') {
                    $church = Church::where('slug', $headerSlug)->first();
                    if ($church) {
                        return $church;
                    }
                }

                return null;
            }

            return $user->church_id ? Church::find($user->church_id) : null;
        }

        return null;
    }
}

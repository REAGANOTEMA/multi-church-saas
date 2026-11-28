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

    public function resolveFromRequest(): ?Church
    {
        $request = request();
        $slug = $request->route('church');
        if (is_string($slug)) {
            return Church::where('slug', $slug)->orWhere('custom_domain', $slug)->first();
        }

        $host = strtolower((string) $request->getHost());
        $parts = explode('.', $host);
        $reserved = ['www', 'app', 'admin', 'api', 'localhost', '127', 'test', 'multi-church-saas'];
        if (count($parts) > 2 && ! in_array($parts[0], $reserved, true)) {
            return Church::where('slug', $parts[0])->orWhere('custom_domain', $host)->first();
        }

        if ($request->hasHeader('X-Church-Slug')) {
            return Church::where('slug', $request->header('X-Church-Slug'))->first();
        }

        $querySlug = $request->query('church');
        if (is_string($querySlug) && $querySlug !== '') {
            return Church::where('slug', $querySlug)->first();
        }

        $sessionChurch = $request->session()->get('church_id');
        if ($sessionChurch) {
            return Church::find($sessionChurch);
        }

        $user = Auth::user();
        if ($user && $user->church_id) {
            return Church::find($user->church_id);
        }

        return null;
    }
}

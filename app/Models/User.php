<?php

namespace App\Models;

use App\Notifications\ResetPasswordNotification;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'church_id', 'name', 'email', 'phone', 'avatar_path', 'password', 'status', 'locale', 'timezone',
        'email_verified_at', 'two_factor_secret', 'two_factor_recovery_codes', 'two_factor_confirmed_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'two_factor_confirmed_at' => 'datetime',
            'last_login_at' => 'datetime',
            'deleted_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function member(): HasOne
    {
        return $this->hasOne(Member::class);
    }

    public function pastor(): HasOne
    {
        return $this->hasOne(Pastor::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles')->withPivot('church_id');
    }

    public function hasRole(string $role): bool
    {
        return DB::table('user_roles')
            ->join('roles', 'roles.id', '=', 'user_roles.role_id')
            ->where('user_roles.user_id', $this->id)
            ->where(function ($query): void {
                if ($this->church_id) {
                    $query->where('user_roles.church_id', $this->church_id)
                        ->where('roles.church_id', $this->church_id);
                } else {
                    $query->whereNull('user_roles.church_id')
                        ->whereNull('roles.church_id');
                }
            })
            ->where('roles.slug', $role)
            ->exists();
    }

    public function hasAnyRole(array $roles): bool
    {
        foreach ($roles as $role) {
            if ($this->hasRole($role)) {
                return true;
            }
        }

        return false;
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return DB::table('user_roles')
            ->join('roles', 'roles.id', '=', 'user_roles.role_id')
            ->join('role_permissions', 'role_permissions.role_id', '=', 'user_roles.role_id')
            ->join('permissions', 'permissions.id', '=', 'role_permissions.permission_id')
            ->where('user_roles.user_id', $this->id)
            ->whereColumn('user_roles.church_id', 'roles.church_id')
            ->where('user_roles.church_id', $this->church_id)
            ->where('permissions.slug', $permission)
            ->exists();
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super_admin');
    }

    public function assignRole(string $slug): void
    {
        $role = Role::where('slug', $slug)
            ->where(function ($query): void {
                $query->where('church_id', $this->church_id);
                if (! $this->church_id) {
                    $query->orWhereNull('church_id');
                }
            })
            ->first();

        if ($role && ! $this->hasRole($slug)) {
            DB::table('user_roles')->insert([
                'user_id' => $this->id,
                'role_id' => $role->id,
                'church_id' => $role->church_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function roleSlugs(): array
    {
        return DB::table('user_roles')
            ->join('roles', 'roles.id', '=', 'user_roles.role_id')
            ->where('user_roles.user_id', $this->id)
            ->where(function ($query): void {
                if ($this->church_id) {
                    $query->where('user_roles.church_id', $this->church_id);
                } else {
                    $query->whereNull('user_roles.church_id');
                }
            })
            ->pluck('roles.slug')
            ->all();
    }

    public function primaryRole(): string
    {
        $order = [
            'super_admin', 'senior_pastor', 'pastor', 'associate_pastor', 'church_admin', 'finance_director',
            'treasurer', 'accountant', 'auditor', 'ministry_leader', 'media_team', 'membership_officer',
            'volunteer', 'member', 'visitor', 'donor',
        ];

        foreach ($order as $role) {
            if ($this->hasRole($role)) {
                return $role;
            }
        }

        return 'member';
    }

    public function displayName(): string
    {
        return $this->member ? trim($this->member->first_name.' '.$this->member->last_name) : $this->name;
    }

    public function sendPasswordResetNotification($token): void
    {
        $url = url(route('password.reset', [
            'token' => $token,
            'email' => $this->email,
        ], false));

        $this->notify(new ResetPasswordNotification($url));
    }
}

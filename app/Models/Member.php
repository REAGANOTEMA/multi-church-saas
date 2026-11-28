<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'church_id', 'user_id', 'member_no', 'first_name', 'last_name', 'gender', 'date_of_birth', 'phone', 'email',
        'address', 'city', 'occupation', 'employer', 'emergency_contact_name', 'emergency_contact_phone',
        'marital_status', 'baptism_date', 'joined_at', 'membership_status', 'preferred_ministry', 'photo_path',
        'notes', 'directory_visible', 'is_minor', 'consent_profile',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'baptism_date' => 'date',
            'joined_at' => 'date',
            'directory_visible' => 'bool',
            'is_minor' => 'bool',
            'consent_profile' => 'bool',
            'deleted_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function incomeProfile()
    {
        return $this->hasOne(IncomeProfile::class);
    }

    public function givingRecords()
    {
        return $this->hasMany(GivingRecord::class);
    }

    public function ministries()
    {
        return $this->belongsToMany(Ministry::class, 'ministry_members');
    }

    public function fullName(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }
}

<?php

namespace App\Models;

class SpiritualProfile extends TenantModel
{
    protected $table = 'spiritual_profiles';

    protected $fillable = [
        'church_id', 'member_id', 'salvation_date', 'baptism_status', 'discipleship_stage',
        'spiritual_gifts', 'ministry_interests', 'care_notes', 'last_reviewed_at', 'reviewed_by',
    ];

    protected function casts(): array
    {
        return [
            'salvation_date' => 'date',
            'last_reviewed_at' => 'datetime',
            'spiritual_gifts' => 'array',
            'ministry_interests' => 'array',
        ];
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}

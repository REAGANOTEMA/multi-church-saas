<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class PrayerParticipation extends TenantModel
{
    use HasFactory;

    protected $fillable = ['church_id', 'prayer_request_id', 'user_id'];

    public function prayerRequest()
    {
        return $this->belongsTo(PrayerRequest::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

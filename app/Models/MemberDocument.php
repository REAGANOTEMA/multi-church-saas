<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class MemberDocument extends TenantModel
{
    use HasFactory;

    protected $fillable = ['church_id', 'member_id', 'title', 'path', 'uploaded_by'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}

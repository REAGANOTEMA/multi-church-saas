<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class PostReport extends TenantModel
{
    use HasFactory;

    protected $fillable = [
        'church_id', 'post_id', 'comment_id', 'reporter_id', 'reason', 'details', 'status', 'reviewed_by',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function comment()
    {
        return $this->belongsTo(PostComment::class, 'comment_id');
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}

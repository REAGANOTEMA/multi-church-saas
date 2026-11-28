<?php

namespace App\Models;

use App\Models\Concerns\BelongsToChurch;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use BelongsToChurch;

    protected $fillable = ['church_id', 'name', 'address', 'phone', 'is_main'];

    protected function casts(): array
    {
        return ['is_main' => 'bool'];
    }
}

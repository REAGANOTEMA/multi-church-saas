<?php

namespace App\Models;

use App\Models\Concerns\BelongsToChurch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

abstract class TenantModel extends Model
{
    use BelongsToChurch;

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }
}

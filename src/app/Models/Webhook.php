<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Webhook extends Model
{
    protected $fillable = ["url", "user_id"];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
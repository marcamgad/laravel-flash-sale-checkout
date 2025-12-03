<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Hold extends Model {
    protected $fillable = ['product_id', 'qty', 'expires_at', 'used'];

    protected $casts = [
        'expires_at' => 'datetime'
    ];

    public function isExpired(): bool {
        return $this->expires_at->isPast();
    }
}

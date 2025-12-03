<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentLog extends Model {
    protected $fillable = ['idempotency_key', 'order_id', 'payload'];
}

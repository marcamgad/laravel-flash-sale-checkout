<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('payment_logs', function (Blueprint $table) {
            $table->id();
            $table->string('idempotency_key')->unique();
            $table->unsignedBigInteger('order_id')->index();
            $table->json('payload');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('payment_logs');
    }
};
  
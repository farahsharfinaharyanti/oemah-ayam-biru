<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->string('order_code')->unique();
            $table->decimal('total_amount', 10, 2);
            $table->text('shipping_address');
            $table->string('shipping_method');
            $table->string('payment_method');
            $table->text('notes')->nullable();
            $table->string('status')->default('pending');
            $table->string('tracking_number')->nullable();

            $table->timestamps();
        });
    }

public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

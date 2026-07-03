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
            $table->string('order_number', 20)->unique();
            $table->date('order_date');
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('quantity');
            $table->decimal('unit_price', 10, 2);
            $table->decimal('total_amount', 12, 2);
            $table->date('delivery_date')->nullable();
            $table->text('notes')->nullable();
            // Custom order fields
            $table->foreignId('label_type_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('label_design_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('status', ['pending', 'in_production', 'ready', 'delivered', 'closed'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

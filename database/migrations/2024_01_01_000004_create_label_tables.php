<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('label_types', function (Blueprint $table) {
            $table->id();
            $table->string('label_name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('label_designs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->string('design_name');
            $table->string('design_version', 20);
            $table->string('file_path');
            $table->string('file_type', 10);
            $table->text('remarks')->nullable();
            $table->boolean('is_current')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('label_designs');
        Schema::dropIfExists('label_types');
    }
};

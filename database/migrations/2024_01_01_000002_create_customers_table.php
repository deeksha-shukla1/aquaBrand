<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_code', 20)->unique();
            $table->string('company_name');
            $table->string('contact_person');
            $table->string('mobile', 15);
            $table->string('email')->nullable();
            $table->string('gst_number', 20)->nullable();
            $table->text('address');
            $table->enum('customer_type', [
                'hotel', 'restaurant', 'hospital', 'school',
                'corporate_office', 'event_organizer', 'distributor', 'other'
            ])->default('other');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};

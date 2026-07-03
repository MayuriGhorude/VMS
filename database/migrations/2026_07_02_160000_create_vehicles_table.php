<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('car_company_id')->constrained('car_companies')->onDelete('cascade');
            $table->foreignId('car_model_id')->constrained('car_models')->onDelete('cascade');
            $table->foreignId('car_sub_model_id')->constrained('car_sub_models')->onDelete('cascade');
            $table->string('registration_no')->unique();
            $table->string('engine_no');
            $table->string('chassis_no');
            $table->string('vehicle_color');
            $table->integer('manufacturing_year');
            $table->string('fuel_type');
            $table->string('transmission');
            $table->string('insurance_company')->nullable();
            $table->string('insurance_policy_no')->nullable();
            $table->date('insurance_expiry_date')->nullable();
            $table->string('rc_number');
            $table->date('registration_date');
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};

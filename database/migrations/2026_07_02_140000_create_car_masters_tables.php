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
        // 1. Car Companies Table
        Schema::create('car_companies', function (Blueprint $table) {
            $table->id();
            $table->string('company_name')->unique();
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Car Models Table
        Schema::create('car_models', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_company_id')->constrained('car_companies')->onDelete('cascade');
            $table->string('model_name');
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });

        // 3. Car Sub Models Table
        Schema::create('car_sub_models', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_model_id')->constrained('car_models')->onDelete('cascade');
            $table->string('sub_model_name');
            $table->string('fuel_type'); // e.g. Petrol, Diesel, EV, CNG, Hybrid
            $table->string('transmission'); // e.g. Manual, Automatic
            $table->string('variant')->nullable();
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
        Schema::dropIfExists('car_sub_models');
        Schema::dropIfExists('car_models');
        Schema::dropIfExists('car_companies');
    }
};

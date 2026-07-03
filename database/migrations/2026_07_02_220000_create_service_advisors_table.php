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
        Schema::create('service_advisors', function (Blueprint $table) {
            $table->id();
            $table->string('employee_code')->unique();
            $table->string('advisor_name');
            $table->string('mobile_no');
            $table->string('alternate_mobile_no')->nullable();
            $table->string('email')->nullable();
            $table->string('address');
            $table->string('city');
            $table->date('joining_date');
            $table->decimal('experience_years', 4, 1)->default(0.0);
            $table->string('designation'); // Service Advisor, Senior Service Advisor, etc.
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
        Schema::dropIfExists('service_advisors');
    }
};

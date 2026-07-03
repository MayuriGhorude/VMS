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
        // 1. Job Cards Header Table
        Schema::create('job_cards', function (Blueprint $table) {
            $table->id();
            $table->string('job_card_no')->unique();
            $table->date('job_card_date');
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade');
            $table->foreignId('service_advisor_id')->constrained('service_advisors')->onDelete('cascade');
            $table->foreignId('technician_id')->constrained('technicians')->onDelete('cascade');
            $table->integer('odometer_reading');
            $table->string('fuel_level'); // e.g., Empty, 1/4, 1/2, 3/4, Full
            $table->dateTime('expected_delivery_date');
            $table->text('complaints');
            $table->text('customer_instructions')->nullable();
            $table->enum('priority', ['Low', 'Medium', 'High', 'Urgent'])->default('Medium');
            $table->enum('status', [
                'Open', 
                'Assigned', 
                'Waiting For Approval', 
                'Waiting For Parts', 
                'Work In Progress', 
                'Quality Check', 
                'Completed', 
                'Delivered', 
                'Cancelled'
            ])->default('Open');
            $table->decimal('labour_total', 12, 2)->default(0.00);
            $table->decimal('parts_total', 12, 2)->default(0.00);
            $table->decimal('discount', 12, 2)->default(0.00);
            $table->decimal('gst', 12, 2)->default(0.00);
            $table->decimal('grand_total', 12, 2)->default(0.00);
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Job Card Labours Table
        Schema::create('job_card_labours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_card_id')->constrained('job_cards')->onDelete('cascade');
            $table->foreignId('work_master_id')->constrained('work_masters')->onDelete('cascade');
            $table->decimal('labour_hours', 8, 2);
            $table->decimal('labour_rate', 12, 2);
            $table->decimal('discount', 12, 2)->default(0.00);
            $table->decimal('gst_percentage', 5, 2)->default(18.00);
            $table->decimal('gst_amount', 12, 2)->default(0.00);
            $table->decimal('amount', 12, 2)->default(0.00);
            $table->timestamps();
        });

        // 3. Job Card Items (Material Reservations) Table
        Schema::create('job_card_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_card_id')->constrained('job_cards')->onDelete('cascade');
            $table->foreignId('item_id')->constrained('items')->onDelete('cascade');
            $table->decimal('quantity', 10, 2);
            $table->decimal('rate', 12, 2);
            $table->decimal('amount', 12, 2)->default(0.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_card_items');
        Schema::dropIfExists('job_card_labours');
        Schema::dropIfExists('job_cards');
    }
};

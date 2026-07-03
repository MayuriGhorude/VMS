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
        // 1. Update job_cards table status to string to support all workflow options
        Schema::table('job_cards', function (Blueprint $table) {
            $table->string('status')->default('Draft')->change();
        });

        // 2. Update quotations table status to string
        Schema::table('quotations', function (Blueprint $table) {
            $table->string('status')->default('Draft')->change();
        });

        // 3. Add status column to consumptions table
        Schema::table('consumptions', function (Blueprint $table) {
            $table->string('status')->default('Draft')->after('consumption_date');
        });

        // 4. Add status column to invoices table
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('status')->default('Draft')->after('invoice_date');
        });

        // 5. Enhance job_card_labours (work details) table
        Schema::table('job_card_labours', function (Blueprint $table) {
            $table->string('status')->default('Pending')->after('work_master_id');
            $table->foreignId('technician_id')->nullable()->after('status')->constrained('technicians')->onDelete('set null');
            $table->dateTime('start_time')->nullable()->after('technician_id');
            $table->dateTime('end_time')->nullable()->after('start_time');
            $table->dateTime('completed_at')->nullable()->after('end_time');
            $table->text('remarks')->nullable()->after('completed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_card_labours', function (Blueprint $table) {
            $table->dropForeign(['technician_id']);
            $table->dropColumn(['status', 'technician_id', 'start_time', 'end_time', 'completed_at', 'remarks']);
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('consumptions', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};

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
        // 1. consumptions Header Table
        Schema::create('consumptions', function (Blueprint $table) {
            $table->id();
            $table->string('consumption_no')->unique();
            $table->date('consumption_date');
            $table->foreignId('job_card_id')->constrained('job_cards')->onDelete('cascade');
            $table->text('remarks')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. consumption_details Child Table
        Schema::create('consumption_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consumption_id')->constrained('consumptions')->onDelete('cascade');
            $table->foreignId('item_id')->constrained('items')->onDelete('cascade');
            $table->decimal('quantity', 10, 2);
            $table->timestamps();
        });

        // 3. consumption_batch_logs (FIFO Trace Logs) Table
        Schema::create('consumption_batch_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consumption_detail_id')->constrained('consumption_details')->onDelete('cascade');
            $table->foreignId('inward_item_id')->constrained('inward_items')->onDelete('cascade');
            $table->decimal('quantity', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consumption_batch_logs');
        Schema::dropIfExists('consumption_details');
        Schema::dropIfExists('consumptions');
    }
};

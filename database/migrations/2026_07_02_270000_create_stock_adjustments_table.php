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
        // 1. Stock Adjustments Table
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->string('adjustment_no')->unique();
            $table->date('adjustment_date');
            $table->foreignId('item_id')->constrained('items')->onDelete('cascade');
            $table->enum('adjustment_type', ['Addition', 'Deduction']);
            $table->decimal('quantity', 10, 2);
            $table->decimal('rate', 12, 2)->default(0.00);
            $table->string('reason');
            $table->foreignId('virtual_inward_id')->nullable()->constrained('inwards')->onDelete('set null');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Stock Adjustment Batch Logs (FIFO Trace Logs) Table
        Schema::create('stock_adjustment_batch_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_adjustment_id')->constrained('stock_adjustments')->onDelete('cascade');
            $table->foreignId('inward_item_id')->constrained('inward_items')->onDelete('cascade');
            $table->decimal('quantity', 10, 2);
            $table->timestamps();
        });

        // 3. Link stock_ledgers with stock_adjustments
        Schema::table('stock_ledgers', function (Blueprint $table) {
            $table->foreignId('stock_adjustment_id')->nullable()->after('consumption_id')->constrained('stock_adjustments')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_ledgers', function (Blueprint $table) {
            $table->dropForeign(['stock_adjustment_id']);
            $table->dropColumn('stock_adjustment_id');
        });
        Schema::dropIfExists('stock_adjustment_batch_logs');
        Schema::dropIfExists('stock_adjustments');
    }
};

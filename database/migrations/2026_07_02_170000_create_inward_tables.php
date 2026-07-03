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
        // 1. inwards table
        Schema::create('inwards', function (Blueprint $table) {
            $table->id();
            $table->string('inward_no')->unique();
            $table->foreignId('vendor_id')->constrained('vendors')->onDelete('cascade');
            $table->foreignId('vehicle_id')->nullable()->constrained('vehicles')->onDelete('cascade');
            $table->enum('inward_purpose', ['Stock', 'Specific']);
            $table->string('bill_no');
            $table->date('bill_date');
            $table->date('inward_date');
            $table->text('remarks')->nullable();
            $table->decimal('total_amount', 12, 2)->default(0.00);
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. inward_items table
        Schema::create('inward_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inward_id')->constrained('inwards')->onDelete('cascade');
            $table->foreignId('item_id')->constrained('items')->onDelete('cascade');
            $table->integer('quantity');
            $table->decimal('mrp', 10, 2);
            $table->decimal('purchase_rate', 10, 2);
            $table->decimal('purchase_value', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inward_items');
        Schema::dropIfExists('inwards');
    }
};

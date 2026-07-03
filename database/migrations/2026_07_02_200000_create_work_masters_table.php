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
        Schema::create('work_masters', function (Blueprint $table) {
            $table->id();
            $table->string('work_code')->unique();
            $table->string('work_name');
            $table->string('work_category'); // General Service, Denting, Painting, etc.
            $table->decimal('labour_hours', 6, 2);
            $table->decimal('labour_rate', 10, 2);
            $table->decimal('gst_percentage', 5, 2)->default(18.00);
            $table->text('description')->nullable();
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
        Schema::dropIfExists('work_masters');
    }
};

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
        Schema::table('stock_adjustments', function (Blueprint $table) {
            // Change adjustment_type to support 'Increase' and 'Decrease'
            // We use string to avoid issues with modifying enum types in some databases
            $table->string('adjustment_type')->change();
            
            // Rename reason column to reason, and add remarks
            $table->string('reason')->comment('Damage, Lost, Physical Count, Expired, Other')->change();
            $table->text('remarks')->nullable()->after('reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_adjustments', function (Blueprint $table) {
            $table->dropColumn('remarks');
        });
    }
};

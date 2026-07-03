<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('inward_items', function (Blueprint $table) {
            $table->decimal('remaining_qty', 10, 2)->default(0.00)->after('quantity');
        });

        // Set remaining_qty equal to quantity for all existing rows
        DB::table('inward_items')->update([
            'remaining_qty' => DB::raw('quantity')
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inward_items', function (Blueprint $table) {
            $table->dropColumn('remaining_qty');
        });
    }
};

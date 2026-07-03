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
        // 1. Update work_masters table
        Schema::table('work_masters', function (Blueprint $table) {
            $table->decimal('labour_charge', 12, 2)->default(0.00)->after('work_name');
            $table->decimal('labour_hours', 6, 2)->nullable()->change();
            $table->decimal('labour_rate', 10, 2)->nullable()->change();
        });

        // 2. Update job_card_labours table
        Schema::table('job_card_labours', function (Blueprint $table) {
            $table->decimal('labour_charge', 12, 2)->default(0.00)->after('work_master_id');
            $table->decimal('labour_hours', 8, 2)->nullable()->change();
            $table->decimal('labour_rate', 12, 2)->nullable()->change();
        });

        // 3. Update quotation_labours table
        Schema::table('quotation_labours', function (Blueprint $table) {
            $table->decimal('labour_charge', 12, 2)->default(0.00)->after('work_master_id');
            $table->decimal('labour_hours', 8, 2)->nullable()->change();
            $table->decimal('labour_rate', 12, 2)->nullable()->change();
        });
        $isSqlite = Schema::getConnection()->getDriverName() === 'sqlite';

        // 4. Update job_card_items table: Make item_id nullable & add external part fields
        Schema::table('job_card_items', function (Blueprint $table) use ($isSqlite) {
            if (!$isSqlite) {
                $table->dropForeign('job_card_items_item_id_foreign');
            }
            $table->foreignId('item_id')->nullable()->change();
            if (!$isSqlite) {
                $table->foreign('item_id')->references('id')->on('items')->onDelete('cascade');
            }
            
            $table->boolean('is_external')->default(false)->after('item_id');
            $table->string('part_name')->nullable()->after('is_external');
            $table->string('brand')->nullable()->after('part_name');
            $table->string('hsn_code')->nullable()->after('brand');
            $table->decimal('purchase_rate', 12, 2)->default(0.00)->after('quantity');
            $table->decimal('gst_percentage', 5, 2)->default(18.00)->after('rate');
            $table->string('vendor_name')->nullable()->after('amount');
            $table->string('remarks', 500)->nullable()->after('vendor_name');
        });

        // 5. Update quotation_items table: Make item_id nullable & add external part fields
        Schema::table('quotation_items', function (Blueprint $table) use ($isSqlite) {
            if (!$isSqlite) {
                $table->dropForeign('quotation_items_item_id_foreign');
            }
            $table->foreignId('item_id')->nullable()->change();
            if (!$isSqlite) {
                $table->foreign('item_id')->references('id')->on('items')->onDelete('cascade');
            }

            $table->boolean('is_external')->default(false)->after('item_id');
            $table->string('part_name')->nullable()->after('is_external');
            $table->string('brand')->nullable()->after('part_name');
            $table->string('hsn_code')->nullable()->after('brand');
            $table->decimal('purchase_rate', 12, 2)->default(0.00)->after('quantity');
            $table->decimal('gst_percentage', 5, 2)->default(18.00)->after('rate');
            $table->string('vendor_name')->nullable()->after('amount');
            $table->string('remarks', 500)->nullable()->after('vendor_name');
        });

        // 6. Update consumption_details table: Make item_id nullable & add external part fields
        Schema::table('consumption_details', function (Blueprint $table) use ($isSqlite) {
            if (!$isSqlite) {
                $table->dropForeign('consumption_details_item_id_foreign');
            }
            $table->foreignId('item_id')->nullable()->change();
            if (!$isSqlite) {
                $table->foreign('item_id')->references('id')->on('items')->onDelete('cascade');
            }

            $table->boolean('is_external')->default(false)->after('item_id');
            $table->string('part_name')->nullable()->after('is_external');
            $table->string('brand')->nullable()->after('part_name');
            $table->string('hsn_code')->nullable()->after('brand');
            $table->decimal('purchase_rate', 12, 2)->default(0.00)->after('quantity');
            $table->decimal('rate', 12, 2)->default(0.00)->after('purchase_rate');
            $table->decimal('gst_percentage', 5, 2)->default(18.00)->after('rate');
            $table->string('vendor_name')->nullable()->after('gst_percentage');
            $table->string('remarks', 500)->nullable()->after('vendor_name');
        });
        // 7. Update invoice_items table: Make reference_id nullable, add is_external
        Schema::table('invoice_items', function (Blueprint $table) {
            $table->unsignedBigInteger('reference_id')->nullable()->change();
            $table->boolean('is_external')->default(false)->after('reference_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // We do not need a strict down migration for this specific deployment scenario
    }
};

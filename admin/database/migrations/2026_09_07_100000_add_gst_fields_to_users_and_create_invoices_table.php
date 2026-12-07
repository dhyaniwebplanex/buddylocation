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
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'gstin')) {
                $table->string('gstin', 15)->nullable()->after('desk_count');
            }
            if (! Schema::hasColumn('users', 'billing_address')) {
                $table->text('billing_address')->nullable()->after('gstin');
            }
        });

        Schema::table('transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('transactions', 'gst_enabled')) {
                $table->boolean('gst_enabled')->default(false)->after('type');
            }
        });

        if (! Schema::hasTable('invoices')) {
            Schema::create('invoices', function (Blueprint $table) {
                $table->id();
                $table->foreignId('transaction_id')->unique()->constrained('transactions')->cascadeOnDelete();
                $table->string('invoice_number')->unique();
                $table->date('invoice_date');
                $table->string('supplier_name');
                $table->string('supplier_gstin', 15);
                $table->text('supplier_address');
                $table->string('supplier_email')->nullable();
                $table->string('buyer_name');
                $table->string('buyer_gstin', 15)->nullable();
                $table->text('buyer_address')->nullable();
                $table->string('buyer_email')->nullable();
                $table->string('place_of_supply_state');
                $table->string('place_of_supply_code', 2);
                $table->string('sac', 10);
                $table->decimal('taxable_amount', 12, 2);
                $table->decimal('cgst_rate', 5, 2);
                $table->decimal('sgst_rate', 5, 2);
                $table->decimal('cgst_amount', 12, 2);
                $table->decimal('sgst_amount', 12, 2);
                $table->decimal('igst_amount', 12, 2)->default(0);
                $table->decimal('total_amount', 12, 2);
                $table->string('pdf_path')->nullable();
                $table->timestamp('generated_at')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');

        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'gst_enabled')) {
                $table->dropColumn('gst_enabled');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'billing_address')) {
                $table->dropColumn('billing_address');
            }
            if (Schema::hasColumn('users', 'gstin')) {
                $table->dropColumn('gstin');
            }
        });
    }
};

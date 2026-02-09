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
        Schema::table('requests', function (Blueprint $table) {
            $table->string('bill_no', 50)->after('billing_no');
            $table->string('service_type', 25)->after('bill_no');
            $table->string('joebpps_trx')->nullable()->unique()->after('paid_at');
            $table->string('bank_trx_id', 50)->nullable()->after('joebpps_trx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->dropColumn(['bill_no', 'service_type', 'joebpps_trx']);
        });
    }
};

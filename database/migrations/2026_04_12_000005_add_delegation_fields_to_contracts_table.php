<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->foreignId('delegation_id')->nullable()->after('id')->constrained('delegations')->nullOnDelete();
            $table->foreignId('created_by_delegate_id')->nullable()->after('delegation_id')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropForeign(['delegation_id']);
            $table->dropForeign(['created_by_delegate_id']);
            $table->dropColumn(['delegation_id', 'created_by_delegate_id']);
        });
    }
};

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
        Schema::table('certificates', function (Blueprint $table) {
            // Drop foreign key constraint and column
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');

            // Add request_id foreign key
            $table->foreignId('request_id')->constrained('requests')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            // Drop request_id foreign key and column
            $table->dropForeign(['request_id']);
            $table->dropColumn('request_id');

            // Add back user_id foreign key
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        });
    }
};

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
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('billing_no', 50)->unique();
            $table->decimal('amount', 12, 3);
            $table->enum('status', ['unpaid', 'paid', 'expired'])->default('unpaid');
            $table->dateTime('issue_date');
            $table->dateTime('due_date');
            $table->dateTime('paid_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'billing_no']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delegation_terminates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('delegation_id')->constrained('delegations')->cascadeOnDelete();
            $table->boolean('owner_terminated')->default(false);
            $table->boolean('delegate_terminated')->default(false);
            $table->text('reason')->nullable();
            $table->timestamp('terminated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delegation_terminates');
    }
};

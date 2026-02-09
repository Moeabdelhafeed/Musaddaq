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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
            $table->string('owner_phone_number');
            $table->string('tenant_phone_number');
            $table->foreignId('tenant_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('governorate_id')->constrained('governorates')->onDelete('cascade');
            $table->foreignId('district_id')->constrained('districts')->onDelete('cascade');
            $table->foreignId('village_id')->constrained('villages')->onDelete('cascade');
            $table->foreignId('plot_id')->constrained('plots')->onDelete('cascade');
            $table->foreignId('neighborhood_id')->constrained('neighborhoods')->onDelete('cascade');
            $table->string('exact_location');
            $table->string('asset_number');
            $table->foreignId('asset_type_id')->constrained('asset_types')->onDelete('cascade');
            $table->date('start_date');
            $table->integer('duration');
            $table->foreignId('payment_term_id')->constrained('payment_terms')->onDelete('cascade');
            $table->float('payment_amount');
            $table->enum('status', ['pending', 'not_started', 'active', 'declined', 'terminated', 'completed'])->default('pending');
            $table->json('terms')->nullable();
            $table->string('owner_signature')->nullable()->default(null);
            $table->string('tenant_signature')->nullable()->default(null);
            $table->timestamps();
        });
    }
};

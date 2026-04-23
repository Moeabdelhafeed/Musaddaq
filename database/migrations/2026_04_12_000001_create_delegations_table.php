<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delegations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('delegate_id')->constrained('users')->cascadeOnDelete();
            $table->enum('delegate_type', ['lawyer', 'individual']);
            $table->string('bar_number')->nullable();
            $table->enum('status', ['pending', 'active', 'suspended', 'terminating', 'terminated', 'declined'])->default('pending');

            // Property (inline, one per delegation)
            $table->foreignId('governorate_id')->constrained('governorates');
            $table->foreignId('district_id')->constrained('districts');
            $table->foreignId('village_id')->constrained('villages');
            $table->foreignId('plot_id')->constrained('plots');
            $table->foreignId('neighborhood_id')->constrained('neighborhoods');
            $table->string('exact_location');
            $table->string('asset_number');
            $table->foreignId('asset_type_id')->constrained('asset_types');

            // Signatures
            $table->string('owner_signature')->nullable();
            $table->string('delegate_signature')->nullable();

            // Termination metadata
            $table->timestamp('terminated_at')->nullable();
            $table->foreignId('terminated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('termination_reason')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delegations');
    }
};

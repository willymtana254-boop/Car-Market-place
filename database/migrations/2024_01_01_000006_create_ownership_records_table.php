<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ownership_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_listing_id')->constrained()->cascadeOnDelete();
            $table->string('owner_name');
            $table->date('owned_from');
            $table->date('owned_to')->nullable();
            $table->enum('event_type', ['registration', 'transfer', 'accident', 'service', 'inspection'])->default('transfer');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['car_listing_id', 'owned_from']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ownership_records');
    }
};

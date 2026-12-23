<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('import_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('make');
            $table->string('model');
            $table->unsignedSmallInteger('year');
            $table->string('origin_country')->nullable();
            $table->decimal('budget', 12, 2)->nullable();
            $table->boolean('needs_financing')->default(false);
            $table->text('notes')->nullable();
            $table->enum('status', ['submitted', 'sourcing', 'in_transit', 'cleared', 'delivered', 'cancelled'])->default('submitted');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_requests');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('car_listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // seller
            $table->foreignId('dealer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('make');
            $table->string('model');
            $table->unsignedSmallInteger('year');
            $table->enum('condition', ['new', 'used'])->default('used');
            $table->decimal('price', 12, 2);
            $table->string('currency', 3)->default('USD');
            $table->string('vin')->nullable()->unique();
            $table->unsignedInteger('mileage')->nullable();
            $table->string('transmission')->nullable();
            $table->string('fuel_type')->nullable();
            $table->string('body_type')->nullable();
            $table->string('color')->nullable();
            $table->string('location')->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['available', 'pending', 'sold'])->default('available');
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->index(['make', 'model', 'year']);
            $table->index(['price']);
            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('car_listings');
    }
};

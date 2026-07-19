<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financing_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // buyer/applicant
            $table->foreignId('car_listing_id')->constrained()->cascadeOnDelete();
            $table->decimal('requested_amount', 12, 2);
            $table->decimal('down_payment', 12, 2)->default(0);
            $table->unsignedSmallInteger('loan_term_months');
            $table->decimal('monthly_income', 12, 2)->nullable();
            $table->string('employment_status')->nullable();
            $table->enum('status', ['pending', 'under_review', 'approved', 'declined'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financing_applications');
    }
};

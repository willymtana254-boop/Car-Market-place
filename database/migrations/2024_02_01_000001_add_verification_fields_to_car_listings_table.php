<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('car_listings', function (Blueprint $table) {
            $table->boolean('is_verified')->default(false)->after('is_featured');
            $table->timestamp('inspected_at')->nullable()->after('is_verified');
            $table->text('inspection_notes')->nullable()->after('inspected_at');
            $table->unsignedTinyInteger('inspection_score')->nullable()->after('inspection_notes'); // 0-100
        });
    }

    public function down(): void
    {
        Schema::table('car_listings', function (Blueprint $table) {
            $table->dropColumn(['is_verified', 'inspected_at', 'inspection_notes', 'inspection_score']);
        });
    }
};

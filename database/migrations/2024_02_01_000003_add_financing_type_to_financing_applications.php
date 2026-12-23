<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('financing_applications', function (Blueprint $table) {
            // logbook = borrow against a car you already own; import = financing to import a car;
            // purchase = standard financing to buy the listed car
            $table->enum('financing_type', ['purchase', 'logbook', 'import'])->default('purchase')->after('car_listing_id');
        });
    }

    public function down(): void
    {
        Schema::table('financing_applications', function (Blueprint $table) {
            $table->dropColumn('financing_type');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'car_plate')) {
                $table->string('car_plate')->nullable()->after('car_model');
            }
            if (!Schema::hasColumn('users', 'car_photo')) {
                $table->string('car_photo')->nullable()->after('car_model');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'car_plate')) {
                $table->dropColumn('car_plate');
            }
            if (Schema::hasColumn('users', 'car_photo')) {
                $table->dropColumn('car_photo');
            }
        });
    }
};
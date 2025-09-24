<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('services_completed')->default(0);
            $table->decimal('average_rating', 2, 1)->default(0);
            $table->text('specialties')->nullable();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['services_completed', 'average_rating', 'specialties']);
        });
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        try {
            Schema::table('ratings', function (Blueprint $table) {
                $table->dropUnique(['client_id', 'mechanic_id']);
            });
        } catch (\Exception $e) {
            // Índice não existe, continua sem erro
        }
    }

    public function down()
    {
        Schema::table('ratings', function (Blueprint $table) {
            $table->unique(['client_id', 'mechanic_id']);
        });
    }
};
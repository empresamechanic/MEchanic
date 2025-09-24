<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::create('default_services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->decimal('default_price', 8, 2);
            $table->string('icon');
            $table->timestamps();
        });

        // Inserir serviços padrão
        DB::table('default_services')->insert([
            [
                'name' => 'Troca de Óleo',
                'description' => 'Troca completa do óleo do motor e filtro',
                'default_price' => 80.00,
                'icon' => 'fas fa-oil-can',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Revisão de Freios',
                'description' => 'Inspeção e manutenção do sistema de freios',
                'default_price' => 120.00,
                'icon' => 'fas fa-brake-warning',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Alinhamento e Balanceamento',
                'description' => 'Alinhamento das rodas e balanceamento dos pneus',
                'default_price' => 60.00,
                'icon' => 'fas fa-tire',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Revisão Elétrica',
                'description' => 'Diagnóstico e reparo do sistema elétrico',
                'default_price' => 100.00,
                'icon' => 'fas fa-bolt',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Troca de Bateria',
                'description' => 'Substituição da bateria do veículo',
                'default_price' => 150.00,
                'icon' => 'fas fa-battery-full',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Revisão do Motor',
                'description' => 'Diagnóstico completo do motor',
                'default_price' => 200.00,
                'icon' => 'fas fa-cog',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('default_services');
    }
};
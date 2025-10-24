<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Adicionar serviços padrão para todos os mecânicos existentes
        $mechanics = DB::table('users')->where('role', 'mechanic')->get();
        
        $defaultServices = [
            // Estrutura e Carroceria
            ['name' => 'Reparo de Chassi', 'category' => 'estrutura', 'price' => 450.00, 'icon' => 'fas fa-car'],
            ['name' => 'Troca de Porta', 'category' => 'estrutura', 'price' => 320.00, 'icon' => 'fas fa-door-open'],
            ['name' => 'Reparo de Capô', 'category' => 'estrutura', 'price' => 280.00, 'icon' => 'fas fa-car'],
            ['name' => 'Instalação de Faróis', 'category' => 'estrutura', 'price' => 150.00, 'icon' => 'fas fa-lightbulb'],
            
            // Sistema de Suspensão
            ['name' => 'Troca de Amortecedores', 'category' => 'suspensao', 'price' => 180.00, 'icon' => 'fas fa-cog'],
            ['name' => 'Substituição de Molas', 'category' => 'suspensao', 'price' => 120.00, 'icon' => 'fas fa-cog'],
            ['name' => 'Reparo de Suspensão', 'category' => 'suspensao', 'price' => 200.00, 'icon' => 'fas fa-wrench'],
            
            // Sistema de Direção
            ['name' => 'Alinhamento e Balanceamento', 'category' => 'direcao', 'price' => 80.00, 'icon' => 'fas fa-steering-wheel'],
            ['name' => 'Reparo da Direção Hidráulica', 'category' => 'direcao', 'price' => 250.00, 'icon' => 'fas fa-steering-wheel'],
            
            // Sistema de Transmissão
            ['name' => 'Revisão do Motor', 'category' => 'transmissao', 'price' => 350.00, 'icon' => 'fas fa-cogs'],
            ['name' => 'Troca de Embreagem', 'category' => 'transmissao', 'price' => 400.00, 'icon' => 'fas fa-cogs'],
            ['name' => 'Reparo de Câmbio', 'category' => 'transmissao', 'price' => 500.00, 'icon' => 'fas fa-cogs'],
            
            // Sistema de Freios
            ['name' => 'Troca de Pastilhas de Freio', 'category' => 'freios', 'price' => 120.00, 'icon' => 'fas fa-circle'],
            ['name' => 'Substituição de Discos', 'category' => 'freios', 'price' => 180.00, 'icon' => 'fas fa-circle'],
            ['name' => 'Sangria do Sistema', 'category' => 'freios', 'price' => 60.00, 'icon' => 'fas fa-tint'],
            
            // Sistema Elétrico
            ['name' => 'Troca de Bateria', 'category' => 'eletrico', 'price' => 80.00, 'icon' => 'fas fa-battery-full'],
            ['name' => 'Reparo do Alternador', 'category' => 'eletrico', 'price' => 200.00, 'icon' => 'fas fa-bolt'],
            ['name' => 'Diagnóstico Eletrônico', 'category' => 'eletrico', 'price' => 100.00, 'icon' => 'fas fa-laptop'],
            
            // Sistema de Arrefecimento
            ['name' => 'Troca de Radiador', 'category' => 'arrefecimento', 'price' => 220.00, 'icon' => 'fas fa-thermometer-half'],
            ['name' => 'Substituição da Bomba d\'Água', 'category' => 'arrefecimento', 'price' => 150.00, 'icon' => 'fas fa-tint'],
            
            // Ar Condicionado
            ['name' => 'Carga de Gás do Ar', 'category' => 'ar_condicionado', 'price' => 120.00, 'icon' => 'fas fa-snowflake'],
            ['name' => 'Reparo do Compressor', 'category' => 'ar_condicionado', 'price' => 300.00, 'icon' => 'fas fa-snowflake'],
            
            // Outras Peças
            ['name' => 'Troca de Óleo e Filtros', 'category' => 'outras', 'price' => 80.00, 'icon' => 'fas fa-oil-can'],
            ['name' => 'Substituição de Velas', 'category' => 'outras', 'price' => 60.00, 'icon' => 'fas fa-bolt'],
            ['name' => 'Troca de Correias', 'category' => 'outras', 'price' => 90.00, 'icon' => 'fas fa-link']
        ];

        foreach ($mechanics as $mechanic) {
            foreach ($defaultServices as $service) {
                DB::table('services')->insert([
                    'mechanic_id' => $mechanic->id,
                    'name' => $service['name'],
                    'description' => 'Serviço profissional de ' . strtolower($service['name']),
                    'price' => $service['price'],
                    'icon' => $service['icon'],
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }
    }

    public function down(): void
    {
        // Remover apenas os serviços padrão
        $defaultServiceNames = [
            'Reparo de Chassi', 'Troca de Porta', 'Reparo de Capô', 'Instalação de Faróis',
            'Troca de Amortecedores', 'Substituição de Molas', 'Reparo de Suspensão',
            'Alinhamento e Balanceamento', 'Reparo da Direção Hidráulica',
            'Revisão do Motor', 'Troca de Embreagem', 'Reparo de Câmbio',
            'Troca de Pastilhas de Freio', 'Substituição de Discos', 'Sangria do Sistema',
            'Troca de Bateria', 'Reparo do Alternador', 'Diagnóstico Eletrônico',
            'Troca de Radiador', 'Substituição da Bomba d\'Água',
            'Carga de Gás do Ar', 'Reparo do Compressor',
            'Troca de Óleo e Filtros', 'Substituição de Velas', 'Troca de Correias'
        ];
        
        DB::table('services')->whereIn('name', $defaultServiceNames)->delete();
    }
};
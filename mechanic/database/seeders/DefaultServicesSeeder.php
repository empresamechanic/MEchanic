<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DefaultService;

class DefaultServicesSeeder extends Seeder
{
    public function run(): void
    {
        if (DefaultService::count() > 0) {
            return;
        }
        
        $services = [
            [
                'name' => 'Troca de Óleo',
                'description' => 'Troca completa do óleo do motor',
                'default_price' => 80.00,
                'icon' => 'fas fa-oil-can'
            ],
            [
                'name' => 'Revisão de Freios',
                'description' => 'Inspeção e manutenção do sistema de freios',
                'default_price' => 120.00,
                'icon' => 'fas fa-car'
            ],
            [
                'name' => 'Alinhamento e Balanceamento',
                'description' => 'Alinhamento das rodas e balanceamento',
                'default_price' => 60.00,
                'icon' => 'fas fa-tire'
            ],
            [
                'name' => 'Revisão Elétrica',
                'description' => 'Diagnóstico e reparo do sistema elétrico',
                'default_price' => 100.00,
                'icon' => 'fas fa-bolt'
            ],
            [
                'name' => 'Troca de Bateria',
                'description' => 'Substituição da bateria do veículo',
                'default_price' => 150.00,
                'icon' => 'fas fa-battery-full'
            ],
            [
                'name' => 'Revisão do Motor',
                'description' => 'Inspeção completa do motor',
                'default_price' => 200.00,
                'icon' => 'fas fa-cog'
            ]
        ];

        foreach ($services as $service) {
            DefaultService::create($service);
        }
    }
}
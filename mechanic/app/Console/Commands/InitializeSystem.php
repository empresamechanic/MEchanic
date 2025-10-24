<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class InitializeSystem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'system:init';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Inicializa o sistema MEchanic com dados padrão';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Inicializando sistema MEchanic...');
        
        // Executar migrações
        $this->info('Executando migrações...');
        Artisan::call('migrate', ['--force' => true]);
        
        // Executar seeders
        $this->info('Criando dados padrão...');
        Artisan::call('db:seed', ['--class' => 'DefaultServicesSeeder']);
        Artisan::call('db:seed', ['--class' => 'AdminSeeder']);
        
        $this->info('Sistema inicializado com sucesso!');
        $this->info('Admin: admin@gmail.com / admin123');
        
        return 0;
    }
}

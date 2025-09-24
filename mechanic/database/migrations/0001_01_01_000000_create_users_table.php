<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nome Completo
            $table->string('email', 200)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            
            // --- NOSSOS NOVOS CAMPOS ---

            // Campo para diferenciar os tipos de usuário
            $table->enum('role', ['client', 'mechanic'])->default('client');

            // Campo de status, útil para aprovação de mecânicos
            $table->enum('status', ['active', 'pending', 'suspended'])->default('active');

            // Campo de telefone (comum a ambos)
            $table->string('phone')->nullable();

            // Campos específicos para o CLIENTE (podem ser nulos para mecânicos)
            $table->string('cpf')->nullable();
            $table->string('car_model')->nullable();

            // Campo específico para o MECÂNICO (pode ser nulo para clientes)
            $table->string('curriculum_path')->nullable();

            // --- FIM DOS NOVOS CAMPOS ---
            
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
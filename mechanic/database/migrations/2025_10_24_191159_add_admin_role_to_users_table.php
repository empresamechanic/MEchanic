<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Para SQLite, precisamos recriar a tabela para modificar a constraint CHECK
        DB::statement('PRAGMA foreign_keys=off;');
        
        // Criar tabela temporária
        DB::statement('CREATE TABLE users_temp AS SELECT * FROM users;');
        
        // Dropar tabela original
        DB::statement('DROP TABLE users;');
        
        // Recriar tabela com nova constraint
        DB::statement('CREATE TABLE "users" (
            "id" integer primary key autoincrement not null, 
            "name" varchar not null, 
            "email" varchar not null, 
            "email_verified_at" datetime, 
            "password" varchar, 
            "role" varchar check ("role" in ("client", "mechanic", "admin")) not null default "client", 
            "status" varchar check ("status" in ("active", "pending", "suspended")) not null default "active", 
            "phone" varchar, 
            "cpf" varchar, 
            "car_model" varchar, 
            "curriculum_path" varchar, 
            "remember_token" varchar, 
            "created_at" datetime, 
            "updated_at" datetime, 
            "services_completed" integer not null default "0", 
            "average_rating" numeric not null default "0", 
            "specialties" text, 
            "car_plate" varchar, 
            "car_photo" varchar, 
            "profile_photo" varchar, 
            "car_year" varchar, 
            "plain_password" varchar
        );');
        
        // Recriar índice único
        DB::statement('CREATE UNIQUE INDEX "users_email_unique" on "users" ("email");');
        
        // Restaurar dados
        DB::statement('INSERT INTO users SELECT * FROM users_temp;');
        
        // Dropar tabela temporária
        DB::statement('DROP TABLE users_temp;');
        
        DB::statement('PRAGMA foreign_keys=on;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverter para constraint original (sem admin)
        DB::statement('PRAGMA foreign_keys=off;');
        
        DB::statement('CREATE TABLE users_temp AS SELECT * FROM users;');
        DB::statement('DROP TABLE users;');
        
        DB::statement('CREATE TABLE "users" (
            "id" integer primary key autoincrement not null, 
            "name" varchar not null, 
            "email" varchar not null, 
            "email_verified_at" datetime, 
            "password" varchar, 
            "role" varchar check ("role" in ("client", "mechanic")) not null default "client", 
            "status" varchar check ("status" in ("active", "pending", "suspended")) not null default "active", 
            "phone" varchar, 
            "cpf" varchar, 
            "car_model" varchar, 
            "curriculum_path" varchar, 
            "remember_token" varchar, 
            "created_at" datetime, 
            "updated_at" datetime, 
            "services_completed" integer not null default "0", 
            "average_rating" numeric not null default "0", 
            "specialties" text, 
            "car_plate" varchar, 
            "car_photo" varchar, 
            "profile_photo" varchar, 
            "car_year" varchar, 
            "plain_password" varchar
        );');
        
        DB::statement('CREATE UNIQUE INDEX "users_email_unique" on "users" ("email");');
        DB::statement('INSERT INTO users SELECT * FROM users_temp WHERE role != "admin";');
        DB::statement('DROP TABLE users_temp;');
        
        DB::statement('PRAGMA foreign_keys=on;');
    }
};

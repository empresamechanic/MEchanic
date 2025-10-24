<?php

namespace App\Patterns\Singleton;

use Illuminate\Support\Facades\DB;

/**
 * Padrão Singleton para gerenciar conexão única com banco de dados
 * Evita múltiplas instâncias de conexão, otimizando recursos
 */
class DatabaseConnection
{
    private static ?DatabaseConnection $instance = null;
    private $connection;

    private function __construct()
    {
        $this->connection = DB::connection();
    }

    public static function getInstance(): DatabaseConnection
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection()
    {
        return $this->connection;
    }

    // Previne clonagem
    private function __clone() {}

    // Previne deserialização
    public function __wakeup()
    {
        throw new \Exception("Cannot unserialize singleton");
    }
}
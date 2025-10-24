<?php

namespace App\Patterns\Factory;

use App\Models\User;

/**
 * Padrão Factory para criação de diferentes tipos de usuários
 * Centraliza a lógica de criação baseada no tipo
 */
class UserFactory
{
    public static function createUser(string $type, array $data): User
    {
        switch ($type) {
            case 'client':
                return self::createClient($data);
            case 'mechanic':
                return self::createMechanic($data);
            case 'admin':
                return self::createAdmin($data);
            default:
                throw new \InvalidArgumentException("Tipo de usuário inválido: {$type}");
        }
    }

    private static function createClient(array $data): User
    {
        return User::create(array_merge($data, [
            'role' => 'client',
            'status' => 'active'
        ]));
    }

    private static function createMechanic(array $data): User
    {
        return User::create(array_merge($data, [
            'role' => 'mechanic',
            'status' => 'pending' // Mecânicos precisam de aprovação
        ]));
    }

    private static function createAdmin(array $data): User
    {
        return User::create(array_merge($data, [
            'role' => 'admin',
            'status' => 'active'
        ]));
    }
}
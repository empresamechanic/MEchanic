<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Patterns\Singleton\DatabaseConnection;
use App\Patterns\Factory\UserFactory;
use App\Patterns\Strategy\EmailNotificationStrategy;
use App\Patterns\Strategy\NotificationContext;
use App\Repositories\Contracts\UserRepositoryInterface;

class PatternsTest extends TestCase
{
    public function test_singleton_pattern(): void
    {
        $conn1 = DatabaseConnection::getInstance();
        $conn2 = DatabaseConnection::getInstance();
        
        $this->assertSame($conn1, $conn2);
    }

    public function test_factory_pattern(): void
    {
        // Testa se o Factory pode criar diferentes tipos de usuários
        $this->assertTrue(method_exists(UserFactory::class, 'createUser'));
        
        // Testa se lança exceção para tipo inválido
        $this->expectException(\InvalidArgumentException::class);
        UserFactory::createUser('invalid_type', []);
    }

    public function test_strategy_pattern(): void
    {
        $strategy = new EmailNotificationStrategy();
        $context = new NotificationContext($strategy);
        
        $this->assertInstanceOf(NotificationContext::class, $context);
    }

    public function test_repository_pattern(): void
    {
        $repository = app(UserRepositoryInterface::class);
        
        $this->assertInstanceOf(UserRepositoryInterface::class, $repository);
    }
}
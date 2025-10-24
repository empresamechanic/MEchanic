<?php

namespace App\Patterns\Strategy;

use Illuminate\Support\Facades\Log;

/**
 * Padrão Strategy para diferentes tipos de notificação
 * Permite alternar entre estratégias de notificação
 */
class SMSNotificationStrategy implements NotificationStrategyInterface
{
    public function send(string $recipient, string $message): bool
    {
        try {
            // Simulação de envio por SMS
            Log::info("SMS enviado para {$recipient}: {$message}");
            return true;
        } catch (\Exception $e) {
            Log::error('Erro no envio de SMS: ' . $e->getMessage());
            return false;
        }
    }
}
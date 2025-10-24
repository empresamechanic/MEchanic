<?php

namespace App\Patterns\Strategy;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailNotificationStrategy implements NotificationStrategyInterface
{
    public function send(string $recipient, string $message): bool
    {
        try {
            Mail::raw($message, function ($mail) use ($recipient) {
                $mail->to($recipient)->subject('Notificação do Sistema');
            });
            return true;
        } catch (\Exception $e) {
            Log::error('Erro no envio de email: ' . $e->getMessage());
            return false;
        }
    }
}
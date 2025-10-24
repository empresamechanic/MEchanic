<?php

namespace App\Patterns\Strategy;

interface NotificationStrategyInterface
{
    public function send(string $recipient, string $message): bool;
}
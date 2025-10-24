<?php

namespace App\Patterns\Strategy;

class NotificationContext
{
    private NotificationStrategyInterface $strategy;

    public function __construct(NotificationStrategyInterface $strategy)
    {
        $this->strategy = $strategy;
    }

    public function setStrategy(NotificationStrategyInterface $strategy): void
    {
        $this->strategy = $strategy;
    }

    public function notify(string $recipient, string $message): bool
    {
        return $this->strategy->send($recipient, $message);
    }
}
<?php

namespace App\Patterns\Observer;

use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewMechanicRegistration;

/**
 * Padrão Observer para monitorar eventos do modelo User
 * Executa ações automáticas quando usuários são criados/atualizados
 */
class UserObserver
{
    public function created(User $user): void
    {
        if ($user->role === 'mechanic') {
            $this->notifyAdminNewMechanic($user);
        }
    }

    public function updated(User $user): void
    {
        if ($user->wasChanged('status') && $user->role === 'mechanic') {
            $this->handleMechanicStatusChange($user);
        }
    }

    private function notifyAdminNewMechanic(User $mechanic): void
    {
        try {
            $admins = User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                Mail::to($admin->email)->send(new NewMechanicRegistration($mechanic));
            }
        } catch (\Exception $e) {
            \Log::error('Erro ao enviar email para admin: ' . $e->getMessage());
        }
    }

    private function handleMechanicStatusChange(User $mechanic): void
    {
        if ($mechanic->status === 'active') {
            // Lógica para quando mecânico é aprovado
            \Log::info("Mecânico {$mechanic->name} foi aprovado");
        } elseif ($mechanic->status === 'suspended') {
            // Lógica para quando mecânico é suspenso
            \Log::info("Mecânico {$mechanic->name} foi suspenso");
        }
    }
}
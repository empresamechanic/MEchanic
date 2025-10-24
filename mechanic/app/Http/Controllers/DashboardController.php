<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function clientDashboard()
    {
        // Calcular contagem real do carrinho
        $cart = session()->get('cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));
        
        // Buscar mecânicos que aceitaram chamados deste cliente
        $mechanics = \App\Models\EmergencyCall::where('client_id', auth()->id())
            ->where('status', 'accepted')
            ->with('mechanic')
            ->get()
            ->map(function ($call) {
                return $call->mechanic;
            })
            ->unique('id')
            ->values();
        
        return view('dashboard.client', compact('cartCount', 'mechanics'));
    }

    public function mechanicDashboard(): View
    {
        // Verificar se o usuário é mecânico
        if (auth()->user()->role !== 'mechanic') {
            abort(403, 'Acesso negado');
        }
        
        // Buscar clientes com chamados aceitos por este mecânico
        $clients = \App\Models\EmergencyCall::where('mechanic_id', auth()->id())
            ->where('status', 'accepted')
            ->with('client')
            ->get()
            ->map(function ($call) {
                return $call->client;
            })
            ->unique('id')
            ->values();
        
        return view('dashboard.mechanic', compact('clients'));
    }
    
    public function adminDashboard()
    {
        $totalUsers = User::count();
        $totalMechanics = User::where('role', 'mechanic')->count();
        $totalClients = User::where('role', 'client')->count();
        $pendingMechanics = User::where('role', 'mechanic')->where('status', 'pending')->count();
        $pendingMechanicsList = User::where('role', 'mechanic')->where('status', 'pending')->get();
        $allUsers = User::orderBy('created_at', 'desc')->get();
        
        return view('dashboard.admin', compact(
            'totalUsers', 'totalMechanics', 'totalClients', 
            'pendingMechanics', 'pendingMechanicsList', 'allUsers'
        ));
    }
    
    public function approveMechanic($id)
    {
        $mechanic = User::findOrFail($id);
        $mechanic->status = 'active';
        $mechanic->save();
        
        return redirect()->route('dashboard.admin')->with('success', 'Mecânico aprovado com sucesso!');
    }
    
    public function rejectMechanic($id)
    {
        $mechanic = User::findOrFail($id);
        $mechanic->status = 'rejected';
        $mechanic->save();
        
        return redirect()->route('dashboard.admin')->with('success', 'Mecânico rejeitado.');
    }

    public function toggleUserStatus($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->role === 'admin') {
            return redirect()->back()->with('error', 'Não é possível alterar status de administrador.');
        }
        
        $newStatus = $user->status === 'active' ? 'suspended' : 'active';
        $user->update(['status' => $newStatus]);
        
        $action = $newStatus === 'active' ? 'ativado' : 'suspenso';
        return redirect()->back()->with('success', "Usuário {$action} com sucesso!");
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->role === 'admin') {
            return redirect()->back()->with('error', 'Não é possível excluir administrador.');
        }
        
        $user->delete();
        return redirect()->back()->with('success', 'Usuário excluído com sucesso!');
    }
    
    public function viewCurriculum($id)
    {
        $user = User::findOrFail($id);
        
        if (!$user->curriculum_path || !file_exists(storage_path('app/public/' . $user->curriculum_path))) {
            abort(404, 'Currículo não encontrado');
        }
        
        return response()->file(storage_path('app/public/' . $user->curriculum_path));
    }

    public function mechanicStatus()
    {
        $user = auth()->user();
        
        if ($user->role !== 'mechanic') {
            abort(403, 'Acesso negado');
        }
        
        return view('auth.mechanic-status', compact('user'));
    }
}
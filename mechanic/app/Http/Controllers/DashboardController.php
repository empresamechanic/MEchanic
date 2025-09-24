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
        
        return view('dashboard.client', compact('cartCount'));
    }

    public function mechanicDashboard(): View
    {
        return view('dashboard.mechanic');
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
}
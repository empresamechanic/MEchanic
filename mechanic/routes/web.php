<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController; // Do cadastro
use App\Http\Controllers\DashboardController; // Dos painéis
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController; // Do carrinho
use App\Http\Controllers\ChatController; // Do chat
use App\Http\Controllers\MechanicController; // Do mecânico
use App\Http\Controllers\EmergencyController; // Dos chamados

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- ETAPA 1: ROTAS INICIAIS ---
// Rota para a tela inicial
Route::get('/', function () {
    return view('home');
})->name('home');

// Rota para a tela de seleção de perfil
Route::get('/cadastro', [RegisterController::class, 'showSelection'])->name('register.selection');

// Rotas para o cadastro de Cliente
Route::get('/register/client', [RegisterController::class, 'showClientForm'])->name('register.client');
Route::post('/register/client', [RegisterController::class, 'storeClient']);

// Rotas para o cadastro de Mecânico
Route::get('/register/mechanic', [RegisterController::class, 'showMechanicForm'])->name('register.mechanic');
Route::post('/register/mechanic', [RegisterController::class, 'storeMechanic']);


// --- ETAPA 2: ROTAS DOS PAINÉIS (PARA USUÁRIOS LOGADOS) ---
Route::middleware(['auth', 'verified'])->group(function () {
    // Tela de status para mecânicos
    Route::get('/mechanic-status', function() {
        return view('auth.mechanic-status', ['user' => auth()->user()]);
    })->name('mechanic.status');
    
    // Painel do Cliente
    Route::get('/painel-cliente', [DashboardController::class, 'clientDashboard'])
        ->middleware('role:client')
        ->name('dashboard.client');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Painel do Mecânico
    Route::get('/painel-mecanico', [DashboardController::class, 'mechanicDashboard'])
        ->middleware('role:mechanic')
        ->name('dashboard.mechanic');
        
    // Painel do Administrador
    Route::get('/painel-admin', [DashboardController::class, 'adminDashboard'])
        ->middleware('role:admin')
        ->name('dashboard.admin');
        
    Route::post('/admin/aprovar-mecanico/{id}', [DashboardController::class, 'approveMechanic'])
        ->middleware('role:admin')
        ->name('admin.approve-mechanic');
        
    Route::post('/admin/rejeitar-mecanico/{id}', [DashboardController::class, 'rejectMechanic'])
        ->middleware('role:admin')
        ->name('admin.reject-mechanic');
        
    Route::post('/admin/toggle-user/{id}', [DashboardController::class, 'toggleUserStatus'])
        ->middleware('role:admin')
        ->name('admin.toggle-user');
        
    Route::delete('/admin/delete-user/{id}', [DashboardController::class, 'deleteUser'])
        ->middleware('role:admin')
        ->name('admin.delete-user');
        
    Route::get('/admin/curriculum/{id}', [DashboardController::class, 'viewCurriculum'])
        ->middleware('role:admin')
        ->name('admin.view-curriculum');

    // Rotas do Carrinho
    Route::get('/carrinho', [CartController::class, 'index'])->name('cart.index');
    Route::post('/carrinho/adicionar', [CartController::class, 'add'])->name('cart.add');
    Route::post('/carrinho/atualizar', [CartController::class, 'update'])->name('cart.update');
    Route::post('/carrinho/remover', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/carrinho/limpar', [CartController::class, 'clear'])->name('cart.clear');
    Route::post('/carrinho/finalizar', [CartController::class, 'checkout'])->name('cart.checkout');
    
    // Rotas do Chat
    Route::get('/api/mechanics', [ChatController::class, 'getMechanics'])->name('chat.mechanics');
    Route::get('/api/clients', [ChatController::class, 'getClients'])->name('chat.clients');
    Route::get('/api/messages/{mechanicId}', [ChatController::class, 'getMessages'])->name('chat.messages');
    Route::post('/api/messages', [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::get('/api/mechanic/{mechanicId}', [ChatController::class, 'getMechanicProfile'])->name('mechanic.profile');
    Route::post('/api/rate-mechanic', [ChatController::class, 'rateMechanic'])->name('mechanic.rate');
    
    // Rotas do Mecânico
    Route::get('/api/mechanic-services', [MechanicController::class, 'getServices'])->name('mechanic.services');
    Route::post('/api/mechanic-services', [MechanicController::class, 'createService'])->name('mechanic.create-service');
    Route::put('/api/mechanic-services/{id}', [MechanicController::class, 'updateService'])->name('mechanic.update-service');
    Route::get('/api/emergency-calls', [MechanicController::class, 'getEmergencyCalls'])->name('mechanic.emergency-calls');
    Route::post('/api/accept-call/{id}', [MechanicController::class, 'acceptCall'])->name('mechanic.accept-call');
    Route::get('/api/accepted-clients', [MechanicController::class, 'getAcceptedClients'])->name('mechanic.accepted-clients');
    Route::get('/api/client-profile/{clientId}', [MechanicController::class, 'getClientProfile'])->name('mechanic.client-profile');
    Route::get('/api/client-cart/{clientId}', [MechanicController::class, 'getClientCart'])->name('mechanic.client-cart');
    Route::post('/api/client-cart/{clientId}', [MechanicController::class, 'addToClientCart'])->name('mechanic.add-to-client-cart');
    
    // Rotas de Chamados de Emergência
    Route::post('/api/emergency-call', [EmergencyController::class, 'createCall'])->name('emergency.create');
    Route::get('/api/my-calls', [EmergencyController::class, 'getClientCalls'])->name('emergency.my-calls');
});

// Rota para o painel do cliente
Route::get('/dashboard', function() {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('dashboard.admin');
    } elseif (auth()->user()->role === 'mechanic') {
        return redirect()->route('dashboard.mechanic');
    }
    return redirect()->route('dashboard.client');
})->middleware(['auth'])->name('dashboard');

// --- ROTAS DE AUTENTICAÇÃO GERADAS PELO BREEZE ---
// Inclui as rotas de /login, /logout, /forgot-password, etc.
require __DIR__.'/auth.php';
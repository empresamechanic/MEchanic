<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\MechanicController;
use App\Http\Controllers\ClientController;
use Illuminate\Http\Request;

// Rotas públicas
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/cadastro', [RegisterController::class, 'showSelection'])->name('register.selection');
Route::get('/register/client', [RegisterController::class, 'showClientForm'])->name('register.client');
Route::post('/register/client', [RegisterController::class, 'storeClient']);
Route::get('/register/mechanic', [RegisterController::class, 'showMechanicForm'])->name('register.mechanic');
Route::post('/register/mechanic', [RegisterController::class, 'storeMechanic']);

// Rotas autenticadas
Route::middleware(['auth', 'verified'])->group(function () {
    // Painéis
    Route::get('/painel-cliente', [DashboardController::class, 'clientDashboard'])
        ->middleware('role:client')->name('dashboard.client');
    Route::get('/painel-mecanico', [DashboardController::class, 'mechanicDashboard'])
        ->middleware('role:mechanic')->name('dashboard.mechanic');
    Route::get('/painel-admin', [DashboardController::class, 'adminDashboard'])
        ->middleware('role:admin')->name('dashboard.admin');
    Route::get('/mechanic/client-profile/{id}', [MechanicController::class, 'clientProfile'])
        ->middleware('role:mechanic')->name('mechanic.client-profile');
    Route::get('/status-mecanico', [DashboardController::class, 'mechanicStatus'])
        ->name('mechanic.status');
    Route::get('/admin/curriculum/{id}', [DashboardController::class, 'viewCurriculum'])
        ->middleware('role:admin')->name('admin.view-curriculum');
    Route::post('/admin/approve/{id}', [DashboardController::class, 'approveMechanic'])
        ->middleware('role:admin')->name('admin.approve');
    Route::post('/admin/reject/{id}', [DashboardController::class, 'rejectMechanic'])
        ->middleware('role:admin')->name('admin.reject');
    Route::post('/admin/toggle-status/{id}', [DashboardController::class, 'toggleUserStatus'])
        ->middleware('role:admin')->name('admin.toggle-status');
    Route::delete('/admin/delete-user/{id}', [DashboardController::class, 'deleteUser'])
        ->middleware('role:admin')->name('admin.delete-user');

    // Perfil
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');
    Route::post('/profile/car-photo', [ProfileController::class, 'updateCarPhoto'])->name('profile.car-photo');
    
    // Carrinho
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::get('/api/cart/count', [CartController::class, 'getCartCount']);
    Route::get('/api/cart', [CartController::class, 'getCart']);
    Route::get('/api/cart/updates', [CartController::class, 'checkUpdates']);
    
    // Peças
    Route::get('/pecas', [CartController::class, 'partsStore'])->name('parts.store');
    Route::get('/api/parts/search', [CartController::class, 'searchParts']);
});

// APIs
Route::middleware(['auth', 'verified'])->prefix('api')->group(function () {
    // Cliente
    Route::post('/emergency-call', [ClientController::class, 'createEmergencyCall']);
    Route::get('/my-calls', [ClientController::class, 'getMyCalls']);
    Route::get('/mechanics', [ClientController::class, 'getMechanics']);
    Route::post('/rate-mechanic', [ClientController::class, 'rateMechanic']);
    Route::post('/cancel-call', [ClientController::class, 'cancelCall']);
    
    // Mecânico
    Route::get('/mechanic-services', [MechanicController::class, 'getServices']);
    Route::post('/mechanic-services', [MechanicController::class, 'createService']);
    Route::put('/mechanic-services/{id}', [MechanicController::class, 'updateService']);
    Route::delete('/mechanic-services/{id}', [MechanicController::class, 'deleteService']);
    Route::get('/emergency-calls', [MechanicController::class, 'getEmergencyCalls']);
    Route::post('/accept-call/{id}', [MechanicController::class, 'acceptCall']);
    Route::get('/clients', [MechanicController::class, 'getClients']);
    Route::get('/earnings', [MechanicController::class, 'getEarnings']);
    Route::get('/mechanic-rating', [MechanicController::class, 'getMechanicRating']);
    Route::post('/mechanic/add-to-client-cart', [MechanicController::class, 'addToClientCart']);
    Route::get('/mechanic/client-cart/{id}', [MechanicController::class, 'getClientCart']);
    
    // Chat
    Route::get('/chat-clients', [MechanicController::class, 'getChatClients']);
    Route::get('/chat-messages/{clientId}', [MechanicController::class, 'getChatMessages']);
    Route::post('/chat-messages', [MechanicController::class, 'sendChatMessage']);
    Route::get('/client-messages/{mechanicId}', [ClientController::class, 'getMessages']);
    Route::post('/client-messages', [ClientController::class, 'sendMessage']);
    
    // Debug
    Route::get('/test-auth', function() {
        return response()->json([
            'authenticated' => auth()->check(),
            'user' => auth()->user() ? [
                'id' => auth()->user()->id,
                'name' => auth()->user()->name,
                'role' => auth()->user()->role,
                'status' => auth()->user()->status ?? 'N/A'
            ] : null
        ]);
    });
});

Route::get('/dashboard', function() {
    $user = auth()->user();
    if ($user->role === 'admin') return redirect()->route('dashboard.admin');
    if ($user->role === 'mechanic') return redirect()->route('dashboard.mechanic');
    return redirect()->route('dashboard.client');
})->middleware(['auth'])->name('dashboard');

// Rota de teste para debug
Route::get('/test-simple', function() {
    return response()->json(['message' => 'Rota funcionando', 'time' => now()]);
});

require __DIR__.'/auth.php';
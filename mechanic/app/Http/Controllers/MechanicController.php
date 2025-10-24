<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\EmergencyCall;
use App\Models\User;
use App\Models\Message;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MechanicController extends Controller
{
    public function getServices()
    {
        try {
            $services = Service::where('mechanic_id', Auth::id())->get();
            return response()->json($services);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function createService(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'icon' => 'required|string'
        ]);

        $service = Service::create([
            'mechanic_id' => Auth::id(),
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'icon' => $request->icon
        ]);

        return response()->json(['success' => true, 'service' => $service]);
    }
    
    public function updateService(Request $request, $id)
    {
        $service = Service::where('id', $id)->where('mechanic_id', Auth::id())->firstOrFail();
        
        // Se apenas o preço foi enviado, atualizar apenas o preço
        if ($request->has('price') && count($request->all()) === 1) {
            $request->validate([
                'price' => 'required|numeric|min:0'
            ]);
            
            $service->update(['price' => $request->price]);
        } else {
            // Atualização completa do serviço
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'icon' => 'required|string'
            ]);
            
            $service->update($request->all());
        }

        return response()->json(['success' => true, 'service' => $service]);
    }

    public function deleteService($id)
    {
        $service = Service::where('id', $id)->where('mechanic_id', Auth::id())->firstOrFail();
        $service->delete();

        return response()->json(['success' => true, 'message' => 'Serviço excluído com sucesso']);
    }

    public function getEmergencyCalls()
    {
        try {
            $calls = EmergencyCall::where('status', 'pending')
                ->with('client')
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($call) {
                    return [
                        'id' => $call->id,
                        'title' => $call->title,
                        'description' => $call->description,
                        'urgency' => $call->urgency,
                        'client_name' => $call->client->name,
                        'client_car' => $call->client->car_model,
                        'created_at' => $call->created_at->format('d/m/Y H:i')
                    ];
                });

            return response()->json($calls);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function acceptCall($id)
    {
        \Log::info('=== ACCEPT CALL BACKEND DEBUG ===');
        \Log::info('Call ID recebido: ' . $id);
        \Log::info('Mechanic ID: ' . Auth::id());
        
        try {
            \Log::info('Buscando chamado com ID: ' . $id);
            $call = EmergencyCall::with('client')->findOrFail($id);
            \Log::info('Chamado encontrado: ', $call->toArray());
            
            // Verificar se o chamado ainda está pendente
            if ($call->status !== 'pending') {
                \Log::warning('Chamado não está pendente. Status atual: ' . $call->status);
                return response()->json(['error' => 'Chamado já foi aceito por outro mecânico'], 400);
            }
            
            \Log::info('Atualizando status do chamado para accepted');
            $call->update([
                'mechanic_id' => Auth::id(),
                'status' => 'accepted'
            ]);
            \Log::info('Chamado atualizado com sucesso');

            $response = [
                'success' => true,
                'message' => 'Chamado aceito com sucesso!',
                'client' => [
                    'id' => $call->client->id,
                    'name' => $call->client->name,
                    'car_model' => $call->client->car_model ?? 'Não informado'
                ]
            ];
            
            \Log::info('Response preparada: ', $response);
            return response()->json($response);
            
        } catch (\Exception $e) {
            \Log::error('=== ERRO ACCEPT CALL ===');
            \Log::error('Tipo do erro: ' . get_class($e));
            \Log::error('Mensagem: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    


    public function getClientProfile($id)
    {
        $client = User::where('id', $id)->where('role', 'client')->firstOrFail();

        return response()->json([
            'id' => $client->id,
            'name' => $client->name,
            'email' => $client->email,
            'phone' => $client->phone ?? 'Não informado',
            'car_model' => $client->car_model ?? 'Não informado',
            'car_year' => $client->car_year ?? 'Não informado',
            'created_at' => $client->created_at->format('d/m/Y')
        ]);
    }
    
    public function getEarnings()
    {
        $mechanic = Auth::user();
        $services = Service::where('mechanic_id', $mechanic->id)->get();
        $totalServices = $mechanic->services_completed ?? 0;
        
        $averagePrice = $services->avg('price') ?? 0;
        $monthlyEarnings = $averagePrice * $totalServices;
        
        return response()->json([
            'monthly_earnings' => $monthlyEarnings,
            'total_services' => $totalServices,
            'average_price' => $averagePrice
        ]);
    }

    public function getMechanicRating()
    {
        $mechanicId = Auth::id();
        $averageRating = \App\Models\Rating::where('mechanic_id', $mechanicId)->avg('rating') ?? 0;
        $totalRatings = \App\Models\Rating::where('mechanic_id', $mechanicId)->count();
        
        return response()->json([
            'average_rating' => round($averageRating, 1),
            'total_ratings' => $totalRatings
        ]);
    }

    public function getAcceptedClients()
    {
        try {
            // Verificar se o usuário é um mecânico
            if (Auth::user()->role !== 'mechanic') {
                return response()->json(['error' => 'Acesso negado'], 403);
            }

            $clients = EmergencyCall::where('mechanic_id', Auth::id())
                ->where('status', 'accepted')
                ->with('client')
                ->orderBy('updated_at', 'desc')
                ->get()
                ->map(function ($call) {
                    return [
                        'id' => $call->client->id,
                        'name' => $call->client->name,
                        'car_model' => $call->client->car_model ?? 'Não informado',
                        'avatar' => strtoupper(substr($call->client->name, 0, 1)),
                        'call_id' => $call->id,
                        'last_activity' => $call->updated_at->format('H:i')
                    ];
                })
                ->unique('id')
                ->values();

            return response()->json($clients);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getChatMessages($clientId)
    {
        try {
            // Verificar se o mecânico tem chamado aceito com este cliente
            $hasAcceptedCall = EmergencyCall::where('mechanic_id', Auth::id())
                ->where('client_id', $clientId)
                ->where('status', 'accepted')
                ->exists();

            if (!$hasAcceptedCall) {
                return response()->json(['error' => 'Não autorizado'], 403);
            }

            $messages = Message::where(function($query) use ($clientId) {
                $query->where('sender_id', Auth::id())
                      ->where('receiver_id', $clientId);
            })->orWhere(function($query) use ($clientId) {
                $query->where('sender_id', $clientId)
                      ->where('receiver_id', Auth::id());
            })->orderBy('created_at', 'asc')->get();

            return response()->json($messages->map(function($message) {
                return [
                    'id' => $message->id,
                    'content' => $message->message,
                    'sender_id' => $message->sender_id,
                    'is_mine' => $message->sender_id == Auth::id(),
                    'created_at' => $message->created_at->format('H:i')
                ];
            }));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function sendChatMessage(Request $request)
    {
        try {
            $request->validate([
                'receiver_id' => 'required|exists:users,id',
                'content' => 'required|string'
            ]);

            // Verificar se o mecânico tem chamado aceito com este cliente
            $hasAcceptedCall = EmergencyCall::where('mechanic_id', Auth::id())
                ->where('client_id', $request->receiver_id)
                ->where('status', 'accepted')
                ->exists();

            if (!$hasAcceptedCall) {
                return response()->json(['error' => 'Não autorizado'], 403);
            }

            $message = Message::create([
                'sender_id' => Auth::id(),
                'receiver_id' => $request->receiver_id,
                'message' => $request->content
            ]);

            return response()->json(['success' => true, 'message' => $message]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function clientProfile($id)
    {
        try {
            // Verificar se o mecânico tem chamado aceito com este cliente
            $hasAcceptedCall = EmergencyCall::where('mechanic_id', Auth::id())
                ->where('client_id', $id)
                ->where('status', 'accepted')
                ->exists();

            if (!$hasAcceptedCall) {
                abort(403, 'Acesso negado');
            }

            $client = User::where('id', $id)->where('role', 'client')->firstOrFail();
            $services = Service::where('mechanic_id', Auth::id())->get();
            
            return view('mechanic.client-profile', compact('client', 'services'));
        } catch (\Exception $e) {
            abort(404, 'Cliente não encontrado');
        }
    }
    
    public function addToClientCart(Request $request)
    {
        try {
            $request->validate([
                'client_id' => 'required|exists:users,id',
                'service_id' => 'required|exists:services,id',
                'quantity' => 'required|integer|min:1'
            ]);
            
            // Verificar se o mecânico tem chamado aceito com este cliente
            $hasAcceptedCall = EmergencyCall::where('mechanic_id', Auth::id())
                ->where('client_id', $request->client_id)
                ->where('status', 'accepted')
                ->exists();

            if (!$hasAcceptedCall) {
                return response()->json(['error' => 'Acesso negado'], 403);
            }
            
            $service = Service::where('id', $request->service_id)
                ->where('mechanic_id', Auth::id())
                ->firstOrFail();
            
            // Verificar se já existe no carrinho
            $existingItem = Cart::where('user_id', $request->client_id)
                ->where('service_id', $service->id)
                ->where('product_type', 'service')
                ->first();

            if ($existingItem) {
                $existingItem->quantity += $request->quantity;
                $existingItem->save();
            } else {
                Cart::create([
                    'user_id' => $request->client_id,
                    'product_id' => 'service_' . $service->id,
                    'product_name' => $service->name,
                    'product_price' => $service->price,
                    'quantity' => $request->quantity,
                    'product_type' => 'service',
                    'added_by_mechanic_id' => Auth::id(),
                    'service_id' => $service->id
                ]);
            }
            
            return response()->json([
                'success' => true, 
                'message' => 'Serviço adicionado ao carrinho do cliente',
                'cart_count' => Cart::getCartCount($request->client_id)
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function getClientCart($id)
    {
        try {
            // Verificar se o mecânico tem chamado aceito com este cliente
            $hasAcceptedCall = EmergencyCall::where('mechanic_id', Auth::id())
                ->where('client_id', $id)
                ->where('status', 'accepted')
                ->exists();

            if (!$hasAcceptedCall) {
                return response()->json(['error' => 'Acesso negado'], 403);
            }
            
            $cartItems = Cart::where('user_id', $id)->with('addedByMechanic')->get();
            
            return response()->json($cartItems->map(function($item) {
                return [
                    'id' => $item->id,
                    'product_name' => $item->product_name,
                    'product_price' => $item->product_price,
                    'quantity' => $item->quantity,
                    'product_type' => $item->product_type,
                    'total' => $item->total,
                    'added_by' => $item->addedByMechanic ? $item->addedByMechanic->name : 'Cliente'
                ];
            }));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
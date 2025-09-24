<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\DefaultService;
use App\Models\EmergencyCall;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MechanicController extends Controller
{
    public function getServices()
    {
        $defaultServices = DefaultService::all();
        $mechanicServices = Service::where('mechanic_id', Auth::id())->get()->keyBy('default_service_id');
        
        $services = $defaultServices->map(function ($defaultService) use ($mechanicServices) {
            $mechanicService = $mechanicServices->get($defaultService->id);
            
            return [
                'id' => $defaultService->id,
                'name' => $defaultService->name,
                'description' => $defaultService->description,
                'price' => $mechanicService ? $mechanicService->price : $defaultService->default_price,
                'icon' => $defaultService->icon,
                'has_custom_price' => $mechanicService ? true : false
            ];
        });
        
        return response()->json($services);
    }

    public function updateService(Request $request)
    {
        $request->validate([
            'default_service_id' => 'required|exists:default_services,id',
            'price' => 'required|numeric|min:0'
        ]);

        $service = Service::updateOrCreate(
            [
                'mechanic_id' => Auth::id(),
                'default_service_id' => $request->default_service_id
            ],
            [
                'price' => $request->price
            ]
        );

        return response()->json(['success' => true, 'service' => $service]);
    }



    public function getEmergencyCalls()
    {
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
    }
    
    public function getAcceptedClients()
    {
        $clients = EmergencyCall::where('mechanic_id', Auth::id())
            ->where('status', 'accepted')
            ->with('client')
            ->get()
            ->map(function ($call) {
                return [
                    'id' => $call->client->id,
                    'name' => $call->client->name,
                    'car_model' => $call->client->car_model,
                    'avatar' => strtoupper(substr($call->client->name, 0, 1)),
                    'call_id' => $call->id
                ];
            })
            ->unique('id')
            ->values();

        return response()->json($clients);
    }

    public function acceptCall(Request $request, $id)
    {
        $call = EmergencyCall::findOrFail($id);
        $call->update([
            'mechanic_id' => Auth::id(),
            'status' => 'accepted'
        ]);

        return response()->json(['success' => true, 'message' => 'Chamado aceito com sucesso!']);
    }

    public function getClientProfile($clientId)
    {
        $client = User::where('id', $clientId)
            ->where('role', 'client')
            ->first();

        if (!$client) {
            return response()->json(['error' => 'Cliente não encontrado'], 404);
        }

        return response()->json([
            'id' => $client->id,
            'name' => $client->name,
            'email' => $client->email,
            'phone' => $client->phone,
            'car_model' => $client->car_model,
            'car_year' => $client->car_year,
            'created_at' => $client->created_at->format('d/m/Y')
        ]);
    }

    public function getClientCart($clientId)
    {
        // Simular carrinho do cliente (normalmente seria do session do cliente)
        $cart = session()->get("client_cart_{$clientId}", []);
        return response()->json($cart);
    }

    public function addToClientCart(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:users,id',
            'default_service_id' => 'required|exists:default_services,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $defaultService = DefaultService::findOrFail($request->default_service_id);
        $mechanicService = Service::where('mechanic_id', Auth::id())
            ->where('default_service_id', $request->default_service_id)
            ->first();
            
        $price = $mechanicService ? $mechanicService->price : $defaultService->default_price;
        
        $cart = session()->get("client_cart_{$request->client_id}", []);
        $cartKey = "service_{$request->default_service_id}_mechanic_" . Auth::id();
        
        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $request->quantity;
        } else {
            $cart[$cartKey] = [
                'id' => $request->default_service_id,
                'name' => $defaultService->name,
                'description' => $defaultService->description,
                'price' => $price,
                'quantity' => $request->quantity,
                'mechanic_id' => Auth::id(),
                'mechanic_name' => Auth::user()->name,
                'icon' => $defaultService->icon
            ];
        }

        session()->put("client_cart_{$request->client_id}", $cart);

        return response()->json(['success' => true, 'cart' => $cart]);
    }
}
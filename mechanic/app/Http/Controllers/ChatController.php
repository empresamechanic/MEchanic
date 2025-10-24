<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function getMechanics()
    {
        $mechanics = \App\Models\EmergencyCall::where('client_id', Auth::id())
            ->where('status', 'accepted')
            ->with('mechanic')
            ->get()
            ->map(function ($call) {
                return [
                    'id' => $call->mechanic->id,
                    'name' => $call->mechanic->name,
                    'specialty' => 'Mecânico Especialista',
                    'services_completed' => $call->mechanic->services_completed ?? 0,
                    'average_rating' => $call->mechanic->average_rating ?? 5.0,
                    'online' => true,
                    'avatar' => substr($call->mechanic->name, 0, 1),
                    'call_id' => $call->id
                ];
            });

        return response()->json($mechanics);
    }

    public function getClients()
    {
        $clients = User::where('role', 'client')
            ->where('status', 'active')
            ->select('id', 'name', 'email', 'car_model', 'created_at')
            ->get()
            ->map(function ($client) {
                return [
                    'id' => $client->id,
                    'name' => $client->name,
                    'car_model' => $client->car_model,
                    'avatar' => substr($client->name, 0, 1)
                ];
            });

        return response()->json($clients);
    }

    public function getMessages($mechanicId)
    {
        $messages = Message::where(function ($query) use ($mechanicId) {
            $query->where('sender_id', Auth::id())
                  ->where('receiver_id', $mechanicId);
        })->orWhere(function ($query) use ($mechanicId) {
            $query->where('sender_id', $mechanicId)
                  ->where('receiver_id', Auth::id());
        })
        ->with(['sender', 'receiver'])
        ->orderBy('created_at', 'asc')
        ->get()
        ->map(function ($message) {
            return [
                'id' => $message->id,
                'content' => $message->message,
                'sender_name' => $message->sender->name,
                'is_mine' => $message->sender_id === Auth::id(),
                'time' => $message->created_at->format('H:i'),
                'created_at' => $message->created_at
            ];
        });

        return response()->json($messages);
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string|max:1000'
        ]);

        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message
        ]);

        return response()->json([
            'id' => $message->id,
            'content' => $message->message,
            'sender_name' => Auth::user()->name,
            'is_mine' => true,
            'time' => $message->created_at->format('H:i'),
            'created_at' => $message->created_at
        ]);
    }

    public function getMechanicProfile($mechanicId)
    {
        $mechanic = User::where('id', $mechanicId)
            ->where('role', 'mechanic')
            ->where('status', 'active')
            ->with(['receivedRatings.client'])
            ->first();

        if (!$mechanic) {
            return response()->json(['error' => 'Mecânico não encontrado'], 404);
        }

        $services = [
            ['name' => 'Manutenção Geral', 'price' => 150.00, 'icon' => 'fas fa-car'],
            ['name' => 'Motor', 'price' => 200.00, 'icon' => 'fas fa-cog'],
            ['name' => 'Freios', 'price' => 120.00, 'icon' => 'fas fa-brake-warning'],
            ['name' => 'Elétrica', 'price' => 100.00, 'icon' => 'fas fa-bolt']
        ];

        return response()->json([
            'id' => $mechanic->id,
            'name' => $mechanic->name,
            'email' => $mechanic->email,
            'phone' => $mechanic->phone,
            'specialties' => $mechanic->specialties ?? 'Mecânico Geral',
            'services_completed' => $mechanic->services_completed,
            'average_rating' => $mechanic->average_rating,
            'total_ratings' => $mechanic->receivedRatings->count(),
            'services' => $services,
            'ratings' => $mechanic->receivedRatings()->orderBy('created_at', 'desc')->get()->map(function ($rating) {
                return [
                    'rating' => $rating->rating,
                    'comment' => $rating->comment,
                    'client_name' => $rating->client->name,
                    'created_at' => $rating->created_at->format('d/m/Y H:i')
                ];
            })
        ]);
    }

    public function rateMechanic(Request $request)
    {
        $request->validate([
            'mechanic_id' => 'required|exists:users,id',
            'rating' => 'required|integer|between:1,5',
            'comment' => 'nullable|string|max:500'
        ]);

        $rating = Rating::create([
            'client_id' => Auth::id(),
            'mechanic_id' => $request->mechanic_id,
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);

        $mechanic = User::find($request->mechanic_id);
        $avgRating = $mechanic->receivedRatings()->avg('rating');
        
        // Incrementa o número de serviços a cada nova avaliação
        $mechanic->increment('services_completed');
        $mechanic->update(['average_rating' => round($avgRating, 1)]);

        return response()->json([
            'success' => true, 
            'message' => 'Avaliação enviada com sucesso!',
            'new_rating' => round($avgRating, 1),
            'services_completed' => $mechanic->services_completed
        ]);
    }
}
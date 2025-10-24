<?php

namespace App\Http\Controllers;

use App\Models\EmergencyCall;
use App\Models\User;
use App\Models\Message;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    public function createEmergencyCall(Request $request)
    {
        // Verificar se já tem chamado ativo
        $activeCall = EmergencyCall::where('client_id', Auth::id())
            ->whereIn('status', ['pending', 'accepted'])
            ->exists();
            
        if ($activeCall) {
            return response()->json([
                'success' => false, 
                'error' => 'Você já possui um chamado ativo. Finalize-o antes de criar outro.'
            ], 400);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'urgency' => 'required|in:low,medium,high'
        ]);

        $call = EmergencyCall::create([
            'client_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'urgency' => $request->urgency,
            'status' => 'pending'
        ]);

        return response()->json(['success' => true, 'call' => $call]);
    }

    public function getMyCalls()
    {
        $calls = EmergencyCall::where('client_id', Auth::id())
            ->whereIn('status', ['pending', 'accepted'])
            ->with('mechanic')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($call) {
                return [
                    'id' => $call->id,
                    'title' => $call->title,
                    'description' => $call->description,
                    'urgency' => $call->urgency,
                    'status' => $call->status,
                    'mechanic_name' => $call->mechanic ? $call->mechanic->name : null,
                    'mechanic_id' => $call->mechanic_id,
                    'created_at' => $call->created_at->format('d/m/Y H:i')
                ];
            });

        return response()->json($calls);
    }

    public function cancelCall(Request $request)
    {
        $request->validate([
            'call_id' => 'required|exists:emergency_calls,id'
        ]);

        $call = EmergencyCall::where('id', $request->call_id)
            ->where('client_id', Auth::id())
            ->where('status', 'pending')
            ->first();

        if (!$call) {
            return response()->json(['error' => 'Chamado não encontrado ou não pode ser cancelado'], 404);
        }

        $call->update(['status' => 'cancelled']);

        return response()->json(['success' => true, 'message' => 'Chamado cancelado com sucesso']);
    }

    public function getMechanics()
    {
        $mechanics = EmergencyCall::where('client_id', Auth::id())
            ->where('status', 'accepted')
            ->with(['mechanic', 'mechanic.ratings'])
            ->get()
            ->map(function ($call) {
                $mechanic = $call->mechanic;
                $avgRating = $mechanic->ratings->avg('rating') ?? 0;
                
                return [
                    'id' => $mechanic->id,
                    'name' => $mechanic->name,
                    'avatar' => strtoupper(substr($mechanic->name, 0, 1)),
                    'rating' => round($avgRating, 1),
                    'services_completed' => $mechanic->services_completed ?? 0,
                    'call_id' => $call->id
                ];
            })
            ->unique('id')
            ->values();

        return response()->json($mechanics);
    }

    public function getMessages($mechanicId)
    {
        try {
            $messages = Message::where(function($query) use ($mechanicId) {
                $query->where('sender_id', Auth::id())
                      ->where('receiver_id', $mechanicId);
            })->orWhere(function($query) use ($mechanicId) {
                $query->where('sender_id', $mechanicId)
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

    public function sendMessage(Request $request)
    {
        try {
            $request->validate([
                'receiver_id' => 'required|exists:users,id',
                'content' => 'required|string'
            ]);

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

    public function rateMechanic(Request $request)
    {
        $request->validate([
            'mechanic_id' => 'required|exists:users,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string'
        ]);

        $rating = Rating::create([
            'client_id' => Auth::id(),
            'mechanic_id' => $request->mechanic_id,
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);

        // Marcar chamado como concluído
        EmergencyCall::where('client_id', Auth::id())
            ->where('mechanic_id', $request->mechanic_id)
            ->where('status', 'accepted')
            ->update(['status' => 'completed']);

        // Incrementar serviços completados do mecânico
        $mechanic = User::find($request->mechanic_id);
        $mechanic->increment('services_completed');
        
        // Calcular nova média de avaliação
        $averageRating = Rating::where('mechanic_id', $request->mechanic_id)->avg('rating');

        return response()->json([
            'success' => true, 
            'rating' => $rating,
            'new_average' => round($averageRating, 1)
        ]);
    }
}
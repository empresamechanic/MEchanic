<?php

namespace App\Http\Controllers;

use App\Models\EmergencyCall;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmergencyCallController extends Controller
{
    public function create(Request $request)
    {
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
                    'created_at' => $call->created_at->format('d/m/Y H:i'),
                    'rated' => $call->rating ? true : false
                ];
            });

        return response()->json($calls);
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

    public function acceptCall($id)
    {
        $call = EmergencyCall::find($id);
        
        if (!$call || $call->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Chamado não encontrado ou já aceito']);
        }

        $call->update([
            'mechanic_id' => Auth::id(),
            'status' => 'accepted'
        ]);

        return response()->json(['success' => true, 'message' => 'Chamado aceito com sucesso']);
    }

    public function getCall($id)
    {
        $call = EmergencyCall::with(['client', 'mechanic'])->find($id);
        
        if (!$call) {
            return response()->json(['error' => 'Chamado não encontrado'], 404);
        }

        return response()->json([
            'id' => $call->id,
            'title' => $call->title,
            'description' => $call->description,
            'urgency' => $call->urgency,
            'status' => $call->status,
            'client_id' => $call->client_id,
            'mechanic_id' => $call->mechanic_id,
            'client_name' => $call->client->name,
            'mechanic_name' => $call->mechanic ? $call->mechanic->name : null
        ]);
    }

    public function completeCall(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:users,id'
        ]);

        $call = EmergencyCall::where('mechanic_id', Auth::id())
            ->where('client_id', $request->client_id)
            ->where('status', 'accepted')
            ->first();

        if (!$call) {
            return response()->json(['success' => false, 'message' => 'Chamado não encontrado']);
        }

        $call->update(['status' => 'completed']);

        return response()->json(['success' => true, 'message' => 'Chamado finalizado com sucesso']);
    }

    public function rateCall(Request $request)
    {
        $request->validate([
            'call_id' => 'required|exists:emergency_calls,id',
            'rating' => 'required|integer|between:1,5',
            'comment' => 'nullable|string|max:500'
        ]);

        $call = EmergencyCall::where('id', $request->call_id)
            ->where('client_id', Auth::id())
            ->where('status', 'completed')
            ->first();

        if (!$call) {
            return response()->json(['success' => false, 'message' => 'Chamado não encontrado']);
        }

        $call->update([
            'rating' => $request->rating,
            'rating_comment' => $request->comment,
            'rated_at' => now()
        ]);

        return response()->json(['success' => true, 'message' => 'Avaliação enviada com sucesso']);
    }
}
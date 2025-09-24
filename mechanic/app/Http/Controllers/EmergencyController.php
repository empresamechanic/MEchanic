<?php

namespace App\Http\Controllers;

use App\Models\EmergencyCall;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmergencyController extends Controller
{
    public function createCall(Request $request)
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

    public function getClientCalls()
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
                    'created_at' => $call->created_at->format('d/m/Y H:i')
                ];
            });

        return response()->json($calls);
    }
}
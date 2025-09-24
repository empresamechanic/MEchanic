<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        return view('profile.show', [
            'user' => Auth::user()
        ]);
    }

    public function update(ProfileUpdateRequest $request)
    {
        $user = Auth::user();

        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return redirect()->route('profile.show')->with('success', 'Perfil atualizado com sucesso!');
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = Auth::user();
        Auth::logout();
        $user->delete();

        return redirect('/')->with('success', 'Conta excluída com sucesso!');
    }
    
    public function updatePhoto(Request $request)
    {
        try {
            $request->validate([
                'photo' => 'required|image|max:2048'
            ]);
            
            $user = Auth::user();
            
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $fileName = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
                
                $uploadPath = public_path('uploads/profile-photos');
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                
                $file->move($uploadPath, $fileName);
                
                $user->profile_photo = 'uploads/profile-photos/' . $fileName;
                $user->save();
                
                return response()->json(['success' => true, 'message' => 'Foto atualizada com sucesso!']);
            }
            
            return response()->json(['success' => false, 'message' => 'Nenhum arquivo enviado']);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erro ao fazer upload: ' . $e->getMessage()]);
        }
    }
}
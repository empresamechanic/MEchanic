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

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'car_model' => 'nullable|string|max:255',
            'car_year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'car_plate' => 'nullable|string|max:10'
        ]);

        $user = Auth::user();
        $user->fill($request->only(['name', 'email', 'phone', 'car_model', 'car_year', 'car_plate']));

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
                'photo' => 'required|image|mimes:jpeg,jpg,png,gif,bmp,webp|max:2048'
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
    
    public function updateCarPhoto(Request $request)
    {
        try {
            $request->validate([
                'car_photo' => 'required|image|mimes:jpeg,jpg,png,gif,bmp,webp|max:2048'
            ]);
            
            $user = Auth::user();
            
            if ($request->hasFile('car_photo')) {
                $file = $request->file('car_photo');
                $fileName = 'car_' . time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
                
                $uploadPath = public_path('uploads/car-photos');
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                
                $file->move($uploadPath, $fileName);
                
                // Remover foto anterior se existir
                if ($user->car_photo && file_exists(public_path($user->car_photo))) {
                    unlink(public_path($user->car_photo));
                }
                
                $user->car_photo = 'uploads/car-photos/' . $fileName;
                $user->save();
                
                return response()->json([
                    'success' => true, 
                    'message' => 'Foto do veículo atualizada com sucesso!',
                    'photo_url' => asset($user->car_photo)
                ]);
            }
            
            return response()->json(['success' => false, 'message' => 'Nenhum arquivo enviado']);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erro ao fazer upload: ' . $e->getMessage()]);
        }
    }
}
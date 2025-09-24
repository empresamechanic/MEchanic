<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\NewMechanicRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    // ... (os métodos showSelection, showClientForm, showMechanicForm continuam iguais) ...
    public function showSelection()
    {
        return view('auth.selection');
    }
    public function showClientForm()
    {
        return view('auth.register-client');
    }
    public function showMechanicForm()
    {
        return view('auth.register-mechanic');
    }


    /**
     * Processa e valida os dados do formulário de cadastro do Cliente.
     */
    public function storeClient(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'cpf' => 'required|string|max:14|unique:users,cpf',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'car_model' => 'required|string|max:255',
        ]);
        
        // Remove formatação do CPF para salvar no banco
        $cpf = preg_replace('/[^0-9]/', '', $request->cpf);
        $phone = preg_replace('/[^0-9]/', '', $request->phone);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $phone,
            'cpf' => $cpf,
            'car_model' => $request->car_model,
            'password' => Hash::make($request->password),
            'plain_password' => $request->password,
            'role' => 'client',
            'status' => 'active',
        ]);

        // Redireciona para uma página de sucesso ou dashboard (futuramente, para o login)
        return redirect()->route('register.selection')->with('success', 'Cadastro realizado com sucesso! Faça o login para continuar.');
    }

    /**
     * Processa e valida os dados do formulário de cadastro do Mecânico.
     */
    public function storeMechanic(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'curriculum' => 'required|file|mimes:pdf,doc,docx|max:2048',
        ]);
        
        // Remove formatação do telefone
        $phone = preg_replace('/[^0-9]/', '', $request->phone);
        
        // Faz o upload do arquivo e pega o caminho onde foi salvo
        $curriculumPath = $request->file('curriculum')->store('curriculums', 'public');

        $mechanic = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $phone,
            'password' => Hash::make($request->password),
            'plain_password' => $request->password,
            'curriculum_path' => $curriculumPath,
            'role' => 'mechanic',
            'status' => 'pending',
        ]);

        // Envia email para a empresa
        try {
            Mail::to('mechanicempresa@gmail.com')->send(new NewMechanicRegistration($mechanic));
        } catch (\Exception $e) {
            \Log::error('Erro ao enviar email: ' . $e->getMessage());
        }

        return redirect()->route('register.selection')->with('success', 'Cadastro enviado! Seu perfil será analisado pela nossa equipe em breve.');
    }
}
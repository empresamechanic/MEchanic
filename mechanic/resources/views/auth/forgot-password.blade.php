@extends('layouts.app')

@section('title', 'Recuperar Senha - MEchanic')

@section('content')
<div class="card-container">
    <div class="card">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <h2 class="card-title" style="color: var(--primary-gold);">Recuperar Senha</h2>
                <p class="text-white opacity-75">Digite seu e-mail para receber o link de recuperação</p>
            </div>

            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            @if (isset($errors) && $errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>

                <button type="submit" class="btn btn-primary w-100 mb-3">Enviar Link de Recuperação</button>

                <div class="text-center">
                    <a href="{{ route('login') }}" class="text-decoration-none" style="color: var(--primary-gold);">Voltar ao Login</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
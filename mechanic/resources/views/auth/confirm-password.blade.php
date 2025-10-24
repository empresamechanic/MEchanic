@extends('layouts.app')

@section('title', 'Confirmar Senha - MEchanic')

@section('content')
<div class="card-container">
    <div class="card">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <h2 class="card-title" style="color: var(--primary-gold);">Confirmar Senha</h2>
                <p class="text-white opacity-75">Por favor, confirme sua senha para continuar</p>
            </div>

            @if (isset($errors) && $errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf

                <div class="mb-3">
                    <label for="password" class="form-label">Senha</label>
                    <input type="password" class="form-control" id="password" name="password" required autofocus>
                </div>

                <button type="submit" class="btn btn-primary w-100 mb-3">Confirmar</button>

                <div class="text-center">
                    <a href="{{ route('dashboard.client') }}" class="text-decoration-none" style="color: var(--primary-gold);">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
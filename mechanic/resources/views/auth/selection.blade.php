@extends('layouts.app')

@section('title', 'Escolha seu Perfil - MEchanic')

@section('content')
<div class="selection-modern">
    <div class="container">
        <div class="row justify-content-center min-vh-100 align-items-center">
            <div class="col-lg-10">
                <!-- Header -->
                <div class="selection-header">
                    <div class="brand-section">
                        <img src="{{ asset('logo-mechanic.png') }}" alt="MEchanic" class="selection-logo">
                        <h1>Escolha seu Perfil</h1>
                        <p>Como você gostaria de usar o MEchanic?</p>
                    </div>
                </div>
                
                @if (session('success'))
                    <div class="alert-modern success">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                
                <!-- Selection Cards -->
                <div class="selection-cards">
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="profile-card client-profile">
                                <div class="card-background"></div>
                                <div class="card-icon">
                                    <i class="fas fa-car"></i>
                                </div>
                                <div class="card-content">
                                    <h3>Sou Cliente</h3>
                                    <p>Preciso de serviços automotivos, peças para meu carro ou assistência técnica especializada.</p>
                                    <ul class="benefits-list">
                                        <li><i class="fas fa-check"></i> Encontrar mecânicos qualificados</li>
                                        <li><i class="fas fa-check"></i> Comprar peças automotivas</li>
                                        <li><i class="fas fa-check"></i> Solicitar orçamentos</li>
                                        <li><i class="fas fa-check"></i> Acompanhar serviços</li>
                                    </ul>
                                </div>
                                <div class="card-action">
                                    <a href="{{ route('register.client') }}" class="btn-profile primary">
                                        <i class="fas fa-user-plus"></i>
                                        Cadastrar como Cliente
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-6">
                            <div class="profile-card mechanic-profile">
                                <div class="card-background"></div>
                                <div class="card-icon">
                                    <i class="fas fa-wrench"></i>
                                </div>
                                <div class="card-content">
                                    <h3>Sou Mecânico</h3>
                                    <p>Quero oferecer meus serviços profissionais, encontrar novos clientes e expandir meu negócio.</p>
                                    <ul class="benefits-list">
                                        <li><i class="fas fa-check"></i> Gerenciar agenda de serviços</li>
                                        <li><i class="fas fa-check"></i> Encontrar novos clientes</li>
                                        <li><i class="fas fa-check"></i> Expandir área de atuação</li>
                                        <li><i class="fas fa-check"></i> Aumentar faturamento</li>
                                    </ul>
                                </div>
                                <div class="card-action">
                                    <a href="{{ route('register.mechanic') }}" class="btn-profile secondary">
                                        <i class="fas fa-tools"></i>
                                        Cadastrar como Mecânico
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Footer Actions -->
                <div class="selection-footer">
                    <div class="login-prompt">
                        <span>Já possui uma conta?</span>
                        <a href="{{ route('login') }}" class="login-link">
                            Fazer Login
                        </a>
                    </div>
                    <div class="back-home">
                        <a href="{{ route('home') }}" class="back-link">
                            <i class="fas fa-arrow-left"></i>
                            Voltar ao Início
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
@media (max-width: 992px) {
    .selection-cards .row {
        gap: 2rem;
    }
    
    .profile-card {
        margin-bottom: 2rem;
    }
}

@media (max-width: 768px) {
    .container {
        padding-left: 15px;
        padding-right: 15px;
    }
    
    .selection-header h1 {
        font-size: 2rem;
    }
    
    .selection-logo {
        max-width: 80px;
    }
    
    .profile-card {
        padding: 2rem 1.5rem;
    }
    
    .card-icon {
        width: 70px;
        height: 70px;
        font-size: 1.8rem;
    }
    
    .card-content h3 {
        font-size: 1.3rem;
    }
    
    .benefits-list {
        margin-bottom: 1.5rem;
    }
    
    .benefits-list li {
        font-size: 0.9rem;
        margin-bottom: 0.6rem;
    }
    
    .btn-profile {
        padding: 0.8rem 1.5rem;
        font-size: 0.95rem;
    }
    
    .selection-footer {
        gap: 1.5rem;
    }
}

@media (max-width: 576px) {
    .min-vh-100 {
        min-height: auto;
        padding: 2rem 0;
    }
    
    .selection-header h1 {
        font-size: 1.8rem;
    }
    
    .selection-header p {
        font-size: 1rem;
    }
    
    .selection-logo {
        max-width: 70px;
    }
    
    .profile-card {
        padding: 1.5rem 1rem;
    }
    
    .card-icon {
        width: 60px;
        height: 60px;
        font-size: 1.5rem;
    }
    
    .card-content h3 {
        font-size: 1.2rem;
    }
    
    .card-content p {
        font-size: 0.9rem;
    }
    
    .benefits-list li {
        font-size: 0.85rem;
    }
    
    .btn-profile {
        padding: 0.7rem 1.2rem;
        font-size: 0.9rem;
    }
    
    .login-prompt {
        flex-direction: column;
        gap: 0.5rem;
        text-align: center;
    }
    
    .login-prompt span {
        font-size: 0.9rem;
    }
    
    .login-link {
        font-size: 0.95rem;
    }
    
    .back-link {
        font-size: 0.9rem;
    }
}

@media (max-width: 480px) {
    .selection-header h1 {
        font-size: 1.6rem;
    }
    
    .selection-header p {
        font-size: 0.95rem;
    }
    
    .selection-logo {
        max-width: 60px;
    }
    
    .profile-card {
        padding: 1rem 0.75rem;
    }
    
    .card-icon {
        width: 55px;
        height: 55px;
        font-size: 1.3rem;
    }
    
    .card-content h3 {
        font-size: 1.1rem;
    }
    
    .card-content p {
        font-size: 0.85rem;
    }
    
    .benefits-list li {
        font-size: 0.8rem;
    }
    
    .btn-profile {
        padding: 0.6rem 1rem;
        font-size: 0.85rem;
    }
    
    .alert-modern {
        padding: 0.75rem 1rem;
        font-size: 0.9rem;
    }
}
</style>
@endsection
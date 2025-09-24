@extends('layouts.app')

@section('title', 'Status do Cadastro')

@section('content')
<div class="mechanic-status-page">
    <div class="container">
        <div class="row justify-content-center min-vh-100 align-items-center">
            <div class="col-lg-5 col-md-7 col-sm-9">
                <div class="status-card-modern">
                    <!-- Header com logo -->
                    <div class="status-header">
                        <img src="{{ asset('logo-mechanic.png') }}" alt="MEchanic" class="status-logo">
                        <h2>MEchanic</h2>
                    </div>
                    
                    <!-- Status visual -->
                    <div class="status-visual">
                        @if($user->status === 'pending')
                            <div class="status-circle pending">
                                <div class="pulse-ring"></div>
                                <i class="fas fa-clock"></i>
                            </div>
                            <h3 class="status-title">Análise em Andamento</h3>
                            <p class="status-subtitle">Seu cadastro está sendo avaliado</p>
                        @elseif($user->status === 'rejected')
                            <div class="status-circle rejected">
                                <i class="fas fa-times"></i>
                            </div>
                            <h3 class="status-title">Cadastro Não Aprovado</h3>
                            <p class="status-subtitle">Entre em contato para mais informações</p>
                        @endif
                    </div>
                    
                    <!-- Informações do usuário -->
                    <div class="user-info">
                        <div class="info-grid">
                            <div class="info-item">
                                <i class="fas fa-user"></i>
                                <div>
                                    <span class="info-label">Nome</span>
                                    <span class="info-value">{{ $user->name }}</span>
                                </div>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-envelope"></i>
                                <div>
                                    <span class="info-label">Email</span>
                                    <span class="info-value">{{ $user->email }}</span>
                                </div>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-calendar"></i>
                                <div>
                                    <span class="info-label">Cadastrado em</span>
                                    <span class="info-value">{{ $user->created_at->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Mensagem de status -->
                    <div class="status-message">
                        @if($user->status === 'pending')
                            <div class="message-box pending">
                                <i class="fas fa-info-circle"></i>
                                <p>Nossa equipe está analisando seu currículo e qualificações. Você receberá um e-mail assim que o processo for concluído.</p>
                            </div>
                        @elseif($user->status === 'rejected')
                            <div class="message-box rejected">
                                <i class="fas fa-exclamation-triangle"></i>
                                <p>Seu cadastro não atendeu aos critérios necessários. Entre em contato conosco para esclarecimentos.</p>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Ações -->
                    <div class="status-actions">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-logout">
                                <i class="fas fa-sign-out-alt"></i>
                                Sair da Conta
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.mechanic-status-page {
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

.status-card-modern {
    background: linear-gradient(145deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
    border: 1px solid var(--primary-gold);
    border-radius: 20px;
    padding: 3rem 2rem;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3), 0 0 20px rgba(255, 215, 0, 0.1);
    backdrop-filter: blur(10px);
    position: relative;
    overflow: hidden;
}

.status-card-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-gold), #ffd700, var(--primary-gold));
}

.status-header {
    text-align: center;
    margin-bottom: 2rem;
}

.status-logo {
    width: 60px;
    height: auto;
    margin-bottom: 1rem;
    filter: drop-shadow(0 4px 8px rgba(255, 215, 0, 0.3));
}

.status-header h2 {
    color: var(--primary-gold);
    font-size: 1.8rem;
    font-weight: 700;
    margin: 0;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.status-visual {
    text-align: center;
    margin-bottom: 2.5rem;
}

.status-circle {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    position: relative;
    font-size: 3rem;
}

.status-circle.pending {
    background: linear-gradient(145deg, #ffd700, #ffed4e);
    color: #1a1a1a;
    box-shadow: 0 10px 20px rgba(255, 215, 0, 0.3);
}

.status-circle.rejected {
    background: linear-gradient(145deg, #dc3545, #ff4757);
    color: white;
    box-shadow: 0 10px 20px rgba(220, 53, 69, 0.3);
}

.pulse-ring {
    position: absolute;
    width: 140px;
    height: 140px;
    border: 3px solid var(--primary-gold);
    border-radius: 50%;
    animation: pulse 2s infinite;
    opacity: 0.6;
}

@keyframes pulse {
    0% { transform: scale(1); opacity: 0.6; }
    50% { transform: scale(1.1); opacity: 0.3; }
    100% { transform: scale(1.2); opacity: 0; }
}

.status-title {
    color: var(--primary-gold);
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.status-subtitle {
    color: var(--text-white);
    opacity: 0.8;
    font-size: 1rem;
}

.user-info {
    margin-bottom: 2rem;
}

.info-grid {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(255, 215, 0, 0.05);
    border-radius: 12px;
    border: 1px solid rgba(255, 215, 0, 0.2);
    transition: all 0.3s ease;
}

.info-item:hover {
    background: rgba(255, 215, 0, 0.1);
    transform: translateY(-2px);
}

.info-item i {
    color: var(--primary-gold);
    font-size: 1.2rem;
    width: 20px;
    text-align: center;
}

.info-item div {
    flex: 1;
}

.info-label {
    display: block;
    color: var(--text-white);
    opacity: 0.7;
    font-size: 0.85rem;
    margin-bottom: 0.25rem;
}

.info-value {
    display: block;
    color: var(--text-white);
    font-weight: 500;
    font-size: 1rem;
}

.status-message {
    margin-bottom: 2rem;
}

.message-box {
    padding: 1.5rem;
    border-radius: 12px;
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.message-box.pending {
    background: rgba(255, 193, 7, 0.1);
    border: 1px solid rgba(255, 193, 7, 0.3);
}

.message-box.rejected {
    background: rgba(220, 53, 69, 0.1);
    border: 1px solid rgba(220, 53, 69, 0.3);
}

.message-box i {
    color: var(--primary-gold);
    font-size: 1.2rem;
    margin-top: 0.2rem;
}

.message-box p {
    color: var(--text-white);
    margin: 0;
    line-height: 1.5;
}

.status-actions {
    text-align: center;
}

.btn-logout {
    background: linear-gradient(145deg, rgba(255, 215, 0, 0.2), rgba(255, 215, 0, 0.1));
    border: 2px solid var(--primary-gold);
    color: var(--primary-gold);
    padding: 0.75rem 2rem;
    border-radius: 50px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-logout:hover {
    background: var(--primary-gold);
    color: var(--primary-black);
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(255, 215, 0, 0.3);
}

@media (max-width: 768px) {
    .status-card-modern {
        padding: 2rem 1.5rem;
        margin: 1rem;
    }
    
    .status-circle {
        width: 100px;
        height: 100px;
        font-size: 2.5rem;
    }
    
    .pulse-ring {
        width: 120px;
        height: 120px;
    }
    
    .status-title {
        font-size: 1.3rem;
    }
    
    .info-item {
        padding: 0.75rem;
    }
}
</style>
@endsection
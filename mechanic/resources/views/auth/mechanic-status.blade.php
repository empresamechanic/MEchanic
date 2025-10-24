@extends('layouts.app')

@section('title', 'Status da Conta')

@section('content')
<div class="status-page">
    <div class="container">
        <div class="status-container">
            <div class="status-card">
                <!-- Header -->
                <div class="status-header">
                    <div class="logo-section">
                        <img src="{{ asset('logo-mechanic.png') }}" alt="MEchanic" class="logo">
                        <h1>MEchanic</h1>
                    </div>
                </div>

                <!-- Status Visual -->
                <div class="status-visual">
                    @if($user->status === 'pending')
                        <div class="status-icon pending">
                            <div class="pulse-ring"></div>
                            <i class="fas fa-clock"></i>
                        </div>
                        <h2>Análise em Andamento</h2>
                        <p class="status-subtitle">Seu cadastro está sendo avaliado pela nossa equipe</p>
                    @elseif($user->status === 'rejected')
                        <div class="status-icon rejected">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <h2>Cadastro Não Aprovado</h2>
                        <p class="status-subtitle">Entre em contato para mais informações</p>
                    @else
                        <div class="status-icon suspended">
                            <i class="fas fa-pause-circle"></i>
                        </div>
                        <h2>Conta Suspensa</h2>
                        <p class="status-subtitle">Sua conta foi temporariamente suspensa</p>
                    @endif
                </div>

                <!-- User Info -->
                <div class="user-info">
                    <div class="info-card">
                        <div class="info-item">
                            <i class="fas fa-user"></i>
                            <div>
                                <span class="label">Nome</span>
                                <span class="value">{{ $user->name }}</span>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <span class="label">Email</span>
                                <span class="value">{{ $user->email }}</span>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-calendar-alt"></i>
                            <div>
                                <span class="label">Cadastrado em</span>
                                <span class="value">{{ $user->created_at->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status Message -->
                <div class="status-message">
                    @if($user->status === 'pending')
                        <div class="message-card pending">
                            <i class="fas fa-info-circle"></i>
                            <div>
                                <h4>Em Análise</h4>
                                <p>Nossa equipe está verificando suas qualificações e documentos. Você receberá um email assim que o processo for concluído.</p>
                            </div>
                        </div>
                    @elseif($user->status === 'rejected')
                        <div class="message-card rejected">
                            <i class="fas fa-exclamation-triangle"></i>
                            <div>
                                <h4>Não Aprovado</h4>
                                <p>Seu cadastro não atendeu aos critérios necessários. Entre em contato conosco para esclarecimentos e orientações.</p>
                            </div>
                        </div>
                    @else
                        <div class="message-card suspended">
                            <i class="fas fa-ban"></i>
                            <div>
                                <h4>Conta Suspensa</h4>
                                <p>Sua conta foi temporariamente suspensa. Entre em contato com o suporte para mais informações.</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Actions -->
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

<style>
.status-page {
    background: linear-gradient(135deg, #000 0%, #1a1a1a 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    padding: 2rem 0;
}

.status-container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 80vh;
}

.status-card {
    background: linear-gradient(145deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 25px;
    padding: 3rem;
    max-width: 500px;
    width: 100%;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5), 0 0 30px rgba(255, 215, 0, 0.1);
    backdrop-filter: blur(15px);
    position: relative;
    overflow: hidden;
}

.status-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #FFD700, #FFA500, #FFD700);
}

.status-header {
    text-align: center;
    margin-bottom: 2.5rem;
}

.logo-section {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1rem;
}

.logo {
    width: 70px;
    height: auto;
    filter: drop-shadow(0 5px 15px rgba(255, 215, 0, 0.4));
}

.status-header h1 {
    color: #FFD700;
    font-size: 2rem;
    font-weight: 700;
    margin: 0;
    text-shadow: 0 3px 6px rgba(0, 0, 0, 0.4);
}

.status-visual {
    text-align: center;
    margin-bottom: 2.5rem;
}

.status-icon {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    position: relative;
    font-size: 3.5rem;
}

.status-icon.pending {
    background: linear-gradient(145deg, #FFD700, #FFA500);
    color: #000;
    box-shadow: 0 15px 30px rgba(255, 215, 0, 0.4);
}

.status-icon.rejected {
    background: linear-gradient(145deg, #dc3545, #c82333);
    color: white;
    box-shadow: 0 15px 30px rgba(220, 53, 69, 0.4);
}

.status-icon.suspended {
    background: linear-gradient(145deg, #6c757d, #5a6268);
    color: white;
    box-shadow: 0 15px 30px rgba(108, 117, 125, 0.4);
}

.pulse-ring {
    position: absolute;
    width: 140px;
    height: 140px;
    border: 3px solid #FFD700;
    border-radius: 50%;
    animation: pulse 2s infinite;
    opacity: 0.7;
}

@keyframes pulse {
    0% { transform: scale(1); opacity: 0.7; }
    50% { transform: scale(1.1); opacity: 0.4; }
    100% { transform: scale(1.2); opacity: 0; }
}

.status-visual h2 {
    color: #FFD700;
    font-size: 1.8rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.status-subtitle {
    color: #fff;
    opacity: 0.8;
    font-size: 1.1rem;
    line-height: 1.4;
}

.user-info {
    margin-bottom: 2rem;
}

.info-card {
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 15px;
    padding: 1.5rem;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.75rem 0;
    border-bottom: 1px solid rgba(255, 215, 0, 0.1);
}

.info-item:last-child {
    border-bottom: none;
}

.info-item i {
    color: #FFD700;
    font-size: 1.2rem;
    width: 20px;
    text-align: center;
}

.info-item div {
    flex: 1;
}

.label {
    display: block;
    color: #fff;
    opacity: 0.7;
    font-size: 0.9rem;
    margin-bottom: 0.25rem;
}

.value {
    display: block;
    color: #fff;
    font-weight: 500;
    font-size: 1rem;
}

.status-message {
    margin-bottom: 2rem;
}

.message-card {
    padding: 1.5rem;
    border-radius: 15px;
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.message-card.pending {
    background: rgba(255, 193, 7, 0.1);
    border: 1px solid rgba(255, 193, 7, 0.3);
}

.message-card.rejected {
    background: rgba(220, 53, 69, 0.1);
    border: 1px solid rgba(220, 53, 69, 0.3);
}

.message-card.suspended {
    background: rgba(108, 117, 125, 0.1);
    border: 1px solid rgba(108, 117, 125, 0.3);
}

.message-card i {
    color: #FFD700;
    font-size: 1.5rem;
    margin-top: 0.25rem;
}

.message-card h4 {
    color: #FFD700;
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0 0 0.5rem 0;
}

.message-card p {
    color: #fff;
    margin: 0;
    line-height: 1.5;
    opacity: 0.9;
}

.status-actions {
    text-align: center;
}

.btn-logout {
    background: linear-gradient(145deg, rgba(255, 215, 0, 0.2), rgba(255, 215, 0, 0.1));
    border: 2px solid #FFD700;
    color: #FFD700;
    padding: 1rem 2.5rem;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
}

.btn-logout:hover {
    background: #FFD700;
    color: #000;
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(255, 215, 0, 0.4);
}

/* Responsividade */
@media (max-width: 768px) {
    .status-page {
        padding: 1rem 0;
    }
    
    .status-card {
        padding: 2rem 1.5rem;
        margin: 1rem;
        border-radius: 20px;
    }
    
    .status-icon {
        width: 100px;
        height: 100px;
        font-size: 3rem;
    }
    
    .pulse-ring {
        width: 120px;
        height: 120px;
    }
    
    .status-visual h2 {
        font-size: 1.5rem;
    }
    
    .status-subtitle {
        font-size: 1rem;
    }
    
    .info-card {
        padding: 1rem;
    }
    
    .message-card {
        padding: 1rem;
        flex-direction: column;
        text-align: center;
        gap: 0.75rem;
    }
    
    .btn-logout {
        padding: 0.875rem 2rem;
        font-size: 0.9rem;
    }
}

@media (max-width: 480px) {
    .status-card {
        padding: 1.5rem 1rem;
    }
    
    .status-header h1 {
        font-size: 1.7rem;
    }
    
    .logo {
        width: 60px;
    }
    
    .status-icon {
        width: 90px;
        height: 90px;
        font-size: 2.5rem;
    }
    
    .pulse-ring {
        width: 110px;
        height: 110px;
    }
}
</style>
@endsection
@extends('layouts.app')

@section('title', 'MEchanic - Sua Oficina Digital')

@section('content')
<div class="modern-home">
    <!-- Hero Section -->
    <section class="hero-modern">
        <div class="hero-background"></div>
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <div class="brand-section">
                            <img src="{{ asset('logo-mechanic.png') }}" alt="MEchanic" class="hero-logo">
                            <h1 class="hero-title">MEchanic</h1>
                            <p class="hero-subtitle">Sua Oficina Digital</p>
                        </div>
                        
                        <div class="hero-description">
                            <h2>Conectando o Futuro Automotivo</h2>
                            <p>A plataforma que revoluciona o atendimento automotivo, conectando clientes e mecânicos de forma inteligente e eficiente.</p>
                        </div>
                        
                        <div class="hero-actions">
                            <a href="{{ route('register.selection') }}" class="btn-modern primary">
                                <i class="fas fa-rocket"></i>
                                Começar Agora
                            </a>
                            <a href="{{ route('login') }}" class="btn-modern secondary">
                                <i class="fas fa-sign-in-alt"></i>
                                Fazer Login
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="hero-visual">
                        <div class="floating-cards">
                            <div class="card-float card-1">
                                <i class="fas fa-tools"></i>
                                <span>Serviços Especializados</span>
                            </div>
                            <div class="card-float card-2">
                                <i class="fas fa-clock"></i>
                                <span>Atendimento 24h</span>
                            </div>
                            <div class="card-float card-3">
                                <i class="fas fa-shield-alt"></i>
                                <span>Garantia Total</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Features Section -->
    <section class="features-modern">
        <div class="container">
            <div class="section-header">
                <h2>Para Quem é o MEchanic?</h2>
                <p>Descubra como nossa plataforma pode transformar sua experiência automotiva</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card-modern client-card">
                        <div class="card-icon">
                            <i class="fas fa-car"></i>
                        </div>
                        <div class="card-content">
                            <h3>Para Clientes</h3>
                            <p>Encontre mecânicos qualificados próximos a você, solicite orçamentos e acompanhe seus serviços em tempo real.</p>
                            <ul class="feature-list">
                                <li><i class="fas fa-check"></i> Busca por localização</li>
                                <li><i class="fas fa-check"></i> Orçamentos online</li>
                                <li><i class="fas fa-check"></i> Acompanhamento em tempo real</li>
                            </ul>
                        </div>
                        <div class="card-action">
                            <a href="{{ route('register.client') }}" class="btn-card">Cadastrar como Cliente</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card-modern mechanic-card">
                        <div class="card-icon">
                            <i class="fas fa-wrench"></i>
                        </div>
                        <div class="card-content">
                            <h3>Para Mecânicos</h3>
                            <p>Expanda seu negócio, gerencie sua agenda e atenda mais clientes com nossa plataforma profissional.</p>
                            <ul class="feature-list">
                                <li><i class="fas fa-check"></i> Gestão de agenda</li>
                                <li><i class="fas fa-check"></i> Mais visibilidade</li>
                                <li><i class="fas fa-check"></i> Crescimento do negócio</li>
                            </ul>
                        </div>
                        <div class="card-action">
                            <a href="{{ route('register.mechanic') }}" class="btn-card">Cadastrar como Mecânico</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-12">
                    <div class="feature-card-modern admin-card">
                        <div class="card-icon">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div class="card-content">
                            <h3>Administração</h3>
                            <p>Painel exclusivo para gerenciar a plataforma, aprovar mecânicos e monitorar todas as atividades.</p>
                            <ul class="feature-list">
                                <li><i class="fas fa-check"></i> Gestão de usuários</li>
                                <li><i class="fas fa-check"></i> Aprovação de mecânicos</li>
                                <li><i class="fas fa-check"></i> Relatórios e estatísticas</li>
                            </ul>
                        </div>
                        <div class="card-action">
                            <span class="access-restricted">Acesso Restrito</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="cta-modern">
        <div class="container">
            <div class="cta-content">
                <h2>Pronto para Revolucionar sua Experiência Automotiva?</h2>
                <p>Junte-se a milhares de usuários que já confiam no MEchanic</p>
                <a href="{{ route('register.selection') }}" class="btn-cta">
                    <i class="fas fa-arrow-right"></i>
                    Começar Gratuitamente
                </a>
            </div>
        </div>
    </section>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Painel do Mecânico')

@section('content')
<div class="mechanic-dashboard">
    <header class="dashboard-header">
        <div class="container-fluid">
            <div class="header-content">
                <div class="brand-section">
                    <img src="{{ asset('logo-mechanic.png') }}" alt="MEchanic" class="logo">
                    <div class="welcome">
                        <h1>Olá, {{ Auth::user()->name }}!</h1>
                        <span class="role">Mecânico Profissional</span>
                    </div>
                </div>
                
                <div class="header-actions">
                    <div class="status online">
                        <span class="dot"></span>
                        Online
                    </div>
                    
                    <div class="dropdown">
                        <button class="profile-btn" data-bs-toggle="dropdown">
                            <div class="avatar">
                                @if(Auth::user()->profile_photo)
                                    <img src="{{ asset(Auth::user()->profile_photo) }}" alt="Perfil">
                                @else
                                    <i class="fas fa-user"></i>
                                @endif
                            </div>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('profile.show') }}">
                                <i class="fas fa-user-edit"></i> Perfil
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt"></i> Sair
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container-fluid">
        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon earnings">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="stat-content">
                    <h3 id="totalEarnings">R$ 0,00</h3>
                    <p>Ganhos do Mês</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon calls">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-content">
                    <h3 id="pendingCalls">0</h3>
                    <p>Chamados Pendentes</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon services">
                    <i class="fas fa-tools"></i>
                </div>
                <div class="stat-content">
                    <h3 id="servicesCount">9</h3>
                    <p>Serviços Cadastrados</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon rating">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-content">
                    <h3 id="mechanicRating">0.0</h3>
                    <p>Avaliação Média</p>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="dashboard-grid">
            <!-- Services -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h2><i class="fas fa-cogs"></i> Meus Serviços</h2>
                    <button class="add-btn" onclick="showServiceModal()">
                        <i class="fas fa-plus"></i> Novo
                    </button>
                </div>
                <div class="card-content">
                    <div id="servicesContainer">
                        <div class="services-grid">
                            <div class="service-card" style="animation-delay: 0s">
                                <div class="service-status"><div class="status-indicator active"></div></div>
                                <div class="service-icon"><i class="fas fa-cogs"></i></div>
                                <div class="service-content">
                                    <h4>Revisão Completa do Motor</h4>
                                    <p>Revisão completa com diagnóstico e ajustes</p>
                                    <div class="service-footer">
                                        <div class="price-section">
                                            <span class="price-label">Preço</span>
                                            <div class="price-value">R$ 450,00</div>
                                        </div>
                                        <div class="service-actions">
                                            <button class="edit-price-btn" onclick="editServicePrice(1, 'Revisão Completa do Motor', 450.00)">
                                                <i class="fas fa-edit"></i><span>Editar</span>
                                            </button>
                                            <button class="delete-service-btn" onclick="deleteService(1, 'Revisão Completa do Motor')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="service-card" style="animation-delay: 0.1s">
                                <div class="service-status"><div class="status-indicator active"></div></div>
                                <div class="service-icon"><i class="fas fa-cog"></i></div>
                                <div class="service-content">
                                    <h4>Troca de Embreagem</h4>
                                    <p>Substituição completa do sistema de embreagem</p>
                                    <div class="service-footer">
                                        <div class="price-section">
                                            <span class="price-label">Preço</span>
                                            <div class="price-value">R$ 380,00</div>
                                        </div>
                                        <div class="service-actions">
                                            <button class="edit-price-btn" onclick="editServicePrice(2, 'Troca de Embreagem', 380.00)">
                                                <i class="fas fa-edit"></i><span>Editar</span>
                                            </button>
                                            <button class="delete-service-btn" onclick="deleteService(2, 'Troca de Embreagem')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="service-card" style="animation-delay: 0.2s">
                                <div class="service-status"><div class="status-indicator active"></div></div>
                                <div class="service-icon"><i class="fas fa-cogs"></i></div>
                                <div class="service-content">
                                    <h4>Reparo de Câmbio Automático</h4>
                                    <p>Reparo especializado em câmbio automático</p>
                                    <div class="service-footer">
                                        <div class="price-section">
                                            <span class="price-label">Preço</span>
                                            <div class="price-value">R$ 650,00</div>
                                        </div>
                                        <div class="service-actions">
                                            <button class="edit-price-btn" onclick="editServicePrice(3, 'Reparo de Câmbio Automático', 650.00)">
                                                <i class="fas fa-edit"></i><span>Editar</span>
                                            </button>
                                            <button class="delete-service-btn" onclick="deleteService(3, 'Reparo de Câmbio Automático')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="service-card" style="animation-delay: 0.3s">
                                <div class="service-status"><div class="status-indicator active"></div></div>
                                <div class="service-icon"><i class="fas fa-steering-wheel"></i></div>
                                <div class="service-content">
                                    <h4>Alinhamento e Balanceamento</h4>
                                    <p>Alinhamento de direção e balanceamento de rodas</p>
                                    <div class="service-footer">
                                        <div class="price-section">
                                            <span class="price-label">Preço</span>
                                            <div class="price-value">R$ 85,00</div>
                                        </div>
                                        <div class="service-actions">
                                            <button class="edit-price-btn" onclick="editServicePrice(4, 'Alinhamento e Balanceamento', 85.00)">
                                                <i class="fas fa-edit"></i><span>Editar</span>
                                            </button>
                                            <button class="delete-service-btn" onclick="deleteService(4, 'Alinhamento e Balanceamento')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="service-card" style="animation-delay: 0.4s">
                                <div class="service-status"><div class="status-indicator active"></div></div>
                                <div class="service-icon"><i class="fas fa-circle"></i></div>
                                <div class="service-content">
                                    <h4>Troca de Pastilhas e Discos</h4>
                                    <p>Substituição do sistema de freios</p>
                                    <div class="service-footer">
                                        <div class="price-section">
                                            <span class="price-label">Preço</span>
                                            <div class="price-value">R$ 220,00</div>
                                        </div>
                                        <div class="service-actions">
                                            <button class="edit-price-btn" onclick="editServicePrice(5, 'Troca de Pastilhas e Discos', 220.00)">
                                                <i class="fas fa-edit"></i><span>Editar</span>
                                            </button>
                                            <button class="delete-service-btn" onclick="deleteService(5, 'Troca de Pastilhas e Discos')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="service-card" style="animation-delay: 0.5s">
                                <div class="service-status"><div class="status-indicator active"></div></div>
                                <div class="service-icon"><i class="fas fa-wrench"></i></div>
                                <div class="service-content">
                                    <h4>Reparo de Suspensão Completa</h4>
                                    <p>Reparo completo do sistema de suspensão</p>
                                    <div class="service-footer">
                                        <div class="price-section">
                                            <span class="price-label">Preço</span>
                                            <div class="price-value">R$ 320,00</div>
                                        </div>
                                        <div class="service-actions">
                                            <button class="edit-price-btn" onclick="editServicePrice(6, 'Reparo de Suspensão Completa', 320.00)">
                                                <i class="fas fa-edit"></i><span>Editar</span>
                                            </button>
                                            <button class="delete-service-btn" onclick="deleteService(6, 'Reparo de Suspensão Completa')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="service-card" style="animation-delay: 0.6s">
                                <div class="service-status"><div class="status-indicator active"></div></div>
                                <div class="service-icon"><i class="fas fa-laptop"></i></div>
                                <div class="service-content">
                                    <h4>Diagnóstico Eletrônico</h4>
                                    <p>Diagnóstico computadorizado completo</p>
                                    <div class="service-footer">
                                        <div class="price-section">
                                            <span class="price-label">Preço</span>
                                            <div class="price-value">R$ 120,00</div>
                                        </div>
                                        <div class="service-actions">
                                            <button class="edit-price-btn" onclick="editServicePrice(7, 'Diagnóstico Eletrônico', 120.00)">
                                                <i class="fas fa-edit"></i><span>Editar</span>
                                            </button>
                                            <button class="delete-service-btn" onclick="deleteService(7, 'Diagnóstico Eletrônico')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="service-card" style="animation-delay: 0.7s">
                                <div class="service-status"><div class="status-indicator active"></div></div>
                                <div class="service-icon"><i class="fas fa-oil-can"></i></div>
                                <div class="service-content">
                                    <h4>Troca de Óleo e Filtros</h4>
                                    <p>Troca de óleo do motor e filtros</p>
                                    <div class="service-footer">
                                        <div class="price-section">
                                            <span class="price-label">Preço</span>
                                            <div class="price-value">R$ 95,00</div>
                                        </div>
                                        <div class="service-actions">
                                            <button class="edit-price-btn" onclick="editServicePrice(8, 'Troca de Óleo e Filtros', 95.00)">
                                                <i class="fas fa-edit"></i><span>Editar</span>
                                            </button>
                                            <button class="delete-service-btn" onclick="deleteService(8, 'Troca de Óleo e Filtros')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="service-card" style="animation-delay: 0.8s">
                                <div class="service-status"><div class="status-indicator active"></div></div>
                                <div class="service-icon"><i class="fas fa-bolt"></i></div>
                                <div class="service-content">
                                    <h4>Reparo do Sistema Elétrico</h4>
                                    <p>Reparo completo do sistema elétrico</p>
                                    <div class="service-footer">
                                        <div class="price-section">
                                            <span class="price-label">Preço</span>
                                            <div class="price-value">R$ 280,00</div>
                                        </div>
                                        <div class="service-actions">
                                            <button class="edit-price-btn" onclick="editServicePrice(9, 'Reparo do Sistema Elétrico', 280.00)">
                                                <i class="fas fa-edit"></i><span>Editar</span>
                                            </button>
                                            <button class="delete-service-btn" onclick="deleteService(9, 'Reparo do Sistema Elétrico')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Emergency Calls -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h2><i class="fas fa-ambulance"></i> Chamados de Emergência</h2>
                    <button class="refresh-btn" onclick="loadEmergencyCalls()">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
                <div class="card-content">
                    <div id="emergencyCallsContainer">
                        <div class="empty-state"><i class="fas fa-check-circle"></i><p>Nenhum chamado pendente</p></div>
                    </div>
                </div>
            </div>

            <!-- Chat -->
            <div class="dashboard-card chat-card">
                <div class="card-header">
                    <h2><i class="fas fa-comments"></i> Chat com Clientes</h2>
                    <button class="refresh-btn" onclick="window.location.reload()">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
                <div class="card-content">
                    <div class="chat-interface">
                        <div class="clients-sidebar">
                            <div class="clients-header">
                                <h4>Clientes Ativos</h4>
                                <span class="count" id="chatClientsCount">{{ $clients->count() }}</span>
                            </div>
                            <div id="chatClientsList">
                                @if($clients->count() > 0)
                                    @foreach($clients as $client)
                                        <div class="client-item" onclick="openChat({{ $client->id }}, '{{ $client->name }}')">
                                            <div class="client-avatar">{{ strtoupper(substr($client->name, 0, 1)) }}</div>
                                            <div class="client-info">
                                                <h5>{{ $client->name }}</h5>
                                                <p><i class="fas fa-car"></i> {{ $client->car_model ?? 'Não informado' }}</p>
                                                <small><i class="fas fa-check-circle"></i> Chamado aceito</small>
                                            </div>
                                            <div class="status-dot online"></div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="empty-state">
                                        <i class="fas fa-users"></i>
                                        <p>Nenhum cliente ativo</p>
                                        <small>Aceite chamados para conversar</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <div class="chat-area" id="chatArea">
                            <div class="chat-placeholder">
                                <i class="fas fa-comments"></i>
                                <h3>Selecione um cliente</h3>
                                <p>Aceite um chamado para conversar com clientes</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Service Modal -->
<div class="modal fade" id="serviceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Novo Serviço</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="serviceForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nome do Serviço</label>
                        <input type="text" class="form-control" id="serviceName" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descrição</label>
                        <textarea class="form-control" id="serviceDescription" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Preço (R$)</label>
                        <input type="number" class="form-control" id="servicePrice" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ícone</label>
                        <select class="form-control" id="serviceIcon" required>
                            <option value="fas fa-wrench">🔧 Chave</option>
                            <option value="fas fa-car">🚗 Carro</option>
                            <option value="fas fa-cog">⚙️ Engrenagem</option>
                            <option value="fas fa-bolt">⚡ Elétrica</option>
                            <option value="fas fa-oil-can">🛢️ Óleo</option>
                            <option value="fas fa-battery-full">🔋 Bateria</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let currentServiceId = null;
let currentClientId = null;

document.addEventListener('DOMContentLoaded', function() {
    initDashboard();
    startTimeUpdater();
});



function makeRequest(url, options = {}) {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    
    const defaultOptions = {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            ...(token && { 'X-CSRF-TOKEN': token }),
            ...(options.method === 'POST' || options.method === 'PUT' ? { 'Content-Type': 'application/json' } : {}),
            ...options.headers
        },
        credentials: 'same-origin'
    };
    
    return fetch(url, { ...defaultOptions, ...options });
}

function initDashboard() {
    loadEmergencyCalls();
    loadEarnings();
    loadMechanicRating();
    
    setInterval(() => {
        loadEmergencyCalls();
        loadMechanicRating();
    }, 30000);
}



async function testConnection() {
    try {
        console.log('Testando conexão...');
        
        // Teste simples
        const simpleTest = await fetch('/test-simple');
        console.log('Teste simples:', simpleTest.status, await simpleTest.text());
        
        // Teste de autenticação
        const authTest = await makeRequest('/api/test-auth');
        console.log('Teste auth:', authTest.status, await authTest.text());
        
    } catch (error) {
        console.error('Erro nos testes:', error);
    }
}

async function loadEmergencyCalls() {
    try {
        const response = await makeRequest('/api/emergency-calls');
        if (!response.ok) throw new Error('Erro na requisição');
        
        const calls = await response.json();
        document.getElementById('pendingCalls').textContent = calls.length;
        
        const container = document.getElementById('emergencyCallsContainer');
        if (calls.length === 0) {
            container.innerHTML = '<div class="empty-state"><i class="fas fa-check-circle"></i><p>Nenhum chamado pendente</p></div>';
            return;
        }
        
        container.innerHTML = calls.map(call => `
            <div class="emergency-card ${call.urgency}">
                <div class="emergency-header">
                    <span class="urgency ${call.urgency}">${call.urgency.toUpperCase()}</span>
                    <span class="time">${call.created_at}</span>
                </div>
                <h4>${call.title}</h4>
                <p>${call.description}</p>
                <div class="client-info">
                    <span><i class="fas fa-user"></i> ${call.client_name}</span>
                    <span><i class="fas fa-car"></i> ${call.client_car || 'Não informado'}</span>
                </div>
                <button class="accept-btn" onclick="acceptCall(${call.id})">
                    <i class="fas fa-check"></i> Aceitar
                </button>
            </div>
        `).join('');
    } catch (error) {
        console.error('Erro ao carregar chamados:', error);
        document.getElementById('emergencyCallsContainer').innerHTML = `<div class="error-state">Erro: ${error.message}</div>`;
    }
}

async function loadServices() {
    try {
        const response = await makeRequest('/api/mechanic-services');
        if (!response.ok) throw new Error('Erro na requisição');
        
        const services = await response.json();
        document.getElementById('servicesCount').textContent = services.length;
        
        const container = document.getElementById('servicesContainer');
        if (services.length === 0) {
            container.innerHTML = '<div class="empty-state"><i class="fas fa-plus-circle"></i><p>Nenhum serviço cadastrado</p><button class="btn btn-primary" onclick="showServiceModal()">Adicionar Serviço</button></div>';
            return;
        }
        
        container.innerHTML = `
            <div class="services-grid">
                ${services.map((service, index) => `
                    <div class="service-card" style="animation-delay: ${index * 0.1}s">
                        <div class="service-status">
                            <div class="status-indicator active"></div>
                        </div>
                        <div class="service-icon">
                            <i class="${service.icon}"></i>
                        </div>
                        <div class="service-content">
                            <h4>${service.name}</h4>
                            <p>${service.description || 'Serviço profissional especializado'}</p>
                            <div class="service-footer">
                                <div class="price-section">
                                    <span class="price-label">Preço</span>
                                    <div class="price-value">R$ ${parseFloat(service.price).toFixed(2).replace('.', ',')}</div>
                                </div>
                                <div class="service-actions">
                                    <button class="edit-price-btn" onclick="editServicePrice(${service.id}, '${service.name}', ${service.price})">
                                        <i class="fas fa-edit"></i>
                                        <span>Editar</span>
                                    </button>
                                    <button class="delete-service-btn" onclick="deleteService(${service.id}, '${service.name}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `).join('')}
            </div>
        `;
    } catch (error) {
        console.error('Erro ao carregar serviços:', error);
        document.getElementById('servicesContainer').innerHTML = `<div class="error-state">Erro: ${error.message}</div>`;
    }
}



async function loadEarnings() {
    try {
        const response = await makeRequest('/api/earnings');
        if (!response.ok) throw new Error('Erro na requisição');
        
        const data = await response.json();
        document.getElementById('totalEarnings').textContent = 
            `R$ ${data.monthly_earnings.toFixed(2).replace('.', ',')}`;
    } catch (error) {
        console.error('Erro ao carregar ganhos:', error);
        document.getElementById('totalEarnings').textContent = 'R$ 0,00';
    }
}

async function loadMechanicRating() {
    try {
        const response = await makeRequest('/api/mechanic-rating');
        if (!response.ok) throw new Error('Erro na requisição');
        
        const data = await response.json();
        document.getElementById('mechanicRating').textContent = data.average_rating.toFixed(1);
    } catch (error) {
        console.error('Erro ao carregar avaliação:', error);
        document.getElementById('mechanicRating').textContent = '0.0';
    }
}

async function acceptCall(callId) {
    try {
        const response = await makeRequest(`/api/accept-call/${callId}`, {
            method: 'POST'
        });
        
        if (response.ok) {
            const result = await response.json();
            showNotification(result.message || 'Chamado aceito com sucesso!', 'success');
            
            // Recarregar todas as seções relevantes
            await loadEmergencyCalls();
            
            // Recarregar a página para atualizar a lista de clientes
            setTimeout(() => {
                window.location.reload();
            }, 1000);
            
            // Mostrar notificação adicional sobre o novo cliente
            if (result.client) {
                setTimeout(() => {
                    showNotification(`💬 ${result.client.name} agora está disponível para chat`, 'info');
                }, 1500);
            }
        } else {
            const error = await response.json();
            showNotification(error.error || 'Erro ao aceitar chamado', 'error');
        }
    } catch (error) {
        console.error('Erro ao aceitar chamado:', error);
        showNotification('Erro ao aceitar chamado', 'error');
    }
}

function showServiceModal(serviceId = null) {
    currentServiceId = serviceId;
    const modal = new bootstrap.Modal(document.getElementById('serviceModal'));
    
    if (serviceId) {
        document.querySelector('.modal-title').textContent = 'Editar Serviço';
        loadServiceData(serviceId);
    } else {
        document.querySelector('.modal-title').textContent = 'Novo Serviço';
        document.getElementById('serviceForm').reset();
    }
    
    modal.show();
}

async function loadServiceData(serviceId) {
    try {
        const response = await makeRequest('/api/mechanic-services');
        const services = await response.json();
        const service = services.find(s => s.id == serviceId);
        
        if (service) {
            document.getElementById('serviceName').value = service.name;
            document.getElementById('serviceDescription').value = service.description || '';
            document.getElementById('servicePrice').value = service.price;
            document.getElementById('serviceIcon').value = service.icon;
        }
    } catch (error) {
        console.error('Erro ao carregar dados do serviço:', error);
    }
}

document.getElementById('serviceForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const data = {
        name: document.getElementById('serviceName').value,
        description: document.getElementById('serviceDescription').value,
        price: document.getElementById('servicePrice').value,
        icon: document.getElementById('serviceIcon').value
    };
    
    try {
        const url = currentServiceId ? `/api/mechanic-services/${currentServiceId}` : '/api/mechanic-services';
        const method = currentServiceId ? 'PUT' : 'POST';
        
        const response = await makeRequest(url, {
            method: method,
            body: JSON.stringify(data)
        });
        
        if (response.ok) {
            showNotification(currentServiceId ? 'Serviço atualizado!' : 'Serviço criado!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('serviceModal')).hide();
            loadServices();
        }
    } catch (error) {
        console.error('Erro ao salvar serviço:', error);
        showNotification('Erro ao salvar serviço', 'error');
    }
});

function editService(serviceId) {
    showServiceModal(serviceId);
}

function editServicePrice(serviceId, serviceName, currentPrice) {
    const newPrice = prompt(`Editar preço do serviço "${serviceName}":\n\nPreço atual: R$ ${currentPrice.toFixed(2).replace('.', ',')}\n\nNovo preço (apenas números):`, currentPrice.toFixed(2));
    
    if (newPrice === null || newPrice === '') return;
    
    const price = parseFloat(newPrice.replace(',', '.'));
    
    if (isNaN(price) || price < 0) {
        showNotification('Preço inválido', 'error');
        return;
    }
    
    updateServicePrice(serviceId, price);
}

async function updateServicePrice(serviceId, price) {
    try {
        const response = await makeRequest(`/api/mechanic-services/${serviceId}`, {
            method: 'PUT',
            body: JSON.stringify({
                price: price
            })
        });
        
        if (response.ok) {
            showNotification('Preço atualizado com sucesso!', 'success');
            loadServices();
        } else {
            showNotification('Erro ao atualizar preço', 'error');
        }
    } catch (error) {
        console.error('Erro:', error);
        showNotification('Erro ao atualizar preço', 'error');
    }
}

function deleteService(serviceId, serviceName) {
    if (!confirm(`Tem certeza que deseja excluir o serviço "${serviceName}"?\n\nEsta ação não pode ser desfeita.`)) {
        return;
    }
    
    removeService(serviceId);
}

async function removeService(serviceId) {
    try {
        const response = await makeRequest(`/api/mechanic-services/${serviceId}`, {
            method: 'DELETE'
        });
        
        if (response.ok) {
            showNotification('Serviço excluído com sucesso!', 'success');
            loadServices();
        } else {
            showNotification('Erro ao excluir serviço', 'error');
        }
    } catch (error) {
        console.error('Erro:', error);
        showNotification('Erro ao excluir serviço', 'error');
    }
}

async function openChat(clientId, clientName) {
    currentClientId = clientId;
    
    const chatArea = document.getElementById('chatArea');
    chatArea.innerHTML = `
        <div class="chat-header">
            <div class="client-info">
                <div class="client-avatar">${clientName.charAt(0)}</div>
                <div>
                    <h4>${clientName}</h4>
                    <span class="status">Online</span>
                </div>
            </div>
            <div class="chat-actions">
                <button class="profile-btn" onclick="openClientProfile(${clientId})" title="Ver perfil do cliente">
                    <i class="fas fa-user"></i>
                </button>
                <button class="close-chat" onclick="closeChat()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        
        <div class="messages-area" id="messagesArea">
            <div class="loading">Carregando mensagens...</div>
        </div>
        
        <div class="message-input">
            <form onsubmit="sendChatMessage(event)">
                <div class="input-group">
                    <input type="text" id="messageInput" placeholder="Digite sua mensagem..." required>
                    <button type="submit">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </form>
        </div>
    `;
    
    loadChatMessages(clientId);
}

async function loadChatMessages(clientId) {
    try {
        const response = await makeRequest(`/api/chat-messages/${clientId}`);
        
        if (!response.ok) {
            throw new Error(`Erro ${response.status}`);
        }
        
        const messages = await response.json();
        
        const container = document.getElementById('messagesArea');
        if (!container) return;
        
        if (!Array.isArray(messages) || messages.length === 0) {
            container.innerHTML = '<div class="empty-messages"><p>Nenhuma mensagem ainda</p><small>Inicie a conversa</small></div>';
            return;
        }
        
        container.innerHTML = messages.map(message => `
            <div class="message ${message.is_mine ? 'sent' : 'received'}">
                <div class="message-content">
                    <p>${message.content}</p>
                    <span class="time" data-time="${message.created_at}">${formatRealTime(message.created_at)}</span>
                </div>
            </div>
        `).join('');
        
        container.scrollTop = container.scrollHeight;
        
        // Garantir que o scroll funcione
        setTimeout(() => {
            container.scrollTop = container.scrollHeight;
        }, 100);
    } catch (error) {
        console.error('Erro ao carregar mensagens:', error);
        const container = document.getElementById('messagesArea');
        if (container) {
            container.innerHTML = '<div class="error-state">Erro ao carregar mensagens</div>';
        }
    }
}

async function sendChatMessage(event) {
    event.preventDefault();
    
    const input = document.getElementById('messageInput');
    const content = input.value.trim();
    if (!content) return;
    
    try {
        const response = await makeRequest('/api/chat-messages', {
            method: 'POST',
            body: JSON.stringify({
                receiver_id: currentClientId,
                content: content
            })
        });
        
        if (response.ok) {
            input.value = '';
            loadChatMessages(currentClientId);
        } else {
            showNotification('Erro ao enviar mensagem', 'error');
        }
    } catch (error) {
        console.error('Erro ao enviar mensagem:', error);
        showNotification('Erro ao enviar mensagem', 'error');
    }
}

function closeChat() {
    currentClientId = null;
    document.getElementById('chatArea').innerHTML = `
        <div class="chat-placeholder">
            <i class="fas fa-comments"></i>
            <h3>Selecione um cliente</h3>
            <p>Aceite um chamado para conversar com clientes</p>
        </div>
    `;
}

function openClientProfile(clientId) {
    window.open(`/mechanic/client-profile/${clientId}`, '_blank');
}

function formatRealTime(dateString) {
    if (!dateString) {
        return new Date().toLocaleTimeString('pt-BR', { 
            hour: '2-digit', 
            minute: '2-digit' 
        });
    }
    
    const date = new Date(dateString);
    
    // Verificar se a data é válida
    if (isNaN(date.getTime())) {
        return new Date().toLocaleTimeString('pt-BR', { 
            hour: '2-digit', 
            minute: '2-digit' 
        });
    }
    
    const now = new Date();
    
    // Se for hoje, mostrar apenas a hora
    if (date.toDateString() === now.toDateString()) {
        return date.toLocaleTimeString('pt-BR', { 
            hour: '2-digit', 
            minute: '2-digit' 
        });
    }
    
    // Se for ontem
    const yesterday = new Date(now);
    yesterday.setDate(yesterday.getDate() - 1);
    if (date.toDateString() === yesterday.toDateString()) {
        return 'Ontem ' + date.toLocaleTimeString('pt-BR', { 
            hour: '2-digit', 
            minute: '2-digit' 
        });
    }
    
    // Para datas mais antigas, mostrar data e hora
    return date.toLocaleDateString('pt-BR', {
        day: '2-digit',
        month: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function startTimeUpdater() {
    // Atualizar horários a cada minuto
    setInterval(() => {
        const timeElements = document.querySelectorAll('.time');
        timeElements.forEach(element => {
            const originalTime = element.getAttribute('data-time');
            if (originalTime) {
                element.textContent = formatRealTime(originalTime);
            }
        });
    }, 60000); // 1 minuto
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}"></i>
        <span>${message}</span>
    `;
    
    document.body.appendChild(notification);
    setTimeout(() => notification.classList.add('show'), 10);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Função para debug manual
window.debugChatClients = function() {
    console.log('Debug manual dos clientes do chat');
    loadChatClients();
};

window.testAuth = function() {
    console.log('Testando autenticação');
    testConnection();
};
</script>

<style>
.mechanic-dashboard {
    background: linear-gradient(135deg, #000 0%, #1a1a1a 100%);
    min-height: 100vh;
    color: #fff;
}

.dashboard-header {
    background: linear-gradient(145deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
    border-bottom: 2px solid rgba(255, 215, 0, 0.3);
    padding: 1.5rem 0;
    position: sticky;
    top: 0;
    z-index: 100;
    backdrop-filter: blur(10px);
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.brand-section {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.logo {
    width: 80px;
    height: 80px;
    object-fit: contain;
}

.welcome h1 {
    color: #FFD700;
    font-size: 1.8rem;
    font-weight: 700;
    margin: 0;
}

.role {
    background: linear-gradient(45deg, #FFD700, #FFA500);
    color: #000;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 2rem;
}

.status {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(40, 167, 69, 0.1);
    border: 1px solid rgba(40, 167, 69, 0.3);
    border-radius: 20px;
    padding: 0.5rem 1rem;
    color: #28a745;
}

.dot {
    width: 8px;
    height: 8px;
    background: #28a745;
    border-radius: 50%;
    animation: pulse 2s infinite;
}

.profile-btn {
    background: none;
    border: none;
    cursor: pointer;
}

.avatar {
    width: 50px;
    height: 50px;
    background: linear-gradient(45deg, #FFD700, #FFA500);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
    overflow: hidden;
}

.avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin: 2rem 0;
}

.stat-card {
    background: linear-gradient(145deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 15px;
    padding: 2rem;
    display: flex;
    align-items: center;
    gap: 1.5rem;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(255, 215, 0, 0.2);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.stat-icon.earnings {
    background: linear-gradient(45deg, #FFD700, #FFA500);
    color: #000;
}

.stat-icon.calls {
    background: linear-gradient(45deg, #dc3545, #c82333);
    color: white;
}

.stat-icon.services {
    background: linear-gradient(45deg, #007bff, #0056b3);
    color: white;
}

.stat-icon.rating {
    background: linear-gradient(45deg, #ffc107, #e0a800);
    color: #000;
}

.stat-content h3 {
    color: #FFD700;
    font-size: 1.8rem;
    font-weight: 700;
    margin: 0;
}

.stat-content p {
    color: #fff;
    opacity: 0.8;
    margin: 0;
}

.dashboard-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    grid-template-rows: auto auto;
    gap: 2rem;
    margin-bottom: 2rem;
}

.dashboard-card {
    background: linear-gradient(145deg, rgba(255, 215, 0, 0.08), rgba(255, 215, 0, 0.03));
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 20px;
    overflow: hidden;
}

.chat-card {
    grid-column: 1 / -1;
    min-height: 500px;
}

.card-header {
    background: rgba(255, 215, 0, 0.1);
    padding: 1.5rem;
    border-bottom: 1px solid rgba(255, 215, 0, 0.2);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-header h2 {
    color: #FFD700;
    font-size: 1.3rem;
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.refresh-btn, .add-btn {
    background: linear-gradient(45deg, #FFD700, #FFA500);
    color: #000;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.refresh-btn:hover, .add-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
}

.card-content {
    padding: 1.5rem;
}

.loading, .empty-state, .error-state {
    text-align: center;
    padding: 2rem;
    color: #fff;
    opacity: 0.7;
}

.empty-state i {
    font-size: 3rem;
    color: #FFD700;
    margin-bottom: 1rem;
}

.error-state {
    color: #dc3545;
}

.emergency-card {
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 10px;
    padding: 1.5rem;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
}

.emergency-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.emergency-card.high {
    border-color: #dc3545;
    background: rgba(220, 53, 69, 0.05);
}

.emergency-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.urgency {
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: bold;
}

.urgency.high {
    background: #dc3545;
    color: white;
}

.urgency.medium {
    background: #ffc107;
    color: #000;
}

.urgency.low {
    background: #28a745;
    color: white;
}

.time {
    color: #fff;
    opacity: 0.7;
    font-size: 0.9rem;
}

.emergency-card h4 {
    color: #FFD700;
    margin-bottom: 0.5rem;
}

.emergency-card p {
    color: #fff;
    opacity: 0.9;
    margin-bottom: 1rem;
}

.client-info {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
}

.client-info span {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #fff;
    opacity: 0.8;
    font-size: 0.9rem;
}

.client-info i {
    color: #FFD700;
}

.accept-btn {
    width: 100%;
    background: linear-gradient(45deg, #28a745, #1e7e34);
    color: white;
    border: none;
    padding: 0.75rem;
    border-radius: 20px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.accept-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
}

@media (max-width: 1200px) {
    .services-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .services-grid {
        grid-template-columns: 1fr;
    }
}

.service-card {
    position: relative;
    background: rgba(0, 0, 0, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 20px;
    padding: 0;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    animation: slideInUp 0.6s ease-out forwards;
    opacity: 0;
    transform: translateY(30px);
}

@keyframes slideInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.service-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px rgba(255, 215, 0, 0.3);
    border-color: #FFD700;
}

.service-status {
    position: absolute;
    top: 1rem;
    right: 1rem;
    z-index: 2;
}

.status-indicator {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #10b981;
    box-shadow: 0 0 10px rgba(16, 185, 129, 0.5);
    animation: pulse-status 2s infinite;
}

@keyframes pulse-status {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.7; transform: scale(1.1); }
}

.service-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #FFD700, #FFA500);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
    font-size: 2rem;
    margin: 2rem auto 1.5rem;
    box-shadow: 0 8px 25px rgba(255, 215, 0, 0.4);
    position: relative;
}

.service-icon::before {
    content: '';
    position: absolute;
    top: -2px;
    left: -2px;
    right: -2px;
    bottom: -2px;
    background: linear-gradient(135deg, #FFD700, #FFA500, #FFD700);
    border-radius: 22px;
    z-index: -1;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.service-card:hover .service-icon::before {
    opacity: 1;
    animation: rotate 2s linear infinite;
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.service-content {
    padding: 0 2rem 2rem;
    text-align: center;
}

.service-content h4 {
    color: #FFD700;
    margin: 0 0 1rem 0;
    font-size: 1.2rem;
    font-weight: 700;
    line-height: 1.3;
}

.service-content p {
    color: #fff;
    opacity: 0.8;
    margin: 0 0 2rem 0;
    font-size: 0.9rem;
    line-height: 1.5;
}

.service-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem;
    background: rgba(255, 215, 0, 0.05);
    border-top: 1px solid rgba(255, 215, 0, 0.2);
    margin: 0 -2rem -2rem;
}

.service-actions {
    display: flex;
    gap: 0.5rem;
    align-items: center;
}

.price-section {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}

.price-label {
    color: #fff;
    opacity: 0.7;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.25rem;
}

.price-value {
    color: #FFD700;
    font-size: 1.4rem;
    font-weight: 700;
}

.edit-price-btn {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.25rem;
    background: linear-gradient(135deg, #FFD700, #FFA500);
    color: #000;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.9rem;
}

.edit-price-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 215, 0, 0.4);
}

.edit-price-btn i {
    font-size: 0.8rem;
}

.delete-service-btn {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.delete-service-btn:hover {
    transform: translateY(-2px) scale(1.1);
    box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
}

@media (max-width: 768px) {
    .services-grid {
        grid-template-columns: 1fr;
    }
    
    .service-footer {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .edit-price-btn {
        width: 100%;
        justify-content: center;
    }
    
    .service-icon {
        width: 60px;
        height: 60px;
        font-size: 1.5rem;
    }
}

@media (max-width: 480px) {
    .service-content {
        padding: 0 1.5rem 1.5rem;
    }
    
    .service-content h4 {
        font-size: 1.1rem;
    }
    
    .service-footer {
        padding: 1rem;
        margin: 0 -1.5rem -1.5rem;
    }
}

.chat-interface {
    display: grid;
    grid-template-columns: 320px 1fr;
    height: 600px;
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.chat-area {
    display: flex;
    flex-direction: column;
    height: 100%;
    overflow: hidden;
}

.clients-sidebar {
    background: rgba(255, 215, 0, 0.03);
    border-right: 1px solid rgba(255, 215, 0, 0.2);
    display: flex;
    flex-direction: column;
}

.clients-header {
    padding: 1rem;
    border-bottom: 1px solid rgba(255, 215, 0, 0.2);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.clients-header h4 {
    color: #FFD700;
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
}

.count {
    background: linear-gradient(45deg, #FFD700, #FFA500);
    color: #000;
    padding: 0.25rem 0.5rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: bold;
    min-width: 20px;
    text-align: center;
    animation: pulse 2s infinite;
}

.client-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    border-radius: 12px;
    margin: 0.5rem;
    position: relative;
    border: 1px solid rgba(255, 215, 0, 0.1);
    background: rgba(255, 215, 0, 0.02);
}

.client-item::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 3px;
    background: linear-gradient(180deg, #FFD700, #FFA500);
    transform: scaleY(0);
    transition: transform 0.3s ease;
    border-radius: 0 3px 3px 0;
}

.client-item:hover {
    background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
    transform: translateX(3px);
    box-shadow: 0 4px 15px rgba(255, 215, 0, 0.2);
    border-color: rgba(255, 215, 0, 0.3);
}

.client-item:hover::before {
    transform: scaleY(1);
}

.client-avatar {
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, #007bff, #0056b3);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 1.1rem;
    flex-shrink: 0;
    box-shadow: 0 2px 8px rgba(0, 123, 255, 0.3);
}

.client-info {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.client-info h5 {
    color: #FFD700;
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.client-info p {
    color: #fff;
    opacity: 0.8;
    margin: 0;
    font-size: 0.75rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.client-info small {
    color: #28a745;
    font-size: 0.75rem;
    display: flex;
    align-items: center;
    gap: 0.25rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.status-dot {
    width: 10px;
    height: 10px;
    background: #10b981;
    border-radius: 50%;
    flex-shrink: 0;
    box-shadow: 0 0 6px rgba(16, 185, 129, 0.5);
    animation: pulse-dot 2s infinite;
}

@keyframes pulse-dot {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.6; }
}

.chat-area {
    display: flex;
    flex-direction: column;
}

.chat-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: #fff;
    opacity: 0.6;
}

.chat-placeholder i {
    font-size: 3rem;
    color: #FFD700;
    margin-bottom: 1rem;
}

.chat-header {
    background: rgba(255, 215, 0, 0.1);
    padding: 1rem;
    border-bottom: 1px solid rgba(255, 215, 0, 0.2);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.chat-header .client-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.chat-header h4 {
    color: #FFD700;
    margin: 0;
}

.status {
    color: #28a745;
    font-size: 0.8rem;
}

.profile-btn, .close-chat {
    width: 35px;
    height: 35px;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.profile-btn {
    background: rgba(255, 215, 0, 0.1);
    border: 1px solid rgba(255, 215, 0, 0.3);
    color: #FFD700;
    margin-right: 0.5rem;
}

.profile-btn:hover {
    background: #FFD700;
    color: #000;
}

.close-chat {
    background: rgba(220, 53, 69, 0.1);
    border: 1px solid rgba(220, 53, 69, 0.3);
    color: #dc3545;
}

.close-chat:hover {
    background: #dc3545;
    color: white;
}

.chat-actions {
    display: flex;
    align-items: center;
}

.messages-area {
    flex: 1;
    padding: 1.5rem;
    overflow-y: auto;
    overflow-x: hidden;
    display: flex;
    flex-direction: column;
    gap: 1rem;
    max-height: calc(100% - 140px);
    min-height: 300px;
    scrollbar-width: thin;
    scrollbar-color: rgba(255, 215, 0, 0.3) transparent;
}

.messages-area::-webkit-scrollbar {
    width: 6px;
}

.messages-area::-webkit-scrollbar-track {
    background: transparent;
}

.messages-area::-webkit-scrollbar-thumb {
    background: rgba(255, 215, 0, 0.3);
    border-radius: 3px;
}

.messages-area::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 215, 0, 0.5);
}

.message {
    display: flex;
}

.message.sent {
    justify-content: flex-end;
}

.message.received {
    justify-content: flex-start;
}

.message-content {
    max-width: 70%;
    padding: 0.75rem;
    border-radius: 10px;
}

.message.sent .message-content {
    background: linear-gradient(135deg, #FFD700, #FFA500);
    color: #000;
    border-bottom-right-radius: 6px;
    box-shadow: 0 2px 8px rgba(255, 215, 0, 0.3);
}

.message.received .message-content {
    background: rgba(255, 215, 0, 0.1);
    border: 1px solid rgba(255, 215, 0, 0.2);
    color: #fff;
}

.message-content p {
    margin: 0 0 0.5rem 0;
}

.time {
    font-size: 0.7rem;
    opacity: 0.7;
}

.message-input {
    padding: 1rem;
    border-top: 1px solid rgba(255, 215, 0, 0.2);
}

.input-group {
    display: flex;
    gap: 0.5rem;
}

.input-group input {
    flex: 1;
    padding: 0.75rem;
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 20px;
    color: #fff;
    outline: none;
}

.input-group input:focus {
    border-color: #FFD700;
    background: rgba(255, 215, 0, 0.1);
}

.input-group button {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #FFD700, #FFA500);
    border: none;
    border-radius: 50%;
    color: #000;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(255, 215, 0, 0.3);
}

.input-group button:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(255, 215, 0, 0.4);
}

.input-group button:hover {
    transform: scale(1.1);
}

.modal-content {
    background: #000;
    border: 1px solid #FFD700;
    border-radius: 15px;
}

.modal-header {
    border-bottom: 1px solid rgba(255, 215, 0, 0.2);
}

.modal-title {
    color: #FFD700;
}

.form-label {
    color: #fff;
}

.form-control {
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.3);
    color: #fff;
}

.form-control:focus {
    background: rgba(255, 215, 0, 0.1);
    border-color: #FFD700;
    color: #fff;
    box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.25);
}

.btn-primary {
    background: linear-gradient(45deg, #FFD700, #FFA500);
    border-color: #FFD700;
    color: #000;
}

.btn-primary:hover {
    background: linear-gradient(45deg, #FFA500, #FFD700);
    border-color: #FFA500;
    color: #000;
}

.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    background: linear-gradient(145deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 10px;
    padding: 1rem 1.5rem;
    color: #fff;
    z-index: 2000;
    transform: translateX(400px);
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.notification.show {
    transform: translateX(0);
}

.notification.success {
    border-color: #28a745;
    background: linear-gradient(145deg, rgba(40, 167, 69, 0.1), rgba(40, 167, 69, 0.05));
    color: #28a745;
}

.notification.error {
    border-color: #dc3545;
    background: linear-gradient(145deg, rgba(220, 53, 69, 0.1), rgba(220, 53, 69, 0.05));
    color: #dc3545;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.clients-sidebar .empty-state {
    padding: 1.5rem;
    text-align: center;
}

.clients-sidebar .empty-state i {
    font-size: 2rem;
    color: #FFD700;
    margin-bottom: 1rem;
    opacity: 0.6;
}

.clients-sidebar .empty-state p {
    margin: 0.5rem 0;
    font-size: 0.9rem;
    color: #fff;
    opacity: 0.8;
}

.clients-sidebar .empty-state small {
    opacity: 0.7;
    font-size: 0.8rem;
    color: #fff;
}

.notification.info {
    border-color: #FFD700;
    background: linear-gradient(145deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
    color: #FFD700;
}

.client-item {
    animation: slideIn 0.3s ease;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@media (max-width: 768px) {
    .dashboard-grid {
        grid-template-columns: 1fr;
    }
    
    .chat-interface {
        grid-template-columns: 1fr;
        grid-template-rows: 300px 1fr;
        height: 500px;
    }
    
    .clients-sidebar {
        border-right: none;
        border-bottom: 1px solid rgba(255, 215, 0, 0.2);
        max-height: 300px;
        overflow-y: auto;
    }
    
    .client-item {
        padding: 1rem;
        margin: 0.25rem;
    }
    
    .client-avatar {
        width: 45px;
        height: 45px;
        font-size: 1rem;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection
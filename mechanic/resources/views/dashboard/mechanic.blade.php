@extends('layouts.app')

@section('title', 'Painel do Mecânico')

@section('content')
<div class="mechanic-dashboard">
    <!-- Header -->
    <header class="dashboard-header">
        <div class="container-fluid">
            <div class="header-content">
                <div class="brand-section">
                    <div class="logo">
                        <img src="{{ asset('logo-mechanic.png') }}" alt="MEchanic" class="logo-img">
                    </div>
                    <div class="user-info">
                        <h1>Olá, {{ Auth::user()->name }}!</h1>
                        <p>Mecânico Especialista</p>
                    </div>
                </div>
                
                <div class="header-actions">
                    <div class="status-indicator">
                        <div class="online-dot"></div>
                        <span>Online</span>
                    </div>
                    
                    <div class="dropdown">
                        <button class="profile-btn" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('profile.show') }}">Perfil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Sair</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container-fluid">
        <!-- Stats Cards -->
        <div class="stats-section">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-info">
                    <h3>Chamados</h3>
                    <p id="emergencyCalls">0 pendentes</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-comments"></i>
                </div>
                <div class="stat-info">
                    <h3>Conversas Ativas</h3>
                    <p id="activeChats">0 clientes</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-tools"></i>
                </div>
                <div class="stat-info">
                    <h3>Meus Serviços</h3>
                    <p id="servicesCount">0 cadastrados</p>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Emergency Calls Section -->
            <div class="content-card">
                <div class="card-header">
                    <h2><i class="fas fa-exclamation-triangle"></i> Chamados de Emergência</h2>
                </div>
                <div class="card-body">
                    <div id="emergencyCallsContainer">
                        <div class="loading">Carregando chamados...</div>
                    </div>
                </div>
            </div>

            <!-- Services Section -->
            <div class="content-card">
                <div class="card-header">
                    <h2><i class="fas fa-tools"></i> Meus Serviços</h2>
                    <span class="services-info">Edite os preços clicando nos serviços</span>
                </div>
                <div class="card-body">
                    <div id="servicesContainer">
                        <div class="loading">Carregando serviços...</div>
                    </div>
                </div>
            </div>

            <!-- Chat Section -->
            <div class="content-card">
                <div class="card-header">
                    <h2><i class="fas fa-comments"></i> Conversas Ativas</h2>
                </div>
                <div class="card-body">
                    <div class="chat-container">
                        <div class="clients-list">
                            <h4>Clientes Atendidos</h4>
                            <div id="clientsList">
                                <div class="loading">Carregando...</div>
                            </div>
                        </div>
                        <div class="chat-area" id="chatArea" style="display: none;">
                            <div class="chat-header">
                                <div class="client-info">
                                    <span id="clientName">Selecione um cliente</span>
                                    <button class="view-client-btn" onclick="viewClientProfile()" style="display: none;">
                                        <i class="fas fa-user"></i>
                                    </button>
                                    <button class="btn-complete-call" onclick="completeCall()" style="display: none;">
                                        <i class="fas fa-check-circle"></i> Finalizar
                                    </button>
                                </div>
                                <button onclick="closeChat()"><i class="fas fa-times"></i></button>
                            </div>
                            <div class="chat-messages" id="chatMessages"></div>
                            <div class="chat-input">
                                <form onsubmit="sendMessage(event)">
                                    <input type="text" id="messageInput" placeholder="Digite sua resposta...">
                                    <button type="submit"><i class="fas fa-paper-plane"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadClients();
    loadServices();
    loadEmergencyCalls();
    setInterval(loadEmergencyCalls, 30000);
});

let selectedClientId = null;
let currentClientId = null;

async function loadClients() {
    try {
        const response = await fetch('/api/mechanic/accepted-clients');
        const clients = await response.json();
        
        let html = '';
        if (clients.length === 0) {
            html = '<div class="no-clients"><i class="fas fa-info-circle"></i><p>Aceite um chamado de emergência para liberar o chat</p></div>';
        } else {
            clients.forEach(client => {
                html += `
                    <div class="client-card" onclick="selectClient(${client.id}, '${client.name}')">
                        <div class="client-avatar">
                            <span>${client.avatar}</span>
                        </div>
                        <div class="client-info">
                            <h5>${client.name}</h5>
                            <p>${client.car_model || 'Veículo não informado'}</p>
                        </div>
                    </div>
                `;
            });
        }
        
        document.getElementById('clientsList').innerHTML = html;
        document.getElementById('activeChats').textContent = `${clients.length} clientes`;
    } catch (error) {
        console.error('Erro ao carregar clientes:', error);
    }
}

async function loadServices() {
    try {
        const response = await fetch('/api/mechanic/services');
        const services = await response.json();
        
        let html = '<div class="services-grid">';
        services.forEach(service => {
            const priceClass = service.has_custom_price ? 'custom-price' : 'default-price';
            html += `
                <div class="service-card" onclick="editServicePrice(${service.id})">
                    <div class="service-icon">
                        <i class="${service.icon}"></i>
                    </div>
                    <div class="service-info">
                        <h4>${service.name}</h4>
                        <p>${service.description}</p>
                        <span class="price ${priceClass}">R$ ${parseFloat(service.price).toFixed(2).replace('.', ',')}</span>
                        ${service.has_custom_price ? '<small class="price-status">Preço personalizado</small>' : '<small class="price-status">Preço padrão</small>'}
                    </div>
                    <div class="service-actions">
                        <button class="edit-btn" onclick="event.stopPropagation(); editServicePrice(${service.id})">
                            <i class="fas fa-dollar-sign"></i>
                        </button>
                    </div>
                </div>
            `;
        });
        html += '</div>';
        
        document.getElementById('servicesContainer').innerHTML = html;
        document.getElementById('servicesCount').textContent = `${services.length} disponíveis`;
    } catch (error) {
        console.error('Erro ao carregar serviços:', error);
    }
}

async function loadEmergencyCalls() {
    try {
        const response = await fetch('/api/emergency-calls');
        const calls = await response.json();
        
        let html = '';
        if (calls.length === 0) {
            html = '<div class="empty-state"><i class="fas fa-clock"></i><h3>Nenhum chamado pendente</h3></div>';
        } else {
            html = '<div class="calls-grid">';
            calls.forEach(call => {
                const urgencyClass = call.urgency === 'high' ? 'urgent' : call.urgency === 'medium' ? 'medium' : 'low';
                html += `
                    <div class="call-card ${urgencyClass}">
                        <div class="call-header">
                            <h4>${call.title}</h4>
                            <span class="urgency-badge ${urgencyClass}">${call.urgency.toUpperCase()}</span>
                        </div>
                        <div class="call-body">
                            <p>${call.description}</p>
                            <div class="call-info">
                                <span><i class="fas fa-user"></i> ${call.client_name}</span>
                                <span><i class="fas fa-car"></i> ${call.client_car || 'Não informado'}</span>
                                <span><i class="fas fa-clock"></i> ${call.created_at}</span>
                            </div>
                        </div>
                        <div class="call-actions">
                            <button class="btn-accept" onclick="acceptCall(${call.id})">
                                <i class="fas fa-check"></i> Aceitar
                            </button>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
        }
        
        document.getElementById('emergencyCallsContainer').innerHTML = html;
        document.getElementById('emergencyCalls').textContent = `${calls.length} pendentes`;
    } catch (error) {
        console.error('Erro ao carregar chamados:', error);
    }
}

async function acceptCall(callId) {
    try {
        const response = await fetch(`/api/accept-call/${callId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        const result = await response.json();
        if (result.success) {
            alert('Chamado aceito! O cliente foi notificado.');
            loadEmergencyCalls();
            loadClients();
        }
    } catch (error) {
        console.error('Erro ao aceitar chamado:', error);
    }
}

function editServicePrice(serviceId) {
    const modal = document.createElement('div');
    modal.className = 'service-modal';
    modal.innerHTML = `
        <div class="service-modal-content">
            <div class="modal-header">
                <h3>Editar Preço do Serviço</h3>
                <button type="button" onclick="closeServiceModal()"><i class="fas fa-times"></i></button>
            </div>
            <form onsubmit="updateServicePrice(event, ${serviceId})">
                <div class="form-group">
                    <label>Novo Preço (R$)</label>
                    <input type="number" id="newPrice" step="0.01" min="0" placeholder="0.00" required>
                    <small class="form-help">Digite o preço que você deseja cobrar por este serviço</small>
                </div>
                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i> Atualizar Preço
                </button>
            </form>
        </div>
    `;
    document.body.appendChild(modal);
    setTimeout(() => modal.classList.add('show'), 10);
}

async function updateServicePrice(event, serviceId) {
    event.preventDefault();
    
    const submitBtn = event.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Atualizando...';
    
    const price = parseFloat(document.getElementById('newPrice').value);
    
    try {
        const response = await fetch('/api/mechanic/service/update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ 
                default_service_id: serviceId,
                price: price 
            })
        });
        
        const result = await response.json();
        if (result.success) {
            alert('Preço atualizado com sucesso!');
            closeServiceModal();
            loadServices();
        } else {
            alert('Erro ao atualizar preço: ' + (result.message || 'Erro desconhecido'));
        }
    } catch (error) {
        console.error('Erro ao atualizar preço:', error);
        alert('Erro ao atualizar preço. Tente novamente.');
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
}

function showAddServiceModal() {
    const modal = document.createElement('div');
    modal.className = 'service-modal';
    modal.innerHTML = `
        <div class="service-modal-content">
            <div class="modal-header">
                <h3>Adicionar Serviço</h3>
                <button type="button" onclick="closeServiceModal()"><i class="fas fa-times"></i></button>
            </div>
            <form onsubmit="saveService(event)">
                <div class="form-group">
                    <label>Nome do Serviço</label>
                    <input type="text" id="serviceName" placeholder="Ex: Troca de óleo" required>
                </div>
                <div class="form-group">
                    <label>Descrição</label>
                    <textarea id="serviceDescription" rows="3" placeholder="Descreva o serviço oferecido..."></textarea>
                </div>
                <div class="form-group">
                    <label>Preço (R$)</label>
                    <input type="number" id="servicePrice" step="0.01" min="0" placeholder="0.00" required>
                </div>
                <div class="form-group">
                    <label>Ícone</label>
                    <select id="serviceIcon" required>
                        <option value="">Selecione um ícone</option>
                        <option value="fas fa-wrench">🔧 Chave Inglesa</option>
                        <option value="fas fa-car">🚗 Carro</option>
                        <option value="fas fa-cog">⚙️ Engrenagem</option>
                        <option value="fas fa-bolt">⚡ Elétrica</option>
                        <option value="fas fa-oil-can">🛢️ Óleo</option>
                        <option value="fas fa-tire">🛵 Pneus</option>
                        <option value="fas fa-battery-full">🔋 Bateria</option>
                    </select>
                </div>
                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i> Salvar Serviço
                </button>
            </form>
        </div>
    `;
    document.body.appendChild(modal);
    setTimeout(() => modal.classList.add('show'), 10);
}

function closeServiceModal() {
    const modal = document.querySelector('.service-modal');
    if (modal) {
        modal.classList.remove('show');
        setTimeout(() => modal.remove(), 300);
    }
}

async function saveService(event) {
    event.preventDefault();
    
    const submitBtn = event.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Salvando...';
    
    const data = {
        name: document.getElementById('serviceName').value,
        description: document.getElementById('serviceDescription').value,
        price: parseFloat(document.getElementById('servicePrice').value),
        icon: document.getElementById('serviceIcon').value
    };
    
    try {
        const response = await fetch('/api/mechanic-services', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        if (result.success) {
            alert('Serviço adicionado com sucesso!');
            closeServiceModal();
            loadServices();
        } else {
            alert('Erro ao adicionar serviço: ' + (result.message || 'Erro desconhecido'));
        }
    } catch (error) {
        console.error('Erro ao salvar serviço:', error);
        alert('Erro ao salvar serviço. Tente novamente.');
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
}

async function selectClient(id, name) {
    selectedClientId = id;
    currentClientId = id;
    document.getElementById('clientName').textContent = name;
    document.getElementById('chatArea').style.display = 'block';
    document.querySelector('.view-client-btn').style.display = 'inline-block';
    document.querySelector('.btn-complete-call').style.display = 'inline-block';
    
    await loadMessages(id);
}

async function loadMessages(clientId) {
    try {
        const response = await fetch(`/api/messages/${clientId}`);
        const messages = await response.json();
        
        let html = '';
        messages.forEach(message => {
            const messageClass = message.is_mine ? 'sent' : 'received';
            html += `
                <div class="message ${messageClass}">
                    <p>${message.message}</p>
                    <span class="time">${message.time}</span>
                </div>
            `;
        });
        
        document.getElementById('chatMessages').innerHTML = html;
        document.getElementById('chatMessages').scrollTop = document.getElementById('chatMessages').scrollHeight;
    } catch (error) {
        console.error('Erro ao carregar mensagens:', error);
    }
}

async function sendMessage(event) {
    event.preventDefault();
    
    if (!selectedClientId) {
        alert('Selecione um cliente primeiro');
        return;
    }
    
    const input = document.getElementById('messageInput');
    const message = input.value.trim();
    if (!message) return;
    
    try {
        const response = await fetch('/api/messages', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                receiver_id: selectedClientId,
                message: message
            })
        });
        
        if (response.ok) {
            const messageData = await response.json();
            const messagesContainer = document.getElementById('chatMessages');
            
            messagesContainer.innerHTML += `
                <div class="message sent">
                    <p>${messageData.message}</p>
                    <span class="time">${messageData.time}</span>
                </div>
            `;
            
            input.value = '';
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }
    } catch (error) {
        console.error('Erro ao enviar mensagem:', error);
    }
}

function closeChat() {
    document.getElementById('chatArea').style.display = 'none';
    selectedClientId = null;
    currentClientId = null;
    document.querySelector('.view-client-btn').style.display = 'none';
    document.querySelector('.btn-complete-call').style.display = 'none';
}

async function viewClientProfile() {
    if (!currentClientId) {
        alert('Selecione um cliente primeiro');
        return;
    }
    
    try {
        const response = await fetch(`/api/client-profile/${currentClientId}`);
        const client = await response.json();
        
        showClientProfile(client);
    } catch (error) {
        console.error('Erro ao carregar perfil do cliente:', error);
        alert('Erro ao carregar perfil do cliente');
    }
}

function showClientProfile(client) {
    const modal = document.createElement('div');
    modal.className = 'client-profile-modal';
    modal.innerHTML = `
        <div class="client-profile-content">
            <div class="profile-header">
                <div class="client-avatar-large">
                    <i class="fas fa-user"></i>
                </div>
                <div class="client-info">
                    <h2>${client.name}</h2>
                    <p>Cliente desde ${client.created_at}</p>
                </div>
                <button class="close-modal" onclick="closeClientModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="profile-body">
                <div class="info-section">
                    <h3><i class="fas fa-user"></i> Informações Pessoais</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Nome:</label>
                            <span>${client.name}</span>
                        </div>
                        <div class="info-item">
                            <label>Email:</label>
                            <span>${client.email}</span>
                        </div>
                        <div class="info-item">
                            <label>Telefone:</label>
                            <span>${client.phone || 'Não informado'}</span>
                        </div>
                    </div>
                </div>
                
                <div class="vehicle-section">
                    <h3><i class="fas fa-car"></i> Veículo</h3>
                    <div class="vehicle-info">
                        ${client.car_model ? `
                            <div class="vehicle-card">
                                <div class="vehicle-icon">
                                    <i class="fas fa-car"></i>
                                </div>
                                <div class="vehicle-details">
                                    <h4>${client.car_model}</h4>
                                    <p>Ano: ${client.car_year || 'Não informado'}</p>
                                </div>
                            </div>
                        ` : `
                            <div class="no-vehicle">
                                <i class="fas fa-exclamation-triangle"></i>
                                <p>Cliente não cadastrou veículo</p>
                            </div>
                        `}
                    </div>
                </div>
                
                <div class="actions-section">
                    <h3><i class="fas fa-tools"></i> Ações</h3>
                    <div class="action-buttons">
                        <button class="btn-add-service" onclick="showAddServiceToCart(${client.id})">
                            <i class="fas fa-plus"></i> Adicionar Serviço ao Carrinho
                        </button>
                        <button class="btn-view-cart" onclick="viewClientCart(${client.id})">
                            <i class="fas fa-shopping-cart"></i> Ver Carrinho do Cliente
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    setTimeout(() => modal.classList.add('show'), 10);
}

function closeClientModal() {
    const modal = document.querySelector('.client-profile-modal');
    if (modal) {
        modal.classList.remove('show');
        setTimeout(() => modal.remove(), 300);
    }
}

async function showAddServiceToCart(clientId) {
    try {
        const response = await fetch('/api/mechanic/services');
        const services = await response.json();
        
        const modal = document.createElement('div');
        modal.className = 'service-modal';
        modal.innerHTML = `
            <div class="service-modal-content">
                <div class="modal-header">
                    <h3>Adicionar Serviço ao Carrinho</h3>
                    <button type="button" onclick="closeServiceModal()"><i class="fas fa-times"></i></button>
                </div>
                <div class="services-list">
                    ${services.map(service => `
                        <div class="service-item" onclick="addServiceToCart(${clientId}, ${service.id})">
                            <div class="service-icon-small">
                                <i class="${service.icon}"></i>
                            </div>
                            <div class="service-details">
                                <h5>${service.name}</h5>
                                <p>${service.description}</p>
                                <span class="service-price">R$ ${parseFloat(service.price).toFixed(2).replace('.', ',')}</span>
                            </div>
                        </div>
                    `).join('')}
                </div>
            </div>
        `;
        document.body.appendChild(modal);
        setTimeout(() => modal.classList.add('show'), 10);
    } catch (error) {
        console.error('Erro ao carregar serviços:', error);
        alert('Erro ao carregar serviços');
    }
}

async function addServiceToCart(clientId, serviceId) {
    try {
        const response = await fetch('/api/mechanic/add-to-cart', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                client_id: clientId,
                default_service_id: serviceId,
                quantity: 1
            })
        });
        
        const result = await response.json();
        if (result.success) {
            alert('Serviço adicionado ao carrinho do cliente!');
            closeServiceModal();
        }
    } catch (error) {
        console.error('Erro ao adicionar serviço:', error);
        alert('Erro ao adicionar serviço ao carrinho');
    }
}

async function viewClientCart(clientId) {
    try {
        const response = await fetch(`/api/client-cart/${clientId}`);
        const cart = await response.json();
        
        const modal = document.createElement('div');
        modal.className = 'service-modal';
        
        let cartHtml = '';
        let total = 0;
        
        if (Object.keys(cart).length === 0) {
            cartHtml = '<div class="empty-cart"><i class="fas fa-shopping-cart"></i><p>Carrinho vazio</p></div>';
        } else {
            cartHtml = '<div class="cart-items">';
            Object.values(cart).forEach(item => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                cartHtml += `
                    <div class="cart-item">
                        <div class="item-icon">
                            <i class="${item.icon}"></i>
                        </div>
                        <div class="item-details">
                            <h5>${item.name}</h5>
                            <p>${item.description}</p>
                            <span class="item-price">R$ ${parseFloat(item.price).toFixed(2).replace('.', ',')} x ${item.quantity}</span>
                        </div>
                        <div class="item-total">
                            R$ ${itemTotal.toFixed(2).replace('.', ',')}
                        </div>
                    </div>
                `;
            });
            cartHtml += `</div><div class="cart-total">Total: R$ ${total.toFixed(2).replace('.', ',')}</div>`;
        }
        
        modal.innerHTML = `
            <div class="service-modal-content">
                <div class="modal-header">
                    <h3>Carrinho do Cliente</h3>
                    <button type="button" onclick="closeServiceModal()"><i class="fas fa-times"></i></button>
                </div>
                ${cartHtml}
            </div>
        `;
        
        document.body.appendChild(modal);
        setTimeout(() => modal.classList.add('show'), 10);
    } catch (error) {
        console.error('Erro ao carregar carrinho:', error);
        alert('Erro ao carregar carrinho do cliente');
    }
}

async function completeCall() {
    if (!currentClientId) {
        alert('Selecione um cliente primeiro');
        return;
    }
    
    if (confirm('Tem certeza que deseja finalizar este chamado?')) {
        try {
            const response = await fetch('/api/complete-call', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    client_id: currentClientId
                })
            });
            
            const result = await response.json();
            if (result.success) {
                alert('Chamado finalizado! O cliente receberá uma tela de avaliação.');
                closeChat();
                loadClients();
            }
        } catch (error) {
            console.error('Erro ao finalizar chamado:', error);
            alert('Erro ao finalizar chamado');
        }
    }
}
</script>

<style>
.mechanic-dashboard {
    background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
    min-height: 100vh;
    color: #ffffff;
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
    gap: 1rem;
}

.logo-img {
    width: 50px;
    height: 50px;
    object-fit: contain;
    filter: drop-shadow(0 2px 8px rgba(255, 215, 0, 0.3));
}

.user-info h1 {
    color: #FFD700;
    font-size: 1.5rem;
    margin: 0;
}

.user-info p {
    color: #ffffff;
    opacity: 0.8;
    margin: 0;
    font-size: 0.9rem;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.status-indicator {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(40, 167, 69, 0.1);
    border: 1px solid rgba(40, 167, 69, 0.3);
    border-radius: 25px;
    padding: 0.5rem 1rem;
    color: #28a745;
    font-size: 0.9rem;
}

.online-dot {
    width: 8px;
    height: 8px;
    background: #28a745;
    border-radius: 50%;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}

.profile-btn {
    width: 45px;
    height: 45px;
    background: linear-gradient(45deg, #FFD700, #FFA500);
    border: none;
    border-radius: 50%;
    color: #000;
    cursor: pointer;
    transition: all 0.3s ease;
}

.profile-btn:hover {
    transform: scale(1.1);
}

.stats-section {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin: 2rem 0;
}

.stat-card {
    background: linear-gradient(145deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 15px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(255, 215, 0, 0.2);
}

.stat-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(45deg, #FFD700, #FFA500);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: #000;
}

.stat-info h3 {
    color: #FFD700;
    margin: 0 0 0.5rem 0;
    font-size: 1.1rem;
}

.stat-info p {
    color: #ffffff;
    opacity: 0.8;
    margin: 0;
}

.main-content {
    display: grid;
    gap: 2rem;
    margin-bottom: 2rem;
}

.content-card {
    background: linear-gradient(145deg, rgba(255, 215, 0, 0.08), rgba(255, 215, 0, 0.03));
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 20px;
    overflow: hidden;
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
    margin: 0;
    font-size: 1.3rem;
    font-weight: 600;
}

.btn-add-service {
    background: linear-gradient(45deg, #FFD700, #FFA500);
    color: #000;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-add-service:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
}

.card-body {
    padding: 2rem;
}

.calls-grid {
    display: grid;
    gap: 1rem;
}

.call-card {
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 15px;
    padding: 1.5rem;
    transition: all 0.3s ease;
}

.call-card.urgent {
    border-color: #dc3545;
    background: rgba(220, 53, 69, 0.05);
}

.call-card.medium {
    border-color: #ffc107;
    background: rgba(255, 193, 7, 0.05);
}

.call-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.call-header h4 {
    color: #FFD700;
    margin: 0;
}

.urgency-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: bold;
}

.urgency-badge.urgent {
    background: #dc3545;
    color: white;
}

.urgency-badge.medium {
    background: #ffc107;
    color: #000;
}

.urgency-badge.low {
    background: #28a745;
    color: white;
}

.call-body p {
    color: #ffffff;
    margin-bottom: 1rem;
}

.call-info {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
    flex-wrap: wrap;
}

.call-info span {
    color: #ffffff;
    opacity: 0.8;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.call-info i {
    color: #FFD700;
}

.btn-accept {
    background: linear-gradient(45deg, #28a745, #1e7e34);
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-accept:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

.service-card {
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 15px;
    padding: 1.5rem;
    transition: all 0.3s ease;
    position: relative;
    cursor: pointer;
}

.service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(255, 215, 0, 0.2);
}

.service-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(45deg, #FFD700, #FFA500);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: #000;
    margin-bottom: 1rem;
}

.service-info h4 {
    color: #FFD700;
    margin: 0 0 0.5rem 0;
}

.service-info p {
    color: #ffffff;
    opacity: 0.8;
    margin: 0 0 1rem 0;
    font-size: 0.9rem;
}

.service-info .price {
    color: #FFD700;
    font-weight: bold;
    font-size: 1.1rem;
}

.service-actions {
    position: absolute;
    top: 1rem;
    right: 1rem;
}

.edit-btn {
    width: 35px;
    height: 35px;
    background: rgba(255, 215, 0, 0.1);
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 50%;
    color: #FFD700;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.edit-btn:hover {
    background: #FFD700;
    color: #000;
}

.chat-container {
    display: grid;
    grid-template-columns: 1fr 2fr;
    min-height: 400px;
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 15px;
    overflow: hidden;
}

.clients-list {
    background: rgba(255, 215, 0, 0.03);
    padding: 1rem;
    border-right: 1px solid rgba(255, 215, 0, 0.2);
}

.clients-list h4 {
    color: #FFD700;
    margin-bottom: 1rem;
}

.client-card {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(255, 215, 0, 0.05);
    border-radius: 10px;
    margin-bottom: 0.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.client-card:hover {
    background: rgba(255, 215, 0, 0.1);
}

.client-avatar {
    width: 40px;
    height: 40px;
    background: linear-gradient(45deg, #007bff, #0056b3);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: bold;
}

.client-info h5 {
    color: #ffffff;
    margin: 0 0 0.25rem 0;
    font-size: 0.9rem;
}

.client-info p {
    color: #ffffff;
    opacity: 0.7;
    margin: 0;
    font-size: 0.8rem;
}

.chat-area {
    display: flex;
    flex-direction: column;
}

.chat-header {
    background: rgba(255, 215, 0, 0.1);
    padding: 1rem;
    border-bottom: 1px solid rgba(255, 215, 0, 0.2);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.client-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.client-info span {
    color: #FFD700;
    font-weight: 600;
}

.view-client-btn {
    background: rgba(255, 215, 0, 0.1);
    border: 1px solid rgba(255, 215, 0, 0.3);
    color: #FFD700;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.8rem;
}

.view-client-btn:hover {
    background: #FFD700;
    color: #000;
}

.chat-header button {
    background: none;
    border: none;
    color: #dc3545;
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.chat-header button:hover {
    background: rgba(220, 53, 69, 0.1);
}

.chat-messages {
    flex: 1;
    padding: 1rem;
    overflow-y: auto;
    max-height: 250px;
}

.message {
    margin-bottom: 1rem;
    display: flex;
    flex-direction: column;
}

.message.sent {
    align-items: flex-end;
}

.message.received {
    align-items: flex-start;
}

.message p {
    background: rgba(255, 215, 0, 0.1);
    padding: 0.75rem 1rem;
    border-radius: 15px;
    margin: 0 0 0.25rem 0;
    max-width: 70%;
}

.message.sent p {
    background: linear-gradient(45deg, #FFD700, #FFA500);
    color: #000;
}

.message .time {
    font-size: 0.75rem;
    opacity: 0.7;
}

.chat-input {
    padding: 1rem;
    border-top: 1px solid rgba(255, 215, 0, 0.2);
}

.chat-input form {
    display: flex;
    gap: 0.5rem;
}

.chat-input input {
    flex: 1;
    padding: 0.75rem;
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 25px;
    color: #ffffff;
    outline: none;
}

.chat-input input::placeholder {
    color: rgba(255, 255, 255, 0.5);
}

.chat-input button {
    width: 40px;
    height: 40px;
    background: linear-gradient(45deg, #FFD700, #FFA500);
    border: none;
    border-radius: 50%;
    color: #000;
    cursor: pointer;
    transition: all 0.3s ease;
}

.chat-input button:hover {
    transform: scale(1.1);
}

.service-modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    opacity: 0;
    transition: all 0.3s ease;
}

.service-modal.show {
    opacity: 1;
}

.service-modal-content {
    background: linear-gradient(145deg, rgba(255, 215, 0, 0.08), rgba(255, 215, 0, 0.03));
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 20px;
    padding: 2rem;
    max-width: 500px;
    width: 90%;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

.modal-header h3 {
    color: #FFD700;
    margin: 0;
}

.modal-header button {
    background: none;
    border: none;
    color: #dc3545;
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 50%;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    color: #FFD700;
    margin-bottom: 0.5rem;
    font-weight: 600;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 0.75rem;
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 8px;
    color: #ffffff;
    outline: none;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    border-color: #FFD700;
    background: rgba(255, 215, 0, 0.1);
}

.btn-save {
    width: 100%;
    background: linear-gradient(45deg, #FFD700, #FFA500);
    color: #000;
    border: none;
    padding: 1rem;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
}

.custom-price {
    color: #28a745 !important;
    font-weight: bold;
}

.default-price {
    color: #FFD700;
}

.price-status {
    display: block;
    font-size: 0.75rem;
    opacity: 0.8;
    margin-top: 0.25rem;
}

.services-list {
    max-height: 400px;
    overflow-y: auto;
}

.service-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 10px;
    margin-bottom: 0.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.service-item:hover {
    background: rgba(255, 215, 0, 0.1);
    transform: translateY(-2px);
}

.service-icon-small {
    width: 40px;
    height: 40px;
    background: linear-gradient(45deg, #FFD700, #FFA500);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
    font-size: 1.2rem;
}

.service-details h5 {
    color: #FFD700;
    margin: 0 0 0.25rem 0;
    font-size: 1rem;
}

.service-details p {
    color: #ffffff;
    opacity: 0.8;
    margin: 0 0 0.5rem 0;
    font-size: 0.9rem;
}

.service-price {
    color: #FFD700;
    font-weight: bold;
    font-size: 1.1rem;
}

.cart-items {
    max-height: 300px;
    overflow-y: auto;
}

.cart-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 10px;
    margin-bottom: 0.5rem;
}

.item-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(45deg, #FFD700, #FFA500);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
    font-size: 1.2rem;
}

.item-details {
    flex: 1;
}

.item-details h5 {
    color: #FFD700;
    margin: 0 0 0.25rem 0;
    font-size: 1rem;
}

.item-details p {
    color: #ffffff;
    opacity: 0.8;
    margin: 0 0 0.5rem 0;
    font-size: 0.9rem;
}

.item-price {
    color: #ffffff;
    opacity: 0.9;
    font-size: 0.9rem;
}

.item-total {
    color: #FFD700;
    font-weight: bold;
    font-size: 1.1rem;
}

.cart-total {
    text-align: center;
    padding: 1rem;
    background: rgba(255, 215, 0, 0.1);
    border-radius: 10px;
    margin-top: 1rem;
    color: #FFD700;
    font-size: 1.3rem;
    font-weight: bold;
}

.empty-cart {
    text-align: center;
    padding: 3rem 2rem;
    color: #ffffff;
    opacity: 0.7;
}

.empty-cart i {
    font-size: 3rem;
    color: #FFD700;
    margin-bottom: 1rem;
}

.form-help {
    color: #ffffff;
    opacity: 0.7;
    font-size: 0.8rem;
    margin-top: 0.5rem;
    display: block;
}

.empty-state {
    text-align: center;
    padding: 3rem 2rem;
    color: #ffffff;
    opacity: 0.7;
}

.empty-state i {
    font-size: 3rem;
    color: #FFD700;
    margin-bottom: 1rem;
}

.loading {
    text-align: center;
    color: #FFD700;
    padding: 2rem;
}

.no-clients {
    text-align: center;
    color: #ffffff;
    opacity: 0.8;
    padding: 2rem;
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 10px;
    margin: 1rem 0;
}

.no-clients i {
    font-size: 2rem;
    color: #FFD700;
    margin-bottom: 1rem;
    display: block;
}

.no-clients p {
    margin: 0;
    font-size: 0.9rem;
    line-height: 1.4;
}

.dropdown-menu {
    background: #000;
    border: 1px solid #FFD700;
    border-radius: 10px;
}

.dropdown-item {
    color: #ffffff;
    padding: 0.75rem 1rem;
}

.dropdown-item:hover {
    background: rgba(255, 215, 0, 0.1);
    color: #FFD700;
}

.client-profile-modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    opacity: 0;
    transition: all 0.3s ease;
    padding: 1rem;
}

.client-profile-modal.show {
    opacity: 1;
}

.client-profile-content {
    background: linear-gradient(145deg, rgba(255, 215, 0, 0.08), rgba(255, 215, 0, 0.03));
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 20px;
    max-width: 600px;
    width: 100%;
    max-height: 80vh;
    overflow-y: auto;
    transform: scale(0.9);
    transition: all 0.3s ease;
}

.client-profile-modal.show .client-profile-content {
    transform: scale(1);
}

.client-profile-modal .profile-header {
    background: rgba(255, 215, 0, 0.1);
    padding: 2rem;
    border-bottom: 1px solid rgba(255, 215, 0, 0.2);
    display: flex;
    align-items: center;
    gap: 1.5rem;
    position: relative;
}

.client-avatar-large {
    width: 80px;
    height: 80px;
    background: linear-gradient(45deg, #007bff, #0056b3);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: white;
}

.client-profile-modal .client-info h2 {
    color: #FFD700;
    margin: 0 0 0.5rem 0;
    font-size: 1.5rem;
}

.client-profile-modal .client-info p {
    color: #ffffff;
    opacity: 0.8;
    margin: 0;
}

.client-profile-modal .close-modal {
    position: absolute;
    top: 1rem;
    right: 1rem;
    width: 40px;
    height: 40px;
    background: rgba(220, 53, 69, 0.1);
    border: 1px solid rgba(220, 53, 69, 0.3);
    border-radius: 50%;
    color: #dc3545;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.client-profile-modal .close-modal:hover {
    background: #dc3545;
    color: white;
}

.client-profile-modal .profile-body {
    padding: 2rem;
}

.info-section,
.vehicle-section,
.actions-section {
    margin-bottom: 2rem;
}

.info-section h3,
.vehicle-section h3,
.actions-section h3 {
    color: #FFD700;
    margin-bottom: 1rem;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.info-grid {
    display: grid;
    gap: 1rem;
}

.info-item {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem;
    background: rgba(255, 215, 0, 0.05);
    border-radius: 8px;
    border: 1px solid rgba(255, 215, 0, 0.2);
}

.info-item label {
    color: #FFD700;
    font-weight: 600;
}

.info-item span {
    color: #ffffff;
}

.vehicle-card {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem;
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 15px;
}

.vehicle-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(45deg, #FFD700, #FFA500);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: #000;
}

.vehicle-details h4 {
    color: #FFD700;
    margin: 0 0 0.5rem 0;
}

.vehicle-details p {
    color: #ffffff;
    opacity: 0.8;
    margin: 0;
}

.no-vehicle {
    text-align: center;
    padding: 2rem;
    color: #ffffff;
    opacity: 0.7;
}

.no-vehicle i {
    font-size: 2rem;
    color: #ffc107;
    margin-bottom: 1rem;
}

.action-buttons {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.btn-add-service,
.btn-view-cart {
    flex: 1;
    min-width: 200px;
    padding: 0.75rem 1rem;
    border: none;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.btn-add-service {
    background: linear-gradient(45deg, #28a745, #1e7e34);
    color: white;
}

.btn-view-cart {
    background: linear-gradient(45deg, #FFD700, #FFA500);
    color: #000;
}

.btn-add-service:hover,
.btn-view-cart:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.btn-complete-call {
    background: linear-gradient(45deg, #dc3545, #c82333);
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.8rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-complete-call:hover {
    background: linear-gradient(45deg, #c82333, #a71e2a);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
}

@media (max-width: 768px) {
    .header-content {
        flex-direction: column;
        gap: 1rem;
    }
    
    .stats-section {
        grid-template-columns: 1fr;
    }
    
    .chat-container {
        grid-template-columns: 1fr;
        min-height: 300px;
    }
    
    .clients-list {
        border-right: none;
        border-bottom: 1px solid rgba(255, 215, 0, 0.2);
    }
    
    .services-grid {
        grid-template-columns: 1fr;
    }
    
    .calls-grid {
        grid-template-columns: 1fr;
    }
    
    .client-profile-modal .profile-header {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn-add-service,
    .btn-view-cart {
        min-width: auto;
    }
}
</style>
@endsection
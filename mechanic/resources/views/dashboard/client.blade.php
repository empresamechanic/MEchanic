@extends('layouts.app')

@section('title', 'Painel do Cliente')

@section('content')
<div class="client-dashboard">
    <header class="dashboard-header">
        <div class="container-fluid">
            <div class="header-content">
                <div class="brand-section">
                    <img src="{{ asset('logo-mechanic.png') }}" alt="MEchanic" class="logo">
                    <div class="welcome">
                        <h1>Olá, {{ Auth::user()->name }}!</h1>
                        <span class="role">Cliente</span>
                    </div>
                </div>
                
                <div class="header-actions">
                    <a href="{{ route('parts.store') }}" class="search-parts-btn" title="Buscar Peças">
                        <i class="fas fa-search"></i>
                        <span>Buscar Peças</span>
                    </a>
                    
                    <a href="/cart" class="cart-btn" title="Carrinho">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count" id="cartCount">0</span>
                        <span>Carrinho</span>
                    </a>
                    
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
        <!-- Car Info Section -->
        <div class="car-info-section">
            <div class="section-header">
                <h2><i class="fas fa-car"></i> Meu Veículo</h2>
            </div>
            
            <div class="car-info-card">
                <div class="car-image" onclick="document.getElementById('carPhotoInput').click()" style="cursor: pointer;">
                    @if(Auth::user()->car_photo)
                        <img src="{{ asset(Auth::user()->car_photo) }}" alt="Meu Carro" id="carPhotoPreview">
                        <div class="photo-overlay">
                            <i class="fas fa-camera"></i>
                            <span>Alterar foto</span>
                        </div>
                    @else
                        <div class="car-placeholder">
                            <i class="fas fa-camera"></i>
                            <span>Adicionar foto do carro</span>
                        </div>
                    @endif
                    <input type="file" id="carPhotoInput" accept="image/jpeg,image/jpg,image/png,image/gif,image/bmp,image/webp" style="display: none;" onchange="uploadCarPhoto()">
                </div>
                
                <div class="car-details">
                    <div class="detail-item">
                        <label>Modelo:</label>
                        <span>{{ Auth::user()->car_model ?? 'Não informado' }}</span>
                    </div>
                    <div class="detail-item">
                        <label>Ano:</label>
                        <span>{{ Auth::user()->car_year ?? 'Não informado' }}</span>
                    </div>
                    <div class="detail-item">
                        <label>Placa:</label>
                        <span>{{ Auth::user()->car_plate ?? 'Não informado' }}</span>
                    </div>
                </div>
                
                <div class="car-actions">
                    <button class="btn-edit-car" onclick="editCarInfo()">
                        <i class="fas fa-edit"></i> Editar
                    </button>
                </div>
            </div>
        </div>

        <!-- Emergency Call Section -->
        <div class="emergency-section">
            <div class="section-header">
                <h2><i class="fas fa-exclamation-triangle"></i> Chamado de Emergência</h2>
                <p>Precisa de ajuda? Crie um chamado de emergência</p>
            </div>
            
            <div class="emergency-form-card">
                <form id="emergencyForm">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Título do Problema</label>
                            <input type="text" id="emergencyTitle" class="form-control" placeholder="Ex: Carro não liga" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Urgência</label>
                            <select id="emergencyUrgency" class="form-control" required>
                                <option value="">Selecione</option>
                                <option value="low">Baixa</option>
                                <option value="medium">Média</option>
                                <option value="high">Alta</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Descrição do Problema</label>
                        <textarea id="emergencyDescription" class="form-control" rows="4" placeholder="Descreva detalhadamente o problema..." required></textarea>
                    </div>
                    
                    <button type="submit" class="btn-emergency">
                        <i class="fas fa-ambulance"></i> Criar Chamado de Emergência
                    </button>
                </form>
            </div>
        </div>

        <!-- My Calls Section -->
        <div class="calls-section">
            <div class="section-header">
                <h2><i class="fas fa-list"></i> Meus Chamados</h2>
                <button class="refresh-btn" onclick="loadMyCalls()">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
            
            <div id="myCallsContainer">
                <div class="loading">Carregando chamados...</div>
            </div>
        </div>

        <!-- Chat Section -->
        <div class="chat-section">
            <div class="section-header">
                <h2><i class="fas fa-comments"></i> Chat com Mecânicos</h2>
            </div>
            
            <div class="chat-container">
                <div class="mechanics-sidebar">
                    <div class="mechanics-header">
                        <h4>Mecânicos Disponíveis</h4>
                        <span class="count" id="mechanicsCount">{{ $mechanics->count() }}</span>
                    </div>
                    <div id="mechanicsList">
                        @if($mechanics->count() > 0)
                            @foreach($mechanics as $mechanic)
                                <div class="mechanic-item" onclick="selectMechanic({{ $mechanic->id }}, '{{ $mechanic->name }}')">
                                    <div class="mechanic-avatar">{{ strtoupper(substr($mechanic->name, 0, 1)) }}</div>
                                    <div class="mechanic-info">
                                        <h5>{{ $mechanic->name }}</h5>
                                        <div class="rating">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star {{ $i <= 4 ? 'active' : '' }}"></i>
                                            @endfor
                                            <span>4.0</span>
                                        </div>
                                        <p>Chamado aceito</p>
                                    </div>
                                    <div class="status-dot online"></div>
                                </div>
                            @endforeach
                        @else
                            <div class="empty-state">
                                <i class="fas fa-tools"></i>
                                <p>Nenhum mecânico disponível</p>
                                <small>Crie um chamado de emergência</small>
                            </div>
                        @endif
                    </div>
                </div>
                
                <div class="chat-area" id="chatArea">
                    <div class="chat-placeholder">
                        <i class="fas fa-comments"></i>
                        <h3>Selecione um mecânico</h3>
                        <p>Escolha um mecânico para conversar</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Parts Search Modal -->
<div class="modal fade" id="partsSearchModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Buscar Peças para {{ Auth::user()->car_model ?? 'Meu Carro' }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="search-form">
                    <div class="input-group">
                        <input type="text" id="partsSearchInput" class="form-control" placeholder="Digite o nome da peça...">
                        <button class="btn btn-primary" onclick="searchParts()">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                    </div>
                </div>
                
                <div id="partsResults" class="parts-results">
                    <div class="empty-state">
                        <i class="fas fa-search"></i>
                        <p>Digite o nome de uma peça para buscar</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Rating Modal -->
<div class="modal fade" id="ratingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Avaliar Mecânico</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="ratingForm">
                <div class="modal-body">
                    <div class="mechanic-info" id="ratingMechanicInfo"></div>
                    
                    <div class="rating-stars">
                        <label>Avaliação:</label>
                        <div class="stars">
                            <i class="fas fa-star" data-rating="1"></i>
                            <i class="fas fa-star" data-rating="2"></i>
                            <i class="fas fa-star" data-rating="3"></i>
                            <i class="fas fa-star" data-rating="4"></i>
                            <i class="fas fa-star" data-rating="5"></i>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Comentário (opcional)</label>
                        <textarea id="ratingComment" class="form-control" rows="3" placeholder="Conte como foi o atendimento..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Enviar Avaliação</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let currentMechanicId = null;
let currentRating = 0;

document.addEventListener('DOMContentLoaded', function() {
    initDashboard();
    setupRatingStars();
    loadCartCount();
    startCartPolling();
    startTimeUpdater();
});

function makeRequest(url, options = {}) {
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    const defaultOptions = {
        headers: {
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            ...options.headers
        },
        credentials: 'same-origin',
        mode: 'same-origin'
    };
    
    return fetch(url, { ...defaultOptions, ...options });
}

async function initDashboard() {
    loadMyCalls();
    
    setInterval(() => {
        loadMyCalls();
    }, 30000);
}

// Emergency Form
document.getElementById('emergencyForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const data = {
        title: document.getElementById('emergencyTitle').value,
        description: document.getElementById('emergencyDescription').value,
        urgency: document.getElementById('emergencyUrgency').value
    };
    
    try {
        const response = await makeRequest('/api/emergency-call', {
            method: 'POST',
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (response.ok && result.success) {
            showNotification('Chamado criado com sucesso!', 'success');
            this.reset();
            loadMyCalls();
        } else {
            showNotification(result.error || 'Erro ao criar chamado', 'error');
        }
    } catch (error) {
        console.error('Erro ao criar chamado:', error);
        showNotification('Erro ao criar chamado', 'error');
    }
});

async function loadMyCalls() {
    try {
        const response = await makeRequest('/api/my-calls');
        const calls = await response.json();
        
        const container = document.getElementById('myCallsContainer');
        if (calls.length === 0) {
            container.innerHTML = '<div class="empty-state"><i class="fas fa-clipboard-list"></i><p>Nenhum chamado criado ainda</p></div>';
            return;
        }
        
        container.innerHTML = calls.map((call, index) => `
            <div class="call-card ${call.status}" style="animation-delay: ${index * 0.1}s">
                <div class="call-status-indicator ${call.status}"></div>
                <div class="call-content">
                    <div class="call-header">
                        <div class="call-title-section">
                            <h4>${call.title}</h4>
                            <div class="call-badges">
                                <span class="urgency-badge ${call.urgency}">
                                    <i class="fas ${getUrgencyIcon(call.urgency)}"></i>
                                    ${call.urgency.toUpperCase()}
                                </span>
                                <span class="status-badge ${call.status}">
                                    <i class="fas ${getStatusIcon(call.status)}"></i>
                                    ${getStatusText(call.status)}
                                </span>
                            </div>
                        </div>
                        <div class="call-time">
                            <i class="fas fa-clock"></i>
                            <span>${call.created_at}</span>
                        </div>
                    </div>
                    
                    <div class="call-description">
                        <p>${call.description}</p>
                    </div>
                    
                    ${call.mechanic_name ? `
                        <div class="mechanic-section">
                            <div class="mechanic-info">
                                <div class="mechanic-avatar">${call.mechanic_name.charAt(0)}</div>
                                <div class="mechanic-details">
                                    <span class="mechanic-label">Mecânico Responsável</span>
                                    <span class="mechanic-name">${call.mechanic_name}</span>
                                </div>
                            </div>
                            ${call.status === 'accepted' ? `
                                <div class="call-actions">
                                    <button class="action-btn chat-btn" onclick="selectMechanic(${call.mechanic_id}, '${call.mechanic_name}')">
                                        <i class="fas fa-comments"></i>
                                        <span>Chat</span>
                                    </button>
                                    <button class="action-btn rate-btn" onclick="showRatingModal(${call.mechanic_id}, '${call.mechanic_name}')">
                                        <i class="fas fa-star"></i>
                                        <span>Avaliar</span>
                                    </button>
                                </div>
                            ` : call.status === 'pending' ? `
                                <div class="call-actions">
                                    <button class="action-btn cancel-btn" onclick="cancelCall(${call.id})">
                                        <i class="fas fa-times"></i>
                                        <span>Encerrar Urgência</span>
                                    </button>
                                </div>
                            ` : ''}
                        </div>
                    ` : `
                        <div class="waiting-section">
                            <div class="waiting-animation">
                                <div class="pulse-dot"></div>
                                <div class="pulse-dot"></div>
                                <div class="pulse-dot"></div>
                            </div>
                            <span class="waiting-text">Aguardando mecânico...</span>
                        </div>
                    `}
                </div>
            </div>
        `).join('');
    } catch (error) {
        console.error('Erro ao carregar chamados:', error);
    }
}



async function selectMechanic(mechanicId, mechanicName) {
    currentMechanicId = mechanicId;
    
    const chatArea = document.getElementById('chatArea');
    chatArea.innerHTML = `
        <div class="chat-header">
            <div class="mechanic-info">
                <div class="mechanic-avatar">${mechanicName.charAt(0)}</div>
                <div>
                    <h4>${mechanicName}</h4>
                    <span class="status">Online</span>
                </div>
            </div>
            <div class="chat-actions">
                <button class="rate-btn" onclick="showRatingModal(${mechanicId}, '${mechanicName}')">
                    <i class="fas fa-star"></i>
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
            <form onsubmit="sendMessage(event)">
                <div class="input-group">
                    <input type="text" id="messageInput" placeholder="Digite sua mensagem..." required>
                    <button type="submit">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </form>
        </div>
    `;
    
    loadMessages(mechanicId);
}

async function loadMessages(mechanicId) {
    try {
        const response = await makeRequest(`/api/client-messages/${mechanicId}`);
        
        if (!response.ok) {
            throw new Error(`Erro ${response.status}`);
        }
        
        const messages = await response.json();
        
        const container = document.getElementById('messagesArea');
        if (!container) return;
        
        if (!Array.isArray(messages) || messages.length === 0) {
            container.innerHTML = '<div class="empty-messages"><p>Nenhuma mensagem ainda</p></div>';
            return;
        }
        
        container.innerHTML = messages.map(message => `
            <div class="message ${message.is_mine ? 'sent' : 'received'}">
                <div class="message-content">
                    <p>${message.content || 'Mensagem vazia'}</p>
                    <span class="time" data-time="${message.created_at}">${formatRealTime(message.created_at)}</span>
                </div>
            </div>
        `).join('');
        
        container.scrollTop = container.scrollHeight;
    } catch (error) {
        console.error('Erro ao carregar mensagens:', error);
        const container = document.getElementById('messagesArea');
        if (container) {
            container.innerHTML = '<div class="error-state">Erro ao carregar mensagens</div>';
        }
    }
}

async function sendMessage(event) {
    event.preventDefault();
    
    const input = document.getElementById('messageInput');
    const content = input.value.trim();
    if (!content) return;
    
    try {
        const response = await makeRequest('/api/client-messages', {
            method: 'POST',
            body: JSON.stringify({
                receiver_id: currentMechanicId,
                content: content
            })
        });
        
        if (response.ok) {
            input.value = '';
            loadMessages(currentMechanicId);
        }
    } catch (error) {
        console.error('Erro ao enviar mensagem:', error);
    }
}

function showRatingModal(mechanicId, mechanicName) {
    currentMechanicId = mechanicId;
    currentRating = 0;
    
    document.getElementById('ratingMechanicInfo').innerHTML = `
        <div class="mechanic-card">
            <div class="mechanic-avatar">${mechanicName.charAt(0)}</div>
            <h5>${mechanicName}</h5>
        </div>
    `;
    
    // Reset stars
    document.querySelectorAll('.stars i').forEach(star => {
        star.classList.remove('active');
    });
    
    const modal = new bootstrap.Modal(document.getElementById('ratingModal'));
    modal.show();
}

function setupRatingStars() {
    document.querySelectorAll('.stars i').forEach(star => {
        star.addEventListener('click', function() {
            currentRating = parseInt(this.dataset.rating);
            
            document.querySelectorAll('.stars i').forEach((s, index) => {
                if (index < currentRating) {
                    s.classList.add('active');
                } else {
                    s.classList.remove('active');
                }
            });
        });
    });
}

document.getElementById('ratingForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    if (currentRating === 0) {
        showNotification('Selecione uma avaliação', 'error');
        return;
    }
    
    const data = {
        mechanic_id: currentMechanicId,
        rating: currentRating,
        comment: document.getElementById('ratingComment').value
    };
    
    try {
        const response = await makeRequest('/api/rate-mechanic', {
            method: 'POST',
            body: JSON.stringify(data)
        });
        
        if (response.ok) {
            const result = await response.json();
            showNotification('Avaliação enviada com sucesso!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('ratingModal')).hide();
            document.getElementById('ratingComment').value = '';
            
            // Atualizar avaliação do mecânico na lista
            if (result.new_average) {
                updateMechanicRating(currentMechanicId, result.new_average);
            }
            
            loadMyCalls();
        }
    } catch (error) {
        console.error('Erro ao enviar avaliação:', error);
        showNotification('Erro ao enviar avaliação', 'error');
    }
});

function updateMechanicRating(mechanicId, newRating) {
    // Atualizar na lista de mecânicos se existir
    const mechanicElements = document.querySelectorAll(`[data-mechanic-id="${mechanicId}"]`);
    mechanicElements.forEach(element => {
        const ratingElement = element.querySelector('.rating span');
        if (ratingElement) {
            ratingElement.textContent = newRating;
        }
        
        // Atualizar estrelas
        const stars = element.querySelectorAll('.rating i');
        const rating = parseFloat(newRating);
        stars.forEach((star, index) => {
            if (index < Math.floor(rating)) {
                star.classList.add('active');
            } else {
                star.classList.remove('active');
            }
        });
    });
    
    // Recarregar lista de mecânicos para garantir atualização
    setTimeout(() => {
        loadMechanics();
    }, 1000);
}

function closeChat() {
    currentMechanicId = null;
    document.getElementById('chatArea').innerHTML = `
        <div class="chat-placeholder">
            <i class="fas fa-comments"></i>
            <h3>Selecione um mecânico</h3>
            <p>Escolha um mecânico para conversar</p>
        </div>
    `;
}

function getStatusText(status) {
    const statusMap = {
        'pending': 'Pendente',
        'accepted': 'Aceito',
        'completed': 'Concluído',
        'cancelled': 'Cancelado'
    };
    return statusMap[status] || status;
}

function getStatusIcon(status) {
    const iconMap = {
        'pending': 'fa-clock',
        'accepted': 'fa-check-circle',
        'completed': 'fa-flag-checkered',
        'cancelled': 'fa-times-circle'
    };
    return iconMap[status] || 'fa-circle';
}

function getUrgencyIcon(urgency) {
    const iconMap = {
        'low': 'fa-chevron-down',
        'medium': 'fa-minus',
        'high': 'fa-exclamation-triangle'
    };
    return iconMap[urgency] || 'fa-circle';
}

async function cancelCall(callId) {
    if (!confirm('Tem certeza que deseja encerrar esta urgência?')) {
        return;
    }
    
    try {
        const response = await makeRequest('/api/cancel-call', {
            method: 'POST',
            body: JSON.stringify({ call_id: callId })
        });
        
        const result = await response.json();
        
        if (response.ok && result.success) {
            showNotification(result.message, 'success');
            loadMyCalls();
        } else {
            showNotification(result.error || 'Erro ao cancelar chamado', 'error');
        }
    } catch (error) {
        console.error('Erro:', error);
        showNotification('Erro ao cancelar chamado', 'error');
    }
}

function generateStars(rating) {
    let stars = '';
    for (let i = 1; i <= 5; i++) {
        stars += `<i class="fas fa-star ${i <= rating ? 'active' : ''}"></i>`;
    }
    return stars;
}



function editCarInfo() {
    window.location.href = '/profile';
}

async function loadCartCount() {
    try {
        const response = await makeRequest('/api/cart/count');
        const data = await response.json();
        const cartCountElement = document.getElementById('cartCount');
        const newCount = data.count || 0;
        
        if (cartCountElement.textContent != newCount && newCount > 0) {
            // Animar quando há nova adição
            cartCountElement.style.transform = 'scale(1.3)';
            cartCountElement.style.background = '#28a745';
            setTimeout(() => {
                cartCountElement.style.transform = 'scale(1)';
                cartCountElement.style.background = '#dc3545';
            }, 300);
            
            // Mostrar notificação se houve aumento
            if (parseInt(cartCountElement.textContent) < newCount) {
                showNotification('Novo item adicionado ao carrinho!', 'success');
            }
        }
        
        cartCountElement.textContent = newCount;
    } catch (error) {
        console.error('Erro ao carregar contador do carrinho:', error);
        document.getElementById('cartCount').textContent = '0';
    }
}

let lastCartCheck = null;

function startCartPolling() {
    // Verificar atualizações do carrinho a cada 5 segundos
    setInterval(async () => {
        try {
            const url = lastCartCheck ? 
                `/api/cart/updates?last_check=${encodeURIComponent(lastCartCheck)}` : 
                '/api/cart/updates';
                
            const response = await makeRequest(url);
            const data = await response.json();
            
            if (data.has_updates) {
                loadCartCount();
            }
            
            lastCartCheck = data.timestamp;
        } catch (error) {
            console.error('Erro ao verificar atualizações do carrinho:', error);
        }
    }, 5000);
}

function searchParts() {
    const query = document.getElementById('partsSearchInput').value.trim();
    if (!query) return;
    
    const resultsContainer = document.getElementById('partsResults');
    resultsContainer.innerHTML = '<div class="loading">Buscando peças...</div>';
    
    setTimeout(() => {
        const mockParts = [
            { id: 1, name: 'Filtro de Óleo', brand: 'Bosch', price: 25.90 },
            { id: 2, name: 'Pastilha de Freio', brand: 'Brembo', price: 89.90 },
            { id: 3, name: 'Vela de Ignição', brand: 'NGK', price: 15.50 }
        ];
        
        const filteredParts = mockParts.filter(part => 
            part.name.toLowerCase().includes(query.toLowerCase())
        );
        
        if (filteredParts.length === 0) {
            resultsContainer.innerHTML = '<div class="empty-state"><i class="fas fa-search"></i><p>Nenhuma peça encontrada</p></div>';
            return;
        }
        
        resultsContainer.innerHTML = `
            <div class="parts-grid">
                ${filteredParts.map(part => `
                    <div class="part-card">
                        <div class="part-image">
                            <i class="fas fa-cog"></i>
                        </div>
                        <div class="part-info">
                            <h5>${part.name}</h5>
                            <p class="brand">${part.brand}</p>
                            <div class="price">R$ ${part.price.toFixed(2).replace('.', ',')}</div>
                            <button class="btn-add-cart" onclick="addToCart(${part.id}, '${part.name}', ${part.price})">
                                <i class="fas fa-cart-plus"></i> Adicionar
                            </button>
                        </div>
                    </div>
                `).join('')}
            </div>
        `;
    }, 1000);
}

async function addToCart(id, name, price) {
    try {
        const response = await makeRequest('/cart/add', {
            method: 'POST',
            body: JSON.stringify({
                product_id: id,
                product_name: name,
                product_price: price,
                quantity: 1,
                product_type: 'part'
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            loadCartCount();
            showNotification(data.message, 'success');
        } else {
            showNotification('Erro ao adicionar item ao carrinho', 'error');
        }
    } catch (error) {
        console.error('Erro ao adicionar ao carrinho:', error);
        showNotification('Erro ao adicionar item ao carrinho', 'error');
    }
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

async function uploadCarPhoto() {
    const input = document.getElementById('carPhotoInput');
    const file = input.files[0];
    
    if (!file) return;
    
    // Validar tipo de arquivo
    if (!file.type.startsWith('image/')) {
        showNotification('Por favor, selecione apenas arquivos de imagem', 'error');
        return;
    }
    
    // Validar tamanho (2MB)
    if (file.size > 2 * 1024 * 1024) {
        showNotification('A imagem deve ter no máximo 2MB', 'error');
        return;
    }
    
    const formData = new FormData();
    formData.append('car_photo', file);
    
    try {
        showNotification('Enviando foto...', 'info');
        
        const response = await fetch('/profile/car-photo', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification(result.message, 'success');
            
            // Atualizar a imagem na tela
            const carImageDiv = document.querySelector('.car-image');
            carImageDiv.innerHTML = `
                <img src="${result.photo_url}" alt="Meu Carro" id="carPhotoPreview">
                <div class="photo-overlay">
                    <i class="fas fa-camera"></i>
                    <span>Alterar foto</span>
                </div>
                <input type="file" id="carPhotoInput" accept="image/*" style="display: none;" onchange="uploadCarPhoto()">
            `;
            
            // Reativar o clique
            carImageDiv.onclick = () => document.getElementById('carPhotoInput').click();
        } else {
            showNotification(result.message, 'error');
        }
    } catch (error) {
        console.error('Erro ao fazer upload:', error);
        showNotification('Erro ao enviar foto', 'error');
    }
}
</script>

<style>
.client-dashboard {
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
    background: linear-gradient(45deg, #007bff, #0056b3);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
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

.emergency-section, .calls-section, .chat-section {
    margin: 2rem 0;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}

.section-header h2 {
    color: #FFD700;
    font-size: 1.5rem;
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.section-header p {
    color: #fff;
    opacity: 0.8;
    margin: 0;
}

.refresh-btn {
    background: linear-gradient(45deg, #FFD700, #FFA500);
    color: #000;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.refresh-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
}

.emergency-form-card {
    background: linear-gradient(145deg, rgba(255, 215, 0, 0.08), rgba(255, 215, 0, 0.03));
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 20px;
    padding: 2rem;
}

.form-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    color: #FFD700;
    font-weight: 600;
    margin-bottom: 0.5rem;
    display: block;
}

.form-control {
    width: 100%;
    padding: 0.75rem;
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 8px;
    color: #FFD700;
    outline: none;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #FFD700;
    background: rgba(255, 215, 0, 0.1);
    box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.1);
}

.form-control option {
    background: #000;
    color: #FFD700;
}

.btn-emergency {
    width: 100%;
    background: linear-gradient(45deg, #dc3545, #c82333);
    color: white;
    border: none;
    padding: 1rem 2rem;
    border-radius: 25px;
    font-weight: 700;
    font-size: 1.1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
}

.btn-emergency:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(220, 53, 69, 0.4);
}

.call-card {
    position: relative;
    background: rgba(0, 0, 0, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 20px;
    margin-bottom: 1.5rem;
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

.call-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px rgba(255, 215, 0, 0.3);
    border-color: #FFD700;
}

.call-card.accepted {
    border-color: rgba(16, 185, 129, 0.4);
    box-shadow: 0 0 20px rgba(16, 185, 129, 0.1);
}

.call-card.completed {
    border-color: rgba(59, 130, 246, 0.4);
    box-shadow: 0 0 20px rgba(59, 130, 246, 0.1);
}

.call-card.cancelled {
    border-color: rgba(239, 68, 68, 0.4);
    box-shadow: 0 0 20px rgba(239, 68, 68, 0.1);
}

.call-status-indicator {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #FFD700, #FFA500);
}

.call-status-indicator.accepted {
    background: linear-gradient(90deg, #10b981, #059669);
}

.call-status-indicator.completed {
    background: linear-gradient(90deg, #3b82f6, #1d4ed8);
}

.call-status-indicator.cancelled {
    background: linear-gradient(90deg, #ef4444, #dc2626);
}

.call-content {
    padding: 2rem;
}

.call-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1.5rem;
    gap: 1rem;
}

.call-title-section {
    flex: 1;
}

.call-title-section h4 {
    color: #FFD700;
    margin: 0 0 1rem 0;
    font-size: 1.3rem;
    font-weight: 700;
    line-height: 1.2;
}

.call-badges {
    display: flex;
    gap: 0.75rem;
    flex-wrap: wrap;
}

.urgency-badge, .status-badge {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    border-radius: 25px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    backdrop-filter: blur(10px);
    border: 1px solid;
}

.urgency-badge.high {
    background: rgba(239, 68, 68, 0.2);
    color: #fca5a5;
    border-color: rgba(239, 68, 68, 0.3);
}

.urgency-badge.medium {
    background: rgba(245, 158, 11, 0.2);
    color: #fbbf24;
    border-color: rgba(245, 158, 11, 0.3);
}

.urgency-badge.low {
    background: rgba(16, 185, 129, 0.2);
    color: #6ee7b7;
    border-color: rgba(16, 185, 129, 0.3);
}

.status-badge.pending {
    background: rgba(245, 158, 11, 0.2);
    color: #fbbf24;
    border-color: rgba(245, 158, 11, 0.3);
}

.status-badge.accepted {
    background: rgba(16, 185, 129, 0.2);
    color: #6ee7b7;
    border-color: rgba(16, 185, 129, 0.3);
}

.status-badge.completed {
    background: rgba(59, 130, 246, 0.2);
    color: #93c5fd;
    border-color: rgba(59, 130, 246, 0.3);
}

.status-badge.cancelled {
    background: rgba(239, 68, 68, 0.2);
    color: #fca5a5;
    border-color: rgba(239, 68, 68, 0.3);
}

.call-time {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #fff;
    opacity: 0.7;
    font-size: 0.9rem;
    white-space: nowrap;
}

.call-description {
    margin-bottom: 2rem;
}

.call-description p {
    color: #fff;
    opacity: 0.9;
    line-height: 1.6;
    margin: 0;
    font-size: 1rem;
}

.mechanic-section {
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 15px;
    padding: 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
}

.mechanic-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.mechanic-avatar {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #FFD700, #FFA500);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
    font-weight: 700;
    font-size: 1.2rem;
}

.mechanic-details {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.mechanic-label {
    color: #fff;
    opacity: 0.7;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.mechanic-name {
    color: #FFD700;
    font-weight: 600;
    font-size: 1.1rem;
}

.call-actions {
    display: flex;
    gap: 0.75rem;
}

.action-btn {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    font-size: 0.9rem;
    min-width: 100px;
    justify-content: center;
}

.action-btn.chat-btn {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
}

.action-btn.rate-btn {
    background: linear-gradient(135deg, #FFD700, #FFA500);
    color: #000;
}

.action-btn.cancel-btn {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

.action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
}

.waiting-section {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem;
    background: rgba(245, 158, 11, 0.1);
    border: 1px solid rgba(245, 158, 11, 0.2);
    border-radius: 15px;
    justify-content: center;
}

.waiting-animation {
    display: flex;
    gap: 0.5rem;
}

.pulse-dot {
    width: 8px;
    height: 8px;
    background: #fbbf24;
    border-radius: 50%;
    animation: pulse 1.5s ease-in-out infinite;
}

.pulse-dot:nth-child(2) {
    animation-delay: 0.2s;
}

.pulse-dot:nth-child(3) {
    animation-delay: 0.4s;
}

@keyframes pulse {
    0%, 80%, 100% {
        transform: scale(0.8);
        opacity: 0.5;
    }
    40% {
        transform: scale(1.2);
        opacity: 1;
    }
}

.waiting-text {
    color: #fbbf24;
    font-weight: 600;
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .call-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .call-badges {
        width: 100%;
    }
    
    .mechanic-section {
        flex-direction: column;
        text-align: center;
        gap: 1.5rem;
    }
    
    .call-actions {
        width: 100%;
        justify-content: center;
    }
    
    .action-btn {
        flex: 1;
        justify-content: center;
    }
    
    .call-content {
        padding: 1.5rem;
    }
}

@media (max-width: 480px) {
    .call-badges {
        flex-direction: column;
    }
    
    .urgency-badge, .status-badge {
        justify-content: center;
    }
    
    .call-actions {
        flex-direction: column;
    }
    
    .call-content {
        padding: 1rem;
    }
    
    .call-title-section h4 {
        font-size: 1.1rem;
    }
}

.chat-container {
    background: linear-gradient(145deg, rgba(255, 215, 0, 0.08), rgba(255, 215, 0, 0.03));
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 20px;
    overflow: hidden;
    display: grid;
    grid-template-columns: 320px 1fr;
    min-height: 600px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.mechanics-sidebar {
    background: rgba(255, 215, 0, 0.03);
    border-right: 1px solid rgba(255, 215, 0, 0.2);
    display: flex;
    flex-direction: column;
}

.mechanics-header {
    padding: 1rem;
    border-bottom: 1px solid rgba(255, 215, 0, 0.2);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.mechanics-header h4 {
    color: #FFD700;
    margin: 0;
}

.count {
    background: #FFD700;
    color: #000;
    padding: 0.25rem 0.5rem;
    border-radius: 10px;
    font-size: 0.8rem;
    font-weight: bold;
}

.mechanic-item {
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

.mechanic-item::before {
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

.mechanic-item:hover {
    background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
    transform: translateX(3px);
    box-shadow: 0 4px 15px rgba(255, 215, 0, 0.2);
    border-color: rgba(255, 215, 0, 0.3);
}

.mechanic-item:hover::before {
    transform: scaleY(1);
}

.mechanic-avatar {
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, #FFD700, #FFA500);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
    font-weight: 700;
    font-size: 1.1rem;
    flex-shrink: 0;
    box-shadow: 0 2px 8px rgba(255, 215, 0, 0.3);
}

.mechanic-info {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.mechanic-info h5 {
    color: #FFD700;
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.rating {
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.rating i {
    color: #666;
    font-size: 0.75rem;
    transition: color 0.2s ease;
}

.rating i.active {
    color: #FFD700;
}

.rating span {
    color: #FFD700;
    font-size: 0.8rem;
    font-weight: 600;
    margin-left: 0.25rem;
}

.mechanic-info p {
    color: #fff;
    opacity: 0.7;
    margin: 0;
    font-size: 0.75rem;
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

.chat-header .mechanic-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.chat-header h4 {
    color: #FFD700;
    margin: 0;
}

.chat-actions {
    display: flex;
    gap: 0.5rem;
}

.close-chat {
    width: 30px;
    height: 30px;
    background: rgba(220, 53, 69, 0.1);
    border: 1px solid rgba(220, 53, 69, 0.3);
    border-radius: 50%;
    color: #dc3545;
    cursor: pointer;
    transition: all 0.3s ease;
}

.close-chat:hover {
    background: #dc3545;
    color: white;
}

.messages-area {
    flex: 1;
    padding: 1rem;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 1rem;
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
    max-width: 75%;
    padding: 1rem 1.25rem;
    border-radius: 18px;
    position: relative;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.message.sent .message-content {
    background: linear-gradient(135deg, #FFD700, #FFA500);
    color: #000;
    border-bottom-right-radius: 6px;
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

.loading, .empty-state {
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

.mechanic-card {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(255, 215, 0, 0.05);
    border-radius: 10px;
    margin-bottom: 1rem;
}

.rating-stars {
    margin: 1rem 0;
}

.rating-stars label {
    color: #FFD700;
    font-weight: 600;
    margin-bottom: 0.5rem;
    display: block;
}

.stars {
    display: flex;
    gap: 0.25rem;
}

.stars i {
    font-size: 1.5rem;
    color: #666;
    cursor: pointer;
    transition: all 0.3s ease;
}

.stars i:hover,
.stars i.active {
    color: #ffc107;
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

.search-parts-btn, .cart-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.25rem;
    background: rgba(255, 215, 0, 0.1);
    border: 1px solid rgba(255, 215, 0, 0.3);
    color: #FFD700;
    padding: 0.75rem;
    border-radius: 12px;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s ease;
    min-width: 80px;
}

.search-parts-btn:hover, .cart-btn:hover {
    background: #FFD700;
    color: #000;
    transform: translateY(-2px);
}

.cart-count {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #dc3545;
    color: white;
    border-radius: 50%;
    width: 18px;
    height: 18px;
    font-size: 0.7rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    transform-origin: center;
}

.cart-btn {
    position: relative;
}

.car-info-section {
    margin: 2rem 0;
}

.car-info-card {
    background: linear-gradient(145deg, rgba(255, 215, 0, 0.08), rgba(255, 215, 0, 0.03));
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 20px;
    padding: 2rem;
    display: grid;
    grid-template-columns: 200px 1fr auto;
    gap: 2rem;
    align-items: center;
}

.car-image {
    width: 200px;
    height: 150px;
    border-radius: 15px;
    overflow: hidden;
    background: rgba(255, 215, 0, 0.05);
    position: relative;
    transition: all 0.3s ease;
}

.car-image:hover {
    transform: scale(1.02);
    box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
}

.car-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.car-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: #FFD700;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.car-placeholder:hover {
    background: rgba(255, 215, 0, 0.1);
}

.car-placeholder i {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.photo-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #FFD700;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.car-image:hover .photo-overlay {
    opacity: 1;
}

.photo-overlay i {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

.photo-overlay span {
    font-size: 0.9rem;
    font-weight: 600;
}

.car-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.detail-item {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.detail-item label {
    color: #FFD700;
    font-weight: 600;
    font-size: 0.9rem;
}

.detail-item span {
    color: #fff;
    font-size: 1.1rem;
}

.btn-edit-car {
    background: linear-gradient(45deg, #FFD700, #FFA500);
    color: #000;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-edit-car:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
}

.parts-results {
    margin-top: 1.5rem;
    max-height: 400px;
    overflow-y: auto;
}

.parts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1rem;
}

.part-card {
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 10px;
    padding: 1rem;
    text-align: center;
    transition: all 0.3s ease;
}

.part-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 215, 0, 0.2);
}

.part-image {
    width: 60px;
    height: 60px;
    background: #FFD700;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    color: #000;
    font-size: 1.5rem;
}

.part-info h5 {
    color: #FFD700;
    margin-bottom: 0.5rem;
}

.brand {
    color: #fff;
    opacity: 0.7;
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}

.price {
    color: #FFD700;
    font-weight: bold;
    font-size: 1.1rem;
    margin-bottom: 1rem;
}

.btn-add-cart {
    width: 100%;
    background: linear-gradient(45deg, #28a745, #1e7e34);
    color: white;
    border: none;
    padding: 0.5rem;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-add-cart:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
}

@media (max-width: 768px) {
    .car-info-card {
        grid-template-columns: 1fr;
        text-align: center;
    }
    
    .parts-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
    
    .chat-container {
        grid-template-columns: 1fr;
        height: auto;
    }
    
    .mechanics-sidebar {
        border-right: none;
        border-bottom: 1px solid rgba(255, 215, 0, 0.2);
    }
    
    .call-footer {
        flex-direction: column;
        gap: 1rem;
        align-items: flex-start;
    }
    
    .mechanic-info {
        flex-wrap: wrap;
    }
}
</style>
@endsection
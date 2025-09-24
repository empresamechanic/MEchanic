@extends('layouts.app')

@section('title', 'Painel do Cliente')

@section('content')
<div class="client-dashboard">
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
                        <p>{{ Auth::user()->car_model ?? 'Cadastre seu veículo' }}</p>
                    </div>
                </div>
                
                <div class="header-actions">
                    <a href="{{ route('cart.index') }}" class="cart-btn">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count" id="cartCount">{{ $cartCount ?? 0 }}</span>
                    </a>
                    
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
                    <i class="fas fa-car"></i>
                </div>
                <div class="stat-info">
                    <h3>Meu Veículo</h3>
                    <p>{{ Auth::user()->car_model ?? 'Não cadastrado' }}</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-info">
                    <h3>Carrinho</h3>
                    <p>{{ $cartCount ?? 0 }} itens</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-comments"></i>
                </div>
                <div class="stat-info">
                    <h3>Mensagens</h3>
                    <p>3 conversas</p>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Vehicle Section -->
            <div class="content-card">
                <div class="card-header">
                    <h2><i class="fas fa-car"></i> Informações do Veículo</h2>
                </div>
                <div class="card-body">
                    @if(Auth::user()->car_model)
                        <div class="vehicle-info">
                            <div class="vehicle-image">
                                <img id="carImage" src="" alt="Veículo" style="display: none;">
                                <div id="carPlaceholder" class="image-placeholder">
                                    <i class="fas fa-car"></i>
                                    <p>Carregando...</p>
                                </div>
                            </div>
                            <div class="vehicle-details">
                                <div class="detail-item">
                                    <label>Modelo:</label>
                                    <span>{{ Auth::user()->car_model }}</span>
                                </div>
                                <div class="detail-item">
                                    <label>Ano:</label>
                                    <span>{{ Auth::user()->car_year ?? 'Não informado' }}</span>
                                </div>
                                <div class="detail-item">
                                    <label>Proprietário:</label>
                                    <span>{{ Auth::user()->name }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="card-actions">
                            <button class="btn-primary" onclick="searchParts()">
                                <i class="fas fa-search"></i> Buscar Peças
                            </button>
                            <a href="{{ route('profile.show') }}" class="btn-secondary">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="fas fa-car"></i>
                            <h3>Cadastre seu veículo</h3>
                            <p>Para encontrar as peças certas, precisamos saber qual é o seu carro.</p>
                            <a href="{{ route('profile.show') }}" class="btn-primary">
                                <i class="fas fa-plus"></i> Cadastrar Veículo
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Parts Section -->
            <div class="content-card">
                <div class="card-header">
                    <h2><i class="fas fa-cogs"></i> Peças Disponíveis</h2>
                </div>
                <div class="card-body">
                    <div id="partsContainer">
                        <div class="empty-state">
                            <i class="fas fa-search"></i>
                            <h3>Busque por peças</h3>
                            <p>Clique em "Buscar Peças" para ver as opções disponíveis.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Emergency Section -->
            <div class="content-card">
                <div class="card-header">
                    <h2><i class="fas fa-exclamation-triangle"></i> Chamado de Emergência</h2>
                </div>
                <div class="card-body">
                    <div class="emergency-container">
                        <div class="emergency-form">
                            <h3>Precisa de Ajuda?</h3>
                            <p>Descreva seu problema e um mecânico irá aceitar seu chamado</p>
                            
                            <form id="emergencyForm" onsubmit="createEmergencyCall(event)">
                                <div class="form-group">
                                    <label>Título do Problema</label>
                                    <input type="text" id="emergencyTitle" placeholder="Ex: Carro não liga" required>
                                </div>
                                
                                <div class="form-group">
                                    <label>Descrição Detalhada</label>
                                    <textarea id="emergencyDescription" rows="4" placeholder="Descreva o problema em detalhes..." required></textarea>
                                </div>
                                
                                <div class="form-group">
                                    <label>Nível de Urgência</label>
                                    <select id="emergencyUrgency" required>
                                        <option value="low">Baixa - Posso esperar</option>
                                        <option value="medium" selected>Média - Preciso de ajuda hoje</option>
                                        <option value="high">Alta - É uma emergência!</option>
                                    </select>
                                </div>
                                
                                <button type="submit" class="btn-emergency">
                                    <i class="fas fa-paper-plane"></i> Enviar Chamado
                                </button>
                            </form>
                        </div>
                        
                        <div class="my-calls">
                            <h4>Meus Chamados</h4>
                            <div id="myCallsList">
                                <div class="loading">Carregando...</div>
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
    loadCarImage();
    loadMyCalls();
    loadCartCount();
    setInterval(loadMyCalls, 10000);
    setInterval(loadCartCount, 5000);
});

async function createEmergencyCall(event) {
    event.preventDefault();
    
    const data = {
        title: document.getElementById('emergencyTitle').value,
        description: document.getElementById('emergencyDescription').value,
        urgency: document.getElementById('emergencyUrgency').value
    };
    
    try {
        const response = await fetch('/api/emergency-call', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        if (result.success) {
            alert('Chamado enviado! Aguarde um mecânico aceitar.');
            document.getElementById('emergencyForm').reset();
            loadMyCalls();
        }
    } catch (error) {
        console.error('Erro ao criar chamado:', error);
        alert('Erro ao enviar chamado');
    }
}

async function loadMyCalls() {
    try {
        const response = await fetch('/api/my-calls');
        const calls = await response.json();
        
        let html = '';
        if (calls.length === 0) {
            html = '<div class="empty-calls">Nenhum chamado ainda</div>';
        } else {
            calls.forEach(call => {
                const statusClass = call.status === 'accepted' ? 'accepted' : call.status === 'pending' ? 'pending' : 'completed';
                const urgencyClass = call.urgency === 'high' ? 'urgent' : call.urgency === 'medium' ? 'medium' : 'low';
                
                html += `
                    <div class="call-item ${statusClass}">
                        <div class="call-header">
                            <h5>${call.title}</h5>
                            <span class="status-badge ${statusClass}">${call.status.toUpperCase()}</span>
                        </div>
                        <div class="call-body">
                            <p>${call.description}</p>
                            <div class="call-meta">
                                <span class="urgency ${urgencyClass}">${call.urgency.toUpperCase()}</span>
                                <span class="date">${call.created_at}</span>
                                ${call.mechanic_name ? `<span class="mechanic">Mecânico: ${call.mechanic_name}</span>` : ''}
                            </div>
                        </div>
                        ${call.status === 'accepted' && call.mechanic_name ? `
                            <div class="call-actions">
                                <button class="btn-chat" onclick="startChat('${call.mechanic_name}', ${call.id})">
                                    <i class="fas fa-comments"></i> Conversar
                                </button>
                            </div>
                        ` : ''}
                        ${call.status === 'completed' && !call.rated ? `
                            <div class="call-actions">
                                <button class="btn-rate" onclick="showRatingModal(${call.id}, '${call.mechanic_name}')">
                                    <i class="fas fa-star"></i> Avaliar Serviço
                                </button>
                            </div>
                        ` : ''}
                    </div>
                `;
            });
        }
        
        document.getElementById('myCallsList').innerHTML = html;
    } catch (error) {
        console.error('Erro ao carregar chamados:', error);
    }
}

let activeChatMechanicId = null;

async function startChat(mechanicName, callId) {
    activeChatMechanicId = callId;
    
    // Buscar ID do mecânico pelo callId
    try {
        const response = await fetch(`/api/emergency-call/${callId}`);
        const call = await response.json();
        const mechanicId = call.mechanic_id;
        
        // Carregar mensagens existentes
        const messagesResponse = await fetch(`/api/messages/${mechanicId}`);
        const messages = await messagesResponse.json();
        
        let messagesHtml = '';
        messages.forEach(message => {
            const messageClass = message.is_mine ? 'sent' : 'received';
            messagesHtml += `
                <div class="message ${messageClass}">
                    <p>${message.message}</p>
                    <span class="time">${message.time}</span>
                </div>
            `;
        });
        
        // Criar modal de chat
        const modal = document.createElement('div');
        modal.className = 'chat-modal';
        modal.innerHTML = `
            <div class="chat-modal-content">
                <div class="chat-header">
                    <div class="mechanic-info">
                        <div class="mechanic-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="mechanic-details">
                            <h5>${mechanicName}</h5>
                            <span class="status">Online</span>
                        </div>
                    </div>
                    <button onclick="closeChatModal()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <div class="chat-messages" id="modalChatMessages">
                    ${messagesHtml || '<div class="message received"><p>Olá! Estou aqui para ajudar com seu problema.</p><span class="time">' + new Date().toLocaleTimeString('pt-BR', {hour: '2-digit', minute: '2-digit'}) + '</span></div>'}
                </div>
                
                <div class="chat-input">
                    <form onsubmit="sendChatMessage(event, ${mechanicId})">
                        <input type="text" id="modalMessageInput" placeholder="Digite sua mensagem..." required>
                        <button type="submit">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        setTimeout(() => {
            modal.classList.add('show');
            const messagesContainer = document.getElementById('modalChatMessages');
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }, 10);
        
    } catch (error) {
        console.error('Erro ao carregar chat:', error);
        alert('Erro ao carregar chat');
    }
}

function closeChatModal() {
    const modal = document.querySelector('.chat-modal');
    if (modal) {
        modal.classList.remove('show');
        setTimeout(() => modal.remove(), 300);
    }
    activeChatMechanicId = null;
}

async function sendChatMessage(event, mechanicId) {
    event.preventDefault();
    
    const input = document.getElementById('modalMessageInput');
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
                receiver_id: mechanicId,
                message: message
            })
        });
        
        if (response.ok) {
            const messageData = await response.json();
            const messagesContainer = document.getElementById('modalChatMessages');
            
            messagesContainer.innerHTML += `
                <div class="message sent">
                    <p>${messageData.message}</p>
                    <span class="time">${messageData.time}</span>
                </div>
            `;
            
            input.value = '';
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        } else {
            alert('Erro ao enviar mensagem');
        }
    } catch (error) {
        console.error('Erro ao enviar mensagem:', error);
        alert('Erro ao enviar mensagem');
    }
}

async function loadCarImage() {
    const carModel = '{{ Auth::user()->car_model }}';
    if (!carModel) return;
    
    const carImage = document.getElementById('carImage');
    const placeholder = document.getElementById('carPlaceholder');
    
    try {
        const imageUrl = `https://source.unsplash.com/400x250/?${encodeURIComponent(carModel + ' car')}`;
        
        carImage.onload = function() {
            placeholder.style.display = 'none';
            carImage.style.display = 'block';
        };
        
        carImage.onerror = function() {
            carImage.src = 'https://via.placeholder.com/400x250/FFD700/000000?text=Veículo';
        };
        
        carImage.src = imageUrl;
    } catch (error) {
        placeholder.innerHTML = '<i class="fas fa-exclamation-triangle"></i><p>Erro ao carregar</p>';
    }
}

function searchParts() {
    const container = document.getElementById('partsContainer');
    
    container.innerHTML = '<div class="loading"><i class="fas fa-spinner fa-spin"></i> Buscando peças...</div>';
    
    setTimeout(() => {
        const parts = [
            { id: 1, name: 'Filtro de Óleo', price: 25.90, brand: 'Mann Filter' },
            { id: 2, name: 'Pastilha de Freio', price: 89.90, brand: 'Bosch' },
            { id: 3, name: 'Vela de Ignição', price: 15.50, brand: 'NGK' },
            { id: 4, name: 'Correia Dentada', price: 45.00, brand: 'Gates' }
        ];
        
        let html = '<div class="parts-grid">';
        parts.forEach(part => {
            html += `
                <div class="part-card">
                    <div class="part-image">
                        <img src="https://via.placeholder.com/150x100/FFD700/000000?text=${part.name}" alt="${part.name}">
                    </div>
                    <div class="part-info">
                        <h4>${part.name}</h4>
                        <p class="brand">${part.brand}</p>
                        <p class="price">R$ ${part.price.toFixed(2).replace('.', ',')}</p>
                        <button class="btn-add-cart" onclick="addToCart(${part.id}, '${part.name}', ${part.price})">
                            <i class="fas fa-cart-plus"></i> Adicionar
                        </button>
                    </div>
                </div>
            `;
        });
        html += '</div>';
        
        container.innerHTML = html;
    }, 2000);
}





async function viewProfile(mechanicId) {
    try {
        const response = await fetch(`/api/mechanic/${mechanicId}`);
        const mechanic = await response.json();
        
        showMechanicProfile(mechanic);
    } catch (error) {
        console.error('Erro ao carregar perfil:', error);
        alert('Erro ao carregar perfil do mecânico');
    }
}

function showMechanicProfile(mechanic) {
    const modal = document.createElement('div');
    modal.className = 'profile-modal';
    modal.innerHTML = `
        <div class="profile-modal-content">
            <div class="profile-header">
                <div class="profile-avatar-large">
                    <span>${mechanic.name.charAt(0)}</span>
                </div>
                <div class="profile-info">
                    <h2>${mechanic.name}</h2>
                    <p>${mechanic.specialties}</p>
                    <div class="profile-stats">
                        <div class="stat">
                            <i class="fas fa-star"></i>
                            <span>${mechanic.average_rating} (${mechanic.total_ratings} avaliações)</span>
                        </div>
                        <div class="stat">
                            <i class="fas fa-tools"></i>
                            <span>${mechanic.services_completed} serviços realizados</span>
                        </div>
                    </div>
                </div>
                <button class="close-modal" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="profile-body">
                <div class="services-section">
                    <h3><i class="fas fa-cogs"></i> Serviços Oferecidos</h3>
                    <div class="services-list">
                        ${mechanic.services.map(service => `
                            <div class="service-item">
                                <div class="service-icon">
                                    <i class="${service.icon}"></i>
                                </div>
                                <div class="service-details">
                                    <h4>${service.name}</h4>
                                    <p class="service-price">A partir de R$ ${service.price.toFixed(2).replace('.', ',')}</p>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                </div>
                
                <div class="ratings-section">
                    <h3><i class="fas fa-comments"></i> Avaliações dos Clientes</h3>
                    <div class="ratings-list">
                        ${mechanic.ratings.length > 0 ? mechanic.ratings.map(rating => `
                            <div class="rating-item">
                                <div class="rating-header">
                                    <div class="client-name">${rating.client_name}</div>
                                    <div class="rating-stars">
                                        ${Array.from({length: 5}, (_, i) => 
                                            `<i class="fas fa-star ${i < rating.rating ? 'active' : ''}"></i>`
                                        ).join('')}
                                    </div>
                                    <div class="rating-date">${rating.created_at}</div>
                                </div>
                                ${rating.comment ? `<p class="rating-comment">${rating.comment}</p>` : ''}
                            </div>
                        `).join('') : '<p class="no-ratings">Ainda não há avaliações para este mecânico.</p>'}
                    </div>
                </div>
                
                <div class="rate-section">
                    <h3><i class="fas fa-star"></i> Nova Avaliação</h3>
                    <p class="rate-description">Avalie este mecânico com base no serviço prestado</p>
                    <form id="ratingForm" onsubmit="submitRating(event, ${mechanic.id})">
                        <div class="rating-input">
                            <div class="stars-input">
                                ${Array.from({length: 5}, (_, i) => 
                                    `<i class="fas fa-star" data-rating="${i + 1}" onclick="setRating(${i + 1})"></i>`
                                ).join('')}
                            </div>
                            <input type="hidden" id="selectedRating" value="0">
                        </div>
                        <textarea id="ratingComment" placeholder="Descreva sua experiência com este mecânico..." rows="3"></textarea>
                        <button type="submit" class="btn-submit-rating">
                            <i class="fas fa-paper-plane"></i> Enviar Nova Avaliação
                        </button>
                    </form>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    setTimeout(() => modal.classList.add('show'), 10);
}

function closeModal() {
    const modal = document.querySelector('.profile-modal');
    if (modal) {
        modal.classList.remove('show');
        setTimeout(() => modal.remove(), 300);
    }
}

function setRating(rating) {
    document.getElementById('selectedRating').value = rating;
    const stars = document.querySelectorAll('.stars-input i');
    stars.forEach((star, index) => {
        star.classList.toggle('active', index < rating);
    });
}

async function submitRating(event, mechanicId) {
    event.preventDefault();
    
    const rating = document.getElementById('selectedRating').value;
    const comment = document.getElementById('ratingComment').value;
    
    if (rating == 0) {
        alert('Por favor, selecione uma avaliação');
        return;
    }
    
    try {
        const response = await fetch('/api/rate-mechanic', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                mechanic_id: mechanicId,
                rating: parseInt(rating),
                comment: comment
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Nova avaliação enviada com sucesso!');
            // Limpar formulário
            document.getElementById('selectedRating').value = '0';
            document.getElementById('ratingComment').value = '';
            document.querySelectorAll('.stars-input i').forEach(star => star.classList.remove('active'));
            
            // Recarregar perfil para mostrar nova avaliação
            setTimeout(() => {
                closeModal();
                viewProfile(mechanicId); // Reabrir com dados atualizados
            }, 1000);
        } else {
            alert('Erro ao enviar avaliação');
        }
    } catch (error) {
        console.error('Erro ao enviar avaliação:', error);
        alert('Erro ao enviar avaliação');
    }
}



async function loadCartCount() {
    try {
        const response = await fetch('/api/cart/count');
        const data = await response.json();
        document.getElementById('cartCount').textContent = data.count;
    } catch (error) {
        console.error('Erro ao carregar contador do carrinho:', error);
    }
}

function addToCart(id, name, price) {
    const cartCount = document.querySelector('.cart-count');
    let currentCount = parseInt(cartCount.textContent) || 0;
    cartCount.textContent = currentCount + 1;
    
    // Feedback visual
    const button = event.target.closest('.btn-add-cart');
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-check"></i> Adicionado!';
    button.style.background = '#28a745';
    
    setTimeout(() => {
        button.innerHTML = originalText;
        button.style.background = '';
    }, 2000);
}

function showRatingModal(callId, mechanicName) {
    const modal = document.createElement('div');
    modal.className = 'rating-modal';
    modal.innerHTML = `
        <div class="rating-modal-content">
            <div class="rating-header">
                <h3>Avaliar Serviço</h3>
                <p>Como foi o atendimento do mecânico ${mechanicName}?</p>
                <button onclick="closeRatingModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form onsubmit="submitCallRating(event, ${callId})">
                <div class="rating-stars">
                    ${Array.from({length: 5}, (_, i) => 
                        `<i class="fas fa-star" data-rating="${i + 1}" onclick="setCallRating(${i + 1})"></i>`
                    ).join('')}
                </div>
                <input type="hidden" id="callRating" value="0">
                <textarea id="callComment" placeholder="Conte como foi sua experiência..." rows="3"></textarea>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Enviar Avaliação
                </button>
            </form>
        </div>
    `;
    document.body.appendChild(modal);
    setTimeout(() => modal.classList.add('show'), 10);
}

function closeRatingModal() {
    const modal = document.querySelector('.rating-modal');
    if (modal) {
        modal.classList.remove('show');
        setTimeout(() => modal.remove(), 300);
    }
}

function setCallRating(rating) {
    document.getElementById('callRating').value = rating;
    const stars = document.querySelectorAll('.rating-stars i');
    stars.forEach((star, index) => {
        star.classList.toggle('active', index < rating);
    });
}

async function submitCallRating(event, callId) {
    event.preventDefault();
    
    const rating = document.getElementById('callRating').value;
    const comment = document.getElementById('callComment').value;
    
    if (rating == 0) {
        alert('Por favor, selecione uma avaliação');
        return;
    }
    
    try {
        const response = await fetch('/api/rate-call', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                call_id: callId,
                rating: parseInt(rating),
                comment: comment
            })
        });
        
        const result = await response.json();
        if (result.success) {
            alert('Avaliação enviada com sucesso!');
            closeRatingModal();
            loadMyCalls();
        }
    } catch (error) {
        console.error('Erro ao enviar avaliação:', error);
        alert('Erro ao enviar avaliação');
    }
}
</script>

<style>
.client-dashboard {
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

.cart-btn {
    position: relative;
    background: rgba(255, 215, 0, 0.1);
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 50px;
    padding: 0.75rem 1rem;
    color: #FFD700;
    text-decoration: none;
    transition: all 0.3s ease;
}

.cart-btn:hover {
    background: rgba(255, 215, 0, 0.2);
    color: #FFD700;
    transform: translateY(-2px);
}

.cart-count {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #dc3545;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    font-weight: bold;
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
}

.card-header h2 {
    color: #FFD700;
    margin: 0;
    font-size: 1.3rem;
    font-weight: 600;
}

.card-body {
    padding: 2rem;
}

.vehicle-info {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 2rem;
    align-items: center;
}

.vehicle-image {
    position: relative;
    border-radius: 15px;
    overflow: hidden;
    aspect-ratio: 4/3;
}

.vehicle-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.image-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    background: rgba(255, 215, 0, 0.1);
    color: #FFD700;
}

.image-placeholder i {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.vehicle-details {
    display: grid;
    gap: 1rem;
}

.detail-item {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem;
    background: rgba(255, 215, 0, 0.05);
    border-radius: 8px;
    border: 1px solid rgba(255, 215, 0, 0.2);
}

.detail-item label {
    color: #FFD700;
    font-weight: 600;
}

.detail-item span {
    color: #ffffff;
}

.card-actions {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
}

.btn-primary, .btn-secondary {
    padding: 0.75rem 1.5rem;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-primary {
    background: linear-gradient(45deg, #FFD700, #FFA500);
    color: #000;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
    color: #000;
}

.btn-secondary {
    background: transparent;
    color: #FFD700;
    border: 1px solid #FFD700;
}

.btn-secondary:hover {
    background: #FFD700;
    color: #000;
}

.empty-state {
    text-align: center;
    padding: 3rem 2rem;
}

.empty-state i {
    font-size: 4rem;
    color: #FFD700;
    margin-bottom: 1rem;
}

.empty-state h3 {
    color: #FFD700;
    margin-bottom: 1rem;
}

.empty-state p {
    color: #ffffff;
    opacity: 0.8;
    margin-bottom: 2rem;
}

.parts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 1.5rem;
}

.part-card {
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 15px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.part-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(255, 215, 0, 0.2);
}

.part-image img {
    width: 100%;
    height: 150px;
    object-fit: cover;
}

.part-info {
    padding: 1rem;
}

.part-info h4 {
    color: #FFD700;
    margin: 0 0 0.5rem 0;
}

.part-info .brand {
    color: #ffffff;
    opacity: 0.7;
    margin: 0 0 0.5rem 0;
    font-size: 0.9rem;
}

.part-info .price {
    color: #FFD700;
    font-weight: bold;
    font-size: 1.1rem;
    margin: 0 0 1rem 0;
}

.btn-add-cart {
    width: 100%;
    background: linear-gradient(45deg, #FFD700, #FFA500);
    color: #000;
    border: none;
    padding: 0.75rem;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-add-cart:hover {
    transform: translateY(-2px);
}

.chat-container {
    display: grid;
    grid-template-columns: 1fr 2fr;
    min-height: 400px;
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 15px;
    overflow: hidden;
}

.mechanics-list {
    background: rgba(255, 215, 0, 0.03);
    padding: 1rem;
    border-right: 1px solid rgba(255, 215, 0, 0.2);
}

.mechanics-list h4 {
    color: #FFD700;
    margin-bottom: 1rem;
}

.mechanic-card {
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

.mechanic-card:hover {
    background: rgba(255, 215, 0, 0.1);
}

.mechanic-avatar {
    position: relative;
    width: 40px;
    height: 40px;
    background: linear-gradient(45deg, #FFD700, #FFA500);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
}

.online-dot {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 12px;
    height: 12px;
    background: #28a745;
    border: 2px solid #000;
    border-radius: 50%;
}

.mechanic-info h5 {
    color: #ffffff;
    margin: 0 0 0.25rem 0;
    font-size: 0.9rem;
}

.mechanic-info p {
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

.chat-header span {
    color: #FFD700;
    font-weight: 600;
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

.loading {
    text-align: center;
    color: #FFD700;
    padding: 2rem;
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

.mechanic-stats {
    display: flex;
    gap: 1rem;
    margin-top: 0.5rem;
    font-size: 0.8rem;
}

.mechanic-stats .rating {
    color: #ffc107;
}

.mechanic-stats .services {
    color: #ffffff;
    opacity: 0.7;
}

.view-profile-btn {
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

.view-profile-btn:hover {
    background: #FFD700;
    color: #000;
    transform: scale(1.1);
}

.profile-modal {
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

.profile-modal.show {
    opacity: 1;
}

.profile-modal-content {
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

.profile-modal.show .profile-modal-content {
    transform: scale(1);
}

.profile-header {
    background: rgba(255, 215, 0, 0.1);
    padding: 2rem;
    border-bottom: 1px solid rgba(255, 215, 0, 0.2);
    display: flex;
    align-items: center;
    gap: 1.5rem;
    position: relative;
}

.profile-avatar-large {
    width: 80px;
    height: 80px;
    background: linear-gradient(45deg, #FFD700, #FFA500);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: bold;
    color: #000;
}

.profile-info h2 {
    color: #FFD700;
    margin: 0 0 0.5rem 0;
    font-size: 1.5rem;
}

.profile-info p {
    color: #ffffff;
    opacity: 0.8;
    margin: 0 0 1rem 0;
}

.profile-stats {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.profile-stats .stat {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #ffffff;
    font-size: 0.9rem;
}

.profile-stats .stat i {
    color: #FFD700;
    width: 16px;
}

.close-modal {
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

.close-modal:hover {
    background: #dc3545;
    color: white;
}

.profile-body {
    padding: 2rem;
}

.services-section,
.ratings-section,
.rate-section {
    margin-bottom: 2rem;
}

.services-section h3,
.ratings-section h3,
.rate-section h3 {
    color: #FFD700;
    margin-bottom: 1rem;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.services-list {
    display: grid;
    gap: 1rem;
}

.service-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 10px;
}

.service-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(45deg, #FFD700, #FFA500);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
}

.service-details h4 {
    color: #ffffff;
    margin: 0 0 0.25rem 0;
    font-size: 1rem;
}

.service-price {
    color: #FFD700;
    font-weight: bold;
    margin: 0;
}

.ratings-list {
    display: grid;
    gap: 1rem;
}

.rating-item {
    padding: 1rem;
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 10px;
}

.rating-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.client-name {
    color: #FFD700;
    font-weight: bold;
}

.rating-stars {
    display: flex;
    gap: 0.25rem;
}

.rating-stars i {
    color: rgba(255, 193, 7, 0.3);
    font-size: 0.9rem;
}

.rating-stars i.active {
    color: #ffc107;
}

.rating-date {
    color: #ffffff;
    opacity: 0.6;
    font-size: 0.8rem;
}

.rating-comment {
    color: #ffffff;
    opacity: 0.9;
    margin: 0;
    font-style: italic;
}

.no-ratings {
    color: #ffffff;
    opacity: 0.7;
    text-align: center;
    padding: 2rem;
    font-style: italic;
}

.rating-input {
    margin-bottom: 1rem;
}

.stars-input {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.stars-input i {
    font-size: 1.5rem;
    color: rgba(255, 193, 7, 0.3);
    cursor: pointer;
    transition: all 0.3s ease;
}

.stars-input i:hover,
.stars-input i.active {
    color: #ffc107;
    transform: scale(1.1);
}

#ratingComment {
    width: 100%;
    padding: 1rem;
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 10px;
    color: #ffffff;
    resize: vertical;
    margin-bottom: 1rem;
    outline: none;
}

#ratingComment::placeholder {
    color: rgba(255, 255, 255, 0.5);
}

#ratingComment:focus {
    border-color: #FFD700;
    background: rgba(255, 215, 0, 0.1);
}

.btn-submit-rating {
    background: linear-gradient(45deg, #FFD700, #FFA500);
    color: #000;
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

.btn-submit-rating:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
}

.rate-description {
    color: #ffffff;
    opacity: 0.8;
    margin-bottom: 1.5rem;
    font-size: 0.9rem;
    text-align: center;
}

.emergency-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
}

.emergency-form {
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 15px;
    padding: 2rem;
}

.emergency-form h3 {
    color: #FFD700;
    margin-bottom: 0.5rem;
}

.emergency-form p {
    color: #ffffff;
    opacity: 0.8;
    margin-bottom: 2rem;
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

.form-group input::placeholder,
.form-group textarea::placeholder {
    color: rgba(255, 255, 255, 0.5);
}

.btn-emergency {
    width: 100%;
    background: linear-gradient(45deg, #dc3545, #c82333);
    color: white;
    border: none;
    padding: 1rem;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.btn-emergency:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
}

.my-calls {
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 15px;
    padding: 2rem;
}

.my-calls h4 {
    color: #FFD700;
    margin-bottom: 1.5rem;
}

.call-item {
    background: rgba(255, 215, 0, 0.03);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 10px;
    padding: 1.5rem;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
}

.call-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 215, 0, 0.1);
}

.call-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.call-header h5 {
    color: #FFD700;
    margin: 0;
}

.status-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: bold;
}

.status-badge.pending {
    background: #ffc107;
    color: #000;
}

.status-badge.accepted {
    background: #28a745;
    color: white;
}

.status-badge.completed {
    background: #007bff;
    color: white;
}

.call-body p {
    color: #ffffff;
    margin-bottom: 1rem;
}

.call-meta {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    margin-bottom: 1rem;
}

.call-meta span {
    font-size: 0.8rem;
    padding: 0.25rem 0.5rem;
    border-radius: 10px;
}

.urgency.urgent {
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

.date {
    background: rgba(255, 215, 0, 0.1);
    color: #FFD700;
}

.mechanic {
    background: rgba(255, 215, 0, 0.1);
    color: #FFD700;
}

.btn-chat {
    background: linear-gradient(45deg, #FFD700, #FFA500);
    color: #000;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-chat:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
}

.empty-calls {
    text-align: center;
    color: #ffffff;
    opacity: 0.7;
    padding: 2rem;
    font-style: italic;
}

.no-mechanics,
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

.no-mechanics i,
.no-clients i {
    font-size: 2rem;
    color: #FFD700;
    margin-bottom: 1rem;
    display: block;
}

.no-mechanics p,
.no-clients p {
    margin: 0;
    font-size: 0.9rem;
    line-height: 1.4;
}

.chat-modal {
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

.chat-modal.show {
    opacity: 1;
}

.chat-modal-content {
    background: linear-gradient(145deg, rgba(255, 215, 0, 0.08), rgba(255, 215, 0, 0.03));
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 20px;
    width: 100%;
    max-width: 500px;
    height: 600px;
    display: flex;
    flex-direction: column;
    transform: scale(0.9);
    transition: all 0.3s ease;
}

.chat-modal.show .chat-modal-content {
    transform: scale(1);
}

.chat-modal .chat-header {
    background: rgba(255, 215, 0, 0.1);
    padding: 1rem;
    border-bottom: 1px solid rgba(255, 215, 0, 0.2);
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-radius: 20px 20px 0 0;
}

.chat-modal .mechanic-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.chat-modal .mechanic-avatar {
    width: 50px;
    height: 50px;
    background: linear-gradient(45deg, #FFD700, #FFA500);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
    font-size: 1.2rem;
}

.chat-modal .mechanic-details h5 {
    color: #FFD700;
    margin: 0 0 0.25rem 0;
    font-size: 1.1rem;
}

.chat-modal .mechanic-details .status {
    color: #28a745;
    font-size: 0.9rem;
}

.chat-modal .chat-header button {
    background: rgba(220, 53, 69, 0.1);
    border: 1px solid rgba(220, 53, 69, 0.3);
    border-radius: 50%;
    width: 40px;
    height: 40px;
    color: #dc3545;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.chat-modal .chat-header button:hover {
    background: #dc3545;
    color: white;
}

.chat-modal .chat-messages {
    flex: 1;
    padding: 1rem;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.chat-modal .message {
    display: flex;
    flex-direction: column;
}

.chat-modal .message.sent {
    align-items: flex-end;
}

.chat-modal .message.received {
    align-items: flex-start;
}

.chat-modal .message p {
    background: rgba(255, 215, 0, 0.1);
    padding: 0.75rem 1rem;
    border-radius: 15px;
    margin: 0 0 0.25rem 0;
    max-width: 80%;
    word-wrap: break-word;
}

.chat-modal .message.sent p {
    background: linear-gradient(45deg, #FFD700, #FFA500);
    color: #000;
}

.chat-modal .message .time {
    font-size: 0.75rem;
    opacity: 0.7;
    color: #ffffff;
}

.chat-modal .chat-input {
    padding: 1rem;
    border-top: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 0 0 20px 20px;
}

.chat-modal .chat-input form {
    display: flex;
    gap: 0.5rem;
}

.chat-modal .chat-input input {
    flex: 1;
    padding: 0.75rem;
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 25px;
    color: #ffffff;
    outline: none;
}

.chat-modal .chat-input input:focus {
    border-color: #FFD700;
    background: rgba(255, 215, 0, 0.1);
}

.chat-modal .chat-input input::placeholder {
    color: rgba(255, 255, 255, 0.5);
}

.chat-modal .chat-input button {
    width: 45px;
    height: 45px;
    background: linear-gradient(45deg, #FFD700, #FFA500);
    border: none;
    border-radius: 50%;
    color: #000;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.chat-modal .chat-input button:hover {
    transform: scale(1.1);
    box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
}

.btn-rate {
    background: linear-gradient(45deg, #ffc107, #e0a800);
    color: #000;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-rate:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 193, 7, 0.3);
}

.rating-modal {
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

.rating-modal.show {
    opacity: 1;
}

.rating-modal-content {
    background: linear-gradient(145deg, rgba(255, 215, 0, 0.08), rgba(255, 215, 0, 0.03));
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 20px;
    padding: 2rem;
    max-width: 400px;
    width: 100%;
    transform: scale(0.9);
    transition: all 0.3s ease;
}

.rating-modal.show .rating-modal-content {
    transform: scale(1);
}

.rating-header {
    text-align: center;
    margin-bottom: 2rem;
    position: relative;
}

.rating-header h3 {
    color: #FFD700;
    margin: 0 0 0.5rem 0;
}

.rating-header p {
    color: #ffffff;
    opacity: 0.8;
    margin: 0;
}

.rating-header button {
    position: absolute;
    top: 0;
    right: 0;
    background: rgba(220, 53, 69, 0.1);
    border: 1px solid rgba(220, 53, 69, 0.3);
    border-radius: 50%;
    width: 35px;
    height: 35px;
    color: #dc3545;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.rating-header button:hover {
    background: #dc3545;
    color: white;
}

.rating-stars {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
    margin-bottom: 1.5rem;
}

.rating-stars i {
    font-size: 2rem;
    color: rgba(255, 193, 7, 0.3);
    cursor: pointer;
    transition: all 0.3s ease;
}

.rating-stars i:hover,
.rating-stars i.active {
    color: #ffc107;
    transform: scale(1.1);
}

#callComment {
    width: 100%;
    padding: 1rem;
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 10px;
    color: #ffffff;
    resize: vertical;
    margin-bottom: 1.5rem;
    outline: none;
}

#callComment::placeholder {
    color: rgba(255, 255, 255, 0.5);
}

#callComment:focus {
    border-color: #FFD700;
    background: rgba(255, 215, 0, 0.1);
}

.btn-submit {
    width: 100%;
    background: linear-gradient(45deg, #FFD700, #FFA500);
    color: #000;
    border: none;
    padding: 1rem;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
}

@media (max-width: 992px) {
    .stats-section {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .parts-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .emergency-container {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .header-content {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .stats-section {
        grid-template-columns: 1fr;
    }
    
    .vehicle-info {
        grid-template-columns: 1fr;
        text-align: center;
    }
    
    .detail-item {
        flex-direction: column;
        text-align: center;
        gap: 0.5rem;
    }
    
    .card-actions {
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .parts-grid {
        grid-template-columns: 1fr;
    }
    
    .chat-container {
        grid-template-columns: 1fr;
        min-height: 300px;
    }
    
    .mechanics-list {
        border-right: none;
        border-bottom: 1px solid rgba(255, 215, 0, 0.2);
    }
    
    .profile-modal {
        padding: 0.5rem;
    }
    
    .profile-header {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .profile-stats {
        align-items: center;
    }
    
    .rating-header {
        flex-direction: column;
        align-items: flex-start;
    }
}

@media (max-width: 576px) {
    .container-fluid {
        padding-left: 10px;
        padding-right: 10px;
    }
    
    .user-info h1 {
        font-size: 1.2rem;
    }
    
    .stat-card {
        padding: 0.75rem;
    }
    
    .card-header h2 {
        font-size: 1.1rem;
    }
    
    .card-body {
        padding: 1rem;
    }
    
    .empty-state {
        padding: 2rem 1rem;
    }
    
    .btn-primary, .btn-secondary {
        padding: 0.6rem 1.2rem;
        font-size: 0.9rem;
    }
}
</style>
@endsection
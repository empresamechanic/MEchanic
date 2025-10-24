@extends('layouts.app')

@section('title', 'Perfil do Cliente - ' . $client->name)

@section('content')
<div class="client-profile-container">
    <div class="container">
        <!-- Botão Voltar -->
        <div class="back-section">
            <button onclick="window.location.href='/painel-mecanico'" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                <span>Voltar ao Painel</span>
            </button>
        </div>
        
        <!-- Header do Cliente -->
        <div class="client-header">
            <div class="client-avatar">
                {{ strtoupper(substr($client->name, 0, 1)) }}
            </div>
            <div class="client-info">
                <h2>{{ $client->name }}</h2>
                <div class="client-details">
                    <div class="detail-item">
                        <i class="fas fa-envelope"></i>
                        <span>{{ $client->email }}</span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-phone"></i>
                        <span>{{ $client->phone ?? 'Não informado' }}</span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-car"></i>
                        <span>{{ $client->car_model ?? 'Não informado' }}</span>
                    </div>
                </div>
            </div>
            <div class="client-actions">
                <button onclick="viewClientCart()" class="btn-cart">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Ver Carrinho</span>
                    <div id="cartCount">0</div>
                </button>
            </div>
        </div>

        <!-- Serviços -->
        <div class="services-section">
            <div class="services-header">
                <h3>Serviços Disponíveis</h3>
                <span class="services-count">{{ $services->count() }}</span>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-cogs"></i></div>
                    <div class="service-info">
                        <h4>Revisão Completa do Motor</h4>
                        <p>Revisão completa com diagnóstico e ajustes</p>
                        <div class="service-price">R$ 450,00</div>
                    </div>
                    <button onclick="addToClientCart(1)" class="add-service-btn"><i class="fas fa-plus"></i></button>
                </div>
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-cog"></i></div>
                    <div class="service-info">
                        <h4>Troca de Embreagem</h4>
                        <p>Substituição completa do sistema de embreagem</p>
                        <div class="service-price">R$ 380,00</div>
                    </div>
                    <button onclick="addToClientCart(2)" class="add-service-btn"><i class="fas fa-plus"></i></button>
                </div>
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-cogs"></i></div>
                    <div class="service-info">
                        <h4>Reparo de Câmbio Automático</h4>
                        <p>Reparo especializado em câmbio automático</p>
                        <div class="service-price">R$ 650,00</div>
                    </div>
                    <button onclick="addToClientCart(3)" class="add-service-btn"><i class="fas fa-plus"></i></button>
                </div>
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-steering-wheel"></i></div>
                    <div class="service-info">
                        <h4>Alinhamento e Balanceamento</h4>
                        <p>Alinhamento de direção e balanceamento de rodas</p>
                        <div class="service-price">R$ 85,00</div>
                    </div>
                    <button onclick="addToClientCart(4)" class="add-service-btn"><i class="fas fa-plus"></i></button>
                </div>
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-circle"></i></div>
                    <div class="service-info">
                        <h4>Troca de Pastilhas e Discos</h4>
                        <p>Substituição do sistema de freios</p>
                        <div class="service-price">R$ 220,00</div>
                    </div>
                    <button onclick="addToClientCart(5)" class="add-service-btn"><i class="fas fa-plus"></i></button>
                </div>
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-wrench"></i></div>
                    <div class="service-info">
                        <h4>Reparo de Suspensão Completa</h4>
                        <p>Reparo completo do sistema de suspensão</p>
                        <div class="service-price">R$ 320,00</div>
                    </div>
                    <button onclick="addToClientCart(6)" class="add-service-btn"><i class="fas fa-plus"></i></button>
                </div>
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-laptop"></i></div>
                    <div class="service-info">
                        <h4>Diagnóstico Eletrônico</h4>
                        <p>Diagnóstico computadorizado completo</p>
                        <div class="service-price">R$ 120,00</div>
                    </div>
                    <button onclick="addToClientCart(7)" class="add-service-btn"><i class="fas fa-plus"></i></button>
                </div>
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-oil-can"></i></div>
                    <div class="service-info">
                        <h4>Troca de Óleo e Filtros</h4>
                        <p>Troca de óleo do motor e filtros</p>
                        <div class="service-price">R$ 95,00</div>
                    </div>
                    <button onclick="addToClientCart(8)" class="add-service-btn"><i class="fas fa-plus"></i></button>
                </div>
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-bolt"></i></div>
                    <div class="service-info">
                        <h4>Reparo do Sistema Elétrico</h4>
                        <p>Reparo completo do sistema elétrico</p>
                        <div class="service-price">R$ 280,00</div>
                    </div>
                    <button onclick="addToClientCart(9)" class="add-service-btn"><i class="fas fa-plus"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal do Carrinho -->
<div class="modal fade" id="cartModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Carrinho do Cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="cartItems"></div>
            </div>
        </div>
    </div>
</div>

<script>
const clientId = {{ $client->id }};
let cartItems = [];

const essentialServices = {
    1: { id: 1, name: 'Revisão Completa do Motor', price: 450.00 },
    2: { id: 2, name: 'Troca de Embreagem', price: 380.00 },
    3: { id: 3, name: 'Reparo de Câmbio Automático', price: 650.00 },
    4: { id: 4, name: 'Alinhamento e Balanceamento', price: 85.00 },
    5: { id: 5, name: 'Troca de Pastilhas e Discos', price: 220.00 },
    6: { id: 6, name: 'Reparo de Suspensão Completa', price: 320.00 },
    7: { id: 7, name: 'Diagnóstico Eletrônico', price: 120.00 },
    8: { id: 8, name: 'Troca de Óleo e Filtros', price: 95.00 },
    9: { id: 9, name: 'Reparo do Sistema Elétrico', price: 280.00 }
};

document.addEventListener('DOMContentLoaded', function() {
    loadCartFromServer();
    startCartSync();
});

async function addToClientCart(serviceId) {
    const selectedService = essentialServices[serviceId];
    
    if (selectedService) {
        try {
            const response = await fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                },
                body: JSON.stringify({
                    product_id: serviceId,
                    product_name: selectedService.name,
                    product_price: selectedService.price,
                    quantity: 1,
                    product_type: 'service',
                    client_id: clientId
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Atualizar carrinho local
                const existingItem = cartItems.find(item => item.id === serviceId);
                if (existingItem) {
                    existingItem.quantity += 1;
                } else {
                    cartItems.push({
                        id: serviceId,
                        name: selectedService.name,
                        price: selectedService.price,
                        quantity: 1,
                        type: 'service'
                    });
                }
                
                updateCartCount();
                showNotification('Serviço adicionado ao carrinho!', 'success');
            } else {
                showNotification('Erro ao adicionar serviço', 'error');
            }
        } catch (error) {
            console.error('Erro ao adicionar ao carrinho:', error);
            showNotification('Erro ao adicionar serviço', 'error');
        }
    }
}

function updateCartCount() {
    const count = cartItems.reduce((total, item) => total + item.quantity, 0);
    document.getElementById('cartCount').textContent = count;
}

function viewClientCart() {
    const container = document.getElementById('cartItems');
    
    const clientHeader = `
        <div class="cart-client-header">
            <div class="client-avatar-small">{{ strtoupper(substr($client->name, 0, 1)) }}</div>
            <div class="client-info-small">
                <h4>{{ $client->name }}</h4>
                <p>{{ $client->email }}</p>
            </div>
        </div>
    `;
    
    if (cartItems.length === 0) {
        container.innerHTML = clientHeader + '<div class="empty-cart">Carrinho vazio</div>';
    } else {
        const itemsHtml = cartItems.map(item => `
            <div class="cart-item">
                <div class="item-icon">
                    <i class="fas fa-tools"></i>
                </div>
                <div class="item-details">
                    <h6>${item.name}</h6>
                    <div class="item-quantity">Qtd: ${item.quantity}</div>
                    <div class="item-price">R$ ${(item.price * item.quantity).toFixed(2).replace('.', ',')}</div>
                </div>
                <button onclick="removeFromCart(${item.id})" class="remove-btn">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `).join('');
        
        const total = cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const totalHtml = `
            <div class="cart-total">
                <strong>Total: R$ ${total.toFixed(2).replace('.', ',')}</strong>
            </div>
        `;
        
        container.innerHTML = clientHeader + itemsHtml + totalHtml;
    }
    
    new bootstrap.Modal(document.getElementById('cartModal')).show();
}

async function removeFromCart(serviceId) {
    cartItems = cartItems.filter(item => item.id !== serviceId);
    await saveCartToServer();
    updateCartCount();
    viewClientCart();
    showNotification('Item removido do carrinho', 'success');
}

async function saveCartToServer() {
    try {
        // Salvar cada item individualmente usando a API do carrinho
        for (const item of cartItems) {
            await fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                },
                body: JSON.stringify({
                    product_id: item.id,
                    product_name: item.name,
                    product_price: item.price,
                    quantity: item.quantity,
                    product_type: 'service',
                    client_id: clientId
                })
            });
        }
    } catch (error) {
        console.error('Erro ao salvar carrinho:', error);
    }
}

async function loadCartFromServer() {
    try {
        const response = await fetch('/api/cart/count');
        if (response.ok) {
            const data = await response.json();
            const newCount = data.count || 0;
            
            // Atualizar contador visual se mudou
            const currentCount = parseInt(document.getElementById('cartCount').textContent);
            if (currentCount !== newCount) {
                document.getElementById('cartCount').textContent = newCount;
                
                // Animar se houve aumento
                if (newCount > currentCount) {
                    const cartBtn = document.querySelector('.btn-cart');
                    cartBtn.style.transform = 'scale(1.1)';
                    setTimeout(() => {
                        cartBtn.style.transform = 'scale(1)';
                    }, 200);
                }
            }
        }
    } catch (error) {
        console.error('Erro ao carregar carrinho:', error);
    }
}

function startCartSync() {
    // Verificar atualizações do carrinho a cada 3 segundos
    setInterval(async () => {
        await loadCartFromServer();
    }, 3000);
}

function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
        <span>${message}</span>
    `;
    
    document.body.appendChild(notification);
    setTimeout(() => notification.classList.add('show'), 10);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}
</script>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.client-profile-container {
    background: linear-gradient(135deg, #000 0%, #1a1a1a 100%);
    min-height: 100vh;
    color: #fff;
    padding: 2rem 0;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
}

/* Botão Voltar */
.back-section {
    margin-bottom: 1rem;
}

.btn-back {
    background: rgba(255, 215, 0, 0.1);
    border: 1px solid rgba(255, 215, 0, 0.3);
    color: #FFD700;
    padding: 0.75rem 1.5rem;
    border-radius: 25px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 500;
}

.btn-back:hover {
    background: #FFD700;
    color: #000;
    transform: translateX(-3px);
}

/* Header do Cliente */
.client-header {
    background: linear-gradient(145deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    gap: 2rem;
    position: relative;
    overflow: hidden;
}

.client-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #FFD700, #FFA500);
}

.client-avatar {
    width: 80px;
    height: 80px;
    background: linear-gradient(145deg, #007bff, #0056b3);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 2rem;
    font-weight: 700;
    flex-shrink: 0;
}

.client-info {
    flex: 1;
}

.client-info h2 {
    color: #FFD700;
    margin-bottom: 1rem;
    font-size: 1.8rem;
}

.client-details {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(255, 215, 0, 0.1);
    padding: 0.5rem 1rem;
    border-radius: 25px;
    font-size: 0.9rem;
}

.detail-item i {
    color: #FFD700;
}

.client-actions {
    flex-shrink: 0;
}

.btn-cart {
    background: linear-gradient(145deg, #FFD700, #FFA500);
    color: #000;
    border: none;
    padding: 1rem 1.5rem;
    border-radius: 15px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    position: relative;
    transition: all 0.3s ease;
}

.btn-cart:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 215, 0, 0.4);
}

#cartCount {
    position: absolute;
    top: -8px;
    right: -8px;
    background: #dc3545;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    font-size: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
}

/* Serviços */
.services-section {
    background: linear-gradient(145deg, rgba(255, 215, 0, 0.08), rgba(255, 215, 0, 0.03));
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 20px;
    padding: 2rem;
}

.services-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid rgba(255, 215, 0, 0.2);
}

.services-header h3 {
    color: #FFD700;
    font-size: 1.5rem;
}

.services-count {
    background: linear-gradient(145deg, #10b981, #059669);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 25px;
    font-weight: 600;
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
}

.service-card {
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 15px;
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    transition: all 0.3s ease;
    position: relative;
}

.service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(255, 215, 0, 0.2);
    border-color: #FFD700;
}

.service-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(145deg, #FFD700, #FFA500);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
    font-size: 1.5rem;
    margin-bottom: 1rem;
}

.service-info h4 {
    color: #FFD700;
    margin-bottom: 0.5rem;
    font-size: 1.1rem;
}

.service-info p {
    color: #fff;
    opacity: 0.8;
    margin-bottom: 1rem;
    line-height: 1.4;
}

.service-price {
    background: rgba(255, 215, 0, 0.1);
    color: #FFD700;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 700;
    margin-bottom: 1rem;
}

.add-service-btn {
    width: 45px;
    height: 45px;
    background: linear-gradient(145deg, #10b981, #059669);
    color: white;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    transition: all 0.3s ease;
}

.add-service-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 5px 15px rgba(16, 185, 129, 0.4);
}

/* Modal */
.modal-content {
    background: #1a1a1a;
    border: 1px solid rgba(255, 215, 0, 0.3);
    color: #fff;
}

.modal-header {
    border-bottom: 1px solid rgba(255, 215, 0, 0.2);
}

.modal-title {
    color: #FFD700;
}

.cart-client-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(255, 215, 0, 0.1);
    border-radius: 10px;
    margin-bottom: 1rem;
}

.client-avatar-small {
    width: 50px;
    height: 50px;
    background: linear-gradient(145deg, #007bff, #0056b3);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
}

.client-info-small h4 {
    color: #FFD700;
    margin-bottom: 0.25rem;
}

.client-info-small p {
    opacity: 0.8;
    font-size: 0.9rem;
}

.cart-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(255, 215, 0, 0.05);
    border-radius: 10px;
    margin-bottom: 1rem;
}

.item-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(145deg, #FFD700, #FFA500);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
}

.item-details {
    flex: 1;
}

.item-details h6 {
    color: #FFD700;
    margin-bottom: 0.25rem;
}

.item-quantity, .item-price {
    font-size: 0.9rem;
    opacity: 0.8;
}

.remove-btn {
    background: #dc3545;
    color: white;
    border: none;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cart-total {
    text-align: center;
    padding: 1rem;
    background: rgba(255, 215, 0, 0.1);
    border-radius: 10px;
    color: #FFD700;
    font-size: 1.2rem;
}

.empty-cart {
    text-align: center;
    padding: 2rem;
    opacity: 0.7;
}

.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    background: rgba(255, 215, 0, 0.1);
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
    color: #28a745;
}

/* Responsividade */
@media (max-width: 768px) {
    .container {
        padding: 0 0.5rem;
    }
    
    .client-header {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .client-details {
        justify-content: center;
    }
    
    .services-grid {
        grid-template-columns: 1fr;
    }
    
    .services-header {
        flex-direction: column;
        gap: 1rem;
    }
}

@media (max-width: 480px) {
    .client-profile-container {
        padding: 1rem 0;
    }
    
    .client-header {
        padding: 1rem;
    }
    
    .client-avatar {
        width: 60px;
        height: 60px;
        font-size: 1.5rem;
    }
    
    .client-info h2 {
        font-size: 1.4rem;
    }
    
    .detail-item {
        font-size: 0.8rem;
        padding: 0.4rem 0.8rem;
    }
    
    .service-card {
        padding: 1rem;
    }
}
</style>
@endsection
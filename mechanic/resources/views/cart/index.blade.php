@extends('layouts.app')

@section('title', 'Carrinho de Compras')

@section('content')
<div class="cart-page">
<div class="cart-container">
    <div class="cart-header">
        <div class="header-content">
            <div class="title-section">
                <div class="cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="title-text">
                    <h1>Meu Carrinho</h1>
                    <p>{{ $cartItems->count() }} {{ $cartItems->count() == 1 ? 'item' : 'itens' }} no carrinho</p>
                </div>
            </div>
            <a href="{{ route('dashboard.client') }}" class="continue-shopping">
                <i class="fas fa-arrow-left"></i>
                <span>Continuar Comprando</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        </div>
    @endif

    @if($cartItems->isEmpty())
        <div class="empty-state">
            <div class="empty-animation">
                <div class="cart-empty">
                    <i class="fas fa-shopping-cart"></i>
                    <div class="floating-dots">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </div>
            <h2>Seu carrinho está vazio</h2>
            <p>Que tal adicionar alguns produtos incríveis?</p>
            <a href="{{ route('parts.store') }}" class="add-products-btn">
                <i class="fas fa-plus"></i>
                <span>Explorar Produtos</span>
            </a>
        </div>
    @else
        <div class="cart-content">
            <div class="cart-items-section">
                <div class="items-header">
                    <h3>Itens do Carrinho</h3>
                    <div class="items-count">{{ $cartItems->count() }}</div>
                </div>
                
                <div class="cart-items">
                    @foreach($cartItems as $index => $item)
                        <div class="cart-item" style="animation-delay: {{ $index * 0.1 }}s">
                            <div class="item-image">
                                @if($item->product_type === 'service')
                                    <div class="service-icon">
                                        <i class="fas fa-tools"></i>
                                        <div class="service-badge">Serviço</div>
                                    </div>
                                @else
                                    <div class="product-image">
                                        <i class="fas fa-cog"></i>
                                        <div class="product-badge">Peça</div>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="item-info">
                                <div class="item-header">
                                    <h4>{{ $item->product_name }}</h4>
                                    <button class="remove-btn" onclick="removeItem({{ $item->id }})">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                
                                @if($item->addedByMechanic)
                                    <div class="added-by">
                                        <i class="fas fa-user-cog"></i>
                                        <span>Adicionado por {{ $item->addedByMechanic->name }}</span>
                                    </div>
                                @endif
                                
                                <div class="item-controls">
                                    <div class="price-section">
                                        <span class="unit-price">R$ {{ number_format($item->product_price, 2, ',', '.') }}</span>
                                        <span class="total-price">R$ {{ number_format($item->total, 2, ',', '.') }}</span>
                                    </div>
                                    
                                    <div class="quantity-controls">
                                        <button class="qty-btn" onclick="updateQuantity({{ $item->id }}, 'decrease')">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <span class="quantity">{{ $item->quantity }}</span>
                                        <button class="qty-btn" onclick="updateQuantity({{ $item->id }}, 'increase')">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <div class="cart-summary">
                <div class="summary-card">
                    <div class="summary-header">
                        <h3>Resumo do Pedido</h3>
                        <div class="summary-icon">
                            <i class="fas fa-receipt"></i>
                        </div>
                    </div>
                    
                    <div class="summary-body">
                        <div class="summary-line">
                            <span>Subtotal</span>
                            <span>R$ {{ number_format($total, 2, ',', '.') }}</span>
                        </div>
                        
                        <div class="summary-line">
                            <span>Frete</span>
                            <span class="free-shipping">Grátis</span>
                        </div>
                        
                        <div class="summary-divider"></div>
                        
                        <div class="summary-total">
                            <span>Total</span>
                            <span>R$ {{ number_format($total, 2, ',', '.') }}</span>
                        </div>
                    </div>
                    
                    <div class="summary-actions">
                        <form action="{{ route('cart.checkout') }}" method="POST">
                            @csrf
                            <button type="submit" class="checkout-btn">
                                <i class="fas fa-credit-card"></i>
                                <span>Finalizar Compra</span>
                                <div class="btn-shine"></div>
                            </button>
                        </form>
                        
                        <button class="clear-btn" onclick="clearCart()">
                            <i class="fas fa-trash-alt"></i>
                            <span>Limpar Carrinho</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
</div>

<script>
function updateQuantity(cartId, action) {
    const quantityElement = event.target.closest('.cart-item').querySelector('.quantity');
    const currentQty = parseInt(quantityElement.textContent);
    
    // Animação otimista
    quantityElement.style.transform = 'scale(1.2)';
    quantityElement.style.color = '#667eea';
    
    fetch('/cart/update', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            cart_id: cartId,
            action: action
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            setTimeout(() => {
                location.reload();
            }, 300);
        } else {
            // Reverter animação em caso de erro
            quantityElement.style.transform = 'scale(1)';
            quantityElement.style.color = '#374151';
            showNotification('Erro ao atualizar quantidade', 'error');
        }
    })
    .catch(error => {
        quantityElement.style.transform = 'scale(1)';
        quantityElement.style.color = '#374151';
        console.error('Erro:', error);
        showNotification('Erro ao atualizar quantidade', 'error');
    });
}

function removeItem(cartId) {
    const cartItem = event.target.closest('.cart-item');
    
    // Animação de remoção
    cartItem.style.transform = 'translateX(-100%)';
    cartItem.style.opacity = '0';
    
    setTimeout(() => {
        fetch('/cart/remove', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                cart_id: cartId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Item removido com sucesso!', 'success');
                setTimeout(() => location.reload(), 500);
            } else {
                // Reverter animação
                cartItem.style.transform = 'translateX(0)';
                cartItem.style.opacity = '1';
                showNotification('Erro ao remover item', 'error');
            }
        })
        .catch(error => {
            cartItem.style.transform = 'translateX(0)';
            cartItem.style.opacity = '1';
            console.error('Erro:', error);
            showNotification('Erro ao remover item', 'error');
        });
    }, 300);
}

function clearCart() {
    showConfirmModal('Limpar Carrinho', 'Tem certeza que deseja remover todos os itens do carrinho?', () => {
        const cartItems = document.querySelectorAll('.cart-item');
        
        // Animação de remoção em cascata
        cartItems.forEach((item, index) => {
            setTimeout(() => {
                item.style.transform = 'translateX(-100%)';
                item.style.opacity = '0';
            }, index * 100);
        });
        
        setTimeout(() => {
            fetch('/cart/clear', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (response.ok) {
                    showNotification('Carrinho limpo com sucesso!', 'success');
                    setTimeout(() => location.reload(), 500);
                } else {
                    showNotification('Erro ao limpar carrinho', 'error');
                    location.reload();
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                showNotification('Erro ao limpar carrinho', 'error');
                location.reload();
            });
        }, cartItems.length * 100 + 200);
    });
}

function showConfirmModal(title, message, onConfirm) {
    const modal = document.createElement('div');
    modal.className = 'confirm-modal';
    modal.innerHTML = `
        <div class="modal-backdrop">
            <div class="modal-content">
                <h3>${title}</h3>
                <p>${message}</p>
                <div class="modal-actions">
                    <button class="btn-cancel">Cancelar</button>
                    <button class="btn-confirm">Confirmar</button>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    modal.querySelector('.btn-cancel').onclick = () => modal.remove();
    modal.querySelector('.btn-confirm').onclick = () => {
        modal.remove();
        onConfirm();
    };
    modal.querySelector('.modal-backdrop').onclick = (e) => {
        if (e.target === e.currentTarget) modal.remove();
    };
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => notification.classList.add('show'), 100);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}
</script>

<style>
* {
    box-sizing: border-box;
}

.cart-page {
    background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
    min-height: 100vh;
    padding: 2rem 0;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
}

.cart-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
}

/* Header */
.cart-header {
    background: rgba(0, 0, 0, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 8px 32px rgba(255, 215, 0, 0.2);
    border: 1px solid rgba(255, 215, 0, 0.3);
    position: relative;
}

.header-content {
    display: flex;
    align-items: center;
    justify-content: flex-start;
}

.title-section {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.cart-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #FFD700, #FFA500);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
    font-size: 1.5rem;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.title-text h1 {
    margin: 0;
    font-size: 2rem;
    font-weight: 700;
    background: linear-gradient(135deg, #FFD700, #FFA500);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.title-text p {
    margin: 0.25rem 0 0 0;
    color: #fff;
    opacity: 0.7;
    font-size: 0.9rem;
}

.continue-shopping {
    position: absolute;
    top: 2rem;
    right: 2rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    background: linear-gradient(135deg, #FFD700, #FFA500);
    color: #000;
    text-decoration: none;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(255, 215, 0, 0.4);
}

.continue-shopping:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 215, 0, 0.6);
    color: #000;
    text-decoration: none;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    background: rgba(0, 0, 0, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 24px;
    box-shadow: 0 8px 32px rgba(255, 215, 0, 0.2);
    border: 1px solid rgba(255, 215, 0, 0.3);
}

.empty-animation {
    margin-bottom: 2rem;
}

.cart-empty {
    position: relative;
    display: inline-block;
    font-size: 4rem;
    color: #e5e7eb;
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

.floating-dots {
    position: absolute;
    top: -10px;
    right: -10px;
}

.floating-dots span {
    display: inline-block;
    width: 8px;
    height: 8px;
    background: #FFD700;
    border-radius: 50%;
    margin: 0 2px;
    animation: bounce 1.4s ease-in-out infinite both;
}

.floating-dots span:nth-child(1) { animation-delay: -0.32s; }
.floating-dots span:nth-child(2) { animation-delay: -0.16s; }

@keyframes bounce {
    0%, 80%, 100% { transform: scale(0); }
    40% { transform: scale(1); }
}

.empty-state h2 {
    color: #FFD700;
    margin-bottom: 1rem;
    font-weight: 600;
}

.empty-state p {
    color: #fff;
    opacity: 0.7;
    margin-bottom: 2rem;
}

.add-products-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 1rem 2rem;
    background: linear-gradient(135deg, #FFD700, #FFA500);
    color: #000;
    text-decoration: none;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(255, 215, 0, 0.4);
}

.add-products-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 215, 0, 0.6);
    color: #000;
    text-decoration: none;
}

/* Cart Content */
.cart-content {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 2rem;
}

.cart-items-section {
    background: rgba(0, 0, 0, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 8px 32px rgba(255, 215, 0, 0.2);
    border: 1px solid rgba(255, 215, 0, 0.3);
}

.items-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #f3f4f6;
}

.items-header h3 {
    margin: 0;
    color: #FFD700;
    font-weight: 600;
}

.items-count {
    background: linear-gradient(135deg, #FFD700, #FFA500);
    color: #000;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.9rem;
}

/* Cart Items */
.cart-item {
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 16px;
    padding: 1.5rem;
    margin-bottom: 1rem;
    display: flex;
    gap: 1.5rem;
    transition: all 0.3s ease;
    animation: slideInUp 0.6s ease-out forwards;
    opacity: 0;
    transform: translateY(20px);
}

@keyframes slideInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.cart-item:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(255, 215, 0, 0.2);
    border-color: #FFD700;
}

.item-image {
    position: relative;
    flex-shrink: 0;
}

.service-icon, .product-image {
    width: 80px;
    height: 80px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    color: white;
    position: relative;
    overflow: hidden;
}

.service-icon {
    background: linear-gradient(135deg, #10b981, #059669);
}

.product-image {
    background: linear-gradient(135deg, #f59e0b, #d97706);
}

.service-badge, .product-badge {
    position: absolute;
    bottom: -2px;
    right: -2px;
    background: rgba(0, 0, 0, 0.8);
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 6px;
    font-size: 0.7rem;
    font-weight: 600;
}

.item-info {
    flex: 1;
}

.item-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.item-header h4 {
    margin: 0;
    color: #FFD700;
    font-weight: 600;
    font-size: 1.1rem;
}

.remove-btn {
    background: #ef4444;
    color: white;
    border: none;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.remove-btn:hover {
    background: #dc2626;
    transform: scale(1.1);
}

.added-by {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #FFD700;
    font-size: 0.85rem;
    margin-bottom: 1rem;
    font-weight: 500;
}

.item-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.price-section {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.unit-price {
    color: #fff;
    opacity: 0.7;
    font-size: 0.9rem;
}

.total-price {
    color: #FFD700;
    font-weight: 700;
    font-size: 1.2rem;
}

.quantity-controls {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    background: #f9fafb;
    padding: 0.5rem;
    border-radius: 12px;
}

.qty-btn {
    width: 36px;
    height: 36px;
    background: linear-gradient(135deg, #FFD700, #FFA500);
    color: #000;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.qty-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(255, 215, 0, 0.4);
}

.quantity {
    min-width: 40px;
    text-align: center;
    font-weight: 600;
    font-size: 1.1rem;
    color: #FFD700;
    background: rgba(0, 0, 0, 0.3);
    padding: 0.25rem 0.5rem;
    border-radius: 6px;
}

/* Summary */
.cart-summary {
    position: sticky;
    top: 2rem;
    height: fit-content;
}

.summary-card {
    background: rgba(0, 0, 0, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 8px 32px rgba(255, 215, 0, 0.2);
    border: 1px solid rgba(255, 215, 0, 0.3);
}

.summary-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

.summary-header h3 {
    margin: 0;
    color: #FFD700;
    font-weight: 600;
}

.summary-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #FFD700, #FFA500);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
}

.summary-line {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 0;
    color: #fff;
    opacity: 0.8;
}

.free-shipping {
    color: #10b981;
    font-weight: 600;
}

.summary-divider {
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(255, 215, 0, 0.3), transparent);
    margin: 1rem 0;
}

.summary-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 0;
    font-size: 1.3rem;
    font-weight: 700;
    color: #FFD700;
}

.summary-actions {
    margin-top: 2rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.checkout-btn {
    position: relative;
    width: 100%;
    padding: 1rem 2rem;
    background: linear-gradient(135deg, #FFD700, #FFA500);
    color: #000;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1.1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.checkout-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 215, 0, 0.4);
}

.btn-shine {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.checkout-btn:hover .btn-shine {
    left: 100%;
}

.clear-btn {
    width: 100%;
    padding: 0.75rem 1.5rem;
    background: transparent;
    color: #dc2626;
    border: 2px solid #dc2626;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.clear-btn:hover {
    background: #dc2626;
    color: white;
    transform: translateY(-1px);
}

/* Responsive */
@media (max-width: 1024px) {
    .cart-content {
        grid-template-columns: 1fr;
    }
    
    .cart-summary {
        position: static;
    }
}

@media (max-width: 768px) {
    .cart-page {
        padding: 1rem 0;
    }
    
    .header-content {
        flex-direction: column;
        gap: 1.5rem;
        text-align: center;
    }
    
    .continue-shopping {
        position: static;
        margin-top: 1rem;
    }
    
    .title-text h1 {
        font-size: 1.5rem;
    }
    
    .cart-item {
        flex-direction: column;
        text-align: center;
    }
    
    .item-header {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .item-controls {
        flex-direction: column;
        gap: 1rem;
    }
    
    .cart-items-section,
    .summary-card {
        padding: 1.5rem;
    }
}

@media (max-width: 480px) {
    .cart-container {
        padding: 0 0.5rem;
    }
    
    .cart-header,
    .cart-items-section,
    .summary-card {
        padding: 1rem;
    }
    
    .title-text h1 {
        font-size: 1.3rem;
    }
    
    .service-icon,
    .product-image {
        width: 60px;
        height: 60px;
        font-size: 1.4rem;
    }
}

/* Notifications */
.notification {
    position: fixed;
    top: 2rem;
    right: 2rem;
    z-index: 1000;
    transform: translateX(400px);
    transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

.notification.show {
    transform: translateX(0);
}

.notification-content {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem 1.5rem;
    background: rgba(0, 0, 0, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(255, 215, 0, 0.2);
    border-left: 4px solid #FFD700;
    color: #fff;
    font-weight: 500;
}

.notification.success .notification-content {
    border-left-color: #10b981;
    color: #065f46;
}

.notification.success i {
    color: #10b981;
}

.notification.error .notification-content {
    border-left-color: #ef4444;
    color: #7f1d1d;
}

.notification.error i {
    color: #ef4444;
}

/* Confirm Modal */
.confirm-modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 2000;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-backdrop {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.modal-content {
    position: relative;
    background: rgba(0, 0, 0, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 2rem;
    max-width: 400px;
    width: 90%;
    text-align: center;
    animation: slideInUp 0.3s ease;
    box-shadow: 0 20px 60px rgba(255, 215, 0, 0.2);
    border: 1px solid rgba(255, 215, 0, 0.3);
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px) scale(0.9);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.modal-content h3 {
    margin: 0 0 1rem 0;
    color: #FFD700;
    font-weight: 600;
}

.modal-content p {
    margin: 0 0 2rem 0;
    color: #fff;
    opacity: 0.8;
    line-height: 1.5;
}

.modal-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
}

.btn-cancel, .btn-confirm {
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    min-width: 100px;
}

.btn-cancel {
    background: #f3f4f6;
    color: #6b7280;
}

.btn-cancel:hover {
    background: #e5e7eb;
    transform: translateY(-1px);
}

.btn-confirm {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

.btn-confirm:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
}

@media (max-width: 480px) {
    .notification {
        top: 1rem;
        right: 1rem;
        left: 1rem;
        transform: translateY(-100px);
    }
    
    .notification.show {
        transform: translateY(0);
    }
    
    .modal-content {
        padding: 1.5rem;
        margin: 1rem;
    }
    
    .modal-actions {
        flex-direction: column;
    }
}
</style>
@endsection
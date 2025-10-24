@extends('layouts.app')

@section('title', 'Loja de Peças')

@section('content')
<div class="parts-store">
    <div class="store-container">
        <div class="store-header">
            <div class="header-content">
                <div class="title-section">
                    <div class="store-icon">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <div class="title-text">
                        <h1>Loja de Peças</h1>
                        <p>Encontre as melhores peças para seu veículo</p>
                    </div>
                </div>
                <div class="header-actions">
                    <a href="{{ route('dashboard.client') }}" class="back-btn">
                        <i class="fas fa-arrow-left"></i>
                        <span>Voltar</span>
                    </a>
                    <a href="{{ route('cart.index') }}" class="cart-btn">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count" id="cartCount">0</span>
                        <span>Carrinho</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="store-content">
            <div class="filters-section">
                <div class="search-bar">
                    <div class="search-input">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Buscar peças...">
                    </div>
                </div>
                
                <div class="categories-filter">
                    <h3>Categorias</h3>
                    <div class="categories-grid">
                        <button class="category-btn active" data-category="all">
                            <i class="fas fa-th-large"></i>
                            <span>Todas</span>
                        </button>
                        <button class="category-btn" data-category="estrutura">
                            <i class="fas fa-car"></i>
                            <span>Estrutura e Carroceria</span>
                        </button>
                        <button class="category-btn" data-category="suspensao">
                            <i class="fas fa-cog"></i>
                            <span>Suspensão</span>
                        </button>
                        <button class="category-btn" data-category="direcao">
                            <i class="fas fa-steering-wheel"></i>
                            <span>Direção</span>
                        </button>
                        <button class="category-btn" data-category="transmissao">
                            <i class="fas fa-cogs"></i>
                            <span>Transmissão</span>
                        </button>
                        <button class="category-btn" data-category="freios">
                            <i class="fas fa-circle"></i>
                            <span>Freios</span>
                        </button>
                        <button class="category-btn" data-category="combustivel">
                            <i class="fas fa-gas-pump"></i>
                            <span>Combustível</span>
                        </button>
                        <button class="category-btn" data-category="eletrico">
                            <i class="fas fa-bolt"></i>
                            <span>Elétrico</span>
                        </button>
                        <button class="category-btn" data-category="arrefecimento">
                            <i class="fas fa-thermometer-half"></i>
                            <span>Arrefecimento</span>
                        </button>
                        <button class="category-btn" data-category="escape">
                            <i class="fas fa-wind"></i>
                            <span>Escape</span>
                        </button>
                        <button class="category-btn" data-category="ar_condicionado">
                            <i class="fas fa-snowflake"></i>
                            <span>Ar Condicionado</span>
                        </button>
                        <button class="category-btn" data-category="interior">
                            <i class="fas fa-chair"></i>
                            <span>Interior</span>
                        </button>
                        <button class="category-btn" data-category="rodas_pneus">
                            <i class="fas fa-tire"></i>
                            <span>Rodas e Pneus</span>
                        </button>
                        <button class="category-btn" data-category="outras">
                            <i class="fas fa-wrench"></i>
                            <span>Outras Peças</span>
                        </button>
                        <button class="category-btn" data-category="acessorios">
                            <i class="fas fa-plus-circle"></i>
                            <span>Acessórios</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="products-section">
                <div class="products-header">
                    <h3>Produtos</h3>
                    <div class="results-count" id="resultsCount">Carregando...</div>
                </div>
                
                <div class="products-grid" id="productsGrid">
                    <div class="loading">
                        <i class="fas fa-spinner fa-spin"></i>
                        <span>Carregando produtos...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentCategory = 'all';
let currentSearch = '';

document.addEventListener('DOMContentLoaded', function() {
    loadCartCount();
    loadProducts();
    setupEventListeners();
    startCartPolling();
});

function setupEventListeners() {
    document.querySelectorAll('.category-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentCategory = this.dataset.category;
            loadProducts();
        });
    });

    document.getElementById('searchInput').addEventListener('input', function() {
        currentSearch = this.value;
        clearTimeout(this.searchTimeout);
        this.searchTimeout = setTimeout(() => {
            loadProducts();
        }, 300);
    });
}

async function loadProducts() {
    const grid = document.getElementById('productsGrid');
    grid.innerHTML = '<div class="loading"><i class="fas fa-spinner fa-spin"></i><span>Carregando...</span></div>';

    try {
        const response = await fetch(`/api/parts/search?category=${currentCategory}&search=${encodeURIComponent(currentSearch)}`);
        const products = await response.json();
        
        document.getElementById('resultsCount').textContent = `${products.length} produtos encontrados`;
        
        if (products.length === 0) {
            grid.innerHTML = `
                <div class="empty-products">
                    <i class="fas fa-search"></i>
                    <h3>Nenhum produto encontrado</h3>
                    <p>Tente ajustar os filtros ou buscar por outro termo</p>
                </div>
            `;
            return;
        }

        grid.innerHTML = products.map((product, index) => `
            <div class="product-card" style="animation-delay: ${index * 0.1}s">
                <div class="product-image">
                    <img src="${product.image}" alt="${product.name}" loading="lazy">

                </div>
                <div class="product-info">
                    <h4>${product.name}</h4>
                    <div class="price-section">
                        <div class="our-price">R$ ${product.price.toFixed(2).replace('.', ',')}</div>
                    </div>
                    <button class="add-to-cart-btn" onclick="addToCart(${product.id}, '${product.name}', ${product.price})">
                        <i class="fas fa-cart-plus"></i>
                        <span>Adicionar ao Carrinho</span>
                    </button>
                </div>
            </div>
        `).join('');
    } catch (error) {
        console.error('Erro ao carregar produtos:', error);
        grid.innerHTML = `
            <div class="error-state">
                <i class="fas fa-exclamation-triangle"></i>
                <h3>Erro ao carregar produtos</h3>
                <p>Tente novamente em alguns instantes</p>
            </div>
        `;
    }
}

async function addToCart(id, name, price) {
    try {
        const response = await fetch('/cart/add', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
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
            showNotification(data.message, 'success');
            updateCartCount(data.cart_count);
        } else {
            showNotification('Erro ao adicionar ao carrinho', 'error');
        }
    } catch (error) {
        console.error('Erro:', error);
        showNotification('Erro ao adicionar ao carrinho', 'error');
    }
}

async function loadCartCount() {
    try {
        const response = await fetch('/api/cart/count');
        const data = await response.json();
        updateCartCount(data.count || 0);
    } catch (error) {
        console.error('Erro ao carregar contador:', error);
        updateCartCount(0);
    }
}

function updateCartCount(count) {
    const cartCountElement = document.getElementById('cartCount');
    const newCount = count || 0;
    
    if (cartCountElement.textContent != newCount && newCount > 0) {
        cartCountElement.style.transform = 'scale(1.3)';
        cartCountElement.style.background = '#10b981';
        setTimeout(() => {
            cartCountElement.style.transform = 'scale(1)';
            cartCountElement.style.background = '#dc2626';
        }, 300);
    }
    
    cartCountElement.textContent = newCount;
}

let lastCartCheck = null;

function startCartPolling() {
    setInterval(async () => {
        try {
            const url = lastCartCheck ? 
                `/api/cart/updates?last_check=${encodeURIComponent(lastCartCheck)}` : 
                '/api/cart/updates';
                
            const response = await fetch(url);
            const data = await response.json();
            
            if (data.has_updates) {
                updateCartCount(data.cart_count);
            }
            
            lastCartCheck = data.timestamp;
        } catch (error) {
            console.error('Erro ao verificar atualizações:', error);
        }
    }, 5000);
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

.parts-store {
    background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
    min-height: 100vh;
    padding: 2rem 0;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
}

.store-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 1rem;
}

.store-header {
    background: rgba(0, 0, 0, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 8px 32px rgba(255, 215, 0, 0.2);
    border: 1px solid rgba(255, 215, 0, 0.3);
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.title-section {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.store-icon {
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

.header-actions {
    display: flex;
    gap: 1rem;
}

.back-btn, .cart-btn {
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

.back-btn:hover, .cart-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 215, 0, 0.6);
    color: #000;
    text-decoration: none;
}

.cart-btn {
    position: relative;
}

.cart-count {
    position: absolute;
    top: -8px;
    right: -8px;
    background: #dc2626;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    font-size: 0.7rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.store-content {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 2rem;
}

.filters-section {
    background: rgba(0, 0, 0, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 8px 32px rgba(255, 215, 0, 0.2);
    border: 1px solid rgba(255, 215, 0, 0.3);
    height: fit-content;
    position: sticky;
    top: 2rem;
}

.search-bar {
    margin-bottom: 2rem;
}

.search-input {
    position: relative;
    display: flex;
    align-items: center;
}

.search-input i {
    position: absolute;
    left: 1rem;
    color: #FFD700;
    z-index: 1;
}

.search-input input {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 3rem;
    background: rgba(255, 215, 0, 0.1);
    border: 1px solid rgba(255, 215, 0, 0.3);
    border-radius: 12px;
    color: #fff;
    outline: none;
    transition: all 0.3s ease;
}

.search-input input:focus {
    border-color: #FFD700;
    background: rgba(255, 215, 0, 0.15);
}

.categories-filter h3 {
    color: #FFD700;
    margin-bottom: 1rem;
    font-weight: 600;
}

.categories-grid {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.category-btn {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    background: transparent;
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 10px;
    color: #fff;
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: left;
    width: 100%;
}

.category-btn:hover, .category-btn.active {
    background: rgba(255, 215, 0, 0.1);
    border-color: #FFD700;
    color: #FFD700;
}

.category-btn i {
    width: 20px;
    text-align: center;
}

.products-section {
    background: rgba(0, 0, 0, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 8px 32px rgba(255, 215, 0, 0.2);
    border: 1px solid rgba(255, 215, 0, 0.3);
}

.products-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid rgba(255, 215, 0, 0.2);
}

.products-header h3 {
    margin: 0;
    color: #FFD700;
    font-weight: 600;
}

.results-count {
    color: #fff;
    opacity: 0.7;
    font-size: 0.9rem;
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.5rem;
}

.product-card {
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 16px;
    overflow: hidden;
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

.product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(255, 215, 0, 0.2);
    border-color: #FFD700;
}

.product-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.05);
}



.product-info {
    padding: 1.5rem;
}

.product-info h4 {
    margin: 0 0 1rem 0;
    color: #FFD700;
    font-weight: 600;
    font-size: 1.1rem;
}

.price-section {
    margin-bottom: 1.5rem;
}



.our-price {
    color: #FFD700;
    font-weight: 700;
    font-size: 1.3rem;
}

.add-to-cart-btn {
    width: 100%;
    padding: 0.75rem 1rem;
    background: linear-gradient(135deg, #FFD700, #FFA500);
    color: #000;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.add-to-cart-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 215, 0, 0.4);
}

.loading, .empty-products, .error-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 4rem 2rem;
    color: #fff;
}

.loading i, .empty-products i, .error-state i {
    font-size: 3rem;
    color: #FFD700;
    margin-bottom: 1rem;
}

.empty-products h3, .error-state h3 {
    color: #FFD700;
    margin-bottom: 0.5rem;
}

.empty-products p, .error-state p {
    opacity: 0.7;
}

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
}

.notification.success i {
    color: #10b981;
}

.notification.error .notification-content {
    border-left-color: #ef4444;
}

.notification.error i {
    color: #ef4444;
}

@media (max-width: 1024px) {
    .store-content {
        grid-template-columns: 1fr;
    }
    
    .filters-section {
        position: static;
    }
    
    .categories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 0.5rem;
    }
}

@media (max-width: 768px) {
    .parts-store {
        padding: 1rem 0;
    }
    
    .header-content {
        flex-direction: column;
        gap: 1.5rem;
        text-align: center;
    }
    
    .title-text h1 {
        font-size: 1.5rem;
    }
    
    .products-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    }
    
    .store-header,
    .filters-section,
    .products-section {
        padding: 1.5rem;
    }
}

@media (max-width: 480px) {
    .store-container {
        padding: 0 0.5rem;
    }
    
    .store-header,
    .filters-section,
    .products-section {
        padding: 1rem;
    }
    
    .title-text h1 {
        font-size: 1.3rem;
    }
    
    .products-grid {
        grid-template-columns: 1fr;
    }
    
    .notification {
        top: 1rem;
        right: 1rem;
        left: 1rem;
        transform: translateY(-100px);
    }
    
    .notification.show {
        transform: translateY(0);
    }
}
</style>
@endsection
@extends('layouts.app')

@section('title', 'Carrinho de Compras')

@section('content')
<div class="container mt-4">
    <div class="cart-header mb-4">
        <h2><i class="fas fa-shopping-cart me-2"></i>Meu Carrinho</h2>
        <a href="{{ route('dashboard.client') }}" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-2"></i>Continuar Comprando
        </a>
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

    @if(empty($cart))
        <div class="empty-cart">
            <div class="empty-cart-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h3>Seu carrinho está vazio</h3>
            <p>Adicione alguns produtos para continuar suas compras</p>
            <a href="{{ route('dashboard.client') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Adicionar Produtos
            </a>
        </div>
    @else
        <div class="row">
            <div class="col-lg-8">
                <div class="cart-items">
                    @foreach($cart as $id => $item)
                        <div class="cart-item">
                            <div class="item-image">
                                <img src="https://via.placeholder.com/80x80" alt="{{ $item['name'] }}">
                            </div>
                            <div class="item-details">
                                <h5>{{ $item['name'] }}</h5>
                                @if(isset($item['brand']))
                                    <p class="item-brand">{{ $item['brand'] }}</p>
                                @endif
                                <p class="item-price">R$ {{ number_format($item['price'], 2, ',', '.') }}</p>
                            </div>
                            <div class="item-quantity">
                                <form action="{{ route('cart.update') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $id }}">
                                    <input type="hidden" name="action" value="decrease">
                                    <button type="submit" class="qty-btn qty-minus">-</button>
                                </form>
                                <span class="qty-display">{{ $item['quantity'] }}</span>
                                <form action="{{ route('cart.update') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $id }}">
                                    <input type="hidden" name="action" value="increase">
                                    <button type="submit" class="qty-btn qty-plus">+</button>
                                </form>
                            </div>
                            <div class="item-total">
                                <p class="total-price">R$ {{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }}</p>
                                <form action="{{ route('cart.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $id }}">
                                    <button type="submit" class="remove-btn" title="Remover item">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="cart-summary">
                    <h4><i class="fas fa-receipt me-2"></i>Resumo do Pedido</h4>
                    
                    <div class="summary-line">
                        <span>Subtotal ({{ count($cart) }} {{ count($cart) == 1 ? 'item' : 'itens' }})</span>
                        <span>R$ {{ number_format($total, 2, ',', '.') }}</span>
                    </div>
                    
                    <div class="summary-line">
                        <span>Frete</span>
                        <span class="text-success">Grátis</span>
                    </div>
                    
                    <hr>
                    
                    <div class="summary-total">
                        <span>Total</span>
                        <span>R$ {{ number_format($total, 2, ',', '.') }}</span>
                    </div>
                    
                    <div class="cart-actions">
                        <form action="{{ route('cart.checkout') }}" method="POST" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-credit-card me-2"></i>Finalizar Compra
                            </button>
                        </form>
                        
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Deseja limpar todo o carrinho?')">
                                <i class="fas fa-trash me-2"></i>Limpar Carrinho
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
<style>
@media (max-width: 992px) {
    .cart-summary {
        margin-top: 2rem;
        position: static;
    }
}

@media (max-width: 768px) {
    .container {
        padding-left: 10px;
        padding-right: 10px;
    }
    
    .cart-header {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .cart-header h2 {
        font-size: 1.5rem;
    }
    
    .cart-item {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
        padding: 1rem;
    }
    
    .item-details {
        margin-right: 0;
    }
    
    .item-quantity {
        justify-content: center;
        margin-right: 0;
    }
    
    .item-total {
        text-align: center;
    }
    
    .cart-summary {
        padding: 1.5rem;
    }
    
    .empty-cart {
        padding: 3rem 1rem;
    }
    
    .empty-cart-icon {
        font-size: 4rem;
    }
    
    .empty-cart h3 {
        font-size: 1.3rem;
    }
}

@media (max-width: 576px) {
    .cart-header h2 {
        font-size: 1.3rem;
    }
    
    .cart-item {
        padding: 0.75rem;
        margin-bottom: 0.75rem;
    }
    
    .item-image img {
        width: 60px;
        height: 60px;
    }
    
    .item-details h5 {
        font-size: 1rem;
    }
    
    .item-brand {
        font-size: 0.8rem;
    }
    
    .item-price {
        font-size: 1rem;
    }
    
    .qty-btn {
        width: 30px;
        height: 30px;
        font-size: 0.9rem;
    }
    
    .qty-display {
        min-width: 35px;
        font-size: 0.9rem;
    }
    
    .total-price {
        font-size: 1rem;
    }
    
    .cart-summary {
        padding: 1rem;
    }
    
    .cart-summary h4 {
        font-size: 1.1rem;
    }
    
    .summary-line {
        font-size: 0.9rem;
    }
    
    .summary-total {
        font-size: 1.1rem;
    }
    
    .empty-cart {
        padding: 2rem 0.5rem;
    }
    
    .empty-cart-icon {
        font-size: 3rem;
    }
    
    .empty-cart h3 {
        font-size: 1.2rem;
    }
    
    .empty-cart p {
        font-size: 0.9rem;
    }
}

@media (max-width: 480px) {
    .cart-header h2 {
        font-size: 1.2rem;
    }
    
    .btn {
        padding: 0.6rem 1rem;
        font-size: 0.9rem;
    }
    
    .cart-item {
        padding: 0.5rem;
    }
    
    .item-details h5 {
        font-size: 0.95rem;
    }
    
    .cart-summary h4 {
        font-size: 1rem;
    }
    
    .summary-line,
    .summary-total {
        font-size: 0.85rem;
    }
    
    .empty-cart h3 {
        font-size: 1.1rem;
    }
}
</style>
@endsection
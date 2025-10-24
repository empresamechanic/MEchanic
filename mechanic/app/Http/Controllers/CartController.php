<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Service;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::where('user_id', Auth::id())->get();
        $total = Cart::getCartTotal(Auth::id());
        $cartCount = Cart::getCartCount(Auth::id());
        
        return view('cart.index', compact('cartItems', 'total', 'cartCount'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'product_name' => 'required|string',
            'product_price' => 'required|numeric|min:0',
            'quantity' => 'integer|min:1',
            'product_type' => 'in:part,service'
        ]);

        $existingItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->where('product_type', $request->product_type ?? 'part')
            ->first();

        if ($existingItem) {
            $existingItem->quantity += $request->quantity ?? 1;
            $existingItem->save();
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'product_name' => $request->product_name,
                'product_price' => $request->product_price,
                'quantity' => $request->quantity ?? 1,
                'product_type' => $request->product_type ?? 'part'
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Item adicionado ao carrinho!',
            'cart_count' => Cart::getCartCount(Auth::id())
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|exists:carts,id',
            'action' => 'required|in:increase,decrease,set',
            'quantity' => 'integer|min:1'
        ]);

        $cartItem = Cart::where('id', $request->cart_id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$cartItem) {
            return back()->with('error', 'Item não encontrado no carrinho.');
        }

        switch ($request->action) {
            case 'increase':
                $cartItem->quantity += 1;
                break;
            case 'decrease':
                $cartItem->quantity = max(1, $cartItem->quantity - 1);
                break;
            case 'set':
                $cartItem->quantity = max(1, $request->quantity);
                break;
        }

        $cartItem->save();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'cart_count' => Cart::getCartCount(Auth::id()),
                'total' => Cart::getCartTotal(Auth::id())
            ]);
        }

        return back()->with('success', 'Carrinho atualizado!');
    }

    public function remove(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|exists:carts,id'
        ]);

        $cartItem = Cart::where('id', $request->cart_id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$cartItem) {
            return back()->with('error', 'Item não encontrado no carrinho.');
        }

        $cartItem->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Item removido do carrinho!',
                'cart_count' => Cart::getCartCount(Auth::id())
            ]);
        }

        return back()->with('success', 'Item removido do carrinho!');
    }

    public function clear()
    {
        Cart::where('user_id', Auth::id())->delete();
        
        return back()->with('success', 'Carrinho limpo com sucesso!');
    }

    public function checkout(Request $request)
    {
        $cartItems = Cart::where('user_id', Auth::id())->get();
        
        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Carrinho vazio!');
        }

        $total = Cart::getCartTotal(Auth::id());
        
        // Aqui você pode implementar a lógica de pagamento
        // Por enquanto, vamos apenas simular o checkout
        
        // Limpar carrinho após checkout
        Cart::where('user_id', Auth::id())->delete();
        
        return back()->with('success', "Compra finalizada com sucesso! Total: R$ " . number_format($total, 2, ',', '.'));
    }

    public function getCart()
    {
        $cartItems = Cart::where('user_id', Auth::id())->get();
        return response()->json($cartItems);
    }

    public function getCartCount()
    {
        $count = Cart::getCartCount(Auth::id());
        return response()->json(['count' => $count]);
    }

    public function checkUpdates(Request $request)
    {
        $lastCheck = $request->query('last_check');
        $userId = Auth::id();
        
        $query = Cart::where('user_id', $userId);
        
        if ($lastCheck) {
            $query->where('updated_at', '>', $lastCheck);
        }
        
        $hasUpdates = $query->exists();
        $cartCount = Cart::getCartCount($userId);
        
        return response()->json([
            'has_updates' => $hasUpdates,
            'cart_count' => $cartCount,
            'timestamp' => now()->toISOString()
        ]);
    }

    public function partsStore()
    {
        return view('parts.store');
    }

    public function searchParts(Request $request)
    {
        $category = $request->query('category', 'all');
        $search = $request->query('search', '');
        
        $parts = $this->getPartsCatalog();
        
        if ($category !== 'all') {
            $parts = array_filter($parts, function($part) use ($category) {
                return $part['category'] === $category;
            });
        }
        
        if ($search) {
            $parts = array_filter($parts, function($part) use ($search) {
                return stripos($part['name'], $search) !== false;
            });
        }
        
        return response()->json(array_values($parts));
    }

    private function getPartsCatalog()
    {
        return [
            // Estrutura e Carroceria
            ['id' => 1, 'name' => 'Chassi', 'category' => 'estrutura', 'price' => 8500.00, 'market_price' => 10000.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 2, 'name' => 'Porta Dianteira', 'category' => 'estrutura', 'price' => 765.00, 'market_price' => 900.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 3, 'name' => 'Capô', 'category' => 'estrutura', 'price' => 680.00, 'market_price' => 800.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 4, 'name' => 'Para-lama', 'category' => 'estrutura', 'price' => 212.50, 'market_price' => 250.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 5, 'name' => 'Para-choque', 'category' => 'estrutura', 'price' => 425.00, 'market_price' => 500.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 6, 'name' => 'Grade Frontal', 'category' => 'estrutura', 'price' => 297.50, 'market_price' => 350.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 7, 'name' => 'Faróis', 'category' => 'estrutura', 'price' => 382.50, 'market_price' => 450.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 8, 'name' => 'Lanternas Traseiras', 'category' => 'estrutura', 'price' => 170.00, 'market_price' => 200.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 9, 'name' => 'Parabrisa', 'category' => 'estrutura', 'price' => 340.00, 'market_price' => 400.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 10, 'name' => 'Espelho Retrovisor', 'category' => 'estrutura', 'price' => 127.50, 'market_price' => 150.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            
            // Sistema de Suspensão
            ['id' => 11, 'name' => 'Amortecedor', 'category' => 'suspensao', 'price' => 127.50, 'market_price' => 150.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            ['id' => 12, 'name' => 'Molas', 'category' => 'suspensao', 'price' => 85.00, 'market_price' => 100.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            ['id' => 13, 'name' => 'Braços de Suspensão', 'category' => 'suspensao', 'price' => 170.00, 'market_price' => 200.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            ['id' => 14, 'name' => 'Buchas', 'category' => 'suspensao', 'price' => 25.50, 'market_price' => 30.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            ['id' => 15, 'name' => 'Pivôs de Suspensão', 'category' => 'suspensao', 'price' => 63.75, 'market_price' => 75.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            ['id' => 16, 'name' => 'Rolamentos de Roda', 'category' => 'suspensao', 'price' => 42.50, 'market_price' => 50.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            ['id' => 72, 'name' => 'Barramentos', 'category' => 'suspensao', 'price' => 127.50, 'market_price' => 150.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            ['id' => 73, 'name' => 'Molas Helicoidais', 'category' => 'suspensao', 'price' => 102.00, 'market_price' => 120.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            ['id' => 74, 'name' => 'Mangueiras de Suspensão', 'category' => 'suspensao', 'price' => 76.50, 'market_price' => 90.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            ['id' => 75, 'name' => 'Pivôs de Suspensão Premium', 'category' => 'suspensao', 'price' => 85.00, 'market_price' => 100.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            
            // Sistema de Direção
            ['id' => 17, 'name' => 'Volante', 'category' => 'direcao', 'price' => 170.00, 'market_price' => 200.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            ['id' => 18, 'name' => 'Coluna de Direção', 'category' => 'direcao', 'price' => 297.50, 'market_price' => 350.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            ['id' => 19, 'name' => 'Caixa de Direção', 'category' => 'direcao', 'price' => 595.00, 'market_price' => 700.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            ['id' => 20, 'name' => 'Bomba de Direção Hidráulica', 'category' => 'direcao', 'price' => 382.50, 'market_price' => 450.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            ['id' => 21, 'name' => 'Braços de Direção', 'category' => 'direcao', 'price' => 127.50, 'market_price' => 150.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            
            // Sistema de Transmissão
            ['id' => 22, 'name' => 'Motor', 'category' => 'transmissao', 'price' => 6800.00, 'market_price' => 8000.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 23, 'name' => 'Câmbio Manual', 'category' => 'transmissao', 'price' => 1700.00, 'market_price' => 2000.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 24, 'name' => 'Embreagem', 'category' => 'transmissao', 'price' => 510.00, 'market_price' => 600.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 25, 'name' => 'Eixo de Transmissão', 'category' => 'transmissao', 'price' => 425.00, 'market_price' => 500.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 26, 'name' => 'Junta Homocinética', 'category' => 'transmissao', 'price' => 212.50, 'market_price' => 250.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            
            // Sistema de Freios
            ['id' => 27, 'name' => 'Discos de Freio', 'category' => 'freios', 'price' => 127.50, 'market_price' => 150.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            ['id' => 28, 'name' => 'Pastilhas de Freio', 'category' => 'freios', 'price' => 76.50, 'market_price' => 90.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            ['id' => 29, 'name' => 'Tambor de Freio', 'category' => 'freios', 'price' => 85.00, 'market_price' => 100.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            ['id' => 30, 'name' => 'Cilindro Mestre', 'category' => 'freios', 'price' => 170.00, 'market_price' => 200.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            ['id' => 31, 'name' => 'Pinças de Freio', 'category' => 'freios', 'price' => 212.50, 'market_price' => 250.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            
            // Sistema de Combustível
            ['id' => 32, 'name' => 'Tanque de Combustível', 'category' => 'combustivel', 'price' => 425.00, 'market_price' => 500.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            ['id' => 33, 'name' => 'Bomba de Combustível', 'category' => 'combustivel', 'price' => 255.00, 'market_price' => 300.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            ['id' => 34, 'name' => 'Filtro de Combustível', 'category' => 'combustivel', 'price' => 25.50, 'market_price' => 30.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            ['id' => 35, 'name' => 'Injetores de Combustível', 'category' => 'combustivel', 'price' => 340.00, 'market_price' => 400.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            
            // Sistema Elétrico
            ['id' => 36, 'name' => 'Bateria 60Ah', 'category' => 'eletrico', 'price' => 297.50, 'market_price' => 350.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 37, 'name' => 'Alternador', 'category' => 'eletrico', 'price' => 382.50, 'market_price' => 450.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 38, 'name' => 'Motor de Partida', 'category' => 'eletrico', 'price' => 340.00, 'market_price' => 400.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 39, 'name' => 'Painel de Instrumentos', 'category' => 'eletrico', 'price' => 595.00, 'market_price' => 700.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 40, 'name' => 'Sensores', 'category' => 'eletrico', 'price' => 85.00, 'market_price' => 100.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            
            // Sistema de Arrefecimento
            ['id' => 41, 'name' => 'Radiador', 'category' => 'arrefecimento', 'price' => 297.50, 'market_price' => 350.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            ['id' => 42, 'name' => 'Bomba d\'\u00c1gua', 'category' => 'arrefecimento', 'price' => 127.50, 'market_price' => 150.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            ['id' => 43, 'name' => 'Ventoinha', 'category' => 'arrefecimento', 'price' => 170.00, 'market_price' => 200.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            ['id' => 44, 'name' => 'Termostato', 'category' => 'arrefecimento', 'price' => 42.50, 'market_price' => 50.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            
            // Sistema de Escape
            ['id' => 45, 'name' => 'Coletor de Escape', 'category' => 'escape', 'price' => 255.00, 'market_price' => 300.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            ['id' => 46, 'name' => 'Catalisador', 'category' => 'escape', 'price' => 680.00, 'market_price' => 800.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            ['id' => 47, 'name' => 'Silencioso', 'category' => 'escape', 'price' => 170.00, 'market_price' => 200.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            ['id' => 48, 'name' => 'Ponteira de Escape', 'category' => 'escape', 'price' => 85.00, 'market_price' => 100.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            
            // Ar Condicionado
            ['id' => 49, 'name' => 'Compressor', 'category' => 'ar_condicionado', 'price' => 765.00, 'market_price' => 900.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 50, 'name' => 'Condensador', 'category' => 'ar_condicionado', 'price' => 212.50, 'market_price' => 250.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 51, 'name' => 'Evaporador', 'category' => 'ar_condicionado', 'price' => 297.50, 'market_price' => 350.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 52, 'name' => 'Filtro de Cabine', 'category' => 'ar_condicionado', 'price' => 42.50, 'market_price' => 50.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            
            // Interior
            ['id' => 53, 'name' => 'Banco', 'category' => 'interior', 'price' => 595.00, 'market_price' => 700.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            ['id' => 54, 'name' => 'Cinto de Segurança', 'category' => 'interior', 'price' => 127.50, 'market_price' => 150.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            ['id' => 55, 'name' => 'Console Central', 'category' => 'interior', 'price' => 255.00, 'market_price' => 300.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            ['id' => 56, 'name' => 'Tapetes', 'category' => 'interior', 'price' => 63.75, 'market_price' => 75.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            ['id' => 57, 'name' => 'Airbags', 'category' => 'interior', 'price' => 850.00, 'market_price' => 1000.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            
            // Rodas e Pneus
            ['id' => 58, 'name' => 'Pneus 185/65 R15', 'category' => 'rodas_pneus', 'price' => 255.00, 'market_price' => 300.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            ['id' => 59, 'name' => 'Rodas', 'category' => 'rodas_pneus', 'price' => 340.00, 'market_price' => 400.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            ['id' => 60, 'name' => 'Jantes', 'category' => 'rodas_pneus', 'price' => 425.00, 'market_price' => 500.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            ['id' => 61, 'name' => 'Válvula de Pneu', 'category' => 'rodas_pneus', 'price' => 8.50, 'market_price' => 10.00, 'image' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=300'],
            
            // Outras Peças
            ['id' => 62, 'name' => 'Correias', 'category' => 'outras', 'price' => 42.50, 'market_price' => 50.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 63, 'name' => 'Velas de Ignição', 'category' => 'outras', 'price' => 12.75, 'market_price' => 15.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 64, 'name' => 'Filtro de Ar', 'category' => 'outras', 'price' => 25.50, 'market_price' => 30.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 65, 'name' => 'Filtro de Óleo', 'category' => 'outras', 'price' => 17.00, 'market_price' => 20.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            ['id' => 66, 'name' => 'Bobina de Ignição', 'category' => 'outras', 'price' => 85.00, 'market_price' => 100.00, 'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300'],
            
            // Acessórios
            ['id' => 67, 'name' => 'Faróis de Neblina', 'category' => 'acessorios', 'price' => 127.50, 'market_price' => 150.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            ['id' => 68, 'name' => 'Sensor de Estacionamento', 'category' => 'acessorios', 'price' => 170.00, 'market_price' => 200.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            ['id' => 69, 'name' => 'Câmera de Ré', 'category' => 'acessorios', 'price' => 255.00, 'market_price' => 300.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            ['id' => 70, 'name' => 'Barras de Teto', 'category' => 'acessorios', 'price' => 212.50, 'market_price' => 250.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300'],
            ['id' => 71, 'name' => 'Spoilers', 'category' => 'acessorios', 'price' => 297.50, 'market_price' => 350.00, 'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=300']
        ];
    }
}
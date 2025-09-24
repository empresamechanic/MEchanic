<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get("client_cart_" . Auth::id(), []);
        $cartCount = array_sum(array_column($cart, 'quantity'));
        
        return view('cart.index', compact('cart', 'cartCount'));
    }

    public function getCart()
    {
        $cart = session()->get("client_cart_" . Auth::id(), []);
        return response()->json($cart);
    }

    public function getCartCount()
    {
        $cart = session()->get("client_cart_" . Auth::id(), []);
        $count = array_sum(array_column($cart, 'quantity'));
        
        return response()->json(['count' => $count]);
    }
}
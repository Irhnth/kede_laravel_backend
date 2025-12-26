<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // GET: List Keranjang
    public function index(Request $request)
    {
        $cartItems = Cart::with('product')->where('user_id', $request->user()->id)->get();
        
        // Format gambar produk
        $cartItems->map(function($item){
             if (!filter_var($item->product->image_path, FILTER_VALIDATE_URL)) {
                $item->product->image_path = asset('storage/' . $item->product->image_path);
            }
            return $item;
        });

        return response()->json(['success' => true, 'data' => $cartItems]);
    }

    // POST: Tambah ke Keranjang
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'integer|min:1'
        ]);

        $userId = $request->user()->id;
        
        // Cek jika produk sudah ada, update quantity-nya
        $cart = Cart::where('user_id', $userId)->where('product_id', $request->product_id)->first();

        if ($cart) {
            $cart->quantity += $request->quantity ?? 1;
            $cart->save();
        } else {
            $cart = Cart::create([
                'user_id' => $userId,
                'product_id' => $request->product_id,
                'quantity' => $request->quantity ?? 1
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Added to cart']);
    }

    // POST: Update Quantity (Tambah/Kurang tombol stepper)
    public function updateQuantity(Request $request, $id)
    {
        $cart = Cart::where('user_id', $request->user()->id)->where('id', $id)->first();
        if (!$cart) return response()->json(['message' => 'Not found'], 404);

        $request->validate(['quantity' => 'required|integer|min:1']);
        
        $cart->quantity = $request->quantity;
        $cart->save();

        return response()->json(['success' => true]);
    }

    // DELETE: Hapus Item
    public function destroy(Request $request, $id)
    {
        $cart = Cart::where('user_id', $request->user()->id)->where('id', $id)->first();
        if ($cart) $cart->delete();

        return response()->json(['success' => true, 'message' => 'Item removed']);
    }
}
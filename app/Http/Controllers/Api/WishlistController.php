<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $items = Wishlist::with('product')->where('user_id', $request->user()->id)->get();
         // Format gambar
         $items->map(function($item){
            if (!filter_var($item->product->image_path, FILTER_VALIDATE_URL)) {
               $item->product->image_path = asset('storage/' . $item->product->image_path);
           }
           return $item;
       });
       return response()->json(['success' => true, 'data' => $items]);
    }

    // Toggle (Add/Remove)
    public function toggle(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);
        $userId = $request->user()->id;
        $productId = $request->product_id;

        $exists = Wishlist::where('user_id', $userId)->where('product_id', $productId)->first();

        if ($exists) {
            $exists->delete();
            return response()->json(['success' => true, 'message' => 'Removed from wishlist', 'is_favorite' => false]);
        } else {
            Wishlist::create(['user_id' => $userId, 'product_id' => $productId]);
            return response()->json(['success' => true, 'message' => 'Added to wishlist', 'is_favorite' => true]);
        }
    }
}
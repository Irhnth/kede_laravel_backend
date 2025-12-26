<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function getCategories()
    {
        try {
            $categories = Category::all();
            return response()->json([
                'success' => true,
                'data' => $categories
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function getProducts()
    {
        try {
            // Ambil produk dan relasinya
            $products = Product::with('category')->latest()->get();
            
            // Logika Pintar untuk Gambar
            $products->map(function($product){
                // Jika gambar BUKAN link online (artinya file lokal hasil upload), baru tambahkan storage
                if (!filter_var($product->image_path, FILTER_VALIDATE_URL)) {
                    $product->image_path = asset('storage/' . $product->image_path);
                }
                return $product;
            });

            return response()->json([
                'success' => true,
                'data' => $products
            ]);
        } catch (\Exception $e) {
            // Ini akan memberitahu kita apa error sebenarnya jika masih 500
            return response()->json([
                'success' => false,
                'message' => 'Server Error: ' . $e->getMessage()
            ], 500);
        }
    }
    // Get Products by Category
    public function getByCategory($categoryId)
    {
        try {
            $products = Product::where('category_id', $categoryId)->get();
            
            $products->map(function($product){
                if (!filter_var($product->image_path, FILTER_VALIDATE_URL)) {
                    $product->image_path = asset('storage/' . $product->image_path);
                }
                return $product;
            });

            return response()->json(['success' => true, 'data' => $products]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}


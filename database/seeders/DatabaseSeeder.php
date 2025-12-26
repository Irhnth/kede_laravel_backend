<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. BUAT USER (Agar bisa login)
        User::create([
            'name' => 'Admin Kede',
            'email' => 'admin@kede.com',
            'password' => Hash::make('password123'),
        ]);

        // 2. BUAT KATEGORI
        // Kita pakai URL icon online agar tidak perlu upload manual ke storage
        $catFruits = Category::create([
            'name' => 'Fruits',
            'icon_path' => 'https://cdn-icons-png.flaticon.com/512/1625/1625048.png', 
            'item_count' => 12,
        ]);

        $catVeggies = Category::create([
            'name' => 'Vegetables',
            'icon_path' => 'https://cdn-icons-png.flaticon.com/512/2329/2329903.png', 
            'item_count' => 8,
        ]);

        $catBakery = Category::create([
            'name' => 'Bakery',
            'icon_path' => 'https://cdn-icons-png.flaticon.com/512/992/992747.png', 
            'item_count' => 5,
        ]);

        // 3. BUAT PRODUK
        
        // --- Produk Buah ---
        Product::create([
            'name' => 'Avocado Premium',
            'price' => 6.50,
            'description' => 'Alpukat mentega pilihan dengan tekstur lembut.',
            'image_path' => 'https://images.unsplash.com/photo-1523049673856-3824553d2759?auto=format&fit=crop&w=500&q=60',
            'is_favorite' => true,
            'category_id' => $catFruits->id,
        ]);

        Product::create([
            'name' => 'Fresh Grapes',
            'price' => 4.20,
            'description' => 'Anggur ungu manis tanpa biji.',
            'image_path' => 'https://images.unsplash.com/photo-1537640538966-79f369143f8f?auto=format&fit=crop&w=500&q=60',
            'is_favorite' => false,
            'category_id' => $catFruits->id,
        ]);

        Product::create([
            'name' => 'Red Apple',
            'price' => 3.00,
            'description' => 'Apel merah segar dan renyah.',
            'image_path' => 'https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?auto=format&fit=crop&w=500&q=60',
            'is_favorite' => true,
            'category_id' => $catFruits->id,
        ]);

        // --- Produk Sayur ---
        Product::create([
            'name' => 'Broccoli',
            'price' => 2.50,
            'description' => 'Brokoli hijau segar kaya vitamin.',
            'image_path' => 'https://images.unsplash.com/photo-1459411621453-7b03977f4bfc?auto=format&fit=crop&w=500&q=60',
            'is_favorite' => false,
            'category_id' => $catVeggies->id,
        ]);

        Product::create([
            'name' => 'Red Tomatoes',
            'price' => 1.80,
            'description' => 'Tomat merah segar untuk masakan.',
            'image_path' => 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea?auto=format&fit=crop&w=500&q=60',
            'is_favorite' => true,
            'category_id' => $catVeggies->id,
        ]);

        // --- Produk Roti ---
        Product::create([
            'name' => 'Sourdough Bread',
            'price' => 5.00,
            'description' => 'Roti sourdough panggang fresh from oven.',
            'image_path' => 'https://images.unsplash.com/photo-1585476644321-c97d49419148?auto=format&fit=crop&w=500&q=60',
            'is_favorite' => true,
            'category_id' => $catBakery->id,
        ]);
    }
}
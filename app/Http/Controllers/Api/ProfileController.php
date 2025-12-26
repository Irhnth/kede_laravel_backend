<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule; // PENTING: Untuk validasi unik email

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = $request->user();

        // Validasi Input
        $request->validate([
            'name' => 'required|string|max:255',
            // Email harus unik di tabel users, tapi abaikan jika itu milik user sendiri
            'email' => [
                'required', 
                'email', 
                Rule::unique('users')->ignore($user->id),
            ],
        ]);

        // Update Data User
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'data' => $user,
        ]);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Vérifie si l'admin existe déjà
        if (!Utilisateur::where('email', 'admin@example.com')->exists()) {
            Utilisateur::create([
                'nom' => 'Admin',
                'email' => 'admin@example.com',
                'password' => Hash::make('password123'), // Change le mot de passe
                'role' => 'admin',
                'telephone' => '0000000000',
            ]);
        }
    }
}

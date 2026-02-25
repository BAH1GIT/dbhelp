<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;

class DefaultUsersSeeder extends Seeder
{
    public function run()
    {
        // Admin
        if (!Utilisateur::where('email', 'admin@example.com')->exists()) {
            Utilisateur::create([
                'nom' => 'Admin',
                'email' => 'admin@example.com',
                'password' => Hash::make('admin123'), 
                'role' => 'admin',
                'telephone' => '0000000000',
            ]);
        }

        // Client
        if (!Utilisateur::where('email', 'client@example.com')->exists()) {
            Utilisateur::create([
                'nom' => 'Client Test',
                'email' => 'client@example.com',
                'password' => Hash::make('client123'), 
                'role' => 'client',
                'telephone' => '1111111111',
            ]);
        }

        // Exécutant
        if (!Utilisateur::where('email', 'executant@example.com')->exists()) {
            Utilisateur::create([
                'nom' => 'Exécutant Test',
                'email' => 'executant@example.com',
                'password' => Hash::make('exec123'), 
                'role' => 'executant',
                'telephone' => '2222222222',
            ]);
        }
    }
}

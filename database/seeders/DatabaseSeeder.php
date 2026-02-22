<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SsoClient;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create demo user
        User::create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create SSO Clients
        SsoClient::create([
            'name' => 'Ecommerce App',
            'client_id' => 'ecommerce',
            'client_secret' => 'ecommerce-secret-key',
            'redirect_uri' => 'http://localhost:8001/sso/callback',
            'is_active' => true,
        ]);

        SsoClient::create([
            'name' => 'Foodpanda App',
            'client_id' => 'foodpanda',
            'client_secret' => 'foodpanda-secret-key',
            'redirect_uri' => 'http://localhost:8002/sso/callback',
            'is_active' => true,
        ]);
    }
}

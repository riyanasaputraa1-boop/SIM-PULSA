<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Provider;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ==============================
        // 1. USERS (Admin + User)
        // ==============================
        $admin = User::updateOrCreate(
            ['email' => 'admin@simpulsa.com'],
            [
                'name' => 'Admin SIM-Pulsa',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $user = User::updateOrCreate(
            ['email' => 'user@simpulsa.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        $this->command->info('✅ Users seeded (admin@simpulsa.com / user@simpulsa.com)');

        // ==============================
        // 2. PROVIDERS (5 provider)
        // ==============================
        $telkomsel = Provider::updateOrCreate(
            ['name' => 'Telkomsel'],
            [
                'description' => 'Provider terbesar di Indonesia dengan jaringan terluas.',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/b/bc/Telkomsel_2021_icon.svg/1200px-Telkomsel_2021_icon.svg.png'
            ]
        );

        $indosat = Provider::updateOrCreate(
            ['name' => 'Indosat Ooredoo'],
            [
                'description' => 'Provider dengan paket data terjangkau dan sinyal kuat.',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/d/d3/Indosat_Ooredoo_Hutchison_%282022%29.svg/1200px-Indosat_Ooredoo_Hutchison_%282022%29.svg.png'
            ]
        );

        $xl = Provider::updateOrCreate(
            ['name' => 'XL Axiata'],
            [
                'description' => 'Provider populer dengan harga kompetitif.',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/d/d7/XL_Axiata_logo_2016.svg/1200px-XL_Axiata_logo_2016.svg.png'
            ]
        );

        $axis = Provider::updateOrCreate(
            ['name' => 'Axis'],
            [
                'description' => 'Provider untuk anak muda yang hemat.',
                'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/1/1a/Axis_Telekom_logo_2015.svg/1200px-Axis_Telekom_logo_2015.svg.png'
            ]
        );

        $starlite = Provider::updateOrCreate(
            ['name' => 'Starlite'],
            [
                'description' => 'Provider internet cepat dan stabil.',
                'logo' => 'https://ui-avatars.com/api/?name=Starlite&background=0284c7&color=fff&size=256'
            ]
        );

        $this->command->info('✅ Providers seeded (Telkomsel, Indosat, XL, Axis, Starlite)');

        // ==============================
        // 3. PRODUCTS (10 produk: pulsa + data)
        // ==============================
        $products = [
            // --- PULSA TELKOMSEL ---
            [
                'provider_id' => $telkomsel->id,
                'name' => 'Pulsa Telkomsel 10K',
                'type' => 'pulsa',
                'nominal' => 10000,
                'price' => 12000,
                'is_active' => true,
            ],
            [
                'provider_id' => $telkomsel->id,
                'name' => 'Pulsa Telkomsel 25K',
                'type' => 'pulsa',
                'nominal' => 25000,
                'price' => 26500,
                'is_active' => true,
            ],
            [
                'provider_id' => $telkomsel->id,
                'name' => 'Pulsa Telkomsel 50K',
                'type' => 'pulsa',
                'nominal' => 50000,
                'price' => 51000,
                'is_active' => true,
            ],
            // --- PAKET DATA TELKOMSEL ---
            [
                'provider_id' => $telkomsel->id,
                'name' => 'Data Telkomsel 2GB/30hr',
                'type' => 'data',
                'nominal' => 2000,
                'price' => 25000,
                'is_active' => true,
            ],
            // --- PULSA INDOSAT ---
            [
                'provider_id' => $indosat->id,
                'name' => 'Pulsa Indosat 10K',
                'type' => 'pulsa',
                'nominal' => 10000,
                'price' => 11500,
                'is_active' => true,
            ],
            [
                'provider_id' => $indosat->id,
                'name' => 'Pulsa Indosat 50K',
                'type' => 'pulsa',
                'nominal' => 50000,
                'price' => 50500,
                'is_active' => true,
            ],
            // --- PAKET DATA INDOSAT ---
            [
                'provider_id' => $indosat->id,
                'name' => 'Data Indosat 5GB/30hr',
                'type' => 'data',
                'nominal' => 5000,
                'price' => 35000,
                'is_active' => true,
            ],
            // --- PULSA XL ---
            [
                'provider_id' => $xl->id,
                'name' => 'Pulsa XL 15K',
                'type' => 'pulsa',
                'nominal' => 15000,
                'price' => 16000,
                'is_active' => true,
            ],
            // --- PAKET DATA XL ---
            [
                'provider_id' => $xl->id,
                'name' => 'Data XL 3GB/30hr',
                'type' => 'data',
                'nominal' => 3000,
                'price' => 30000,
                'is_active' => true,
            ],
            [
                'provider_id' => $xl->id,
                'name' => 'Data XL 10GB/30hr',
                'type' => 'data',
                'nominal' => 10000,
                'price' => 55000,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                $product
            );
        }

        $this->command->info('✅ 10 Products seeded (Pulsa & Paket Data)');
        $this->command->info('');
        $this->command->info('📌 Login Credentials:');
        $this->command->info('   Admin → admin@simpulsa.com / password');
        $this->command->info('   User  → user@simpulsa.com / password');
    }
}

<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Customer::create([
            'name'         => 'Customer_1',
            'email'        => 'customer1@example.com',
            'phone_number' => '08123456789',
            'address'      => 'Jl. Contoh No. 1, Jakarta',
        ]);

        \App\Models\Customer::create([
            'name'         => 'Customer_2',
            'email'        => 'customer2@example.com',
            'phone_number' => '08124567890',
            'address'      => 'Jl. Contoh No. 2, Bandung',
        ]);

        \App\Models\Customer::create([
            'name'         => 'Customer_3',
            'email'        => 'customer3@example.com',
            'phone_number' => '08125678901',
            'address'      => 'Jl. Contoh No. 3, Surabaya',
        ]);

        \App\Models\Customer::create([
            'name'         => 'Customer_4',
            'email'        => 'customer4@example.com',
            'phone_number' => '08126789012',
            'address'      => 'Jl. Contoh No. 4, Yogyakarta',
        ]);

        \App\Models\Customer::create([
            'name'         => 'Customer_5',
            'email'        => 'customer5@example.com',
            'phone_number' => '08127890123',
            'address'      => 'Jl. Contoh No. 5, Medan',
        ]);

        \App\Models\Customer::create([
            'name'         => 'Customer_6',
            'email'        => 'customer6@example.com',
            'phone_number' => '08128901234',
            'address'      => 'Jl. Contoh No. 6, Makassar',
        ]);

        \App\Models\Customer::create([
            'name'         => 'Customer_7',
            'email'        => 'customer7@example.com',
            'phone_number' => '08129012345',
            'address'      => 'Jl. Contoh No. 7, Palembang',
        ]);

        \App\Models\Customer::create([
            'name'         => 'Customer_8',
            'email'        => 'customer8@example.com',
            'phone_number' => '08120123456',
            'address'      => 'Jl. Contoh No. 8, Semarang',
        ]);

        \App\Models\Customer::create([
            'name'         => 'Customer_9',
            'email'        => 'customer9@example.com',
            'phone_number' => '08121234567',
            'address'      => 'Jl. Contoh No. 9, Bali',
        ]);

        \App\Models\Customer::create([
            'name'         => 'Customer_10',
            'email'        => 'customer10@example.com',
            'phone_number' => '08122345678',
            'address'      => 'Jl. Contoh No. 10, Lombok',
        ]);
    }
}

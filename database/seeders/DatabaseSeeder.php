<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Voucher;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        Schema::disableForeignKeyConstraints();

        User::truncate();
        Vendor::truncate();
        Voucher::truncate();

        Schema::enableForeignKeyConstraints();

        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@voucher.com',
            'password' => Hash::make('password123'),
        ]);

        Vendor::create(['name' => 'Toko A', 'location' => 'Surabaya']);
        Vendor::create(['name' => 'Toko B', 'location' => 'Jakarta']);

        Voucher::create([
            'code' => 'TEST123',
            'unit_kavling' => 'A1',
            'is_redeemed' => false
            ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Mango;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MangoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Mango::create([
            'name' => 'Fojli',
            'quantity (Kg)' => 250,
            'price (Kg)' => 80,
        ]);
    }
}

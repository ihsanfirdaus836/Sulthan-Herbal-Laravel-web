<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Product::create([
            'title' => 'Javahills Madu Maag',
            'image' => 'images/gbr1.jpg',
            'price' => '75000',
            'description' => 'Madu dan herbal alami untuk atasi maag.',
            'type' => 'Madu Herbal',
            'size' => '330 gr',
            'stock' => '20',
            'is_active' => true,
        ]);
    }
}

<?php

namespace Database\Seeders;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'name' => 'Matos',
                'slug' => 'matos',
                'description' => 'Matériel et équipement',
                'price' => 80,
                'stock' => 45,
                'active' => true,
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Vêtements',
                'slug' => 'vetements',
                'description' => 'Vêtements de sport',
                'price' => 70,
                'stock' => 45,
                'active' => true,
                'category_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ski',
                'slug' => 'ski',
                'description' => 'Équipement de ski',
                'price' => 501,
                'stock' => 45,
                'active' => true,
                'category_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bonnet',
                'slug' => 'bonnet',
                'description' => 'Bonnets chauds',
                'price' => 50,
                'stock' => 45,
                'active' => false,
                'category_id' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Echarpe',
                'slug' => 'echarpe',
                'description' => 'Écharpes douces',
                'price' => 540,
                'stock' => 45,
                'active' => true,
                'category_id' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

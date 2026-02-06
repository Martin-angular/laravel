<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JobsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'name' => 'Matos',
                'slug' => 'matos',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Vêtements',
                'slug' => 'vetements',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ski',
                'slug' => 'ski',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bonnet',
                'slug' => 'bonnet',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Echarpe',
                'slug' => 'echarpe',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

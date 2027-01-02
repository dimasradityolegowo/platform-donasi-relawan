<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Pendidikan', 'Kesehatan', 'Bencana Alam', 'Sosial', 'Lingkungan'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}

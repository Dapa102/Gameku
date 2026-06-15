<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Tekateki', 'slug' => 'teka-teki', 'description' => 'Game teka-teki dan logika'],
            ['name' => 'Aksi', 'slug' => 'aksi', 'description' => 'Game aksi dan refleks'],
            ['name' => 'Strategi', 'slug' => 'strategi', 'description' => 'Game strategi dan perencanaan'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}

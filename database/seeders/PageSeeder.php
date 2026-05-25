<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'slug'          =>  'home',
                'is_published'  =>  true
            ],
            [
                'slug'          =>  'about',
                'is_published'  =>  true
            ],
            [
                'slug'          =>  'services',
                'is_published'  =>  true
            ]
        ];

        foreach($items as $item) {
            Page::updateOrCreate(
                ['slug'         =>  $item['slug']],
                ['is_published' =>  $item['is_published']],
            );
        };
    }
}

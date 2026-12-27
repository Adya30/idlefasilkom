<?php

namespace Database\Seeders;

use App\PostImage;
use Illuminate\Database\Seeder;

class PostImagesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $images = [
            [
                'url' => '/assets/img/logo_idle.png',
                'thumb' => '/assets/img/logo_idle.png',
                'tag' => 'logo',
                'name' => 'Logo IDLe',
            ],
            [
                'url' => '/assets/img/kategori/ppl.jpg',
                'thumb' => '/assets/img/kategori/ppl.jpg',
                'tag' => 'kategori',
                'name' => 'Poster PPL',
            ],
        ];

        foreach ($images as $image) {
            PostImage::updateOrCreate(
                ['url' => $image['url']],
                [
                    'thumb' => $image['thumb'],
                    'tag' => $image['tag'],
                    'name' => $image['name'],
                ]
            );
        }
    }
}

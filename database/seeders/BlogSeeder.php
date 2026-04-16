<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $blogs = [

                [
                    'title' => 'Réhabilitation de conteneur',
                    'description' => 'Transformation et amélioration de conteneurs selon les besoins industriels.',
                    'content' => 'Projet complet de réhabilitation incluant structure, peinture et aménagement.',
                    'image' => '1.JPG',
                ],
                [
                    'title' => 'Remplacement de tôle',
                    'description' => 'Intervention rapide pour remplacer les tôles endommagées.',
                    'content' => 'Travaux de maintenance avec matériaux de qualité pour une meilleure durabilité.',
                    'image' => '2.JPG',
                ],
                [
                    'title' => 'Soudure métallique',
                    'description' => 'Assemblage et réparation de structures métalliques.',
                    'content' => 'Travaux de soudure professionnelle adaptés aux besoins industriels.',
                    'image' => '3.JPG',
                ],

        ];

        foreach ($blogs as $blog) {
            DB::table('blogs')->insert([
                'title' => $blog['title'],
                'slug' => Str::slug($blog['title']),
                'description' => $blog['description'],
                'content' => $blog['content'],
                'image' => 'assets/image/blog/' . $blog['image'],
                'published' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }


}

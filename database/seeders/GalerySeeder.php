<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class GalerySeeder extends Seeder
{
    public function run(): void
    {
        $gallery = [
            ['name' => 'Produit 1', 'picture' => '1.JPG'],
            ['name' => 'Produit 2', 'picture' => '2.JPG'],
            ['name' => 'Produit 3', 'picture' => '3.jpeg'],
            ['name' => 'Produit 4', 'picture' => '4.JPG'],
            ['name' => 'Produit 5', 'picture' => '5.JPG'],
            ['name' => 'Produit 5', 'picture' => '6.JPG'],
            ['name' => 'Produit 5', 'picture' => '7.JPG'],
            ['name' => 'Produit 5', 'picture' => '8.JPG'],
            ['name' => 'Produit 5', 'picture' => '9.JPG'],
            ['name' => 'Produit 5', 'picture' => '10.JPG'],
            ['name' => 'Produit 5', 'picture' => '11.JPG'],
            ['name' => 'Produit 5', 'picture' => '12.JPG'],
            ['name' => 'Produit 5', 'picture' => '14.JPG'],
            ['name' => 'Produit 5', 'picture' => '15.JPG'],
            ['name' => 'Produit 5', 'picture' => '16.JPG'],
            ['name' => 'Produit 5', 'picture' => '17.jpeg'],
        ];

        foreach ($gallery as $gal) {
            \DB::table('galeries')->insert([
                'name' => $gal['name'],
                'picture' => 'assets/image/galery/' . $gal['picture'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

    }
}

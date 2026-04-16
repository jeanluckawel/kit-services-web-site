<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ServicesSeeder extends Seeder
{

    public function run(): void
    {
        $services = [
            "TRAVAUX DE BETON",
            "IMMEUBLE",
            "TRAVAUX STRUCTURELS",
            "TUYAUTERIE EN PEHD ET REVÊTEMENT EN PLASTIQUE",
            "CONSTRUCTION",
            "PROJECT MANAGEMENT SERVICES",
            "FOURNITURE ET INSTALLATION DES PIPLINES",
            "SERVICES DE CONSULTATION ET DE CONSEIL",
            "FOURNITURE DES BIG BAGS & PNEUS",
            "APPROVISIONNEMENT DES MATÉRIAUX DE CONSTRUCTION",
        ];

        foreach ($services as $index => $service) {
            DB::table('services')->insert([
                'name' => $service,
                'slug' => Str::slug($service),
                'description' => $this->getDescription($service),


                'icon' => 'assets/image/service/' . ($index + 1) . '.png',

                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }

    private function getDescription($service)
    {
        return match ($service) {
            "TRAVAUX DE BETON" => "Réalisation de travaux en béton pour des structures solides, durables et conformes aux normes de construction.",

            "IMMEUBLE" => "Construction d’immeubles modernes, fonctionnels et durables répondant aux standards actuels.",

            "TRAVAUX STRUCTURELS" => "Conception et exécution de structures robustes adaptées aux exigences des projets industriels et de génie civil.",

            "TUYAUTERIE EN PEHD ET REVÊTEMENT EN PLASTIQUE" => "Installation de réseaux de tuyauterie en PEHD avec revêtements plastiques assurant résistance, étanchéité et durabilité.",

            "CONSTRUCTION" => "Gestion complète de projets de construction avec une exécution rigoureuse et professionnelle.",

            "PROJECT MANAGEMENT SERVICES" => "Planification, coordination et supervision efficace de projets pour garantir leur réussite.",

            "FOURNITURE ET INSTALLATION DES PIPLINES" => "Mise en place de pipelines industriels fiables assurant performance et sécurité.",

            "SERVICES DE CONSULTATION ET DE CONSEIL" => "Accompagnement stratégique et conseils techniques pour optimiser vos projets.",


            "FOURNITURE DES BIG BAGS & PNEUS" => "Approvisionnement en big bags et pneus de qualité pour les besoins industriels et logistiques.",

            "APPROVISIONNEMENT DES MATÉRIAUX DE CONSTRUCTION" => "Fourniture de matériaux de construction fiables et adaptés à tous types de projets.",


            default => "Service professionnel adapté aux besoins spécifiques de votre projet.",
        };
    }
}

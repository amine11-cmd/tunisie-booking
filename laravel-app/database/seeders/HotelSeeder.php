<?php

namespace Database\Seeders;

use App\Models\Hotel;
use Illuminate\Database\Seeder;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        $hotels = [
            ['nom' => 'Royal Medina',        'ville' => 'Tunis',    'etoiles' => 5, 'prix_nuit' => 320, 'description' => 'Palace en pleine médina, spa et patio andalou.',            'emoji' => '🕌', 'couleur' => '#0d6efd', 'photo' => 'hotel-1.jpg'],
            ['nom' => 'Les Orangers Beach',  'ville' => 'Hammamet', 'etoiles' => 4, 'prix_nuit' => 210, 'description' => 'Resort les pieds dans l\'eau, jardins d\'orangers.',        'emoji' => '🍊', 'couleur' => '#198754', 'photo' => 'hotel-2.jpg'],
            ['nom' => 'Sahara Palace',       'ville' => 'Tozeur',   'etoiles' => 4, 'prix_nuit' => 185, 'description' => 'Architecture berbère au bord du désert, piscine oasis.',    'emoji' => '🐪', 'couleur' => '#fd7e14', 'photo' => 'hotel-3.jpg'],
            ['nom' => 'Dar Djerba',          'ville' => 'Djerba',   'etoiles' => 3, 'prix_nuit' => 120, 'description' => 'Maison d\'hôtes typique, à 5 min des plages de sable fin.', 'emoji' => '🏝️', 'couleur' => '#20c997', 'photo' => 'hotel-4.jpg'],
            ['nom' => 'Marina Cap Monastir', 'ville' => 'Monastir', 'etoiles' => 4, 'prix_nuit' => 165, 'description' => 'Vue sur la marina, idéal familles et plongée.',             'emoji' => '⛵', 'couleur' => '#6f42c1', 'photo' => 'hotel-5.jpg'],
            ['nom' => 'Sousse Pearl',        'ville' => 'Sousse',   'etoiles' => 5, 'prix_nuit' => 260, 'description' => 'Hôtel de luxe face à la plage Boujaafar, rooftop.',         'emoji' => '🌊', 'couleur' => '#dc3545', 'photo' => 'hotel-6.jpg'],
        ];

        foreach ($hotels as $hotel) {
            Hotel::create($hotel);
        }
    }
}

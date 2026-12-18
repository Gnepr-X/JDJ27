<?php

namespace Database\Seeders;

use App\Models\Doyenne;
use Illuminate\Database\Seeder;

class DoyenneSeeder extends Seeder
{
    public function run(): void
    {
        // À REMPLACER / COMPLÉTER avec la liste réelle de l'archidiocèse.
        $data = [
            'Gagnoa Centre' => [
                'Cathédrale Saint-Pierre',
            ],
        ];

        foreach ($data as $doyenneName => $paroisses) {
            $doyenne = Doyenne::firstOrCreate(['name' => $doyenneName]);

            foreach ($paroisses as $paroisseName) {
                $doyenne->paroisses()->firstOrCreate(['name' => $paroisseName]);
            }
        }
    }
}
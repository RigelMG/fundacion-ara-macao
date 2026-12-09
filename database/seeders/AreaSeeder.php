<?php

namespace Database\Seeders;

use App\Models\Area;
use Illuminate\Database\Seeder;

class AreaSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [
            'Primeros auxilios',
            'Rescate',
            'Logística',
            'Comunicaciones',
            'Alimentación',
            'Educación',
            'Apoyo psicológico',
            'Administración',
        ];

        foreach ($areas as $nombre) {
            Area::firstOrCreate(['nombre' => $nombre]);
        }
    }
}

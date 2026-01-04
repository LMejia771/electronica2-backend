<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Semestre;
use Illuminate\Support\Str;

class SubjectSeeder extends Seeder
{
    public function run() {
    \App\Models\Subject::query()->delete();
    \App\Models\Semestre::query()->delete();

    $areas = ['Control', 'Sistemas', 'Telecomunicaciones'];

    foreach ($areas as $area) {
        for ($i = 1; $i <= 10; $i++) {
            $idsMaterias = [];
            for ($j = 1; $j <= 6; $j++) {
                $m = \App\Models\Subject::create([
                    'name' => "{$area} - Sem {$i} - Mat {$j}",
                    'area' => $area,
                    'semestre' => $i,
                    'stream_name' => \Illuminate\Support\Str::slug("{$area}-s{$i}-m{$j}"),
                    'description' => 'Materia'
                ]);
                $idsMaterias[] = $m->id;
            }
            \App\Models\Semestre::create([
                'name' => "Semestre {$i}",
                'area' => $area,
                'subjects' => $idsMaterias // Laravel lo hará JSON gracias al cast del paso 1
            ]);
        }
    }
}
}
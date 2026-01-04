<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MateriasSeeder extends Seeder
{
    public function run(): void
    {
        $materiasPorArea = [
            'Control' => ['Circuitos I', 'Sistemas Digitales', 'Automatización', 'Física'],
            'Sistemas' => ['Programación Web', 'Estructura de Datos', 'Bases de Datos', 'Redes'],
            'Telecomunicaciones' => ['Antenas', 'Telefonía IP', 'Óptica', 'Electromagnetismo']
        ];

        // Definimos el número del semestre (int) para cumplir con tu columna 'semestre'
        $semestresConfig = [
            ['numero' => 1, 'nombre' => '1er Semestre'],
            ['numero' => 2, 'nombre' => '2do Semestre']
        ];

        foreach ($materiasPorArea as $area => $materias) {
            foreach ($semestresConfig as $config) {
                
                // 1. Buscamos o creamos en la tabla 'semestres' usando el nombre
                DB::table('semestres')->updateOrInsert(
                    ['name' => $config['nombre'], 'area' => $area],
                    ['created_at' => now(), 'updated_at' => now()]
                );

                $semestreId = DB::table('semestres')
                    ->where('name', $config['nombre'])
                    ->where('area', $area)
                    ->value('id');

                // 2. Insertamos en 'subjects'
                foreach ($materias as $nombreMateria) {
                    DB::table('subjects')->updateOrInsert(
                        [
                            'name' => $nombreMateria, 
                            'semestre_id' => $semestreId, // El bigint de la relación
                            'area' => $area,               // El varchar(255)
                            'semestre' => $config['numero'] // <--- AQUÍ: Enviamos el INT (1 o 2)
                        ],
                        [
                            'has_vod' => 0, // Veo que en tu imagen 'has_vod' es obligatorio (No nulo)
                            'created_at' => now(),
                            'updated_at' => now()
                        ]
                    );
                }
            }
        }
    }
}
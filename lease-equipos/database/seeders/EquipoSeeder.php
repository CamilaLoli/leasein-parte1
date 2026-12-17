<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Equipo;

class EquipoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $equipos = [
            ['codigo' => 'EQ001', 'tipo' => 'Laptop', 'cliente' => 'Grupo Andino SAC', 'estado' => 'Alquilado', 'fecha_entrega' => '2026-11-02'],
            ['codigo' => 'EQ002', 'tipo' => 'Laptop', 'cliente' => 'Inversiones Sol SAC', 'estado' => 'Alquilado', 'fecha_entrega' => '2026-11-15'],
            ['codigo' => 'EQ003', 'tipo' => 'Laptop', 'cliente' => null, 'estado' => 'Disponible', 'fecha_entrega' => null],
            ['codigo' => 'EQ-A12', 'tipo' => 'Monitor', 'cliente' => 'Grupo Andino SAC', 'estado' => 'Alquilado', 'fecha_entrega' => '2026-10-20'],
            ['codigo' => 'EQ-A13', 'tipo' => 'Monitor', 'cliente' => null, 'estado' => 'Disponible', 'fecha_entrega' => null],
            ['codigo' => 'EQ-B07', 'tipo' => 'Desktop', 'cliente' => 'Clínica San Miguel', 'estado' => 'En mantenimiento', 'fecha_entrega' => '2026-09-01'],
            ['codigo' => 'LP-1001', 'tipo' => 'Laptop', 'cliente' => 'Estudio Rivera y Asociados', 'estado' => 'Alquilado', 'fecha_entrega' => '2026-12-01'],
            ['codigo' => 'LP-1002', 'tipo' => 'Laptop', 'cliente' => 'Agencia Pixel', 'estado' => 'Alquilado', 'fecha_entrega' => '2026-12-03'],
            ['codigo' => 'LP-1003', 'tipo' => 'Laptop', 'cliente' => 'Agencia Pixel', 'estado' => 'Alquilado', 'fecha_entrega' => '2026-12-03'],
            ['codigo' => 'TB-310', 'tipo' => 'Tablet', 'cliente' => null, 'estado' => 'Disponible', 'fecha_entrega' => null],
        ];

        foreach ($equipos as $equipo) {
            Equipo::updateOrCreate(['codigo' => $equipo['codigo']], $equipo);
        }
    }
}

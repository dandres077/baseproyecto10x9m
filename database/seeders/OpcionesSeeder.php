<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Opciones;

class OpcionesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Opciones::create(['lista_id' => '1', 'nombre' => 'NIT']);
        Opciones::create(['lista_id' => '1', 'nombre' => 'RUT']);

        Opciones::create(['lista_id' => '2', 'nombre' => 'Registro civil']);
        Opciones::create(['lista_id' => '2', 'nombre' => 'Tarjeta de identidad']);
        Opciones::create(['lista_id' => '2', 'nombre' => 'Cédula de ciudadanía']);
        Opciones::create(['lista_id' => '2', 'nombre' => 'Cédula de extranjería']);
        Opciones::create(['lista_id' => '2', 'nombre' => 'Pasaporte']);
        Opciones::create(['lista_id' => '2', 'nombre' => 'Permiso especial de permanencia']);
        Opciones::create(['lista_id' => '2', 'nombre' => 'Otro']);

        Opciones::create(['lista_id' => '3', 'nombre' => 'Hombre']);
        Opciones::create(['lista_id' => '3', 'nombre' => 'Mujer']);
        Opciones::create(['lista_id' => '3', 'nombre' => 'Otro']);
    }
}

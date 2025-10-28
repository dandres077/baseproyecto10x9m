<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Listas;

class ListasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Listas::create(['nombre' => 'Tipo de documento Empresa']);
        Listas::create(['nombre' => 'Tipo de documento Persona']);
        Listas::create(['nombre' => 'Género']);
    }
}

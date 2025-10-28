<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Empresas;

class EmpresasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Empresas::create([
            'nombre' => 'Ardeva Tech S.A.S.',
            'n_documento' => '901.891.878-1',
            'email' => 'comercial@ardevatech.com',
            'telefono' => '3186932083',
            'celular' => '3186932083',
            'ciudad_id' => '24',
            'direccion' => 'Carrera 87 87-75',
            'ceo' => 'David Contreras',
            'sector' => 'Tecnología',
            'google_maps' => '',
            'facebook' => 'https://www.facebook.com/ardevatech',
            'twitter' => 'https://x.com/Ardevatech',
            'youtube' => '',
            'instagram' => 'https://www.instagram.com/ardevatech/',
            'tiktok' => '',
            'linkedin' => 'https://www.linkedin.com/company/ardeva-tech/',
            'descripcion' => 'Somos una empresa colombiana que impulsa la transformación digital con soluciones innovadoras en desarrollo de software, consultoría en ingeniería de sistemas y capacitación en seguridad de la información, siendo aliados estratégicos de nuestros clientes.'
        ]);
    }
}


        
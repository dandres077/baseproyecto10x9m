<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
        // $this->call(UsersTableSeeder::class);
        //factory(App\Paises::class, 50)->create();

        $this->call(UsersSeeder::class);
        $this->call(RolesAndPermissionsSeeder::class); 
        $this->call(PaisesSeeder::class);
        $this->call(DepartamentosSeeder::class);
        $this->call(CiudadesSeeder::class);
        $this->call(EmpresasSeeder::class);
        $this->call(ListasSeeder::class);
        $this->call(OpcionesSeeder::class);
        
    }
}

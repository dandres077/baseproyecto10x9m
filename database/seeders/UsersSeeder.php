<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        User::create([
            'empresa_id' => 1, 
            'name' => 'David', 
            'last' => 'Contreras', 
            'imagen' => 'https://cdn2.iconfinder.com/data/icons/ios-7-icons/50/user_male-128.png', 
            'email' => 'admin@gmail.com', 
            'password' => bcrypt('123456'), 
            'cumpleanos' => '1987-07-21', 
            'genero' => 10, 
            'direccion' => 'Cra 87 87-70', 
            'ciudad' => 14, 
            'facebook' => '#', 
            'instagram' => '#', 
            'tiktok' => '#', 
            'linkedin' => '#', 
            'youtube' => '#', 
            'telefono' => '2406967', 
            'celular' => '3186932083', 
            'status' => 1
        ]);

        User::create([
            'name' => 'Jorge', 
            'last' => 'Osorio', 
            'email' => 'admin2@gmail.com', 
            'password' => bcrypt('123456'),
            'imagen' => 'https://cdn2.iconfinder.com/data/icons/ios-7-icons/50/user_male-128.png',
            'empresa_id' => 1,
            'status' => 1
        ]);

    }
}




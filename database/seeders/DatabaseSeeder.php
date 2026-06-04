<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
   

    /**
     * Seed the application's database.
     * 
     * @return void
     */
    public function run()
    {
        // User::factory(10)->create();
       $dataNewAdmin = [
        'nik'          => '12345556',
        'name'         => 'Ikhsan Afdal',
        'jeniskelamin'    => 'Laki-laki',
        'alamat'          => 'Jl. Indonesia Raya',
        'notelepon'       => '085887654323',
        'role'            => 'Admin',
        'email'           => 'ikhsanafdal@gmail.com',
        'password'        => bcrypt('123456')  
       ];
       User::create($dataNewAdmin);
    }
}

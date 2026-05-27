<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CareerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('careers')->insert([
            ['name' => 'Ingeniería de Sistemas'],
            ['name' => 'Ingeniería Civil'],
            ['name' => 'Administración'],
            ['name' => 'Contabilidad'],
            ['name' => 'Derecho']
        ]);
    }
}
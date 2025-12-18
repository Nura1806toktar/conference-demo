<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('cities')->insert([
            ['name' => 'Астана'],
            ['name' => 'Алматы'],
            ['name' => 'Шымкент'],
            ['name' => 'Қарағанды'],
            ['name' => 'Атырау'],
            ['name' => 'Ақтау'],
            ['name' => 'Қызылорда'],
            ['name' => 'Павлодар'],
            ['name' => 'Өскемен'],
            ['name' => 'Орал'],
            ['name' => 'Тараз'],
            ['name' => 'Семей'],
            ['name' => 'Қостанай'],
            ['name' => 'Түркістан'],
            ['name' => 'Петропавл'],
        ]);
    }


}

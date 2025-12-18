<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class ReportTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('report_types')->insert([
            ['type' => 'Бетпе-бет'],
            ['type' => 'Сырттай'],
            ['type' => 'Онлайн'],
        ]);
    }


}

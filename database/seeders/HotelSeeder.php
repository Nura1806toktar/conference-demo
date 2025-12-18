<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class HotelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('hotels')->insert([
            ['name' => 'Алатау', 'address'=>'Абылай хан көшесі, 45', 'city'=>'Алматы'],
            ['name' => 'Достық', 'address'=>'Тәуелсіздік даңғылы, 12','city'=>'Астана'],
            ['name' => 'Таңшолпан', 'address'=>'Әуезов көшесі, 87', 'city'=>'Шымкент'],
            ['name' => 'Сарыарқа', 'address'=>'Қазыбек би 14', 'city'=>'Қарағанды'],
            ['name' => 'Алмалы', 'address'=>'Әл-Фараби 33', 'city'=>'Алматы'],
            ['name' => 'Ақ Жайық', 'address'=>'Сырым Датұлы көш., 10', 'city'=>'Орал'],
        ]);
    }


}

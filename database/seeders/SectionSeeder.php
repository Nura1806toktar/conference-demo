<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('sections')->insert([
            ['name' => 'Информатика және бағдарламалау', 'is_plenary' => false],
            ['name' => 'Техникалық ғылымдар', 'is_plenary' => false],
            ['name' => 'Педагогикалық инновациялар', 'is_plenary' => false],
            ['name' => 'Физика және қолданбалы математика', 'is_plenary' => false],
            ['name' => 'Экономика және менеджмент', 'is_plenary' => false],
            ['name' => 'Химия және биология', 'is_plenary' => false],
            ['name' => 'Гуманитарлық ғылымдар', 'is_plenary' => false],
            ['name' => 'Энергетика және экология', 'is_plenary' => false],
            ['name' => 'Пленарлық отырыс', 'is_plenary' => true],
        ]);
    }



}

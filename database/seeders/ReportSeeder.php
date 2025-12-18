<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class ReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('reports')->insert([

            // 1 — Талыпов Нұржан
            [
                'participant_id' => 1,
                'title' => 'Жасанды интеллектіні білім беру процесіне енгізу әдістері',
                'section_id' => 1,
                'report_type_id' => 1,
                'need_hotel' => true,
            ],

            // 2 — Әлиев Бекзат
            [
                'participant_id' => 2,
                'title' => 'Кванттық физиканың заманауи бағыттары',
                'section_id' => 4,
                'report_type_id' => 2,
                'need_hotel' => false,
            ],

            // 3 — Жұмабекова Айдана
            [
                'participant_id' => 3,
                'title' => 'Цифрлық педагогикадағы жаңа әдістемелер',
                'section_id' => 3,
                'report_type_id' => 1,
                'need_hotel' => false,
            ],

            // 4 — Ермеков Талғат
            [
                'participant_id' => 4,
                'title' => 'Дифференциалдық теңдеулердің сандық шешімдері',
                'section_id' => 4,
                'report_type_id' => 1,
                'need_hotel' => true,
            ],

            // 5 — Сейітова Гүлназ
            [
                'participant_id' => 5,
                'title' => 'Биологияда генетикалық талдаудың рөлі',
                'section_id' => 6,
                'report_type_id' => 2,
                'need_hotel' => false,
            ],

            // 6 — Мұратов Ерсін
            [
                'participant_id' => 6,
                'title' => 'Энергия тиімділігін арттырудағы заманауи технологиялар',
                'section_id' => 8,
                'report_type_id' => 1,
                'need_hotel' => true,
            ],

            // 7 — Нұрпейісов Азамат
            [
                'participant_id' => 7,
                'title' => 'Менеджмент жүйелерін цифрландыру мүмкіндіктері',
                'section_id' => 5,
                'report_type_id' => 2,
                'need_hotel' => false,
            ],

            // 8 — Жолдасова Меруерт
            [
                'participant_id' => 8,
                'title' => 'Өнеркәсіптік экологияның өзекті мәселелері',
                'section_id' => 8,
                'report_type_id' => 1,
                'need_hotel' => true,
            ],

            // 9 — Қайырбаев Темірлан
            [
                'participant_id' => 9,
                'title' => 'Киберқауіпсіздік жүйелерінің жаңа буыны',
                'section_id' => 1,
                'report_type_id' => 3,
                'need_hotel' => false,
            ],

            // 10 — Рысқұлбекова Дина
            [
                'participant_id' => 10,
                'title' => 'Органикалық химиядағы инновациялық тәсілдер',
                'section_id' => 6,
                'report_type_id' => 1,
                'need_hotel' => true,
            ],
        ]);
    }


}

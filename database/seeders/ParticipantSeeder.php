<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class ParticipantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('participants')->insert([

            // 1 — Талыпов Нұржан
            [
                'surname' => 'Талыпов',
                'name' => 'Нұржан',
                'patronymic' => 'Қайратұлы',
                'degree' => 'магистр',
                'academic_title' => 'аға оқытушы',
                'science_field' => 'Информатика',
                'workplace' => 'Астана IT Университеті',
                'department' => 'Ақпараттық жүйелер',
                'position' => 'оқытушы',
                'country' => 'Қазақстан',
                'city_id' => 1,
                'postal_code' => '010000',
                'address' => 'Астана қ., Достық көш.',
                'work_phone' => '8-7172-55-55-55',
                'home_phone' => '8-7172-44-44-44',
                'email' => 'nurzhan.talypov@example.com',
            ],

            // 2
            [
                'surname' => 'Әлиев',
                'name' => 'Бекзат',
                'patronymic' => 'Серікұлы',
                'degree' => 'PhD',
                'academic_title' => 'доцент',
                'science_field' => 'Физика',
                'workplace' => 'ENU',
                'department' => 'Физика кафедрасы',
                'position' => 'доцент',
                'country' => 'Қазақстан',
                'city_id' => 2,
                'postal_code' => '050000',
                'address' => 'Алматы қаласы',
                'work_phone' => '8-727-55-66-77',
                'home_phone' => '8-727-33-22-11',
                'email' => 'bekzat.aliev@example.com',
            ],

            // 3
            [
                'surname' => 'Жұмабекова',
                'name' => 'Айдана',
                'patronymic' => 'Нұрғалиқызы',
                'degree' => 'магистр',
                'academic_title' => 'оқытушы',
                'science_field' => 'Педагогика',
                'workplace' => 'Қазақ ҰПУ',
                'department' => 'Педагогика',
                'position' => 'оқытушы',
                'country' => 'Қазақстан',
                'city_id' => 3,
                'postal_code' => '160000',
                'address' => 'Шымкент қаласы',
                'work_phone' => '8-7252-45-45-45',
                'home_phone' => '8-7252-33-22-21',
                'email' => 'aidana.jumabekova@example.com',
            ],

            // 4
            [
                'surname' => 'Ермеков',
                'name' => 'Талғат',
                'patronymic' => 'Болатұлы',
                'degree' => 'PhD',
                'academic_title' => 'профессор',
                'science_field' => 'Математика',
                'workplace' => 'ҚарМУ',
                'department' => 'Математика',
                'position' => 'профессор',
                'country' => 'Қазақстан',
                'city_id' => 4,
                'postal_code' => '100000',
                'address' => 'Қарағанды қаласы',
                'work_phone' => '8-7212-33-44-55',
                'home_phone' => '8-7212-22-11-00',
                'email' => 'talgat.ermekov@example.com',
            ],

            // 5
            [
                'surname' => 'Сейітова',
                'name' => 'Гүлназ',
                'patronymic' => 'Амангелдіқызы',
                'degree' => 'магистр',
                'academic_title' => 'оқытушы',
                'science_field' => 'Биология',
                'workplace' => 'Атырау Университеті',
                'department' => 'Биология',
                'position' => 'оқытушы',
                'country' => 'Қазақстан',
                'city_id' => 5,
                'postal_code' => '060000',
                'address' => 'Атырау',
                'work_phone' => '8-7122-55-66-77',
                'home_phone' => '8-7122-44-33-22',
                'email' => 'gulnaz.seitova@example.com',
            ],

            // 6
            [
                'surname' => 'Мұратов',
                'name' => 'Ерсін',
                'patronymic' => 'Жамбылұлы',
                'degree' => 'магистр',
                'academic_title' => 'инженер',
                'science_field' => 'Энергетика',
                'workplace' => 'KEGOC',
                'department' => 'Энергетика зертханасы',
                'position' => 'инженер',
                'country' => 'Қазақстан',
                'city_id' => 6,
                'postal_code' => '070000',
                'address' => 'Ақтау',
                'work_phone' => '8-7292-44-66-77',
                'home_phone' => '8-7292-33-22-11',
                'email' => 'ersin.muratov@example.com',
            ],

            // 7
            [
                'surname' => 'Нұрпейісов',
                'name' => 'Азамат',
                'patronymic' => 'Қайырлыұлы',
                'degree' => 'доктор',
                'academic_title' => 'профессор',
                'science_field' => 'Экономика',
                'workplace' => 'ҚазЭУ',
                'department' => 'Менеджмент',
                'position' => 'кафедра меңгерушісі',
                'country' => 'Қазақстан',
                'city_id' => 2,
                'postal_code' => '050000',
                'address' => 'Алматы',
                'work_phone' => '8-727-22-55-00',
                'home_phone' => '8-727-11-00-22',
                'email' => 'azamat.nurpeisov@example.com',
            ],

            // 8
            [
                'surname' => 'Жолдасова',
                'name' => 'Меруерт',
                'patronymic' => 'Сапарқызы',
                'degree' => 'магистр',
                'academic_title' => 'ғылыми қызметкер',
                'science_field' => 'Экология',
                'workplace' => 'Экология институты',
                'department' => 'Экологиялық зертханасы',
                'position' => 'ғылыми қызметкер',
                'country' => 'Қазақстан',
                'city_id' => 8,
                'postal_code' => '140000',
                'address' => 'Павлодар',
                'work_phone' => '8-7182-55-44-11',
                'home_phone' => '8-7182-33-22-00',
                'email' => 'meruert.joldasova@example.com',
            ],

            // 9
            [
                'surname' => 'Қайырбаев',
                'name' => 'Темірлан',
                'patronymic' => 'Еркінұлы',
                'degree' => 'докторант',
                'academic_title' => 'зерттеуші',
                'science_field' => 'IT қауіпсіздік',
                'workplace' => 'KBTU',
                'department' => 'Киберқауіпсіздік',
                'position' => 'зерттеуші',
                'country' => 'Қазақстан',
                'city_id' => 2,
                'postal_code' => '050000',
                'address' => 'Алматы',
                'work_phone' => '8-727-77-55-66',
                'home_phone' => '8-727-22-33-44',
                'email' => 'temirlan.kaiyrbaev@example.com',
            ],

            // 10
            [
                'surname' => 'Рысқұлбекова',
                'name' => 'Дина',
                'patronymic' => 'Серікқызы',
                'degree' => 'магистр',
                'academic_title' => 'оқытушы',
                'science_field' => 'Химия',
                'workplace' => 'ҚазҰУ',
                'department' => 'Химия факультеті',
                'position' => 'оқытушы',
                'country' => 'Қазақстан',
                'city_id' => 2,
                'postal_code' => '050000',
                'address' => 'Алматы',
                'work_phone' => '8-727-66-11-22',
                'home_phone' => '8-727-33-44-55',
                'email' => 'dina.ryskulbekova@example.com',
            ],
        ]);
    }


}

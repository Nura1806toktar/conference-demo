<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */public function run()
{
    DB::table('reservations')->insert([
        [
            'participant_id' => 1,
            'hotel_id' => 2,
            'check_in' => '2025-02-10',
            'check_out' => '2025-02-14',
        ],
        [
            'participant_id' => 4,
            'hotel_id' => 4,
            'check_in' => '2025-02-09',
            'check_out' => '2025-02-13',
        ],
        [
            'participant_id' => 6,
            'hotel_id' => 5,
            'check_in' => '2025-02-11',
            'check_out' => '2025-02-14',
        ],
        [
            'participant_id' => 8,
            'hotel_id' => 6,
            'check_in' => '2025-02-10',
            'check_out' => '2025-02-15',
        ],
        [
            'participant_id' => 10,
            'hotel_id' => 1,
            'check_in' => '2025-02-12',
            'check_out' => '2025-02-16',
        ],
    ]);
}

}

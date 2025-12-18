<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('payments')->insert([
            [
                'participant_id' => 1,
                'amount' => 10000,
                'payment_date' => '2025-01-10',
            ],
            [
                'participant_id' => 2,
                'amount' => 8000,
                'payment_date' => '2025-01-11',
            ],
            [
                'participant_id' => 3,
                'amount' => 10000,
                'payment_date' => '2025-01-12',
            ],
            [
                'participant_id' => 4,
                'amount' => 12000,
                'payment_date' => '2025-01-09',
            ],
            [
                'participant_id' => 5,
                'amount' => 7000,
                'payment_date' => '2025-01-12',
            ],
            [
                'participant_id' => 7,
                'amount' => 15000,
                'payment_date' => '2025-01-14',
            ],
            [
                'participant_id' => 10,
                'amount' => 9000,
                'payment_date' => '2025-01-15',
            ],
        ]);
    }

}

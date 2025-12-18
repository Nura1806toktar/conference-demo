<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CitySeeder::class,
            SectionSeeder::class,
            ReportTypeSeeder::class,
            HotelSeeder::class,
            ParticipantSeeder::class,
            ReportSeeder::class,
            PaymentSeeder::class,
            ReservationSeeder::class,
        ]);
    }


}

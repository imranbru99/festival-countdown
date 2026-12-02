<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\FestivalWatch::query()->updateOrCreate(
            ['festival_name' => 'Festival 1'],
            [
                'festival_name' => 'Festival 1',
                'expected_on' => '2026-12-02',
                'tithi_name' => 'Tithi 1',
                'days_left' => 3,
                'ready' => true,
                'city_name' => 'City 1',
                'prep' => 'Notes for preparation on record 1.'
            ]
        );
        \App\Models\FestivalWatch::query()->updateOrCreate(
            ['festival_name' => 'Festival 2'],
            [
                'festival_name' => 'Festival 2',
                'expected_on' => '2026-12-03',
                'tithi_name' => 'Tithi 2',
                'days_left' => 7,
                'ready' => false,
                'city_name' => 'City 2',
                'prep' => 'Notes for preparation on record 2.'
            ]
        );
        \App\Models\FestivalWatch::query()->updateOrCreate(
            ['festival_name' => 'Festival 3'],
            [
                'festival_name' => 'Festival 3',
                'expected_on' => '2026-12-04',
                'tithi_name' => 'Tithi 3',
                'days_left' => 11,
                'ready' => true,
                'city_name' => 'City 3',
                'prep' => 'Notes for preparation on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Tithicount Temple',
                'reach' => 'desk1@festival-countdown.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Tithicount Temple',
                'reach' => 'desk2@festival-countdown.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Tithicount Temple',
                'reach' => 'desk3@festival-countdown.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\JyotishNote::query()->updateOrCreate(
            ['client_name' => 'Name 1'],
            [
                'client_name' => 'Name 1',
                'birth_label' => 'Birth detail 1',
                'asked_on' => '2026-12-02',
                'question' => 'Question 1',
                'rashi' => 'Rashi noted 1',
                'follow_up' => true,
                'remark' => 'Notes for remark on record 1.'
            ]
        );
        \App\Models\JyotishNote::query()->updateOrCreate(
            ['client_name' => 'Name 2'],
            [
                'client_name' => 'Name 2',
                'birth_label' => 'Birth detail 2',
                'asked_on' => '2026-12-03',
                'question' => 'Question 2',
                'rashi' => 'Rashi noted 2',
                'follow_up' => false,
                'remark' => 'Notes for remark on record 2.'
            ]
        );
        \App\Models\JyotishNote::query()->updateOrCreate(
            ['client_name' => 'Name 3'],
            [
                'client_name' => 'Name 3',
                'birth_label' => 'Birth detail 3',
                'asked_on' => '2026-12-04',
                'question' => 'Question 3',
                'rashi' => 'Rashi noted 3',
                'follow_up' => true,
                'remark' => 'Notes for remark on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Jyotishnote Temple',
                'reach' => 'desk1@astrology-hindu-simple.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Jyotishnote Temple',
                'reach' => 'desk2@astrology-hindu-simple.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Jyotishnote Temple',
                'reach' => 'desk3@astrology-hindu-simple.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}

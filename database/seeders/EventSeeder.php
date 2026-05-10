<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        Event::create([
            'title' => 'Festival Musik Bold',
            'category' => 'music',
            'price' => '200000',
            'image' => 'music1.jpg',
            'description' => 'Festival musik terbesar'
        ]);

        Event::create([
            'title' => 'Bian Lian Show',
            'category' => 'atraksi',
            'price' => '250000',
            'image' => 'atraksi1.jpg',
            'description' => 'Pertunjukan budaya'
        ]);

        Event::create([
            'title' => 'Seminar Multimedia',
            'category' => 'seminar',
            'price' => '200000',
            'image' => 'seminar1.jpg',
            'description' => 'Seminar multimedia modern'
        ]);
    }
}
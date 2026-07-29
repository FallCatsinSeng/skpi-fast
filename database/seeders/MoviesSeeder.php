<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MoviesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $movie = [
            [
                'title' => 'Death Note',
                'director' => 'Murayama Yoshiki',
                'yor' => '2023',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'High & Low the Worst',
                'director' => 'Murayama Yoshiki',
                'yor' => '2022',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];
        DB::table('tm_movie')->insert($movie);
    }
}

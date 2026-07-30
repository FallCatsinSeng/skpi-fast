<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('students')->insert([
            [
                'nim' => 'STI202302332',
                'nama' => 'alhijra Phasa',
                'email' => 'alhijraphasa@example.com',
                'jurusan' => 'S1 Teknik Informatika',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nim' => 'STI202304231',
                'nama' => 'Zakari chandra',
                'email' => 'zakarichandra@example.com',
                'jurusan' => 'S1 Teknik Informatika',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('students')->whereIn('nim', ['STI202302332', 'STI202304231'])->delete();
    }
};

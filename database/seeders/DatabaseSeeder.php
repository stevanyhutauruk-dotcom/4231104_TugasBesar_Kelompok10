<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /** Data dummy diambil dari skrip SQL yang sama dengan tugas PBD. */
    public function run(): void
    {
        // Jangan isi dua kali kalau data sudah ada.
        if (DB::table('admin')->exists()) {
            return;
        }
        DB::unprepared(file_get_contents(database_path('sql/data.sql')));
    }
}

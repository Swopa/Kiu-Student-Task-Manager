<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Task::create([
            'title' => 'C homework',
            'description' => 'Write homework in c about filestreams',
            'status' => 'done',
            'deadline' => '2026-05-05',
        ]);

        Task::create([
            'title' => 'Laravel Project',
            'description' => 'Work on Laravel Project',
            'status' => 'pending',
            'deadline' => '2026-05-02',
        ]);

        Task::create([
            'title' => 'Networking research',
            'description' => 'Do the needed research in Networking',
            'status' => 'pending',
            'deadline' => '2026-06-30',
        ]);
    }
}

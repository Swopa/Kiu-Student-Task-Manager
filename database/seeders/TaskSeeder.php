<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'student@kiu.edu.ge'], 
            [
                'name' => 'KIU Student',
                'password' => Hash::make('password123'), 
            ]
        );

        $user->tasks()->delete();

        $user->tasks()->createMany([
            [
                'title' => 'Complete Laravel Midterm',
                'description' => 'Finalize the CRUD logic and the Dark UI theme.',
                'status' => 'pending',
                'priority' => 'high',
                'deadline' => '2026-05-03',
            ],
            [
                'title' => 'Networking Research',
                'description' => 'Research small world networks and their applications in social media.',
                'status' => 'done',
                'priority' => 'medium',
                'deadline' => '2026-04-30',
            ],
            [
                'title' => 'python Homework',
                'description' => 'Complete the Python homework on data structures and algorithms.',
                'status' => 'pending',
                'priority' => 'low',
                'deadline' => '2026-05-10',
            ],
        ]);
    }
}

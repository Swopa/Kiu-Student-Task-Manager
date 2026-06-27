<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        Course::updateOrCreate(['code' => 'CS-101'], ['name' => 'Introduction to Computer Science']);
        Course::updateOrCreate(['code' => 'MATH-201'], ['name' => 'Calculus II']);
        Course::updateOrCreate(['code' => 'SWE-302'], ['name' => 'Web Development with Laravel']);
        Course::updateOrCreate(['code' => 'NET-202'], ['name' => 'Computer Networks']);
    }
}
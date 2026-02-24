<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            'Human Resources',
            'General Affairs',
            'Information Technology',
            'Operation',
            'Finance',
            'Plant',
            'Safety',
        ];

        foreach ($departments as $dept) {
            Department::create([
                'name' => $dept
            ]);
        }
    }
}

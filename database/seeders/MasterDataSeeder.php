<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MessCategory;
use App\Models\Department;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Mess Categories
        $categories = ['Senior Staf', 'Junior Staf', 'Non Staf'];
        foreach ($categories as $cat) {
            MessCategory::firstOrCreate(['nama' => $cat]);
        }

        // Departments
        $depts = [
            ['name' => 'Human Resources', 'code' => 'HR'],
            ['name' => 'General Affairs', 'code' => 'GA'],
            ['name' => 'Information Technology', 'code' => 'IT'],
            ['name' => 'Operation', 'code' => 'OPS'],
            ['name' => 'Finance', 'code' => 'FIN'],
            ['name' => 'Plant', 'code' => 'PLT'],
            ['name' => 'Safety', 'code' => 'HSE'],
        ];

        foreach ($depts as $dept) {
            Department::firstOrCreate(
                ['name' => $dept['name']],
                ['code' => $dept['code']]
            );
        }

        // Conditions
        $conditions = ['Baik', 'Rusak Ringan', 'Rusak Berat'];
        foreach ($conditions as $cond) {
            \App\Models\Condition::firstOrCreate(['name' => $cond]);
        }
    }
}

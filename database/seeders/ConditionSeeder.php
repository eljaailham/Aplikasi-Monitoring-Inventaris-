<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Condition;

class ConditionSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Baik',
            'Rusak Ringan',
            'Rusak Berat',
            'Perlu Perbaikan'
        ];

        foreach ($data as $item) {
            Condition::create([
                'name' => $item
            ]);
        }
    }
}

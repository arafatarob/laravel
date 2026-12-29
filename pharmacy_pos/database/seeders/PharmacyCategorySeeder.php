<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class PharmacyCategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Analgesics', 'code' => 'ANALGESIC'],
            ['name' => 'Antibiotics', 'code' => 'ANTIBIOTIC'],
            ['name' => 'Antihistamines', 'code' => 'ANTIHISTAMINE'],
            ['name' => 'Cardiovascular', 'code' => 'CARDIO'],
            ['name' => 'Gastrointestinal', 'code' => 'GASTRO'],
            ['name' => 'Vitamins & Supplements', 'code' => 'VITAMIN'],
        ] as $category) {
            Category::firstOrCreate(['code' => $category['code']], $category);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            ['name' => 'ZAP Jakarta Pusat',    'city' => 'Jakarta',     'address' => 'Jl. Thamrin No. 1, Jakarta Pusat'],
            ['name' => 'ZAP Jakarta Selatan',   'city' => 'Jakarta',     'address' => 'Jl. Sudirman No. 22, Jakarta Selatan'],
            ['name' => 'ZAP Bandung',           'city' => 'Bandung',     'address' => 'Jl. Asia Afrika No. 8, Bandung'],
            ['name' => 'ZAP Semarang',          'city' => 'Semarang',    'address' => 'Jl. Pemuda No. 15, Semarang'],
            ['name' => 'ZAP Surabaya',          'city' => 'Surabaya',    'address' => 'Jl. Basuki Rahmat No. 5, Surabaya'],
            ['name' => 'ZAP Yogyakarta',        'city' => 'Yogyakarta',  'address' => 'Jl. Malioboro No. 12, Yogyakarta'],
            ['name' => 'ZAP Medan',             'city' => 'Medan',       'address' => 'Jl. Sisingamangaraja No. 10, Medan'],
            ['name' => 'ZAP Makassar',          'city' => 'Makassar',    'address' => 'Jl. Sultan Hasanuddin No. 3, Makassar'],
            ['name' => 'ZAP Balikpapan',        'city' => 'Balikpapan',  'address' => 'Jl. Jenderal Sudirman No. 7, Balikpapan'],
        ];

        foreach ($branches as $branch) {
            Branch::create($branch);
        }
    }
}

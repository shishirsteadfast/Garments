<?php

namespace Database\Seeders;

use App\Models\Buyer;
use App\Models\Setting;
use App\Models\SizeRatio;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Setting::create([
            'company_name' => 'Your Company Name',
            'company_address' => 'Dhaka, Bangladesh',
            'bank_details' => 'Bank Name: XYZ Bank\nA/C Name: Your Company\nA/C No: 123456789\nSwift: XYZBDBDH',
        ]);

        // Default Sizes
        $sizes = [
            ['name' => 'S', 'ratio' => 1, 'display_order' => 1],
            ['name' => 'M', 'ratio' => 2, 'display_order' => 2],
            ['name' => 'L', 'ratio' => 2, 'display_order' => 3],
            ['name' => 'XL', 'ratio' => 2, 'display_order' => 4],
            ['name' => 'XXL', 'ratio' => 1, 'display_order' => 5],
        ];
        foreach ($sizes as $s) {
            SizeRatio::create($s);
        }

        // Dummy Buyer & Vendor
        Buyer::create(['name' => 'Canada Buyer', 'address' => 'Toronto, Canada']);
        Vendor::create(['name' => 'ABC Garments', 'factory_address' => 'Gazipur, Bangladesh']);
    }
}

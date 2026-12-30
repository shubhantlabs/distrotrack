<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Sample data so the project can be demonstrated immediately.
 * Run: php artisan db:seed --class=DemoDataSeeder
 */
class DemoDataSeeder extends Seeder
{
    public function run()
    {
        $now = now();

        DB::table('cities')->insert([
            ['city' => 'Pune', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Mumbai', 'created_at' => $now, 'updated_at' => $now],
            ['city' => 'Nashik', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('truck_categories')->insert([
            ['truck_category' => 'Light Truck', 'created_at' => $now, 'updated_at' => $now],
            ['truck_category' => 'Heavy Truck', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('status_distributions')->insert([
            ['status_distribution' => 'Pending', 'created_at' => $now, 'updated_at' => $now],
            ['status_distribution' => 'In Transit', 'created_at' => $now, 'updated_at' => $now],
            ['status_distribution' => 'Delivered', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('drivers')->insert([
            [
                'firstname' => 'Ramesh', 'lastname' => 'Patil',
                'num_cin' => 'CIN1001', 'num_permit_to_drive' => 'MH1220150012345',
                'n_tel' => '9822011111', 'created_at' => $now, 'updated_at' => $now,
            ],
        ]);
    }
}

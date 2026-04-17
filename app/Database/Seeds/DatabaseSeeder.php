<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Run seeders in dependency order
        $this->call(RoleSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(DevoteeSeeder::class);
        $this->call(VazhipadSeeder::class);
        $this->call(DevoteeVazhipadSeeder::class);
        $this->call(MonthlyPoojaSeeder::class);
        $this->call(SettingSeeder::class);
        $this->call(GallerySeeder::class);
        $this->call(BookingSeeder::class);
        $this->call(DonationSeeder::class);
    }
}

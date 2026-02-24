<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        // Settings
        $settings = [
            ['key' => 'app_name', 'value' => 'GA Inventaris'],
            ['key' => 'company_name', 'value' => 'PT. Cipta Kridatama'],
            ['key' => 'site_name', 'value' => 'Site BIB'],
            ['key' => 'theme_color', 'value' => '#1e40af'],
            ['key' => 'logo_path', 'value' => ''],
            ['key' => 'low_stock_threshold', 'value' => '10'],
        ];
        
        foreach ($settings as $setting) {
            DB::table('settings')->updateOrInsert(
                ['key' => $setting['key']],
                ['value' => $setting['value'], 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // Vehicle Categories
        $vehicleCategories = [
            ['nama' => 'Light Vehicle', 'keterangan' => 'Kendaraan ringan (sedan, SUV, pickup)'],
            ['nama' => 'Heavy Equipment', 'keterangan' => 'Alat berat (excavator, bulldozer, dll)'],
            ['nama' => 'Truck', 'keterangan' => 'Truk angkutan'],
            ['nama' => 'Motorcycle', 'keterangan' => 'Sepeda motor'],
            ['nama' => 'Bus', 'keterangan' => 'Bus karyawan'],
        ];
        
        foreach ($vehicleCategories as $cat) {
            DB::table('vehicle_categories')->updateOrInsert(
                ['nama' => $cat['nama']],
                ['keterangan' => $cat['keterangan'], 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // Mess Categories
        $messCategories = [
            ['nama' => 'Staff', 'keterangan' => 'Kamar untuk staff'],
            ['nama' => 'Supervisor', 'keterangan' => 'Kamar untuk supervisor'],
            ['nama' => 'Manager', 'keterangan' => 'Kamar untuk manager'],
            ['nama' => 'VIP', 'keterangan' => 'Kamar VIP untuk tamu'],
        ];
        
        foreach ($messCategories as $cat) {
            DB::table('mess_categories')->updateOrInsert(
                ['nama' => $cat['nama']],
                ['keterangan' => $cat['keterangan'], 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // ATK Categories
        $atkCategories = [
            ['nama' => 'Kertas', 'keterangan' => 'Kertas HVS, folio, dll'],
            ['nama' => 'Alat Tulis', 'keterangan' => 'Pulpen, pensil, spidol, dll'],
            ['nama' => 'Toner/Tinta', 'keterangan' => 'Toner printer, tinta, dll'],
            ['nama' => 'Perlengkapan Kantor', 'keterangan' => 'Stapler, gunting, lem, dll'],
            ['nama' => 'Lainnya', 'keterangan' => 'ATK lainnya'],
        ];
        
        foreach ($atkCategories as $cat) {
            DB::table('atk_categories')->updateOrInsert(
                ['nama' => $cat['nama']],
                ['keterangan' => $cat['keterangan'], 'created_at' => now(), 'updated_at' => now()]
            );
        }

    }
}

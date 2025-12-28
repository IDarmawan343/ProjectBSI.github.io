<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('settings')->insert([
            'bank_name'  => 'Bank XYZ Cabang Bandung',
            'tagline'    => 'Layanan Perbankan Aman & Terpercaya',
            'address'    => 'Jl. Contoh No. 123, Bandung',
            'phone'      => '022-123456',
            'email'      => 'info@bankxyz.co.id',
            'logo'       => 'logo-bank.png',
            'copyright'  => '© ' . date('Y') . ' Bank XYZ. Diawasi OJK & Dijamin LPS.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

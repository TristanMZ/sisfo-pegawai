<?php
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KaryawanSeeder extends Seeder
{
    public function run()
    {
        DB::table('karyawan')->insert([
            [
                'nip' => '001',
                'nama_karyawan' => 'Budi',
                'gaji_karyawan' => 5000000,
                'alamat' => 'Jakarta',
                'jenis_kelamin' => 'Laki-laki',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nip' => '002',
                'nama_karyawan' => 'Siti',
                'gaji_karyawan' => 5500000,
                'alamat' => 'Bandung',
                'jenis_kelamin' => 'Perempuan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

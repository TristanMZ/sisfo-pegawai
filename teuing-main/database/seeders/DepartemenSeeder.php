<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\support\facades\DB;

class DepartemenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $departemen = [
        ['kodedepartemen'=>'110','nama_departemen' => 'IT'],
        ['kodedepartemen'=>'111','nama_departemen' => 'Logistic'],
        ['kodedepartemen'=>'112','nama_departemen' => 'HR'],
        ];
        DB::table('departemen')->insert($departemen);
    }
}

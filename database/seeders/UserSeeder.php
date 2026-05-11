<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $data =[
            [
                'username' => 'adminstok',
                'password'=> Hash::make('098765')
            ],
        ];
        DB::table('m_user')->insert($data);
    }
}

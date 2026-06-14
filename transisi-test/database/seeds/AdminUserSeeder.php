<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        \App\User::create([
            'name'     => 'Admin',
            'email'    => 'admin@transisi.id',
            'password' => Hash::make('transisi'),
        ]);
    }
}

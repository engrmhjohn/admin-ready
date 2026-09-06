<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{

    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'mrjohncse@gmail.com'], // search condition
            [
                'name' => 'Mehedi Hasan John',
                'username' => 'john',
                'phone' => '01781398652',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'is_superadmin' => true,
                'status' => 1,
                'address' => 'Dhaka, Bangladesh',
                'gender' => 'male',
                'dob' => '1997-01-01',
                'image' => null,
                'remember_token' => null,
            ]
        );
    }
}

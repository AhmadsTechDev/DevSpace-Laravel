<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Ahmad Dhani',
            'username' => 'ahmad2209',
            'email' => 'achmaddhani1111@gmail.com',
            'password' => Hash::make('kakakadik123'),
        ]);

        User::factory(5)->create();
    }
}

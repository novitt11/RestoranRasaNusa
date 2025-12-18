<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@rasanusa.com',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Staff Member',
            'email' => 'staff@rasanusa.com',
            'role' => 'staff',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Customer',
            'email' => 'user@rasanusa.com',
            'role' => 'user',
            'password' => Hash::make('password'),
        ]);
    }
    }


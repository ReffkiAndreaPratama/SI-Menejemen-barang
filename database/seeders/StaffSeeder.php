<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'staff@rbtv.co.id'],
            [
                'name' => 'Staff RBTV',
                'password' => Hash::make('staff123'),
                'role' => 'staff',
            ]
        );
    }
}

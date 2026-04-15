<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder{
    /**
     * Run the database seeds.
     */
    public function run(): void {
        //
        $users = [
            [ 'role_id' => 1, 'name' => 'Vivek Jaiswal', 'email' => 'vivek.jaiswal@example.com', 'phone' => '+91 98765 43210', 'status' => 1, 'password' => Hash::make('admin') ],
            [ 'role_id' => 1, 'name' => 'Demo Administrator', 'email' => 'admin@example.com', 'phone' => '+91 98765 43211', 'status' => 1, 'password' => Hash::make('admin') ],
            [ 'role_id' => 1, 'name' => 'Project Admin', 'email' => 'project.admin@example.com', 'phone' => '+91 98765 43212', 'status' => 1, 'password' => Hash::make('admin') ],
            [ 'role_id' => 2, 'name' => 'Demo Manager', 'email' => 'manager@example.com', 'phone' => '+91 98765 43213', 'status' => 1, 'password' => Hash::make('secret') ],
            [ 'role_id' => 3, 'name' => 'Demo Moderator', 'email' => 'moderator@example.com', 'phone' => '+91 98765 43214', 'status' => 1, 'password' => Hash::make('secret') ],
            [ 'role_id' => 3, 'name' => 'Demo Staff', 'email' => 'demo.staff@example.com', 'phone' => '+91 98765 43215', 'status' => 1, 'password' => Hash::make('secret') ],
            [ 'role_id' => 4, 'name' => 'Demo HR Manager', 'email' => 'hr.manager@example.com', 'phone' => '+91 98765 43216', 'status' => 1, 'password' => Hash::make('secret') ],
            [ 'role_id' => 5, 'name' => 'Demo Payroll Manager', 'email' => 'payroll.manager@example.com', 'phone' => '+91 98765 43217', 'status' => 1, 'password' => Hash::make('secret') ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}

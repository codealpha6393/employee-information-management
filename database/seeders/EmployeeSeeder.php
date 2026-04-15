<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $employees = [
            ['schedule_id' => 1, 'department_id' => 2, 'designation_id' => 1, 'firstname' => 'Vivek', 'lastname' => 'Jaiswal', 'unique_id' => 'EMP-20260101-001', 'email' => 'vivek.jaiswal@example.com', 'phone' => '+91 98765 43210', 'address' => 'India', 'dob' => '2004-01-01', 'gender' => 1, 'religion' => 1, 'marital' => 1, 'status' => 1 ],
            ['schedule_id' => 1, 'department_id' => 5, 'designation_id' => 2, 'firstname' => 'Demo', 'lastname' => 'Employee', 'unique_id' => 'EMP-20260101-002', 'email' => 'employee@example.com', 'phone' => '+91 98765 43211', 'address' => 'India', 'dob' => '2001-01-01', 'gender' => 1, 'religion' => 1, 'marital' => 2, 'status' => 1 ],
            ['schedule_id' => 1, 'department_id' => 6, 'designation_id' => 3, 'firstname' => 'Sample', 'lastname' => 'Staff', 'unique_id' => 'EMP-20260101-003', 'email' => 'staff@example.com', 'phone' => '+91 98765 43212', 'address' => 'India', 'dob' => '2000-03-06', 'gender' => 1, 'religion' => 1, 'marital' => 2, 'status' => 1 ],
        ];

        foreach ($employees as $employee) {
            Employee::create($employee);
        }
    }
}

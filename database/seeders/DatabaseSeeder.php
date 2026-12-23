<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Officer;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [];
        $positions = ['Accountant', 'HR Officer', 'IT Support', 'Administrator'];

        foreach (['Finance', 'Human Resources', 'IT', 'Administration'] as $name) {
            $departments[] = Department::create(['dept_name' => $name]);
        }

        $officers = [
            ['Sok Dara', 'Male'], ['Chan Sreyneang', 'Female'], ['Kim Vibol', 'Male'],
            ['Ly Sophea', 'Female'], ['Chea Rithy', 'Male'], ['Heng Bopha', 'Female'],
            ['Noun Piseth', 'Male'], ['Meas Chanthou', 'Female'], ['Pich Sovann', 'Male'],
            ['Keo Malis', 'Female'], ['Touch Visal', 'Male'], ['Sam Kunthea', 'Female'],
            ['Ros Samnang', 'Male'], ['Mao Davy', 'Female'], ['Yin Makara', 'Male'],
        ];

        foreach ($officers as $i => [$name, $gender]) {
            Officer::create([
                'officer_name' => $name,
                'email' => strtolower(str_replace(' ', '.', $name)) . '@example.com',
                'gender' => $gender,
                'dob' => (1990 + $i % 10) . '-05-10',
                'hire_date' => (2020 + $i % 5) . '-01-15',
                'position' => $i < 4 ? 'Manager' : $positions[$i % 4],
                'dept_id' => $departments[$i % 4]->dept_id,
            ]);
        }
    }
}
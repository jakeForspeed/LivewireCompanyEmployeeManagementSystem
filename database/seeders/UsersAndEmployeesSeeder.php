<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Employee;
use App\Models\Position;
use Spatie\Permission\Models\Role;
use Faker\Factory as Faker;

class UsersAndEmployeesSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();
        $userRole = Role::where('name', 'User')->first();

        // Get all positions for assignment
        $positions = Position::all();
        if ($positions->isEmpty()) {
            $this->command->error('No positions found! Please seed positions first.');
            return;
        }

        for ($i = 0; $i < 20; $i++) {
            // Create user
            $user = User::create([
                'name' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'password' => bcrypt('12345'),
                'email_verified_at' => now(),
            ]);

            $user->assignRole($userRole);

            // Assign a random position
            $position = $positions->random();

            // Create employee record
            Employee::create([
                'user_id' => $user->id,
                'position_id' => $position->id,
                'employee_number' => 'EMP' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'salary' => $position->base_salary,
                'hire_date' => $faker->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
                'manager_id' => null, // You can assign managers later if needed
            ]);
        }

        $this->command->info('20 users and corresponding employee records created successfully.');
    }
}

<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
        ]);

        $departmentId = Department::first()?->id;

        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'department_id' => $departmentId,
        ]);

        if ($user->exists && $user->roles()->count() === 0) {
            $user->assignRole('manager');
        }
    }
}

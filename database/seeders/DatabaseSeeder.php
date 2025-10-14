<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Receptionist;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        Doctor::factory(2)->create();
        Doctor::factory()->create([
            'name'=>'Test Doctor',
            'specialization'=>'Test Specialization',
            'status'=>'not_arrived',
        ]);
        Patient::factory(5)->create();

        Receptionist::factory()->create([
            'name'=>'Test Receptionist',
            'username'=>'admin',
            'password'=>Hash::make('admin'),
        ]);
    }
}

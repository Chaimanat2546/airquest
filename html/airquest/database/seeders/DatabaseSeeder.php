<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CheckpointListModel as CLM;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    protected static ?string $password;
    public function run(): void
    {
        //User::factory(10)->create();

        User::factory()->create([
            'u_name' => fake()->name(),
            'u_username' => "touristActive",
            //'u_email' => fake()->unique()->safeEmail(),
            //'email_verified_at' => now(),
            'u_role_id'=>'T',
            'password' => static::$password ??= Hash::make('password'),
            'u_points'=>fake()->numberBetween(0,300),
            'u_status'=>1,
            'rg_id'=>fake()->numberBetween(0,77),
            'remember_token' => Str::random(10),
        ]);
        User::factory()->create([
            'u_name' => fake()->name(),
            'u_username' => 'touristBanned',
            //'u_email' => fake()->unique()->safeEmail(),
            //'email_verified_at' => now(),
            'u_role_id'=>'T',
            'password' => static::$password ??= Hash::make('password'),
            'u_points'=>fake()->numberBetween(0,300),
            'u_status'=>0,
            'rg_id'=>fake()->numberBetween(0,77),
            'remember_token' => Str::random(10),
        ]);
        User::factory()->create([
            'u_name' => fake()->name(),
            'u_username' => 'adminActive',
            //'u_email' => fake()->unique()->safeEmail(),
            //'email_verified_at' => now(),
            'u_role_id'=>'A',
            'password' => static::$password ??= Hash::make('password'),
            'u_points'=>fake()->numberBetween(0,300),
            'u_status'=>1,
            'rg_id'=>fake()->numberBetween(0,77),
            'remember_token' => Str::random(10),
        ]);
        User::factory()->create([
            'u_name' => fake()->name(),
            'u_username' => 'adminBanned',
            //'u_email' => fake()->unique()->safeEmail(),
            //'email_verified_at' => now(),
            'u_role_id'=>'A',
            'password' => static::$password ??= Hash::make('password'),
            'u_points'=>fake()->numberBetween(0,300),
            'u_status'=>0,
            'rg_id'=>fake()->numberBetween(0,77),
            'remember_token' => Str::random(10),
        ]);
        User::factory()->create([
            'u_name' => fake()->name(),
            'u_username' => 'storeActive',
            //'u_email' => fake()->unique()->safeEmail(),
            //'email_verified_at' => now(),
            'u_role_id'=>'S',
            'password' => static::$password ??= Hash::make('password'),
            'u_points'=>fake()->numberBetween(0,300),
            'u_status'=>1,
            'rg_id'=>fake()->numberBetween(0,77),
            'remember_token' => Str::random(10),
        ]);
        User::factory()->create([
            'u_name' => fake()->name(),
            'u_username' => 'storeBanned',
            //'u_email' => fake()->unique()->safeEmail(),
            //'email_verified_at' => now(),
            'u_role_id'=>'S',
            'password' => static::$password ??= Hash::make('password'),
            'u_points'=>fake()->numberBetween(0,300),
            'u_status'=>0,
            'rg_id'=>fake()->numberBetween(0,77),
            'remember_token' => Str::random(10),
        ]);
        User::factory()->create([
            'u_name' => fake()->name(),
            'u_username' => 'managerActive',
            //'u_email' => fake()->unique()->safeEmail(),
            //'email_verified_at' => now(),
            'u_role_id'=>'M',
            'password' => static::$password ??= Hash::make('password'),
            'u_points'=>fake()->numberBetween(0,300),
            'u_status'=>1,
            'rg_id'=>fake()->numberBetween(0,77),
            'remember_token' => Str::random(10),
        ]);
        User::factory()->create([
            'u_name' => fake()->name(),
            'u_username' => 'managerBanned',
            //'u_email' => fake()->unique()->safeEmail(),
            //'email_verified_at' => now(),
            'u_role_id'=>'M',
            'password' => static::$password ??= Hash::make('password'),
            'u_points'=>fake()->numberBetween(0,300),
            'u_status'=>0,
            'rg_id'=>fake()->numberBetween(0,77),
            'remember_token' => Str::random(10),
        ]);
        CLM::factory()->create([
            'cl_name' => fake()->name(),
            'cl_lat' => 10,
            'cl_long' => 20,
            'rg_id' => fake()->numberBetween($min = 1, $max = 77),
        ]);
        CLM::factory()->create([
            'cl_name' => fake()->name(),
            'cl_lat' => 100,
            'cl_long' => 20,
            'rg_id' => fake()->numberBetween($min = 1, $max = 77),
        ]);
        CLM::factory()->create([
            'cl_name' => fake()->name(),
            'cl_lat' => 100,
            'cl_long' => 200,
            'rg_id' => fake()->numberBetween($min = 1, $max = 77),
        ]);
        CLM::factory()->create([
            'cl_name' => fake()->name(),
            'cl_lat' => 1.2345,
            'cl_long' => 2.3456,
            'rg_id' => fake()->numberBetween($min = 1, $max = 77),
        ]);
        CLM::factory()->create([
            'cl_name' => fake()->name(),
            'cl_lat' => 13.28604,
            'cl_long' => 100.92553,
            'rg_id' => fake()->numberBetween($min = 1, $max = 77),
        ]);
        CLM::factory(6)->create();
    }
}

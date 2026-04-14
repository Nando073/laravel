<?php
namespace Database\Seeders;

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
        'name' => 'Admin',
        'email' => 'admin@gmail.com',
        'password' => Hash::make('12345678'),
    ]);

    User::create([
        'name' => 'Fernando',
        'email' => 'fernando@gmail.com',
        'password' => Hash::make('12345678'),
    ]);

    User::create([
        'name' => 'Usuario1',
        'email' => 'user1@gmail.com',
        'password' => Hash::make('12345678'),
    ]);

    User::create([
        'name' => 'Usuario2',
        'email' => 'user2@gmail.com',
        'password' => Hash::make('12345678'),
    ]);

    User::create([
        'name' => 'Usuario3',
        'email' => 'user3@gmail.com',
        'password' => Hash::make('12345678'),
    ]);

    User::create([
        'name' => 'Usuario4',
        'email' => 'user4@gmail.com',
        'password' => Hash::make('12345678'),
    ]);

    User::create([
        'name' => 'Usuario5',
        'email' => 'user5@gmail.com',
        'password' => Hash::make('12345678'),
    ]);

    User::create([
        'name' => 'Usuario6',
        'email' => 'user6@gmail.com',
        'password' => Hash::make('12345678'),
    ]);

    User::create([
        'name' => 'Usuario7',
        'email' => 'user7@gmail.com',
        'password' => Hash::make('12345678'),
    ]);

    User::create([
        'name' => 'Usuario8',
        'email' => 'user8@gmail.com',
        'password' => Hash::make('12345678'),
    ]);

    }
}

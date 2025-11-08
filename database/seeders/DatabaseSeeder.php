<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // User::factory(10)->create(); // Laissez commenté

        // VSuccess/ Appeler notre seeder admin
        $this->call([
            AdminUserSeeder::class,
        ]);
    }
}
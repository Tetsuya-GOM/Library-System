<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;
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
        // Create admin user
        User::factory()->create([
            'name' => 'Library Admin',
            'email' => 'admin@library.com',
        ]);

        // Create sample books
        Book::factory(20)->create();

        // Create sample members
        Member::factory(15)->create();

        // Create sample borrowings
        Borrowing::factory(25)->create();
        Borrowing::factory(5)->overdue()->create();
        Borrowing::factory(10)->returned()->create();
    }
}

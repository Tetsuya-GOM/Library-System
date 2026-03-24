<?php

namespace Database\Factories;

use App\Models\Borrowing;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Borrowing>
 */
class BorrowingFactory extends Factory
{
    protected $model = Borrowing::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'book_id' => \App\Models\Book::factory(),
            'member_id' => \App\Models\Member::factory(),
            'user_id' => \App\Models\User::factory(),
            'borrowed_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'due_date' => $this->faker->dateTimeBetween('now', '+30 days'),
            'returned_at' => null,
            'status' => $this->faker->randomElement(['borrowed', 'returned']),
            'fine_amount' => 0.00,
        ];
    }

    /**
     * Indicate that the borrowing is overdue.
     */
    public function overdue(): static
    {
        return $this->state(fn (array $attributes) => [
            'borrowed_at' => $this->faker->dateTimeBetween('-30 days', '-15 days'),
            'due_date' => $this->faker->dateTimeBetween('-14 days', '-1 day'),
            'status' => 'borrowed',
        ]);
    }

    /**
     * Indicate that the borrowing has been returned.
     */
    public function returned(): static
    {
        return $this->state(fn (array $attributes) => [
            'returned_at' => $this->faker->dateTimeBetween($attributes['borrowed_at'], 'now'),
            'status' => 'returned',
        ]);
    }
}

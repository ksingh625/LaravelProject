<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Incident>
 */
class IncidentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['harassment', 'stalking', 'assault', 'unsafe_area', 'suspicious_activity', 'other'];
        $statuses = ['pending', 'under_review', 'resolved', 'dismissed'];
        $locations = [
            'Main Library', 'Science Block', 'Hostel A', 'Hostel B', 'Hostel C', 
            'Cafeteria', 'Parking Zone A', 'Parking Zone B', 'Sports Complex', 
            'Auditorium', 'North Gate', 'South Gate', 'Admin Building'
        ];

        return [
            'title' => $this->faker->sentence(mt_rand(3, 6)),
            'description' => $this->faker->paragraph(mt_rand(2, 4)),
            'category' => $this->faker->randomElement($categories),
            'location' => $this->faker->randomElement($locations),
            // Generate incidents spanning the last 12 months
            'incident_datetime' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'status' => $this->faker->randomElement($statuses),
            'is_anonymous' => $this->faker->boolean(30), // 30% chance of being anonymous
            'user_id' => User::factory(), // Will be overridden in Seeder mostly
        ];
    }
}

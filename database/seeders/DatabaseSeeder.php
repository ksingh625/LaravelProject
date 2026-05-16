<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\EmergencyContact;
use App\Models\Incident;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Admin User
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@campusshield.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // 2. Create Specific Student User (for testing)
        $testStudent = User::create([
            'name'     => 'Priya Sharma',
            'email'    => 'priya@student.edu',
            'password' => Hash::make('password'),
            'role'     => 'student',
        ]);

        // 3. Generate 50 random students
        $students = User::factory()->count(50)->create([
            'role' => 'student',
            'password' => Hash::make('password')
        ]);

        $allStudents = $students->push($testStudent);

        // 4. Generate 200 random incidents assigned randomly to students
        Incident::factory()->count(200)->make()->each(function ($incident) use ($allStudents) {
            $incident->user_id = $allStudents->random()->id;
            $incident->save();
        });

        // 5. Emergency Contacts
        $contacts = [
            ['title' => 'Campus Security',        'phone' => '1800-XXX-0001', 'email' => 'security@campus.edu'],
            ['title' => 'Women\'s Helpline',      'phone' => '1091',          'email' => null],
            ['title' => 'Police Emergency',       'phone' => '100',           'email' => null],
            ['title' => 'Medical Emergency',      'phone' => '102',           'email' => null],
            ['title' => 'Anti-Ragging',           'phone' => '1800-180-5522', 'email' => null],
            ['title' => 'Warden Office',          'phone' => '1800-XXX-0002', 'email' => 'warden@campus.edu'],
        ];

        foreach ($contacts as $contact) {
            EmergencyContact::create($contact);
        }

        $this->command->info('✅ Database massively seeded successfully!');
    }
}

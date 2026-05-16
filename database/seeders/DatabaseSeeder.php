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
        // Create Admin user
        $admin = User::create([
            'name'     => 'Admin',
            'email'    => 'admin@campusshield.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Create sample student users
        $students = [
            ['name' => 'Priya Sharma',  'email' => 'priya@student.edu',  'password' => Hash::make('password'), 'role' => 'student'],
            ['name' => 'Ananya Singh',  'email' => 'ananya@student.edu', 'password' => Hash::make('password'), 'role' => 'student'],
            ['name' => 'Meera Patel',   'email' => 'meera@student.edu',  'password' => Hash::make('password'), 'role' => 'student'],
        ];

        foreach ($students as $s) {
            User::create($s);
        }

        $student1 = User::where('email', 'priya@student.edu')->first();
        $student2 = User::where('email', 'ananya@student.edu')->first();
        $student3 = User::where('email', 'meera@student.edu')->first();

        // Sample incidents
        Incident::create([
            'title'             => 'Harassment near Library',
            'description'       => 'A group of unknown men were following students near the main library exit after 7 PM.',
            'category'          => 'harassment',
            'location'          => 'Main Library',
            'incident_datetime' => now()->subDays(2),
            'status'            => 'under_review',
            'is_anonymous'      => false,
            'user_id'           => $student1->id,
        ]);

        Incident::create([
            'title'             => 'Stalking reported at Hostel Block B',
            'description'       => 'An unknown individual was spotted repeatedly walking near the girls hostel entrance and taking photographs.',
            'category'          => 'stalking',
            'location'          => 'Hostel Block B',
            'incident_datetime' => now()->subDays(5),
            'status'            => 'pending',
            'is_anonymous'      => true,
            'user_id'           => $student2->id,
        ]);

        Incident::create([
            'title'             => 'Poor lighting at Parking Zone C',
            'description'       => 'The parking zone near the sports complex has no lighting and feels very unsafe at night. Students avoid walking there.',
            'category'          => 'unsafe_area',
            'location'          => 'Parking Zone C',
            'incident_datetime' => now()->subDays(1),
            'status'            => 'pending',
            'is_anonymous'      => false,
            'user_id'           => $student3->id,
        ]);

        Incident::create([
            'title'             => 'Suspicious activity at Canteen',
            'description'       => 'Two unknown men were observed monitoring female students at the canteen and making uncomfortable remarks.',
            'category'          => 'suspicious_activity',
            'location'          => 'Main Canteen',
            'incident_datetime' => now()->subDays(3),
            'status'            => 'resolved',
            'is_anonymous'      => false,
            'user_id'           => $student1->id,
        ]);

        Incident::create([
            'title'             => 'Harassment near Science Block',
            'description'       => 'A student reported verbal harassment by a group near the science block entrance during lunch hour.',
            'category'          => 'harassment',
            'location'          => 'Science Block',
            'incident_datetime' => now()->subDays(7),
            'status'            => 'resolved',
            'is_anonymous'      => true,
            'user_id'           => $student2->id,
        ]);

        // Emergency Contacts
        $contacts = [
            ['title' => 'Campus Security',        'phone' => '1800-XXX-0001', 'email' => 'security@campus.edu'],
            ['title' => 'Women\'s Helpline',      'phone' => '1091',          'email' => null],
            ['title' => 'Police Emergency',       'phone' => '100',           'email' => null],
            ['title' => 'Medical Emergency',      'phone' => '102',           'email' => null],
            ['title' => 'Anti-Ragging Helpline',  'phone' => '1800-180-5522', 'email' => null],
            ['title' => 'Warden Office',          'phone' => '1800-XXX-0002', 'email' => 'warden@campus.edu'],
            ['title' => 'Student Counselor',      'phone' => '1800-XXX-0003', 'email' => 'counselor@campus.edu'],
        ];

        foreach ($contacts as $contact) {
            EmergencyContact::create($contact);
        }

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('Admin: admin@campusshield.com / password');
        $this->command->info('Student: priya@student.edu / password');
    }
}

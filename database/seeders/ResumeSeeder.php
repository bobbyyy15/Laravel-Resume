<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Resume; // <-- Use your Resume model
use Illuminate\Support\Facades\Hash;

class ResumeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if the admin user already exists
        $admin = Resume::where('email', 'admin@example.com')->first();

        if (!$admin) {
            // Create the admin user if they don't exist
            Resume::create([
                'name' => 'Admin User',
                'email' => 'admin@example.com', // Use this email to log in
                'password' => Hash::make('admin1234'), // Hashes 'admin1234'

                // You can add default resume data here if you want
                'summary_qualifications' => 'This is the default admin resume. Please edit it.',
                'contact_address' => '123 Admin Street',
                'skills' => json_encode(['Laravel', 'PHP', 'PostgreSQL']),
            ]);
        }
    }
}

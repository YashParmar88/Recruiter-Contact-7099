<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    /**
     * Seed sample demo data for RecruiterHub (runs safely without duplicating).
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'yash@example.com'],
            [
                'name' => 'Yash Parmar',
                'password' => Hash::make('password123'),
            ]
        );

        // Skip seeding if user already has companies
        if ($user->companies()->withTrashed()->count() > 0) {
            return;
        }

        // Create Companies
        $infosys = $user->companies()->create(['name' => 'Infosys', 'city' => 'Pune', 'website' => 'https://infosys.com']);
        $tcs = $user->companies()->create(['name' => 'TCS', 'city' => 'Mumbai', 'website' => 'https://tcs.com']);
        $wipro = $user->companies()->create(['name' => 'Wipro', 'city' => 'Bengaluru', 'website' => 'https://wipro.com']);
        $zoho = $user->companies()->create(['name' => 'Zoho', 'city' => 'Chennai', 'website' => 'https://zoho.com']);
        $hexaware = $user->companies()->create(['name' => 'Hexaware', 'city' => 'Mumbai']);
        $hexaware->delete(); // One company in Trash

        // Create Recruiters (Indian film star & comedian names)
        $pankaj = $user->recruiters()->create([
            'company_id' => $infosys->id,
            'name' => 'Pankaj Tripathi',
            'email' => 'pankaj@infosys.com',
            'phone' => '9876543210',
            'designation' => 'Talent Acquisition Lead',
            'city' => 'Pune',
            'source' => 'Placement Cell',
            'status' => 'Active',
            'notes' => 'Prefers email. Hiring freshers for Pune campus.',
        ]);

        $paresh = $user->recruiters()->create([
            'company_id' => $infosys->id,
            'name' => 'Paresh Rawal',
            'email' => 'paresh@infosys.com',
            'phone' => '9823456781',
            'designation' => 'Campus HR',
            'city' => 'Pune',
            'source' => 'Placement Cell',
            'status' => 'Active',
        ]);

        $rajpal = $user->recruiters()->create([
            'company_id' => $tcs->id,
            'name' => 'Rajpal Yadav',
            'email' => 'rajpal@tcs.com',
            'phone' => '9811223344',
            'designation' => 'HR Executive',
            'city' => 'Mumbai',
            'source' => 'LinkedIn',
            'status' => 'Active',
        ]);

        $johnny = $user->recruiters()->create([
            'company_id' => $wipro->id,
            'name' => 'Johnny Lever',
            'email' => 'johnny@wipro.com',
            'city' => 'Bengaluru',
            'source' => 'Referral',
            'status' => 'New',
        ]);

        $boman = $user->recruiters()->create([
            'company_id' => $zoho->id,
            'name' => 'Boman Irani',
            'email' => 'boman@zoho.com',
            'city' => 'Chennai',
            'source' => 'Job Fair',
            'status' => 'Cold',
        ]);

        $sanjay = $user->recruiters()->create([
            'company_id' => $infosys->id,
            'name' => 'Sanjay Mishra',
            'email' => 'sanjay@infosys.com',
            'city' => 'Pune',
            'source' => 'Other',
            'status' => 'New',
        ]);
        $sanjay->delete(); // One recruiter in Trash

        // Create Interactions across Freshness ranges & types
        $user->interactions()->create([
            'recruiter_id' => $pankaj->id,
            'type' => 'Interview',
            'interaction_date' => now()->subDays(2)->toDateString(),
            'summary' => 'Technical round scheduled for next week.',
            'got_reply' => true,
        ]);

        $user->interactions()->create([
            'recruiter_id' => $paresh->id,
            'type' => 'Email',
            'interaction_date' => now()->subDays(4)->toDateString(),
            'summary' => 'Sent resume. Recruiter replied the same day.',
            'got_reply' => true,
        ]);

        $user->interactions()->create([
            'recruiter_id' => $rajpal->id,
            'type' => 'Call',
            'interaction_date' => now()->subDays(14)->toDateString(),
            'summary' => 'Discussed fresher opening in Mumbai.',
            'got_reply' => false,
        ]);

        $user->interactions()->create([
            'recruiter_id' => $johnny->id,
            'type' => 'Message',
            'interaction_date' => now()->subDays(18)->toDateString(),
            'summary' => 'Followed up on referral.',
            'got_reply' => true,
        ]);

        $user->interactions()->create([
            'recruiter_id' => $boman->id,
            'type' => 'Meeting',
            'interaction_date' => now()->subDays(45)->toDateString(),
            'summary' => 'Met at campus job fair.',
            'got_reply' => false,
        ]);
    }
}
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class RecruiterHubTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_user_can_register_and_is_auto_logged_in(): void
    {
        $email = 'feature_' . uniqid() . '@example.com';

        $response = $this->post('/register', [
            'name' => 'Test Student',
            'email' => $email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => $email]);
    }

    public function test_user_can_create_company_and_recruiter(): void
    {
        $user = User::create([
            'name' => 'Owner User',
            'email' => 'owner_' . uniqid() . '@example.com',
            'password' => 'password123',
        ]);

        $this->actingAs($user)->post('/companies', [
            'name' => 'Infosys Test',
            'city' => 'Pune',
            'website' => 'https://infosys.com',
        ])->assertRedirect('/companies');

        $company = $user->companies()->first();

        $this->actingAs($user)->post('/recruiters', [
            'company_id' => $company->id,
            'name' => 'Pankaj Tripathi',
            'email' => 'pankaj_' . uniqid() . '@infosys.com',
            'phone' => '9876543210',
            'source' => 'Placement Cell',
            'status' => 'Active',
        ])->assertRedirect('/recruiters');

        $this->assertDatabaseHas('recruiters', [
            'user_id' => $user->id,
            'name' => 'Pankaj Tripathi',
        ]);
    }

    public function test_user_cannot_view_another_users_recruiter(): void
    {
        $userA = User::create([
            'name' => 'User A',
            'email' => 'usera_' . uniqid() . '@example.com',
            'password' => 'password123',
        ]);
        $userB = User::create([
            'name' => 'User B',
            'email' => 'userb_' . uniqid() . '@example.com',
            'password' => 'password123',
        ]);

        $recruiter = $userA->recruiters()->create([
            'name' => 'Private Contact',
            'email' => 'private_' . uniqid() . '@example.com',
            'source' => 'LinkedIn',
            'status' => 'New',
        ]);

        $this->actingAs($userB)
            ->get('/recruiters/' . $recruiter->id)
            ->assertStatus(404);
    }

    public function test_freshness_indicator_calculates_correctly(): void
    {
        $user = User::create([
            'name' => 'Freshness Tester',
            'email' => 'fresh_' . uniqid() . '@example.com',
            'password' => 'password123',
        ]);

        $recent = $user->recruiters()->create([
            'name' => 'Recent Recruiter',
            'email' => 'r1_' . uniqid() . '@example.com',
            'source' => 'LinkedIn',
            'status' => 'Active',
        ]);
        $user->interactions()->create([
            'recruiter_id' => $recent->id,
            'type' => 'Call',
            'interaction_date' => now()->subDays(2)->toDateString(),
            'summary' => 'Called recently',
            'got_reply' => true,
        ]);

        $followUp = $user->recruiters()->create([
            'name' => 'FollowUp Recruiter',
            'email' => 'r2_' . uniqid() . '@example.com',
            'source' => 'Referral',
            'status' => 'New',
        ]);
        $user->interactions()->create([
            'recruiter_id' => $followUp->id,
            'type' => 'Email',
            'interaction_date' => now()->subDays(15)->toDateString(),
            'summary' => 'Sent resume 15 days ago',
            'got_reply' => false,
        ]);

        $inactive = $user->recruiters()->create([
            'name' => 'Inactive Recruiter',
            'email' => 'r3_' . uniqid() . '@example.com',
            'source' => 'Job Fair',
            'status' => 'Cold',
        ]);

        $this->assertEquals('Recently Contacted', $recent->freshness);
        $this->assertEquals('Needs Follow-up', $followUp->freshness);
        $this->assertEquals('Inactive', $inactive->freshness);
    }

    public function test_soft_delete_and_trash_restore_work(): void
    {
        $user = User::create([
            'name' => 'Trash Tester',
            'email' => 'trash_' . uniqid() . '@example.com',
            'password' => 'password123',
        ]);

        $recruiter = $user->recruiters()->create([
            'name' => 'Deleted Recruiter',
            'email' => 'del_' . uniqid() . '@example.com',
            'source' => 'Other',
            'status' => 'New',
        ]);

        $this->actingAs($user)
            ->delete('/recruiters/' . $recruiter->id)
            ->assertRedirect('/recruiters');

        $this->assertSoftDeleted('recruiters', ['id' => $recruiter->id]);

        $this->actingAs($user)
            ->post('/trash/recruiters/' . $recruiter->id . '/restore')
            ->assertRedirect('/trash?tab=recruiters');

        $this->assertDatabaseHas('recruiters', [
            'id' => $recruiter->id,
            'deleted_at' => null,
        ]);
    }
}
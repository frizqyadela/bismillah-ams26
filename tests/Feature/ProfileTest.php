<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
            'status_aktif' => 1
        ]);

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create([
            'nama' => 'User Lama',
            'username' => 'userlama',
            'role' => 'admin',
            'status_aktif' => 1
        ]);

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'nama' => 'User Baru',
                'username' => 'userbaru',
            ]);

        $response->assertSessionHasNoErrors();
        
        $user->refresh();
        $this->assertSame('User Baru', $user->nama);
        $this->assertSame('userbaru', $user->username);
    }
}

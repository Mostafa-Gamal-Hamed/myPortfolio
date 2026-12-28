<?php

namespace Tests\Feature;

use App\Models\About;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AboutTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;
    protected function setUp(): void
    {
        parent::setUp();

        About::create([
            'title' => 'About Me',
            'intro' => 'Application Security Engineer',
            'description' => 'Original description',
        ]);
    }

    public function test_admin_can_open_edit_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.about.edit'))
            ->assertOk();
    }

    public function test_admin_can_update_about(): void
    {
        $user = User::factory()->create();

        $data = [
            'title' => 'Updated About',
            'intro' => 'Updated introduction',
            'description' => 'Updated description',
        ];

        $this->actingAs($user)
            ->patch(route('admin.about.update'), $data)
            ->assertRedirect(route('admin.about.edit'));

        $this->assertDatabaseHas('abouts', $data);
    }

    public function test_guest_cannot_update_about(): void
    {
        $this->patch(route('admin.about.update'), [
            'title' => 'Unauthorized Update',
            'intro' => 'Unauthorized intro',
            'description' => 'Unauthorized description',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('abouts', [
            'title' => 'About Me',
        ]);
    }

    public function test_invalid_data_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch(route('admin.about.update'), [
                'title' => '',
                'intro' => '',
                'description' => '',
            ])
            ->assertSessionHasErrors([
                'title',
                'intro',
                'description',
            ]);

        $this->assertDatabaseHas('abouts', [
            'title' => 'About Me',
        ]);
    }

    public function test_guest_can_view_about(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('About Me');
    }
}

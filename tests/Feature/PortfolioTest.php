<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_and_owner_access(): void
    {
        foreach (['/', '/blogs', '/resume', '/cv'] as $path) {
            $this->get($path)->assertOk();
        }
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->post('/dashboard/content/projects')->assertRedirect(route('login'));
        $this->post('/register')->assertNotFound();
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertOk();
        $this->get('/dashboard/content/projects/create')->assertOk();
        $this->get('/dashboard/content/unknown')->assertNotFound();
    }

    public function test_draft_publication_and_deletion(): void
    {
        $user = User::factory()->create();
        $data = ['title'=>'Fresh article','excerpt'=>'A & B','position'=>0];
        $this->actingAs($user)->post('/dashboard/content/blogs', $data)->assertSessionHasNoErrors();
        $id = DB::table('blogs')->where('title', 'Fresh article')->value('id');
        $this->assertNotNull($id);
        $this->get('/blogs')->assertDontSee('Fresh article');
        $this->get("/blogs/$id")->assertNotFound();
        $this->patch("/dashboard/content/blogs/$id", $data + ['published'=>1])->assertSessionHasNoErrors();
        $this->get("/blogs/$id")->assertOk()->assertSee('A & B');
        $this->delete('/dashboard/content/projects/9999999')->assertNotFound();
        $this->assertDatabaseHas('blogs', ['id'=>$id]);
        $this->delete("/dashboard/content/blogs/$id")->assertRedirect();
        $this->assertDatabaseMissing('blogs', ['id'=>$id]);
    }

    public function test_contact_is_private(): void
    {
        $this->post('/contact', ['name'=>'Reader','email'=>'reader@example.com','message'=>'Private feedback'])->assertRedirect();
        $this->get('/')->assertDontSee('Private feedback');
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertSee('Private feedback');
    }
}

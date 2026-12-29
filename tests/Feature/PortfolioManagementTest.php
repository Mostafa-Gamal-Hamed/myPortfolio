<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PortfolioManagementTest extends TestCase
{
    use RefreshDatabase;

    public static function sections(): array
    {
        return [['skills'], ['projects'], ['blogs'], ['experience'], ['certifications'], ['education']];
    }

    #[DataProvider('sections')]
    public function test_entry_lifecycle(string $section): void
    {
        $base = '/dashboard/content/'.$section;
        $this->get($base)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create());
        $this->get($base.'/create')->assertOk();
        [$title, , $summary] = config("portfolio.$section.columns");
        $data = [$title=>'Portfolio sample', $summary=>'First version', 'published'=>1, 'position'=>0];
        $this->post($base, $data)->assertSessionHasNoErrors()->assertRedirect($base);
        $id = DB::table($section)->where($title, $data[$title])->value('id');
        $this->assertNotNull($id);
        $this->get($base)->assertOk()->assertSee($data[$title]);
        $this->get("$base/$id/edit")->assertOk()->assertSee('First version');
        $data[$title] = 'Revised sample';
        $this->patch("$base/$id", $data)->assertSessionHasNoErrors()->assertRedirect($base);
        $public = $section === 'blogs' ? '/blogs' : '/';
        $this->get($public)->assertOk()->assertSee('Revised sample');
        $this->delete("$base/$id")->assertRedirect($base);
        $this->assertDatabaseMissing($section, ['id'=>$id]);
        $this->get($public)->assertDontSee('Revised sample');
    }

    public function test_public_links_have_an_independent_editor(): void
    {
        $url = '/dashboard/social-links';
        $this->patch($url)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get($url)->assertOk();
        $data = ['github'=>'https://github.com/example', 'linkedin'=>'https://www.linkedin.com/in/example', 'email'=>'contact@example.org'];
        $this->patch($url, $data)->assertSessionHasNoErrors()->assertRedirect($url);
        $this->get('/')->assertSee($data['github'])->assertSee($data['linkedin'])->assertSee('mailto:'.$data['email']);
        $this->patch($url, ['github'=>'invalid'] + $data)->assertSessionHasErrors('github');
        $this->assertDatabaseHas('profiles', $data);
    }

    public function test_resume_replacement_preserves_the_old_pdf_on_invalid_input(): void
    {
        Storage::fake('local');
        $url = '/dashboard/resume';
        $this->patch($url)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get($url)->assertOk()->assertSee('Upload résumé');
        $pdf = fn () => UploadedFile::fake()->create('resume.pdf', 20, 'application/pdf');
        $this->patch($url, ['cv'=>$pdf()])->assertSessionHasNoErrors()->assertRedirect($url);
        $old = DB::table('profiles')->value('cv');
        Storage::disk('local')->assertExists($old);
        $this->get($url)->assertSee('Replace résumé');
        $this->patch($url, ['cv'=>UploadedFile::fake()->create('wrong.txt', 10, 'text/plain')])->assertSessionHasErrors('cv');
        Storage::disk('local')->assertExists($old);
        $this->patch($url, ['cv'=>$pdf()])->assertSessionHasNoErrors();
        Storage::disk('local')->assertMissing($old);
        Storage::disk('local')->assertExists(DB::table('profiles')->value('cv'));
        $this->get('/cv?download=1')->assertDownload('Resume.pdf');
    }
}

<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Outlet;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesAndReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_pages_render_successfully(): void
    {
        CompanyProfile::factory()->create(['is_active' => true, 'company_name' => 'GIOI GROUP']);
        $outlet = Outlet::factory()->create();
        Service::factory()->create(['is_featured' => true]);
        $article = Article::factory()->create(['is_published' => true]);
        Gallery::factory()->create();

        $this->get(route('home'))->assertOk()->assertSee('GIOI GROUP');
        $this->get(route('about'))->assertOk();
        $this->get(route('outlets.index'))->assertOk()->assertSee($outlet->name);
        $this->get(route('outlets.show', $outlet->slug))->assertOk()->assertSee($outlet->name);
        $this->get(route('services.index'))->assertOk();
        $this->get(route('articles.index'))->assertOk()->assertSee($article->title);
        $this->get(route('articles.show', $article->slug))->assertOk()->assertSee($article->title);
        $this->get(route('gallery.index'))->assertOk();
        $this->get(route('contact'))->assertOk();
    }

    public function test_admin_can_preview_and_export_outlet_pdf_report(): void
    {
        $user = User::factory()->create();
        $outlet = Outlet::factory()->create(['name' => 'GIOI Menteng', 'city' => 'Jakarta Pusat']);

        $this->withSession([
            'admin_user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);

        $preview = $this->get(route('admin.reports.outlets'));
        $preview->assertOk();
        $preview->assertSee($outlet->name);

        $pdfResponse = $this->get(route('admin.reports.outlets.pdf'));
        $pdfResponse->assertOk();
        $pdfResponse->assertHeader('content-type', 'application/pdf');
    }
}

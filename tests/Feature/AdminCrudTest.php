<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Outlet;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): self
    {
        $user = User::factory()->create();

        return $this->withSession([
            'admin_user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    public function test_crud_company_profile_with_validation(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $this->post(route('admin.company-profiles.store'), [])
            ->assertSessionHasErrors(['company_name', 'email', 'hero_title']);

        $response = $this->post(route('admin.company-profiles.store'), [
            'company_name' => 'GIOI Group Test',
            'tagline' => 'Culinary Excellence',
            'founded_year' => '2016',
            'founder_name' => 'Anthony Sadeli',
            'founder_title' => 'Founder & CEO',
            'hero_title' => 'Hero Title',
            'hero_subtitle' => 'Hero Subtitle',
            'about_description' => 'About Description',
            'vision' => 'Our Vision',
            'mission' => 'Our Mission',
            'email' => 'info@gioigroup.com',
            'phone' => '+62 21 5088 6100',
            'address' => 'Jakarta Selatan',
            'image' => UploadedFile::fake()->image('profile.jpg'),
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.company-profiles.index'));
        $profile = CompanyProfile::firstOrFail();
        Storage::disk('public')->assertExists($profile->image);

        $this->put(route('admin.company-profiles.update', $profile), [
            'company_name' => 'GIOI Group Updated',
            'tagline' => 'Updated Tagline',
            'founded_year' => '2016',
            'founder_name' => 'Anthony Sadeli',
            'founder_title' => 'Founder & CEO',
            'hero_title' => 'Hero Updated',
            'hero_subtitle' => 'Hero Subtitle',
            'about_description' => 'About Updated',
            'vision' => 'Vision Updated',
            'mission' => 'Mission Updated',
            'email' => 'info@gioigroup.com',
            'phone' => '+62 21 5088 6100',
            'address' => 'Jakarta Selatan',
            'is_active' => '1',
        ])->assertRedirect(route('admin.company-profiles.index'));

        $this->assertDatabaseHas('company_profiles', ['id' => $profile->id, 'company_name' => 'GIOI Group Updated']);

        $this->delete(route('admin.company-profiles.destroy', $profile))
            ->assertRedirect(route('admin.company-profiles.index'));
        $this->assertDatabaseMissing('company_profiles', ['id' => $profile->id]);
    }

    public function test_crud_outlet_with_image_upload(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $this->post(route('admin.outlets.store'), [])
            ->assertSessionHasErrors(['name', 'brand', 'city', 'image']);

        $this->post(route('admin.outlets.store'), [
            'name' => 'GIOI Kemang',
            'brand' => 'GIOI Bistro & Cafe',
            'city' => 'Jakarta Selatan',
            'address' => 'Jl. Kemang Raya No. 10',
            'capacity' => '100 Pax',
            'rsvp' => '+62 812 0000 1111',
            'description' => 'Suasana bistro hangat di Kemang.',
            'image' => UploadedFile::fake()->image('kemang.jpg'),
        ])->assertRedirect(route('admin.outlets.index'));

        $outlet = Outlet::where('name', 'GIOI Kemang')->firstOrFail();
        Storage::disk('public')->assertExists($outlet->image);

        $this->put(route('admin.outlets.update', $outlet), [
            'name' => 'GIOI Kemang Baru',
            'brand' => 'GIOI Bistro & Cafe',
            'city' => 'Jakarta Selatan',
            'address' => 'Jl. Kemang Raya No. 12',
            'capacity' => '120 Pax',
            'rsvp' => '+62 812 0000 1111',
            'description' => 'Deskripsi diperbarui.',
        ])->assertRedirect(route('admin.outlets.index'));

        $this->assertDatabaseHas('outlets', ['id' => $outlet->id, 'name' => 'GIOI Kemang Baru']);

        $this->delete(route('admin.outlets.destroy', $outlet))
            ->assertRedirect(route('admin.outlets.index'));
        $this->assertDatabaseMissing('outlets', ['id' => $outlet->id]);
    }

    public function test_crud_service_with_image_upload(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $this->post(route('admin.services.store'), [])
            ->assertSessionHasErrors(['name', 'category', 'description']);

        $this->post(route('admin.services.store'), [
            'name' => 'Private Dining Package',
            'category' => 'Catering & Banquet',
            'price' => 'Rp 300.000 / Pax',
            'description' => 'Paket jamuan privat lengkap.',
            'image' => UploadedFile::fake()->image('service.png'),
            'is_featured' => '1',
        ])->assertRedirect(route('admin.services.index'));

        $service = Service::where('name', 'Private Dining Package')->firstOrFail();
        Storage::disk('public')->assertExists($service->image);

        $this->put(route('admin.services.update', $service), [
            'name' => 'Private Dining VIP',
            'category' => 'Catering & Banquet',
            'price' => 'Rp 400.000 / Pax',
            'description' => 'Paket VIP diperbarui.',
        ])->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseHas('services', ['id' => $service->id, 'name' => 'Private Dining VIP']);

        $this->delete(route('admin.services.destroy', $service))
            ->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_crud_article_with_image_upload(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $this->post(route('admin.articles.store'), [])
            ->assertSessionHasErrors(['title', 'category', 'excerpt', 'content']);

        $this->post(route('admin.articles.store'), [
            'title' => 'Pembukaan Cabang Baru GIOI',
            'category' => 'Berita',
            'author_name' => 'Admin GIOI',
            'published_at' => '2026-12-01',
            'excerpt' => 'Ringkasan berita pembukaan cabang baru.',
            'content' => 'Konten lengkap berita pembukaan cabang baru.',
            'image' => UploadedFile::fake()->image('article.jpg'),
            'is_published' => '1',
        ])->assertRedirect(route('admin.articles.index'));

        $article = Article::where('title', 'Pembukaan Cabang Baru GIOI')->firstOrFail();
        Storage::disk('public')->assertExists($article->image);

        $this->put(route('admin.articles.update', $article), [
            'title' => 'Pembukaan Cabang Baru GIOI 2026',
            'category' => 'Berita',
            'author_name' => 'Admin GIOI',
            'published_at' => '2026-12-01',
            'excerpt' => 'Ringkasan diperbarui.',
            'content' => 'Konten diperbarui.',
            'is_published' => '1',
        ])->assertRedirect(route('admin.articles.index'));

        $this->assertDatabaseHas('articles', ['id' => $article->id, 'title' => 'Pembukaan Cabang Baru GIOI 2026']);

        $this->delete(route('admin.articles.destroy', $article))
            ->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_crud_gallery_with_image_upload(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $this->post(route('admin.galleries.store'), [])
            ->assertSessionHasErrors(['title', 'category', 'image']);

        $this->post(route('admin.galleries.store'), [
            'title' => 'Interior Utama Senopati',
            'category' => 'Interior',
            'caption' => 'Area makan utama dengan pencahayaan hangat.',
            'image' => UploadedFile::fake()->image('gallery.webp'),
        ])->assertRedirect(route('admin.galleries.index'));

        $gallery = Gallery::where('title', 'Interior Utama Senopati')->firstOrFail();
        Storage::disk('public')->assertExists($gallery->image);

        $this->put(route('admin.galleries.update', $gallery), [
            'title' => 'Interior Baru Senopati',
            'category' => 'Interior',
            'caption' => 'Caption diperbarui.',
        ])->assertRedirect(route('admin.galleries.index'));

        $this->assertDatabaseHas('galleries', ['id' => $gallery->id, 'title' => 'Interior Baru Senopati']);

        $this->delete(route('admin.galleries.destroy', $gallery))
            ->assertRedirect(route('admin.galleries.index'));
        $this->assertDatabaseMissing('galleries', ['id' => $gallery->id]);
    }
}

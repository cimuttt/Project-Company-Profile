<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function admin(): User
    {
        return User::where('email', 'admin@pundigroup.co.id')->firstOrFail();
    }

    private function loggedIn(): static
    {
        return $this->withSession(['admin_id' => $this->admin()->id, 'admin_name' => 'Administrator']);
    }

    protected function tearDown(): void
    {
        // Bersihkan file upload hasil pengujian
        foreach (['articles', 'services', 'galleries', 'profiles'] as $dir) {
            foreach (File::glob(public_path("uploads/$dir/*")) as $file) {
                if (filemtime($file) >= $this->startedAt) {
                    File::delete($file);
                }
            }
        }
        parent::tearDown();
    }

    private int $startedAt;

    protected function setUp(): void
    {
        parent::setUp();
        $this->startedAt = time() - 1;
    }

    public function test_password_is_stored_hashed(): void
    {
        $admin = $this->admin();
        $this->assertNotSame('admin123', $admin->password);
        $this->assertTrue(Hash::check('admin123', $admin->password));
    }

    public function test_admin_pages_require_login(): void
    {
        foreach (['/admin/dashboard', '/admin/articles', '/admin/services', '/admin/galleries', '/admin/profiles', '/admin/reports'] as $url) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }
    }

    public function test_login_validation_and_wrong_password(): void
    {
        $this->post('/admin/login', [])->assertSessionHasErrors(['email', 'password']);

        $this->post('/admin/login', ['email' => 'admin@pundigroup.co.id', 'password' => 'salah123'])
            ->assertSessionHasErrors('email');
        $this->assertFalse(session()->has('admin_id'));
    }

    public function test_login_dashboard_and_logout(): void
    {
        $this->post('/admin/login', ['email' => 'admin@pundigroup.co.id', 'password' => 'admin123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertSame($this->admin()->id, session('admin_id'));

        $this->get('/admin/dashboard')->assertOk()->assertSee('Menu Pengelolaan')->assertSee('Berita');
        $this->get('/admin/login')->assertRedirect(route('admin.dashboard'));

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertFalse(session()->has('admin_id'));
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
    }

    public function test_all_admin_pages_render(): void
    {
        $article = Article::first();
        $service = Service::first();
        $gallery = Gallery::first();
        $profile = CompanyProfile::first();

        foreach ([
            '/admin/dashboard', '/admin/articles', '/admin/articles/create', "/admin/articles/{$article->slug}/edit",
            '/admin/services', '/admin/services/create', "/admin/services/{$service->slug}/edit",
            '/admin/galleries', '/admin/galleries/create', "/admin/galleries/{$gallery->id}/edit",
            '/admin/profiles', '/admin/profiles/create', "/admin/profiles/{$profile->id}/edit",
            '/admin/reports', '/admin/articles?q=panel&status=published', '/admin/services?sector=PUNDI+Energy',
        ] as $url) {
            $this->loggedIn()->get($url)->assertOk();
        }
    }

    public function test_article_crud_with_image_upload(): void
    {
        // Validasi
        $this->loggedIn()->post('/admin/articles', ['title' => 'abc'])
            ->assertSessionHasErrors(['title', 'category', 'excerpt', 'content', 'image']);

        $this->loggedIn()->post('/admin/articles', [
            'title' => 'Berita Uji', 'category' => 'Berita', 'excerpt' => 'Ringkasan',
            'content' => str_repeat('isi berita ', 5), 'image' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors('image');

        // Create
        $this->loggedIn()->post('/admin/articles', [
            'title' => 'Berita Uji Coba', 'category' => 'Berita', 'excerpt' => 'Ringkasan berita uji.',
            'content' => str_repeat('Isi berita uji coba. ', 5), 'published_at' => now()->toDateString(),
            'is_published' => '1', 'image' => UploadedFile::fake()->image('foto.jpg', 800, 500),
        ])->assertRedirect(route('admin.articles.index'));

        $article = Article::where('title', 'Berita Uji Coba')->firstOrFail();
        $this->assertSame('berita-uji-coba', $article->slug);
        $this->assertStringStartsWith('uploads/articles/', $article->image);
        $this->assertFileExists(public_path($article->image));
        $this->get('/berita/berita-uji-coba')->assertOk()->assertSee('Berita Uji Coba');

        // Update tanpa mengganti gambar
        $oldImage = $article->image;
        $this->loggedIn()->put("/admin/articles/{$article->slug}", [
            'title' => 'Berita Uji Coba Diubah', 'category' => 'CSR', 'excerpt' => 'Ringkasan baru.',
            'content' => str_repeat('Isi baru. ', 5), 'is_published' => '0',
        ])->assertRedirect(route('admin.articles.index'));
        $article->refresh();
        $this->assertSame('CSR', $article->category);
        $this->assertSame($oldImage, $article->image);
        $this->assertFalse($article->is_published);
        $this->get("/berita/{$article->slug}")->assertNotFound(); // draft tidak tampil

        // Update dengan gambar baru -> gambar lama terhapus
        $this->loggedIn()->put("/admin/articles/{$article->slug}", [
            'title' => 'Berita Uji Coba Diubah', 'category' => 'CSR', 'excerpt' => 'Ringkasan baru.',
            'content' => str_repeat('Isi baru. ', 5), 'image' => UploadedFile::fake()->image('baru.png'),
        ]);
        $article->refresh();
        $this->assertFileDoesNotExist(public_path($oldImage));
        $this->assertFileExists(public_path($article->image));

        // Delete
        $image = $article->image;
        $this->loggedIn()->delete("/admin/articles/{$article->slug}")->assertRedirect(route('admin.articles.index'));
        $this->assertModelMissing($article);
        $this->assertFileDoesNotExist(public_path($image));
    }

    public function test_service_gallery_and_profile_crud(): void
    {
        // Layanan
        $this->loggedIn()->post('/admin/services', [
            'name' => 'Layanan Uji', 'sector' => 'PUNDI Energy', 'short_description' => 'Singkat',
            'description' => str_repeat('Deskripsi layanan. ', 3), 'location' => 'Tangerang',
            'is_featured' => '1', 'image' => UploadedFile::fake()->image('s.jpg'),
        ])->assertRedirect(route('admin.services.index'));
        $service = Service::where('name', 'Layanan Uji')->firstOrFail();
        $this->assertTrue($service->is_featured);
        $this->loggedIn()->post('/admin/services', ['name' => 'Layanan Uji'])->assertSessionHasErrors('name'); // unik
        $this->loggedIn()->put("/admin/services/{$service->slug}", [
            'name' => 'Layanan Uji Baru', 'sector' => 'PUNDI Trading', 'short_description' => 'Singkat',
            'description' => str_repeat('Deskripsi layanan. ', 3), 'location' => 'Online',
        ])->assertRedirect(route('admin.services.index'));
        $this->assertSame('PUNDI Trading', $service->fresh()->sector);
        $this->loggedIn()->delete('/admin/services/'.$service->fresh()->slug);
        $this->assertModelMissing($service);

        // Gambar bawaan seeder tidak ikut terhapus saat data dihapus
        $seeded = Service::first();
        $this->loggedIn()->delete("/admin/services/{$seeded->slug}");
        $this->assertFileExists(public_path($seeded->image));

        // Galeri
        $this->loggedIn()->post('/admin/galleries', [
            'title' => 'Foto Uji', 'category' => 'Kegiatan', 'taken_at' => now()->addDay()->toDateString(),
            'image' => UploadedFile::fake()->image('g.jpg'),
        ])->assertSessionHasErrors('taken_at');
        $this->loggedIn()->post('/admin/galleries', [
            'title' => 'Foto Uji', 'category' => 'Kegiatan', 'image' => UploadedFile::fake()->image('g.jpg'),
        ])->assertRedirect(route('admin.galleries.index'));
        $gallery = Gallery::where('title', 'Foto Uji')->firstOrFail();
        $this->loggedIn()->put("/admin/galleries/{$gallery->id}", ['title' => 'Foto Uji 2', 'category' => 'Proyek'])
            ->assertRedirect(route('admin.galleries.index'));
        $this->assertSame('Foto Uji 2', $gallery->fresh()->title);
        $this->loggedIn()->delete("/admin/galleries/{$gallery->id}");
        $this->assertModelMissing($gallery);

        // Profil perusahaan
        $old = CompanyProfile::where('is_active', true)->firstOrFail();
        $this->loggedIn()->post('/admin/profiles', [
            'company_name' => 'PT Uji Profil', 'description' => str_repeat('Profil perusahaan. ', 3),
            'vision' => 'Visi perusahaan uji', 'mission' => "Misi satu\nMisi dua", 'address' => 'Jl. Uji',
            'phone' => '(021) 123-456', 'email' => 'uji@example.com', 'is_active' => '1',
            'logo' => UploadedFile::fake()->image('logo.png', 200, 200),
        ])->assertRedirect(route('admin.profiles.index'));
        $new = CompanyProfile::where('company_name', 'PT Uji Profil')->firstOrFail();
        $this->assertTrue($new->is_active);
        $this->assertFalse($old->fresh()->is_active);
        $this->get('/tentang')->assertSee('PT Uji Profil')->assertSee('Misi dua');
        $this->get('/kontak')->assertSee('uji@example.com');

        $this->loggedIn()->delete("/admin/profiles/{$new->id}")->assertSessionHas('error'); // profil aktif dilindungi
        $this->loggedIn()->patch("/admin/profiles/{$old->id}/activate");
        $this->loggedIn()->delete("/admin/profiles/{$new->id}");
        $this->assertModelMissing($new);
        $this->assertTrue($old->fresh()->is_active);

        $this->loggedIn()->put("/admin/profiles/{$old->id}", ['phone' => 'abc'])->assertSessionHasErrors(['phone', 'company_name']);
    }

    public function test_pdf_reports(): void
    {
        foreach ([
            '/admin/reports/services/pdf', '/admin/reports/services/pdf?sector=PUNDI+Energy',
            '/admin/reports/articles/pdf?status=published', '/admin/reports/galleries/pdf',
        ] as $url) {
            $response = $this->loggedIn()->get($url);
            $response->assertOk()->assertHeader('content-type', 'application/pdf');
            $this->assertStringStartsWith('%PDF', $response->getContent());
        }

        $this->loggedIn()->get('/admin/reports/articles/pdf?download=1')
            ->assertHeader('content-disposition');

        $this->loggedIn()->get('/admin/reports/articles/pdf?from=2026-12-10&to=2026-12-01')
            ->assertSessionHasErrors('to');
    }

    public function test_pdf_report_requires_login(): void
    {
        $this->get('/admin/reports/services/pdf')->assertRedirect(route('admin.login'));
    }
}

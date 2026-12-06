<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_public_pages_are_reachable(): void
    {
        foreach (['/', '/tentang', '/layanan', '/berita', '/galeri', '/kontak'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}

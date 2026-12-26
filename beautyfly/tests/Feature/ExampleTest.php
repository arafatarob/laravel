<?php

namespace Tests\Feature;

use Database\Seeders\BeautyFlySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $this->seed(BeautyFlySeeder::class);
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('আপনার যত্নে')
            ->assertSee('ডেমো মূল্য');
    }

    public function test_public_pages_and_seo_endpoints_render(): void
    {
        $this->seed(BeautyFlySeeder::class);

        foreach ([
            '/services',
            '/services/upper-lip-hair-removal',
            '/pricing',
            '/gallery',
            '/about',
            '/contact',
            '/privacy',
            '/book-now',
        ] as $url) {
            $response = $this->get($url);
            $this->assertSame(200, $response->status(), "Failed URL: {$url} - ".$response->getContent());
        }

        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap:');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = [
            route('home'),
            route('services.index'),
            route('pricing'),
            route('gallery'),
            route('about'),
            route('contact'),
            route('privacy'),
            route('booking.create'),
        ];

        foreach (Service::query()->where('is_active', true)->pluck('slug') as $slug) {
            $urls[] = route('services.show', $slug);
        }

        $items = collect($urls)->map(fn (string $url) => '<url><loc>'.e($url).'</loc></url>')->implode('');

        return response('<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.$items.'</urlset>')
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}

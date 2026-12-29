<?php

namespace App\Http\Controllers;

use App\Models\BusinessHour;
use App\Models\GalleryImage;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'services' => Service::query()->where('is_active', true)->orderBy('category')->limit(6)->get(),
            'gallery' => GalleryImage::query()->where('is_active', true)->orderBy('sort_order')->limit(3)->get(),
            'settings' => $this->settings(),
        ]);
    }

    public function services(Request $request): View
    {
        $category = $request->query('category');
        abort_if($category && ! in_array($category, ['Parlour', 'Laser', 'Aesthetic'], true), 404);

        return view('public.services', [
            'services' => Service::query()->where('is_active', true)->when($category, fn ($query) => $query->where('category', $category))->orderBy('category')->orderBy('name')->get(),
            'category' => $category,
            'settings' => $this->settings(),
        ]);
    }

    public function service(Service $service): View
    {
        abort_unless($service->is_active, 404);

        return view('public.service', [
            'service' => $service,
            'settings' => $this->settings(),
        ]);
    }

    public function pricing(): View
    {
        return view('public.pricing', [
            'services' => Service::query()->where('is_active', true)->orderBy('category')->orderBy('name')->get(),
            'settings' => $this->settings(),
        ]);
    }

    public function gallery(): View
    {
        return view('public.gallery', [
            'gallery' => GalleryImage::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'settings' => $this->settings(),
        ]);
    }

    public function about(): View
    {
        return view('public.about', ['settings' => $this->settings()]);
    }

    public function contact(): View
    {
        return view('public.contact', ['settings' => $this->settings()]);
    }

    public function privacy(): View
    {
        return view('public.privacy', ['settings' => $this->settings()]);
    }

    public function booking(): View
    {
        return view('public.booking', ['settings' => $this->settings()]);
    }

    private function settings(): array
    {
        $settings = SiteSetting::query()->pluck('value', 'key')->all();
        $days = ['https://schema.org/Sunday', 'https://schema.org/Monday', 'https://schema.org/Tuesday', 'https://schema.org/Wednesday', 'https://schema.org/Thursday', 'https://schema.org/Friday', 'https://schema.org/Saturday'];
        $settings['_business_hours'] = BusinessHour::query()
            ->where('is_closed', false)
            ->whereNotNull('opens_at')
            ->whereNotNull('closes_at')
            ->orderBy('day_of_week')
            ->get()
            ->map(fn (BusinessHour $hour): array => [
                'dayOfWeek' => $days[$hour->day_of_week],
                'opens' => substr((string) $hour->opens_at, 0, 5),
                'closes' => substr((string) $hour->closes_at, 0, 5),
            ])
            ->all();

        return $settings;
    }
}

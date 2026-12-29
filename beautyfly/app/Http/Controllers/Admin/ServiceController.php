<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('admin.services.index', ['services' => Service::query()->orderBy('category')->orderBy('name')->paginate(20)]);
    }

    public function create(): View
    {
        return view('admin.services.form', ['service' => new Service]);
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        $service = Service::create($this->validated($request));
        $audit->record('service_created', $service, null, $service->getAttributes());

        return redirect()->route('admin.services.index')->with('status', 'সেবা যোগ হয়েছে।');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service, AuditLogger $audit): RedirectResponse
    {
        $old = $service->getAttributes();
        $service->update($this->validated($request, $service));
        $audit->record('service_updated', $service, $old, $service->getAttributes());

        return redirect()->route('admin.services.index')->with('status', 'সেবা আপডেট হয়েছে।');
    }

    public function toggle(Service $service, AuditLogger $audit): RedirectResponse
    {
        $old = $service->only(['is_active']);
        $service->update(['is_active' => ! $service->is_active]);
        $audit->record('service_visibility_changed', $service, $old, $service->only(['is_active']));

        return back()->with('status', 'সেবার প্রকাশনা অবস্থা বদলেছে।');
    }

    private function validated(Request $request, ?Service $service = null): array
    {
        $data = $request->validate([
            'category' => ['required', 'in:Parlour,Laser,Aesthetic'],
            'name' => ['required', 'string', 'max:150'],
            'name_bn' => ['required', 'string', 'max:150'],
            'description_bn' => ['nullable', 'string', 'max:5000'],
            'price_bdt' => ['required', 'integer', 'min:0'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:600'],
            'recommended_sessions' => ['nullable', 'integer', 'min:1', 'max:100'],
            'gap_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'is_active' => ['nullable', 'boolean'],
            'is_demo_price' => ['nullable', 'boolean'],
        ]);
        $data['slug'] = Str::slug($data['name']);
        if ($service && Service::query()->where('slug', $data['slug'])->whereKeyNot($service->id)->exists()) {
            $data['slug'] .= '-'.$service->id;
        }
        $data['is_active'] = $request->boolean('is_active');
        $data['is_demo_price'] = $request->boolean('is_demo_price');

        return $data;
    }
}

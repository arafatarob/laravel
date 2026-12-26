<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusinessHour;
use App\Models\GalleryImage;
use App\Models\Holiday;
use App\Models\MessageTemplate;
use App\Models\SiteSetting;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StudioController extends Controller
{
    public function hours(): View
    {
        return view('admin.studio.hours', ['hours' => BusinessHour::query()->orderBy('day_of_week')->get()]);
    }

    public function updateHours(Request $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'hours' => ['required', 'array', 'size:7'],
            'hours.*.is_closed' => ['nullable', 'boolean'],
            'hours.*.opens_at' => ['nullable', 'date_format:H:i'],
            'hours.*.closes_at' => ['nullable', 'date_format:H:i'],
            'hours.*.slot_minutes' => ['required', 'integer', 'min:5', 'max:240'],
            'hours.*.capacity_per_slot' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        foreach ($data['hours'] as $day => $values) {
            $hour = BusinessHour::query()->where('day_of_week', $day)->firstOrFail();
            $old = $hour->getAttributes();
            $hour->update([
                'is_closed' => (bool) ($values['is_closed'] ?? false),
                'opens_at' => $values['opens_at'] ?? null,
                'closes_at' => $values['closes_at'] ?? null,
                'slot_minutes' => $values['slot_minutes'],
                'capacity_per_slot' => $values['capacity_per_slot'],
            ]);
            $audit->record('business_hours_updated', $hour, $old, $hour->getAttributes());
        }

        return back()->with('status', 'খোলার সময় আপডেট হয়েছে।');
    }

    public function holidays(): View
    {
        return view('admin.studio.holidays', ['holidays' => Holiday::query()->orderBy('holiday_date')->paginate(30)]);
    }

    public function addHoliday(Request $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'holiday_date' => ['required', 'date', 'unique:holidays,holiday_date'],
            'name' => ['required', 'string', 'max:120'],
        ]);
        $holiday = Holiday::create($data);
        $audit->record('holiday_created', $holiday, null, $holiday->getAttributes());

        return back()->with('status', 'ছুটির দিন যোগ হয়েছে।');
    }

    public function deleteHoliday(Holiday $holiday, AuditLogger $audit): RedirectResponse
    {
        $old = $holiday->getAttributes();
        $audit->record('holiday_deleted', $holiday, $old, null);
        $holiday->delete();

        return back()->with('status', 'ছুটির দিন সরানো হয়েছে।');
    }

    public function settings(): View
    {
        return view('admin.studio.settings', ['settings' => SiteSetting::query()->pluck('value', 'key')]);
    }

    public function updateSettings(Request $request, AuditLogger $audit): RedirectResponse
    {
        $values = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'address_bn' => ['required', 'string', 'max:500'],
            'map_embed_url' => ['nullable', 'url', 'max:2048'],
            'about_bn' => ['required', 'string', 'max:5000'],
            'seo_description' => ['required', 'string', 'max:300'],
        ]);
        foreach ($values as $key => $value) {
            $setting = SiteSetting::query()->firstOrNew(['key' => $key]);
            $old = $setting->exists ? $setting->value : null;
            $setting->value = $value;
            $setting->save();
            $audit->record('site_setting_updated', $setting, ['value' => $old], ['value' => $value]);
        }

        return back()->with('status', 'স্টুডিওর তথ্য আপডেট হয়েছে।');
    }

    public function gallery(): View
    {
        return view('admin.studio.gallery', ['images' => GalleryImage::query()->orderBy('sort_order')->paginate(24)]);
    }

    public function addGalleryImage(Request $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);
        if (! $request->hasFile('image') && blank($data['image_url'] ?? null)) {
            return back()->withErrors(['image' => 'একটি ছবি আপলোড করুন অথবা ছবির URL দিন।'])->withInput();
        }
        $path = $request->file('image')?->storePublicly('gallery', 'public');
        $image = GalleryImage::create([
            'title' => $data['title'],
            'alt_text' => $data['alt_text'] ?? null,
            'image_url' => $data['image_url'] ?? null,
            'image_path' => $path,
            'is_active' => true,
        ]);
        $audit->record('gallery_image_created', $image, null, $image->getAttributes());

        return back()->with('status', 'গ্যালারিতে ছবি যোগ হয়েছে।');
    }

    public function deleteGalleryImage(GalleryImage $image, AuditLogger $audit): RedirectResponse
    {
        $old = $image->getAttributes();
        $audit->record('gallery_image_deleted', $image, $old, null);
        if ($image->image_path) {
            Storage::disk('public')->delete($image->image_path);
        }
        $image->delete();

        return back()->with('status', 'গ্যালারি থেকে ছবি সরানো হয়েছে।');
    }

    public function templates(): View
    {
        return view('admin.studio.templates', ['templates' => MessageTemplate::query()->orderBy('event')->orderBy('channel')->get()]);
    }

    public function updateTemplate(Request $request, MessageTemplate $template, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'body_bn' => ['required', 'string', 'max:2000'],
            'is_active' => ['required', 'boolean'],
        ]);
        $old = $template->only(['body_bn', 'is_active']);
        $template->update($data);
        $audit->record('message_template_updated', $template, $old, $template->only(['body_bn', 'is_active']));

        return back()->with('status', 'বার্তার টেমপ্লেট আপডেট হয়েছে।');
    }
}

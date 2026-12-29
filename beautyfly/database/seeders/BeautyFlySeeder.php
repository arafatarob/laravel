<?php

namespace Database\Seeders;

use App\Models\BusinessHour;
use App\Models\GalleryImage;
use App\Models\MessageTemplate;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BeautyFlySeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['Parlour', 'Bridal Makeup', 'ব্রাইডাল মেকআপ', 12000, 180, null, null],
            ['Parlour', 'Party Makeup', 'পার্টি মেকআপ', 3000, 90, null, null],
            ['Parlour', 'Facial', 'ফেসিয়াল', 1500, 60, null, null],
            ['Parlour', 'Hair Cut & Styling', 'হেয়ার কাট ও স্টাইলিং', 800, 45, null, null],
            ['Parlour', 'Hair Spa', 'হেয়ার স্পা', 1800, 60, null, null],
            ['Parlour', 'Manicure & Pedicure', 'ম্যানিকিউর ও পেডিকিউর', 1200, 60, null, null],
            ['Laser', 'Upper Lip Hair Removal', 'আপার লিপ হেয়ার রিমুভাল', 1500, 20, 6, 30],
            ['Laser', 'Full Face Hair Removal', 'ফুল ফেস হেয়ার রিমুভাল', 4000, 45, 6, 30],
            ['Laser', 'Underarm Hair Removal', 'আন্ডারআর্ম হেয়ার রিমুভাল', 2500, 30, 6, 45],
            ['Laser', 'Full Body Hair Removal', 'ফুল বডি হেয়ার রিমুভাল', 18000, 180, 8, 45],
            ['Aesthetic', 'Carbon Peel', 'কার্বন পিল', 3500, 45, 4, 21],
            ['Aesthetic', 'HydraFacial', 'হাইড্রাফেসিয়াল', 4500, 60, null, null],
        ];

        foreach ($services as [$category, $name, $nameBn, $price, $duration, $sessions, $gap]) {
            Service::firstOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category' => $category,
                    'name' => $name,
                    'name_bn' => $nameBn,
                    'description_bn' => 'এই সেবার বিবরণ অ্যাডমিন প্যানেল থেকে সম্পাদনা করুন।',
                    'price_bdt' => $price,
                    'duration_minutes' => $duration,
                    'recommended_sessions' => $sessions,
                    'gap_days' => $gap,
                    'is_active' => true,
                    'is_demo_price' => true,
                ],
            );
        }

        for ($day = 0; $day <= 6; $day++) {
            BusinessHour::firstOrCreate(
                ['day_of_week' => $day],
                [
                    'opens_at' => '10:00',
                    'closes_at' => '20:00',
                    'slot_minutes' => 30,
                    'capacity_per_slot' => 1,
                    'is_closed' => false,
                ],
            );
        }

        $settings = [
            'phone' => '+8801XXXXXXXXX',
            'whatsapp' => '+8801XXXXXXXXX',
            'address_bn' => 'আপনার স্টুডিওর ঠিকানা এখানে লিখুন',
            'map_embed_url' => '',
            'about_bn' => 'BeautyFly Makeup Studio & Laser Center-এর পরিচিতি এখানে লিখুন।',
            'seo_description' => 'BeautyFly Makeup Studio & Laser Center-এর পার্লার, লেজার ও অ্যাস্থেটিক সেবা।',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        $templates = [
            ['booking_confirmation', 'আপনার {service} বুকিং {date}, {time}-এ নির্ধারিত হয়েছে। বুকিং আইডি: {booking_id}।'],
            ['reminder_24h', 'প্রিয় {name}, আগামীকাল {date}, {time}-এ আপনার {service} অ্যাপয়েন্টমেন্ট।'],
            ['same_day_reminder', 'প্রিয় {name}, আজ {time}-এ আপনার {service} অ্যাপয়েন্টমেন্ট।'],
            ['next_session_due', 'প্রিয় {name}, {service}-এর পরবর্তী সেশনের সময় হয়েছে। সুবিধামতো বুক করুন।'],
            ['overdue_follow_up', 'প্রিয় {name}, আপনার {service}-এর পরবর্তী সেশন বাকি আছে।'],
            ['cancel_notice', '{service} বুকিং {date}, {time} বাতিল করা হয়েছে।'],
            ['reschedule_notice', '{service} বুকিং {date}, {time}-এ পরিবর্তন করা হয়েছে।'],
        ];

        foreach ($templates as [$event, $body]) {
            foreach (['email', 'sms', 'whatsapp'] as $channel) {
                MessageTemplate::firstOrCreate(
                    ['event' => $event, 'channel' => $channel],
                    ['body_bn' => $body, 'is_active' => true],
                );
            }
        }

        foreach ([
            ['Studio interior', 'স্টুডিওর ইন্টেরিয়র', 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=1000&auto=format&fit=crop&q=80'],
            ['Makeup tools', 'মেকআপ সামগ্রী', 'https://images.unsplash.com/photo-1512496015851-a90fb38ba796?w=1000&auto=format&fit=crop&q=80'],
            ['Skin care', 'স্কিন কেয়ার', 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=1000&auto=format&fit=crop&q=80'],
        ] as [$title, $alt, $url]) {
            GalleryImage::firstOrCreate(['title' => $title], [
                'alt_text' => $alt,
                'image_url' => $url,
                'sort_order' => 0,
                'is_active' => true,
            ]);
        }
    }
}

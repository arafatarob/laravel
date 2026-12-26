<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table): void {
            $table->id();
            $table->string('category');
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('name_bn');
            $table->text('description_bn')->nullable();
            $table->unsignedInteger('price_bdt');
            $table->unsignedSmallInteger('duration_minutes');
            $table->unsignedSmallInteger('recommended_sessions')->nullable();
            $table->unsignedSmallInteger('gap_days')->nullable();
            $table->json('session_gaps')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_demo_price')->default(true);
            $table->timestamps();
            $table->index(['category', 'is_active']);
        });

        Schema::create('clients', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('phone', 20)->unique();
            $table->string('whatsapp_phone', 20)->nullable();
            $table->string('email')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('business_hours', function (Blueprint $table): void {
            $table->id();
            $table->unsignedTinyInteger('day_of_week')->unique();
            $table->time('opens_at')->nullable();
            $table->time('closes_at')->nullable();
            $table->unsignedSmallInteger('slot_minutes')->default(30);
            $table->unsignedSmallInteger('capacity_per_slot')->default(1);
            $table->boolean('is_closed')->default(false);
            $table->timestamps();
        });

        Schema::create('holidays', function (Blueprint $table): void {
            $table->id();
            $table->date('holiday_date')->unique();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table): void {
            $table->id();
            $table->string('booking_code', 24)->unique();
            $table->foreignId('client_id')->constrained()->restrictOnDelete();
            $table->foreignId('service_id')->constrained()->restrictOnDelete();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->string('status')->default('pending')->index();
            $table->unsignedSmallInteger('session_number')->nullable();
            $table->text('client_note')->nullable();
            $table->boolean('reminders_consent')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['starts_at', 'ends_at']);
        });

        Schema::create('booking_day_locks', function (Blueprint $table): void {
            $table->id();
            $table->date('booking_date')->unique();
            $table->timestamps();
        });

        Schema::create('service_sessions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->restrictOnDelete();
            $table->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('session_number');
            $table->dateTime('completed_at');
            $table->date('next_due_on')->nullable();
            $table->unsignedSmallInteger('gap_days_used')->nullable();
            $table->string('gap_override_reason')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['client_id', 'service_id', 'session_number']);
            $table->index(['client_id', 'service_id', 'completed_at']);
            $table->index('next_due_on');
        });

        Schema::create('site_settings', function (Blueprint $table): void {
            $table->string('key')->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('gallery_images', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('alt_text')->nullable();
            $table->string('image_url', 2048)->nullable();
            $table->string('image_path')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('message_templates', function (Blueprint $table): void {
            $table->id();
            $table->string('event');
            $table->string('channel');
            $table->text('body_bn');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['event', 'channel']);
        });

        Schema::create('notification_logs', function (Blueprint $table): void {
            $table->id();
            $table->string('dedupe_key')->unique();
            $table->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event');
            $table->string('channel');
            $table->string('status')->default('pending')->index();
            $table->unsignedSmallInteger('attempts')->default(0);
            $table->text('error')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['subject_type', 'subject_id']);
        });

        Schema::create('client_otp_codes', function (Blueprint $table): void {
            $table->id();
            $table->string('phone', 20)->index();
            $table->string('code_hash');
            $table->timestamp('expires_at');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_otp_codes');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('notification_logs');
        Schema::dropIfExists('message_templates');
        Schema::dropIfExists('gallery_images');
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('service_sessions');
        Schema::dropIfExists('booking_day_locks');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('holidays');
        Schema::dropIfExists('business_hours');
        Schema::dropIfExists('clients');
        Schema::dropIfExists('services');
    }
};

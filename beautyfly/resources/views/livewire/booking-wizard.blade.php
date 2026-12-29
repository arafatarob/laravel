<div class="rounded-[2rem] border border-rose-100 bg-white p-5 shadow-sm sm:p-8">
    @if($bookingCode)
        <div class="py-8 text-center" aria-live="polite">
            <div class="mx-auto grid size-16 place-items-center rounded-full bg-emerald-100 text-3xl text-emerald-800">✓</div>
            <p class="mt-5 text-xs font-semibold uppercase tracking-[.2em] text-emerald-800">BOOKING REQUESTED</p>
            <h2 class="mt-2 font-serif text-3xl font-semibold">আপনার বুকিং অনুরোধ পেয়েছি</h2>
            <p class="mt-3 text-stone-600">স্টুডিও থেকে নিশ্চিতকরণ জানানো হবে। বুকিং আইডি সংরক্ষণ করুন:</p>
            <p class="mt-4 inline-block rounded-xl bg-rose-50 px-5 py-3 font-mono text-xl font-semibold text-rose-900">{{ $bookingCode }}</p>
            <p class="mt-4 text-sm text-stone-500">আপনার সময় Asia/Dhaka অনুযায়ী।</p>
            <a href="{{ route('home') }}" class="mt-6 inline-block rounded-full bg-rose-900 px-5 py-3 text-sm font-semibold text-white">হোমে ফিরুন</a>
        </div>
    @else
        <div class="mb-8 grid grid-cols-4 gap-2">
            @foreach(['সেবা', 'সময়', 'আপনার তথ্য', 'নিশ্চিত'] as $index => $label)
                <div class="text-center"><div class="mx-auto grid size-8 place-items-center rounded-full text-sm font-semibold {{ $step >= $index + 1 ? 'bg-aurora-800 text-white' : 'bg-kohl-100 text-kohl-500' }}">{{ $index + 1 }}</div><p class="mt-2 text-[10px] text-kohl-600 sm:text-xs">{{ $label }}</p></div>
            @endforeach
        </div>
        @if($errors->any())<div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-900" role="alert">{{ $errors->first() }}</div>@endif

        @if($step === 1)
            <form wire:submit="continueToDate" class="space-y-5">
                <div><h2 class="font-serif text-2xl font-semibold">১. সেবা বেছে নিন</h2><p class="mt-1 text-sm text-stone-600">প্রথমে বিভাগ, তারপর আপনার পছন্দের সেবা নির্বাচন করুন।</p></div>
                <label class="block text-sm font-medium">ক্যাটাগরি<select wire:model.live="category" class="form-control"><option value="">বিভাগ নির্বাচন করুন</option><option value="Parlour">পার্লার</option><option value="Laser">লেজার</option><option value="Aesthetic">অ্যাস্থেটিক</option></select></label>
                <label class="block text-sm font-medium">সেবা<select wire:model="serviceId" class="form-control"><option value="">সেবা নির্বাচন করুন</option>@foreach($services as $service)<option value="{{ $service->id }}">{{ $service->name_bn }} · ৳{{ number_format($service->price_bdt) }} · {{ $service->duration_minutes }} মিনিট</option>@endforeach</select></label>
                @if($selectedService)<div class="rounded-xl bg-aurora-50 p-4 text-sm"><p class="font-semibold text-aurora-900">{{ $selectedService->name_bn }} · @if($selectedService->is_demo_price)ডেমো মূল্য @endif৳{{ number_format($selectedService->price_bdt) }}</p><p class="mt-1 text-kohl-600">{{ $selectedService->description_bn }}</p>@if($selectedService->recommended_sessions)<p class="mt-2 text-xs text-ember-800">প্রস্তাবিত {{ $selectedService->recommended_sessions }}টি সেশন · আনুমানিক ব্যবধান {{ $selectedService->gap_days }} দিন। নমুনা তথ্য; চিকিৎসা পরামর্শ নয়।</p>@endif</div>@endif
                <div class="sr-only" aria-hidden="true"><label>Website<input wire:model="honeypot" tabindex="-1" autocomplete="off"></label></div>
                <button class="w-full rounded-xl bg-rose-900 px-5 py-3 font-semibold text-white sm:w-auto">তারিখ বেছে নিন →</button>
            </form>
        @elseif($step === 2)
            <form wire:submit="continueToClient" class="space-y-5">
                <div><h2 class="font-serif text-2xl font-semibold">২. তারিখ ও সময়</h2><p class="mt-1 text-sm text-stone-600">সময় বাংলাদেশ সময় (Asia/Dhaka)। খোলা: সকাল ১০টা–রাত ৮টা।</p></div>
                <label class="block max-w-sm text-sm font-medium">তারিখ<input type="date" min="{{ now(config('app.timezone'))->toDateString() }}" wire:model.live="date" class="form-control"></label>
                <fieldset><legend class="mb-3 text-sm font-medium">খালি সময়</legend>@if($date && count($availableTimes))<div class="grid grid-cols-3 gap-2 sm:grid-cols-5">@foreach($availableTimes as $slot)<label class="cursor-pointer"><input class="peer sr-only" type="radio" wire:model="time" value="{{ $slot }}"><span class="block rounded-xl border border-stone-200 px-3 py-2 text-center text-sm peer-checked:border-aurora-800 peer-checked:bg-aurora-800 peer-checked:text-white">{{ $slot }}</span></label>@endforeach</div>@elseif($date)<p class="rounded-xl bg-kohl-50 p-4 text-sm text-kohl-600">তারিখটি সঠিক নয় অথবা এই তারিখে খালি সময় নেই। ক্যালেন্ডার থেকে তারিখ আবার নির্বাচন করুন।</p>@else<p class="text-sm text-kohl-500">আগে তারিখ নির্বাচন করুন।</p>@endif</fieldset>
                <div class="flex flex-wrap gap-3"><button type="button" wire:click="$set('step', 1)" class="rounded-xl border px-5 py-3">← সেবা</button><button class="rounded-xl bg-rose-900 px-5 py-3 font-semibold text-white">আপনার তথ্য →</button></div>
            </form>
        @elseif($step === 3)
            <form wire:submit="continueToReview" class="space-y-4">
                <div><h2 class="font-serif text-2xl font-semibold">৩. আপনার তথ্য</h2><p class="mt-1 text-sm text-stone-600">বুকিং নিশ্চিতকরণের জন্য নাম ও বাংলাদেশি ফোন নম্বর দিন।</p></div>
                <label class="block text-sm font-medium">নাম<input wire:model="clientName" autocomplete="name" class="form-control" required></label>
                <label class="block text-sm font-medium">ফোন নম্বর<input wire:model.live="phone" inputmode="tel" placeholder="01XXXXXXXXX" autocomplete="tel" class="form-control" required></label>
                <div class="grid gap-4 sm:grid-cols-2"><label class="block text-sm font-medium">WhatsApp নম্বর (ঐচ্ছিক)<input wire:model="whatsappPhone" inputmode="tel" placeholder="01XXXXXXXXX" class="form-control"></label><label class="block text-sm font-medium">ইমেইল (ঐচ্ছিক)<input wire:model="email" type="email" autocomplete="email" class="form-control"></label></div>
                <label class="block text-sm font-medium">নোট (ঐচ্ছিক)<textarea wire:model="clientNote" rows="3" maxlength="2000" class="form-control"></textarea></label>
                <label class="block text-sm font-medium">অ্যাপয়েন্টমেন্টের স্মরণবার্তা<select wire:model="remindersConsent" required class="form-control"><option value="">একটি বেছে নিন</option><option value="1">হ্যাঁ, স্মরণবার্তা পেতে সম্মত</option><option value="0">না, স্মরণবার্তা চাই না</option></select></label>
                @if($selectedService?->recommended_sessions)
                    <section class="rounded-xl border border-aurora-100 bg-kohl-50 p-4"><h3 class="text-sm font-semibold text-kohl-950">সেশন ট্র্যাকার</h3><p class="mt-1 text-xs leading-5 text-kohl-600">ইতিহাস দেখতে ফোনে OTP যাচাই করুন। যাচাই ছাড়া কোনো সেশন ইতিহাস দেখানো হবে না; OTP ছাড়াও বুকিং চালিয়ে যেতে পারবেন।</p>
                        @if($history && $history['verified'])
                            @if($history['session'])<p class="mt-3 text-sm text-rose-900">ফলো-আপ · সেশন {{ $history['next_number'] }} · শেষ সেশন {{ $history['session']->completed_at->format('d-m-Y') }} · পরবর্তী সেশনের earliest/recommended তারিখ {{ $history['session']->next_due_on?->format('d-m-Y') ?? 'স্টুডিওর সঙ্গে কথা বলুন' }}</p>@else<p class="mt-3 text-sm text-emerald-800">প্রথম সেশন · আগের সম্পন্ন সেশন পাওয়া যায়নি।</p>@endif
                        @else
                            <div class="mt-3 flex flex-wrap items-end gap-2">@if(!$otpSent)<button type="button" wire:click="requestHistoryOtp" class="rounded-lg border border-rose-900/30 px-3 py-2 text-xs font-semibold text-rose-900">SMS OTP পাঠান</button>@else<label class="text-xs">SMS কোড<input wire:model="otp" inputmode="numeric" maxlength="6" class="form-control"></label><button type="button" wire:click="verifyHistoryOtp" class="rounded-lg bg-rose-900 px-3 py-2 text-xs font-semibold text-white">যাচাই</button>@endif</div>
                        @endif
                    </section>
                @endif
                <div class="flex flex-wrap gap-3"><button type="button" wire:click="backToDate" class="rounded-xl border px-5 py-3">← সময়</button><button class="rounded-xl bg-rose-900 px-5 py-3 font-semibold text-white">পর্যালোচনা করুন →</button></div>
            </form>
        @else
            <div class="space-y-5"><div><h2 class="font-serif text-2xl font-semibold">৪. বুকিং পর্যালোচনা ও নিশ্চিত</h2><p class="mt-1 text-sm text-stone-600">নিশ্চিত করার আগে তথ্যগুলো দেখে নিন।</p></div>
                <dl class="space-y-3 rounded-2xl bg-rose-50 p-5 text-sm"><div class="flex justify-between gap-4"><dt class="text-stone-600">সেবা</dt><dd class="text-right font-semibold">{{ $selectedService?->name_bn }}</dd></div><div class="flex justify-between gap-4"><dt class="text-stone-600">মূল্য</dt><dd class="text-right font-semibold">৳{{ number_format($selectedService?->price_bdt ?? 0) }} @if($selectedService?->is_demo_price)· ডেমো মূল্য@endif</dd></div><div class="flex justify-between gap-4"><dt class="text-stone-600">তারিখ ও সময়</dt><dd class="text-right font-semibold">{{ $selectedDate }} · {{ $selectedTime }}</dd></div><div class="flex justify-between gap-4"><dt class="text-stone-600">নাম</dt><dd class="text-right font-semibold">{{ $clientName }}</dd></div><div class="flex justify-between gap-4"><dt class="text-stone-600">ফোন</dt><dd class="text-right font-semibold">{{ $phone }}</dd></div><div class="flex justify-between gap-4"><dt class="text-stone-600">স্মরণবার্তা</dt><dd class="text-right font-semibold">{{ $remindersConsent === '1' ? 'সম্মতি দিয়েছেন' : 'সম্মতি দেননি' }}</dd></div></dl>
                <p class="text-xs leading-5 text-stone-600">বুকিং প্রথমে pending থাকবে; স্টুডিও থেকে নিশ্চিতকরণ জানানো হবে। প্রদর্শিত মূল্য ডেমো।</p>
                <div class="flex flex-wrap gap-3"><button type="button" wire:click="backToClient" class="rounded-xl border px-5 py-3">← তথ্য সম্পাদনা</button><button type="button" wire:click="confirmBooking" wire:loading.attr="disabled" class="rounded-xl bg-rose-900 px-5 py-3 font-semibold text-white disabled:opacity-60">বুকিং নিশ্চিত করুন</button></div>
            </div>
        @endif
    @endif
</div>

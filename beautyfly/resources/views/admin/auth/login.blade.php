<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>অ্যাডমিন লগইন | BeautyFly</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-rose-50 px-4">
    <main class="w-full max-w-md rounded-3xl bg-white p-8 shadow-xl shadow-rose-900/5">
        <a href="/" class="font-serif text-2xl font-semibold text-rose-800">BeautyFly</a>
        <p class="mt-2 text-stone-600">অ্যাডমিন প্যানেলে প্রবেশ করুন</p>
        @if($errors->any())<div class="mt-5 rounded-xl bg-rose-50 p-3 text-sm text-rose-800">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-4">
            @csrf
            <label class="block text-sm font-medium">ইমেইল
                <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="mt-1 w-full rounded-xl border border-stone-300 px-4 py-3">
            </label>
            <label class="block text-sm font-medium">পাসওয়ার্ড
                <input type="password" name="password" required autocomplete="current-password" class="mt-1 w-full rounded-xl border border-stone-300 px-4 py-3">
            </label>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1"> আমাকে মনে রাখুন</label>
            <button class="w-full rounded-xl bg-rose-800 px-4 py-3 font-semibold text-white hover:bg-rose-900">লগইন</button>
        </form>
        <a href="/" class="mt-5 inline-block text-sm text-rose-800">← ওয়েবসাইটে ফিরুন</a>
    </main>
</body>
</html>

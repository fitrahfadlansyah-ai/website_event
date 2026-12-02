<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#26143D">
    <link rel="icon" href="{{ asset('images/favicon.svg') }}" type="image/svg+xml">

    <title>{{ isset($title) ? $title.' · ' : '' }}{{ config('brand.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    <link href="https://fonts.bunny.net/css?family=archivo-black&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans">
    <div x-data="{ open: false, userOpen: false }" class="min-h-screen bg-[#F8FAFC]">
        @include('layouts.navigation')

        <div class="min-h-screen lg:pl-72">
            <main class="py-6 sm:py-8">
                <div class="app-shell app-theme page-enter">
                    @if ($errors->any())
                        <div class="alert-danger mb-5" role="alert">
                            <p class="font-semibold">Periksa kembali data yang Anda masukkan.</p>
                            <ul class="mt-1 list-disc space-y-0.5 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{ $slot }}
                </div>
            </main>

            <div class="toast-stack" aria-live="polite" aria-atomic="true">
                @if (session('success'))
                    <x-toast type="success" :message="session('success')" />
                @endif
                @if (session('error'))
                    <x-toast type="error" :message="session('error')" />
                @endif
            </div>

            <footer class="border-t-4 border-[#0A0A0A] bg-[#26143D] py-7">
                <div class="app-shell flex flex-col gap-3 text-sm font-semibold text-[#A78BFA] sm:flex-row sm:items-center sm:justify-between">
                    <p class="flex items-center gap-2">
                        <span class="inline-block -rotate-1 rounded-sm border-2 border-[#0A0A0A] bg-[#FACC15] px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-[0.14em] text-[#0A0A0A]">Expo</span>
                        &copy; {{ now()->year }} {{ config('brand.name') }}
                    </p>
                    <p>Manajemen event & tiket QR</p>
                </div>
            </footer>
        </div>
    </div>
</body>
</html>

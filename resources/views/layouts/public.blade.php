<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Akademi Kebidanan Cendekia Medika')</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi Akademi Kebidanan Cendekia Medika: profil, program studi, fasilitas, berita, dan kegiatan pengabdian masyarakat.')">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-body text-on-surface antialiased">
    <a href="#konten"
       class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-[10px] focus:bg-surface-card focus:px-4 focus:py-2 focus:font-label focus:text-label-md focus:text-primary focus:shadow-md">
        Lewati ke konten utama
    </a>

    <div class="flex min-h-screen flex-col">
        <x-navbar />

        <main id="konten" class="min-w-0 flex-1">
            @yield('content')
        </main>

        <x-footer />
    </div>
</body>
</html>

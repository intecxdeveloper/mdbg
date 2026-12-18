<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')
    <title>{{ $moduleMeta['title'] ?? 'Module' }} — MDBGIS Pro</title>

    @vite([
        'resources/css/app.css',
        'resources/css/dashboard.css',
        'resources/css/module.css',
    ])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>

    @stack('head')
</head>
<body class="min-h-screen bg-slate-50">

<nav class="glass-nav fixed top-0 left-0 right-0 z-50 px-6 py-3">
    <div class="max-w-7xl mx-auto flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" class="h-12 w-auto" alt="MDBGIS Pro">
            <div>
                <h1 class="text-sm font-bold">MDBGIS Pro</h1>
                <p class="text-xs text-slate-500">{{ $moduleMeta['subtitle'] ?? '' }}</p>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <span id="live-clock" class="text-sm font-medium text-slate-500 hidden sm:block"></span>
            <a href="{{ route('dashboard') }}"
               class="text-sm font-medium text-slate-600 hover:text-[#0F4C81] transition">
                ← Papan Pemuka Utama
            </a>
        </div>
    </div>
</nav>

<script>
    function updateModuleNavClock() {
        const clock = document.getElementById('live-clock');
        if (!clock) return;

        clock.textContent = new Date().toLocaleString('en-MY', {
            dateStyle: 'medium',
            timeStyle: 'short'
        });
    }

    updateModuleNavClock();
    setInterval(updateModuleNavClock, 30000);
</script>

<main class="max-w-7xl mx-auto px-6 pt-28 pb-10">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-900">{{ $moduleMeta['title'] ?? 'Module' }}</h1>
        <p class="text-slate-500 mt-2">{{ $moduleMeta['subtitle'] ?? '' }}</p>
    </div>

    <nav class="module-tabs">
        @foreach($moduleMeta['tabs'] ?? [] as $tab)
            <a href="{{ route($tab['route']) }}"
               class="module-tab {{ ($activeTab ?? '') === $tab['key'] ? 'active' : '' }}">
                {{ $tab['label'] }}
            </a>
        @endforeach
    </nav>

    @yield('content')
</main>

<script>lucide.createIcons();</script>
@stack('scripts')
</body>
</html>

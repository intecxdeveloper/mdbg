<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')
    <title>MDBGIS Pro Dashboard</title>

    @vite([
        'resources/css/app.css',
        'resources/css/dashboard.css'
    ])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
</head>

<body class="dashboard-body min-h-screen w-full relative">

    <div class="dashboard-stage" aria-hidden="true">
        <div class="dashboard-stage-base"></div>
        <div class="dashboard-stage-mesh"></div>
        <div class="dashboard-stage-grid"></div>
        <div class="dashboard-stage-orb dashboard-stage-orb-a"></div>
        <div class="dashboard-stage-orb dashboard-stage-orb-b"></div>
        <div class="dashboard-stage-ring"></div>
    </div>

    <nav class="glass-nav fixed top-0 left-0 right-0 z-50 px-6 py-3">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="MDBGIS Pro Logo"
                    class="h-12 w-auto"
                >

                <div>
                    <h1 class="text-nav leading-tight">MDBGIS Pro</h1>
                    <p class="text-description text-slate-500">
                        Sistem Pengurusan Bandar Pintar
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <span id="live-clock" class="text-badge text-slate-500 hidden sm:block"></span>

                <div class="relative">
                    <button id="profileButton" class="flex items-center gap-2 pl-3 border-l border-slate-200" type="button">
                        <div class="w-8 h-8 rounded-full bg-[#0F4C81] flex items-center justify-center">
                            <span class="text-white text-badge">{{ strtoupper(substr($userName ?? 'U', 0, 1)) }}</span>
                        </div>
                        <span class="text-nav text-slate-700 hidden sm:block">{{ $userName ?? 'User' }}</span>
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div id="profileDropdown" class="profile-dropdown">
                        <a href="{{ route('profile.edit') }}" class="profile-dropdown-item">
                            <i data-lucide="user"></i>
                            <span>Profile</span>
                        </a>

                        @if (!empty($isSuperAdmin))
                            <a href="{{ route('admin.dashboard') }}" class="profile-dropdown-item">
                                <i data-lucide="shield-check"></i>
                                <span>Admin</span>
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="profile-dropdown-item w-full">
                                <i data-lucide="log-out"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="relative z-10 pt-24 pb-16 px-6 max-w-6xl mx-auto">
        <header class="dashboard-hero mb-12 text-center">
            <p class="dashboard-eyebrow">Portal Bandar Pintar</p>
            <h2 class="dashboard-title">Selamat Datang</h2>
            <p class="dashboard-subtitle">
                Portal Pengurusan Bandar Pintar MDBGIS Pro
            </p>
        </header>

        <section class="dashboard-modules">
            @forelse ($modules as $module)
                <a href="{{ route($module['route']) }}" class="module-link">
                    <article class="module-card {{ $module['card'] }}">
                        <div class="module-icon" aria-hidden="true">
                            <img src="{{ asset($module['icon']) }}" alt="" width="34" height="34">
                        </div>
                        <div class="module-copy">
                            <h3>{{ $module['title'] }}</h3>
                            <p>{{ $module['description'] }}</p>
                        </div>
                        <span class="module-cta">
                            Akses Modul
                            <i data-lucide="arrow-right"></i>
                        </span>
                    </article>
                </a>
            @empty
                <div class="col-span-full text-center py-16">
                    <p class="text-slate-600 text-lg font-semibold">Tiada modul dibenarkan untuk akaun ini.</p>
                    <p class="text-slate-500 mt-2">Sila hubungi pentadbir untuk mengemas kini kawalan akses.</p>
                </div>
            @endforelse
        </section>
    </main>

    <footer class="relative z-10 border-t border-slate-200/70 py-6 px-6 text-center">
        <p class="text-badge text-slate-400">
            © {{ date('Y') }} MDBGIS Pro. Hakcipta Terpelihara.
        </p>
    </footer>

    <script>
        lucide.createIcons();

        function updateClock() {
            const clock = document.getElementById('live-clock');
            if (!clock) return;

            clock.textContent = new Date().toLocaleString('en-MY', {
                dateStyle: 'medium',
                timeStyle: 'short'
            });
        }

        updateClock();
        setInterval(updateClock, 30000);

        const profileButton = document.getElementById('profileButton');
        const profileDropdown = document.getElementById('profileDropdown');

        profileButton.addEventListener('click', function (e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('show');
        });

        document.addEventListener('click', function () {
            profileDropdown.classList.remove('show');
        });
    </script>
</body>
</html>

<nav class="glass-nav fixed top-0 left-0 right-0 z-[9999] px-6 py-3">
    <div class="max-w-7xl mx-auto flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" class="h-12" alt="MDBG">

            <div>
                <h1 class="text-sm font-bold">MDBXGIS</h1>
                <p class="text-xs text-slate-500">Smart License</p>
            </div>
        </div>

        <div class="hidden md:flex items-center gap-10">
            <a href="{{ route('license') }}"
               class="facility-nav-link {{ request()->routeIs('license') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('license.gis') }}"
               class="facility-nav-link {{ request()->routeIs('license.gis') ? 'active' : '' }}">
                GIS
            </a>

            <a href="{{ route('license.report') }}"
               class="facility-nav-link {{ request()->routeIs('license.report') ? 'active' : '' }}">
                Laporan
            </a>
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
    function updateLicenseNavClock() {
        const clock = document.getElementById('live-clock');
        if (!clock) return;

        clock.textContent = new Date().toLocaleString('en-MY', {
            dateStyle: 'medium',
            timeStyle: 'short'
        });
    }

    updateLicenseNavClock();
    setInterval(updateLicenseNavClock, 30000);
</script>

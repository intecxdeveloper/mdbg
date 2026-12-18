<nav class="glass-nav fixed top-0 left-0 right-0 z-[9999] px-6 py-3">

    <div class="max-w-7xl mx-auto flex items-center justify-between">

        <!-- Logo -->
        <div class="flex items-center gap-3">

            <img src="{{ asset('images/logo.png') }}" class="h-12">

            <div>
                <h1 class="text-sm font-bold">MDBXGIS</h1>
                <p class="text-xs text-slate-500">
                    Executive Information System
                </p>
            </div>

        </div>

        <!-- Navigation -->
        <div class="hidden md:flex items-center gap-10">

            <a href="{{ route('facility') }}"
               class="facility-nav-link {{ request()->routeIs('facility') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('facility.gis') }}"
               class="facility-nav-link {{ request()->routeIs('facility.gis') ? 'active' : '' }}">
                GIS
            </a>

            <a href="{{ route('facility.report') }}"
               class="facility-nav-link {{ request()->routeIs('facility.report') ? 'active' : '' }}">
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
    function updateFacilityNavClock() {
        const clock = document.getElementById('live-clock');
        if (!clock) return;

        clock.textContent = new Date().toLocaleString('en-MY', {
            dateStyle: 'medium',
            timeStyle: 'short'
        });
    }

    updateFacilityNavClock();
    setInterval(updateFacilityNavClock, 30000);
</script>

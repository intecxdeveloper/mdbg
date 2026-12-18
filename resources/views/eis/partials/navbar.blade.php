<nav class="glass-nav fixed top-0 left-0 right-0 z-[9999] px-6 py-3">
    <div class="max-w-7xl mx-auto flex items-center justify-between gap-5">
        <div class="flex items-center gap-3 min-w-0">
            <img src="{{ asset('images/logo.png') }}" class="h-12 w-auto shrink-0" alt="MDBG">

            <div class="min-w-0">
                <h1 class="text-sm font-bold text-slate-900 leading-tight">
                    MDBGIS Pro
                </h1>
                <p class="text-xs text-slate-500 truncate">
                    Executive Information System
                </p>
            </div>
        </div>

        <div class="hidden md:flex items-center gap-10">
            <a href="{{ route('eis') }}"
               class="eis-nav-link {{ request()->routeIs('eis') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('eis.report') }}"
               class="eis-nav-link {{ request()->routeIs('eis.report') ? 'active' : '' }}">
                Laporan
            </a>
        </div>

        <div class="flex items-center gap-4 shrink-0">
            <span id="live-clock" class="text-sm font-medium text-slate-500 hidden sm:block"></span>

            <a href="{{ route('dashboard') }}"
               class="text-sm font-medium text-slate-600 hover:text-[#0F4C81] transition whitespace-nowrap">
                ← Papan Pemuka Utama
            </a>
        </div>
    </div>
</nav>

<script>
    function updateEisNavClock() {
        const clock = document.getElementById('live-clock');
        if (!clock) return;

        clock.textContent = new Date().toLocaleString('en-MY', {
            dateStyle: 'medium',
            timeStyle: 'short'
        });
    }

    updateEisNavClock();
    setInterval(updateEisNavClock, 30000);
</script>

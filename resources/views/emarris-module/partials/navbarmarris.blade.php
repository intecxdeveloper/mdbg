<nav class="glass-nav emarris-nav fixed top-0 left-0 right-0">
    <div class="emarris-nav-inner">

        <a href="{{ route('dashboard') }}"
           class="emarris-nav-brand transition hover:opacity-80">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">

            <div>
                <h1>eMARRIS</h1>
                <p>Road Infrastructure Dashboard</p>
            </div>
        </a>

        <div class="emarris-nav-menu">
            <a href="{{ route('emarris') }}"
               class="nav-link {{ request()->routeIs('emarris') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('emarris.gis') }}"
               class="nav-link {{ request()->is('emarris/gis*') ? 'active' : '' }}">
                GIS
            </a>

            <a href="{{ route('emarris.laporan') }}"
               class="nav-link {{ request()->is('emarris/laporan*') ? 'active' : '' }}">
                Laporan
            </a>
        </div>

        <div class="emarris-nav-user">
            <span id="live-clock" class="emarris-nav-clock"></span>

            <a href="{{ route('dashboard') }}"
               class="emarris-nav-back text-sm font-medium text-slate-600 hover:text-[#0F4C81] transition">
                ← Papan Pemuka Utama
            </a>
        </div>

    </div>
</nav>

<script>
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
</script>

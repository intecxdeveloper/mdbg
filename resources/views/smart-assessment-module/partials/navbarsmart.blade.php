<nav class="glass-nav smart-nav fixed top-0 left-0 right-0">
    <div class="smart-nav-inner">

        <a href="{{ route('dashboard') }}"
           class="smart-nav-brand transition hover:opacity-80">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">

            <div>
                <h1>Smart Assessment</h1>
                <p>Property Assessment & Valuation</p>
            </div>
        </a>

        <div class="smart-nav-menu">
            <a href="{{ route('smartassessment') }}"
               class="nav-link {{ request()->routeIs('smartassessment') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('smartassessment.gis') }}"
               class="nav-link {{ request()->is('smartassessment/gis*') ? 'active' : '' }}">
                GIS
            </a>

            <a href="{{ route('smartassessment.laporan') }}"
               class="nav-link {{ request()->is('smartassessment/laporan*') ? 'active' : '' }}">
                Laporan
            </a>
        </div>

        <div class="smart-nav-user">
            <span id="live-clock" class="smart-nav-clock"></span>

            <a href="{{ route('dashboard') }}"
               class="smart-nav-back text-sm font-medium text-slate-600 hover:text-[#0F4C81] transition">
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

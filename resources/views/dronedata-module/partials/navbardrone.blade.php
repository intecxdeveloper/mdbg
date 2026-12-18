<nav class="drone-nav">
    <div class="drone-nav-inner">
        <a href="{{ route('dashboard') }}" class="drone-nav-brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo MDBG">
            <div>
                <h1>Drone Data</h1>
                <p>Aerial View &amp; Mukim Mapping</p>
            </div>
        </a>

        <div class="drone-nav-menu">
            <a href="{{ route('dronedata') }}"
               class="nav-link {{ request()->routeIs('dronedata') ? 'active' : '' }}">Dashboard</a>
        </div>

        <div class="drone-nav-user">
            <span id="live-clock"></span>
            <a href="{{ route('dashboard') }}"
               class="text-sm font-medium text-slate-600 hover:text-[#0F4C81] transition">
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

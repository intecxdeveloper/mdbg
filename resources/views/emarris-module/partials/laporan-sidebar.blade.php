<aside class="laporan-sidebar">
    <a href="{{ route('emarris.laporan') }}"
       class="laporan-menu {{ request()->routeIs('emarris.laporan') ? 'active' : '' }}">
        <i data-lucide="file-text"></i>
        LAPORAN
    </a>

    <a href="{{ route('emarris.laporan.statistik') }}"
       class="laporan-menu {{ request()->routeIs('emarris.laporan.statistik') ? 'active' : '' }}">
        <i data-lucide="chart-no-axes-column"></i>
        STATISTIK
    </a>
</aside>

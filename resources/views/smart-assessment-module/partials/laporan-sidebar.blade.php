<aside class="laporan-sidebar">
    <a href="{{ route('smartassessment.laporan') }}"
       class="laporan-menu {{ request()->routeIs('smartassessment.laporan') ? 'active' : '' }}">
        <i data-lucide="file-text"></i>
        LAPORAN
    </a>

    <a href="{{ route('smartassessment.laporan.statistik') }}"
       class="laporan-menu {{ request()->routeIs('smartassessment.laporan.statistik') ? 'active' : '' }}">
        <i data-lucide="chart-no-axes-column"></i>
        STATISTIK
    </a>
</aside>

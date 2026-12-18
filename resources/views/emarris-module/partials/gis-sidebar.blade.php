<aside class="gis-sidebar">

    <a href="{{ route('emarris.gis') }}"
       class="gis-menu {{ request()->routeIs('emarris.gis') ? 'active' : '' }}">
        <i data-lucide="route"></i>
        JALAN MARRIS
    </a>

    <a href="{{ route('emarris.gis.bonggol') }}"
       class="gis-menu {{ request()->routeIs('emarris.gis.bonggol') ? 'active' : '' }}">
        <i data-lucide="circle-dot"></i>
        BONGGOL
    </a>

    <a href="{{ route('emarris.gis.papan-tanda') }}"
       class="gis-menu {{ request()->routeIs('emarris.gis.papan-tanda') ? 'active' : '' }}">
        <i data-lucide="signpost"></i>
        PAPAN TANDA
    </a>

    <a href="{{ route('emarris.gis.tiang-lampu') }}"
       class="gis-menu {{ request()->routeIs('emarris.gis.tiang-lampu') ? 'active' : '' }}">
        <i data-lucide="lamp-wall-up"></i>
        TIANG LAMPU
    </a>

</aside>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')
    <title>Profile</title>

    @vite([
        'resources/css/app.css',
        'resources/css/dashboard.css',
        'resources/css/profile.css',
        'resources/js/app.js'
    ])

    <link rel="preconnect" href="https://fonts.googleapis.com">
<script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
</head>

<body class="profile-page min-h-screen">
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
                    <p class="text-description text-slate-500">Sistem Pengurusan Bandar Pintar</p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <span id="live-clock" class="text-badge text-gray-500 hidden sm:block"></span>

                <div class="relative">
                    <button id="profileButton" class="flex items-center gap-2 pl-3 border-l border-gray-200" type="button">
                        <div class="w-8 h-8 rounded-full bg-[#0F4C81] flex items-center justify-center">
                            <span class="text-white text-badge">{{ strtoupper(substr($userName ?? 'P', 0, 1)) }}</span>
                        </div>

                        <span class="text-nav text-gray-700 hidden sm:block">{{ $userName ?? 'Pengguna' }}</span>

                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div id="profileDropdown" class="profile-dropdown">
                        <a href="{{ route('dashboard') }}" class="profile-dropdown-item">
                            <i data-lucide="layout-dashboard"></i>
                            <span>Papan Pemuka Utama</span>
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

    <main class="profile-shell">
        <section class="profile-hero">
            <div>
                <p class="profile-eyebrow text-badge">Smart Facility</p>
                <h1 class="text-page-title">Profile Pengguna</h1>
                <p class="text-description">Kemaskini maklumat akaun dan tetapan keselamatan pengguna sistem.</p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="text-sm font-medium text-slate-600 hover:text-[#0F4C81] transition inline-flex items-center gap-2">
                ← Papan Pemuka Utama
            </a>
        </section>

        <section class="profile-overview-card">
            <div class="profile-avatar xl">
                {{ strtoupper(substr($userName ?? 'P', 0, 1)) }}
            </div>

            <div class="profile-overview-main">
                <span class="profile-badge text-badge">{{ $userRole ?? 'Pengguna' }}</span>
                <h2 class="text-section-title">{{ $userName ?? ($user->name ?? 'Pengguna') }}</h2>
                <p class="text-description">{{ $user->email }}</p>
            </div>

            <div class="profile-overview-meta">
                <div>
                    <span class="text-badge">Peranan</span>
                    <strong class="text-label">{{ $userRole ?? 'Pengguna' }}</strong>
                </div>

                <div>
                    <span class="text-badge">Status Akaun</span>
                    <strong class="text-label">Aktif</strong>
                </div>
            </div>
        </section>

        <section class="profile-content-grid">
            <div class="profile-card">
                <div class="profile-card-heading">
                    <span class="profile-card-icon">
                        <i data-lucide="user"></i>
                    </span>

                    <div>
                        <h2 class="text-card-title">Maklumat Pengguna</h2>
                        <p class="text-description">Urus nama dan alamat emel akaun anda.</p>
                    </div>
                </div>

                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="profile-card">
                <div class="profile-card-heading">
                    <span class="profile-card-icon">
                        <i data-lucide="shield"></i>
                    </span>

                    <div>
                        <h2 class="text-card-title">Keselamatan Akaun</h2>
                        <p class="text-description">Kemaskini kata laluan untuk mengekalkan akses yang selamat.</p>
                    </div>
                </div>

                @include('profile.partials.update-password-form')
            </div>
        </section>
    </main>

    <script>
        lucide.createIcons();

        function updateClock() {
            const now = new Date();
            document.getElementById('live-clock').textContent = now.toLocaleString('en-MY', {
                dateStyle: 'medium',
                timeStyle: 'short'
            });
        }

        updateClock();
        setInterval(updateClock, 30000);

        const profileButton = document.getElementById('profileButton');
        const profileDropdown = document.getElementById('profileDropdown');

        profileButton.addEventListener('click', function(e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('show');
        });

        document.addEventListener('click', function() {
            profileDropdown.classList.remove('show');
        });

        const passwordField = document.getElementById('update_password_password');
        const confirmField = document.getElementById('update_password_password_confirmation');
        const message = document.getElementById('password-message');
        const icon = document.getElementById('password-icon');

        function validatePassword() {
            if (!passwordField || !confirmField || !message || !icon) {
                return;
            }

            if (confirmField.value === '') {
                icon.classList.add('hidden');
                message.classList.add('hidden');
                confirmField.classList.remove('password-error', 'password-success');
                return;
            }

            if (passwordField.value === confirmField.value) {
                confirmField.classList.remove('password-error');
                confirmField.classList.add('password-success');
                icon.classList.remove('hidden');
                icon.innerHTML = '<i data-lucide="check-circle" class="w-5 h-5 text-green-500"></i>';
                message.textContent = 'Kata laluan sepadan';
                message.className = 'mt-2 text-sm text-green-600';
            } else {
                confirmField.classList.remove('password-success');
                confirmField.classList.add('password-error');
                icon.classList.remove('hidden');
                icon.innerHTML = '<i data-lucide="x-circle" class="w-5 h-5 text-red-500"></i>';
                message.textContent = 'Kata laluan tidak sepadan';
                message.className = 'mt-2 text-sm text-red-600';
            }

            lucide.createIcons();
        }

        passwordField?.addEventListener('input', validatePassword);
        confirmField?.addEventListener('input', validatePassword);
    </script>
</body>

</html>

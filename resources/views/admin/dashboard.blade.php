<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')

    <title>Konsol Pentadbir</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite([
        'resources/css/app.css',
        'resources/css/admin.css'
    ])

<script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
</head>

<body class="admin-body">
    <div class="admin-console">
        <button type="button" class="admin-sidebar-backdrop" aria-label="Tutup menu pentadbir" data-sidebar-close></button>

        <aside class="admin-sidebar">
            <div class="admin-rail-brand">
                <img src="{{ asset('images/logo.png') }}" alt="MDBGIS Pro">
            </div>

            <nav class="admin-side-menu" aria-label="Menu pentadbir">
                <button type="button" class="admin-menu-item active" data-admin-section="dashboard" title="Dashboard">
                    <i data-lucide="layout-dashboard"></i>
                    <span>Dashboard</span>
                </button>

                <button type="button" class="admin-menu-item" data-admin-section="audit" title="Audit Aktiviti">
                    <i data-lucide="shield-check"></i>
                    <span>Audit Aktiviti</span>
                </button>

                <button type="button" class="admin-menu-item" data-admin-section="access" title="Kawalan Akses">
                    <i data-lucide="key-round"></i>
                    <span>Kawalan Akses</span>
                </button>
            </nav>

        </aside>

        <div class="admin-workspace">
            <header class="admin-topbar">
                <div class="admin-topbar-left">
                    <div class="admin-topbar-brand">
                        <img
                            src="{{ asset('images/logo.png') }}"
                            alt="MDBGIS Pro Logo"
                            class="admin-brand-logo"
                        >

                        <div>
                            <strong class="text-nav">Konsol Pengurusan</strong>
                            <span class="text-description">MDBGIS Pro Management Console</span>
                        </div>
                    </div>

                    <button type="button" class="admin-mobile-menu-toggle" aria-label="Buka menu pentadbir" aria-expanded="false" data-sidebar-toggle>
                        <i data-lucide="menu"></i>
                    </button>
                </div>

                <div class="admin-topbar-actions">
                    <time id="live-clock" class="admin-clock"></time>

                    <div class="admin-user-menu">
                        <button id="profileButton" class="admin-user-button" type="button">
                            <span class="admin-avatar">A</span>
                            <span class="text-nav">Admin</span>
                            <i data-lucide="chevron-down"></i>
                        </button>

                        <div id="profileDropdown" class="profile-dropdown">
                            <a href="{{ route('dashboard') }}" class="profile-dropdown-item">
                                <i data-lucide="layout-dashboard"></i>
                                <span>Papan Pemuka Utama</span>
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit" class="profile-dropdown-item">
                                    <i data-lucide="log-out"></i>
                                <span>Log Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="admin-main">
                <section class="admin-panel active" data-admin-panel="dashboard">
                    <div class="admin-page-heading admin-page-heading-row">
                        <div>
                            <p class="text-badge">Dashboard Pentadbir</p>
                            <h1 class="text-page-title">Ringkasan Aktiviti Pengguna</h1>
                            <span class="text-description">Monitor log masuk, pendaftaran dan audit pengguna sistem MDBGIS Pro.</span>
                        </div>

                        <div class="admin-period-filter" role="group" aria-label="Penapis tempoh aktiviti">
                            <button type="button" class="is-active" data-admin-period="today">Hari Ini</button>
                            <button type="button" data-admin-period="7days">7 Hari</button>
                            <button type="button" data-admin-period="month">Bulan</button>
                            <button type="button" data-admin-period="all">Semua</button>
                        </div>
                    </div>

                    <section class="admin-summary-grid">
                        <article class="admin-summary-card login">
                            <div>
                                <p class="text-label" data-period-login-label>Jumlah Masuk</p>
                                <strong class="text-kpi" data-period-login-count>{{ number_format($auditPeriodStats['today']['logins'] ?? $auditTodayCount) }}</strong>
                                <span class="text-description"><i data-lucide="database"></i> <span data-period-login-hint>Tempoh: Hari Ini</span></span>
                            </div>
                            <em><i data-lucide="log-in"></i></em>
                            <b></b>
                        </article>

                        <article class="admin-summary-card register">
                            <div>
                                <p class="text-label">Jumlah Pendaftaran</p>
                                <strong class="text-kpi">{{ number_format($users->count()) }}</strong>
                                <span class="text-description"><i data-lucide="users"></i> Pengguna berdaftar</span>
                            </div>
                            <em><i data-lucide="user-plus"></i></em>
                            <b></b>
                        </article>

                        <article class="admin-summary-card active-user">
                            <div>
                                <p class="text-label" data-period-activity-label>Aktiviti Tempoh</p>
                                <strong class="text-kpi" data-period-activity-count>{{ number_format($auditPeriodStats['today']['logins'] ?? $auditTodayCount) }}</strong>
                                <span class="text-description"><i data-lucide="activity"></i> <span data-period-activity-hint>Rekod dalam tempoh dipilih</span></span>
                            </div>
                            <em><i data-lucide="activity"></i></em>
                            <b></b>
                        </article>
                    </section>

                    <section class="admin-dashboard-grid">
                        <article class="admin-chart-card">
                            <div class="admin-card-heading">
                                <div>
                                    <p class="text-badge">Statistik Sistem</p>
                                    <h2 class="text-section-title" data-period-chart-title>Log Masuk — Hari Ini</h2>
                                </div>

                                <div class="admin-chart-legend">
                                    <span><i class="dot masuk"></i> Log Masuk</span>
                                    <span><i class="dot daftar"></i> Pendaftaran (semua)</span>
                                </div>
                            </div>

                            <div class="admin-bar-chart" aria-label="Graf log masuk mengikut tempoh">
                                <div class="chart-scale" data-period-chart-scale>
                                    <span>1</span>
                                    <span>0.75</span>
                                    <span>0.5</span>
                                    <span>0.25</span>
                                    <span>0</span>
                                </div>

                                <div class="chart-bars api-summary-chart" data-period-chart-bars>
                                    <div class="chart-row-lines"></div>
                                </div>
                            </div>
                        </article>

                        <aside class="admin-breakdown-card">
                            <p class="text-badge">Data API</p>
                            <h2 class="text-section-title">Ringkasan Sistem</h2>

                            <div class="breakdown-row">
                                <div>
                                    <span data-period-breakdown-label>Rekod Aktiviti</span>
                                    <strong data-period-breakdown-count>{{ number_format($auditPeriodStats['today']['logins'] ?? 0) }}</strong>
                                </div>
                                <b class="full"><i data-period-breakdown-bar style="width: 0%"></i></b>
                            </div>

                            <div class="breakdown-row">
                                <div>
                                    <span>Pengguna Berdaftar</span>
                                    <strong data-period-user-count>{{ number_format($users->count()) }}</strong>
                                </div>
                                <b class="low"><i data-period-user-bar style="width: 0%"></i></b>
                            </div>

                            <div class="admin-insight">
                                <i data-lucide="database"></i>
                                <span data-period-insight>Penapis tempoh dikecualikan akaun warm-cache / superadmin.</span>
                            </div>
                        </aside>
                    </section>
                </section>

                <section class="admin-panel" data-admin-panel="audit">
                    <div class="admin-page-heading">
                        <p class="text-badge">Log Audit</p>
                        <h1 class="text-page-title">Panel Audit Aktiviti Pengguna</h1>
                        <span class="text-description">Rekod log masuk dan aktiviti pengguna sistem MDBGIS Pro.</span>
                    </div>

                    <div class="admin-table-card">
                        <div class="admin-table-toolbar">
                            <div class="admin-record-count">
                                <i data-lucide="shield-check"></i>
                                <strong>{{ $auditRecords->count() }} rekod aktiviti</strong>
                            </div>

                            <label class="admin-search">
                                <i data-lucide="search"></i>
                                <input type="search" placeholder="Carian pengguna, emel, aktiviti..." data-table-search="audit">
                            </label>
                        </div>

                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Pengguna <i data-lucide="list-filter"></i></th>
                                    <th>Emel <i data-lucide="list-filter"></i></th>
                                    <th>Tarikh Masuk <i data-lucide="list-filter"></i></th>
                                    <th>Masa Masuk <i data-lucide="list-filter"></i></th>
                                    <th>Aktiviti <i data-lucide="list-filter"></i></th>
                                </tr>
                            </thead>
                            <tbody data-table-body="audit">
                                @forelse ($auditRecords as $row)
                                    <tr>
                                        <td>
                                            <span class="table-avatar">{{ strtoupper(substr($row['username'] ?? 'N', 0, 1)) }}</span>
                                            <strong>{{ $row['username'] ?? 'N/A' }}</strong>
                                        </td>
                                        <td>{{ $row['email'] ?? 'N/A' }}</td>
                                        <td>{{ $row['access_date'] ?? 'N/A' }}</td>
                                        <td>{{ $row['access_time'] ?? 'N/A' }}</td>
                                        <td><span class="activity-pill blue">{{ $row['activity'] ?? 'N/A' }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5">{{ $apiError ?? 'Tiada maklumat audit.' }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="admin-pagination">
                            <span data-page-summary="audit">1-5 daripada {{ $auditRecords->count() }}</span>
                            <span>Item setiap halaman: 5</span>
                            <div>
                                <button type="button" aria-label="Halaman sebelumnya" data-page-previous="audit">
                                    <i data-lucide="chevron-left"></i>
                                </button>
                                <strong data-page-number="audit">1 / {{ max(1, (int) ceil($auditRecords->count() / 5)) }}</strong>
                                <button type="button" aria-label="Halaman seterusnya" data-page-next="audit">
                                    <i data-lucide="chevron-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="admin-panel" data-admin-panel="access">
                    <div class="admin-page-heading">
                        <p class="text-badge">Kawalan Akses</p>
                        <h1 class="text-page-title">Senarai Pengguna Berdaftar</h1>
                        <span class="text-description">Urus kebenaran akses modul untuk pengguna sistem MDBGIS Pro.</span>
                    </div>

                    <div class="access-card">
                        <div class="access-toolbar">
                            <button type="button" id="accessAddButton" class="access-add-button text-button">
                                <i data-lucide="plus-circle"></i>
                                <span>Tambah Senarai Pengguna</span>
                            </button>

                            <label class="admin-search access-search">
                                <i data-lucide="search"></i>
                                <input class="text-input" type="search" placeholder="Carian pengguna, nama, emel..." data-table-search="access">
                            </label>
                        </div>

                        <div class="access-table-wrap">
                            <table class="access-table">
                                <thead>
                                    <tr>
                                        <th class="text-table-head">Nama Pengguna</th>
                                        <th class="text-table-head">Nama</th>
                                        <th class="text-table-head">Emel</th>
                                        <th class="text-table-head">Penilaian</th>
                                        <th class="text-table-head">Fasiliti</th>
                                        <th class="text-table-head">Dron</th>
                                        <th class="text-table-head">Lesen</th>
                                        <th class="text-table-head">Marris</th>
                                        <th class="text-table-head">EIS</th>
                                        <th class="text-table-head">Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody data-table-body="access">
                                    @forelse ($users as $user)
                                        <tr>
                                            <td class="text-table-body">
                                                <span class="access-user-chip">
                                                    <span>{{ strtoupper(substr($user['username'], 0, 1)) }}</span>
                                                    <strong>{{ $user['username'] }}</strong>
                                                </span>
                                            </td>
                                            <td class="text-table-body">{{ $user['name'] }}</td>
                                            <td class="text-table-body">{{ $user['email'] }}</td>

                                            @foreach ($user['access'] as $allowed)
                                                <td class="access-status-cell">
                                                    @if ($allowed)
                                                        <span class="access-status allowed" aria-label="Dibenarkan">
                                                            <i data-lucide="check"></i>
                                                        </span>
                                                    @else
                                                        <span class="access-status denied" aria-label="Tidak dibenarkan">
                                                            <i data-lucide="x"></i>
                                                        </span>
                                                    @endif
                                                </td>
                                            @endforeach

                                            <td>
                                                <div class="access-actions">
                                                    <button
                                                        type="button"
                                                        class="access-edit-button text-button"
                                                        data-user-id="{{ $user['user_id'] }}"
                                                        data-username="{{ $user['username'] }}"
                                                        data-name="{{ $user['name'] }}"
                                                        data-email="{{ $user['email'] }}"
                                                        data-phone="{{ $user['phone'] }}"
                                                        data-role="{{ $user['category'] }}"
                                                        data-department="{{ $user['department_id'] ?? $user['department'] }}"
                                                        data-access="{{ implode(',', $user['access']) }}"
                                                    >
                                                        Edit
                                                    </button>
                                                    <button
                                                        type="button"
                                                        class="access-delete-button text-button"
                                                        data-user-id="{{ $user['user_id'] }}"
                                                        data-username="{{ $user['username'] }}"
                                                        data-email="{{ $user['email'] }}"
                                                    >
                                                        Padam
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="10">{{ $apiError ?? 'Tiada pengguna berdaftar.' }}</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="admin-pagination access-pagination">
                            <span>Item setiap halaman: 5</span>
                            <span data-page-summary="access">1 - 5 daripada {{ $users->count() }}</span>
                            <div>
                                <button type="button" aria-label="Halaman sebelumnya" data-page-previous="access">
                                    <i data-lucide="chevron-left"></i>
                                </button>
                                <button type="button" aria-label="Halaman seterusnya" data-page-next="access">
                                    <i data-lucide="chevron-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <div id="accessEditModal" class="access-modal" aria-hidden="true">
        <div class="access-modal-backdrop" data-close-access-modal></div>

        <section class="access-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="accessModalTitle">
            <div class="access-modal-header">
                <div>
                    <p class="text-badge">Kawalan Akses</p>
                    <h2 id="accessModalTitle" class="text-section-title">Kemaskini Maklumat Pengguna</h2>
                </div>

                <button type="button" class="access-modal-close" aria-label="Tutup" data-close-access-modal>
                    <i data-lucide="x"></i>
                </button>
            </div>

            <form class="access-modal-form">
                <div class="access-form-section">
                    <h3 class="text-card-title">Maklumat Akaun</h3>

                    <div class="access-form-grid two">
                        <label class="access-field">
                            <span class="text-label">Nama Pengguna</span>
                            <input id="editUsername" class="text-input" type="text" value="Admin" required>
                        </label>

                        <label class="access-field">
                            <span class="text-label">Jenis Pengguna</span>
                            <select id="editRole" class="text-input">
                                <option value="admin_department">Jabatan Admin Penguatkuasa</option>
                                <option value="authority">Pengguna Modul</option>
                                <option value="visitor">Pelawat</option>
                            </select>
                        </label>

                        <label class="access-field">
                            <span class="text-label">Kata Laluan</span>
                            <input id="editPassword" class="text-input" type="password" placeholder="Kata laluan baharu">
                        </label>

                        <label class="access-field">
                            <span class="text-label">Taip Semula Kata Laluan</span>
                            <input id="editPasswordConfirm" class="text-input" type="password" placeholder="Taip semula kata laluan">
                        </label>
                    </div>
                </div>

                <div class="access-form-section">
                    <h3 class="text-card-title">Maklumat Peribadi</h3>

                    <div class="access-form-grid">
                        <label class="access-field full">
                            <span class="text-label">Nama</span>
                            <input id="editName" class="text-input" type="text" value="Admin MDBG" required>
                        </label>

                        <label class="access-field">
                            <span class="text-label">No. Telefon</span>
                            <input id="editPhone" class="text-input" type="text" value="N/A">
                        </label>

                        <label class="access-field">
                            <span class="text-label">Emel</span>
                            <input id="editEmail" class="text-input" type="email" value="adminMDBG4@gmail.com" required>
                        </label>

                        <label class="access-field full">
                            <span class="text-label">Jabatan</span>
                            <select id="editDepartment" class="text-input">
                                @foreach ($departments as $department)
                                    <option value="{{ $department['department_id'] ?? $department['id'] ?? '' }}">{{ $department['department_name'] ?? $department['name'] ?? 'Jabatan' }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                </div>

                <div class="access-form-section">
                    <h3 class="text-card-title">Pilihan Modul</h3>

                    <div class="module-check-grid">
                        <label><input type="checkbox" data-module-index="5"> <span>EIS MDBG</span></label>
                        <label><input type="checkbox" data-module-index="4"> <span>eMarris</span></label>
                        <label><input type="checkbox" data-module-index="1"> <span>Smart Facility</span></label>
                        <label><input type="checkbox" data-module-index="0"> <span>Smart Assessment</span></label>
                        <label><input type="checkbox" data-module-index="3"> <span>Smart License</span></label>
                        <label><input type="checkbox" data-module-index="2"> <span>Drone Data Management</span></label>
                    </div>
                </div>

                <div class="access-modal-actions">
                    <button type="button" class="secondary text-button" data-close-access-modal>Batal</button>
                    <button id="accessModalSubmit" type="submit" class="primary text-button">Hantar</button>
                </div>
            </form>
        </section>
    </div>

    <div id="accessDeleteModal" class="access-delete-modal" aria-hidden="true">
        <div class="access-delete-backdrop" data-close-delete-modal></div>

        <section class="access-delete-dialog" role="dialog" aria-modal="true" aria-labelledby="accessDeleteTitle">
            <div class="access-delete-icon">
                <i data-lucide="info"></i>
            </div>

            <h2 id="accessDeleteTitle" class="text-card-title">Padam item ini?</h2>
            <p class="text-description">
                Adakah anda pasti mahu memadam <span id="deleteUserName">pengguna ini</span>?
                <br>
                Tindakan ini tidak boleh dibatalkan.
            </p>

            <div class="access-delete-actions">
                <button type="button" class="access-delete-cancel text-button" data-close-delete-modal>Batal</button>
                <button type="button" id="confirmAccessDelete" class="access-delete-confirm text-button">Padam</button>
            </div>
        </section>
    </div>

    <script>
        lucide.createIcons();

        window.adminPeriodStats = @json($auditPeriodStats ?? []);
        window.adminUserTotal = {{ (int) $users->count() }};

        function updateClock() {
            const now = new Date();
            document.getElementById('live-clock').textContent = now.toLocaleString('en-MY', {
                dateStyle: 'medium',
                timeStyle: 'short'
            });
        }

        updateClock();
        setInterval(updateClock, 30000);

        function formatAdminNumber(value) {
            return Number(value || 0).toLocaleString('en-US');
        }

        function applyAdminPeriod(periodKey) {
            const stats = window.adminPeriodStats?.[periodKey] || window.adminPeriodStats?.today;
            if (!stats) return;

            const userTotal = Number(window.adminUserTotal || 0);
            const loginTotal = Number(stats.logins || 0);
            const series = Array.isArray(stats.series) ? stats.series : [];
            const periodLabel = stats.label || periodKey;

            document.querySelectorAll('[data-admin-period]').forEach((button) => {
                button.classList.toggle('is-active', button.getAttribute('data-admin-period') === periodKey);
            });

            const loginCount = document.querySelector('[data-period-login-count]');
            const activityCount = document.querySelector('[data-period-activity-count]');
            const breakdownCount = document.querySelector('[data-period-breakdown-count]');
            const loginHint = document.querySelector('[data-period-login-hint]');
            const activityHint = document.querySelector('[data-period-activity-hint]');
            const chartTitle = document.querySelector('[data-period-chart-title]');
            const breakdownLabel = document.querySelector('[data-period-breakdown-label]');
            const insight = document.querySelector('[data-period-insight]');

            if (loginCount) loginCount.textContent = formatAdminNumber(loginTotal);
            if (activityCount) activityCount.textContent = formatAdminNumber(loginTotal);
            if (breakdownCount) breakdownCount.textContent = formatAdminNumber(loginTotal);
            if (loginHint) loginHint.textContent = `Tempoh: ${periodLabel}`;
            if (activityHint) activityHint.textContent = `Rekod dalam tempoh ${periodLabel.toLowerCase()}`;
            if (chartTitle) chartTitle.textContent = `Log Masuk — ${periodLabel}`;
            if (breakdownLabel) breakdownLabel.textContent = `Rekod Aktiviti (${periodLabel})`;
            if (insight) {
                insight.textContent = `Tempoh ${periodLabel}: ${formatAdminNumber(loginTotal)} log masuk (tanpa akaun warm-cache/superadmin).`;
            }

            const combined = Math.max(1, loginTotal + userTotal);
            const auditPct = Math.round((loginTotal / combined) * 1000) / 10;
            const userPct = Math.round((userTotal / combined) * 1000) / 10;
            const breakdownBar = document.querySelector('[data-period-breakdown-bar]');
            const userBar = document.querySelector('[data-period-user-bar]');
            if (breakdownBar) breakdownBar.style.width = `${auditPct}%`;
            if (userBar) userBar.style.width = `${userPct}%`;

            const maxValue = Math.max(1, ...series.map((item) => Number(item.value || 0)), periodKey === 'all' ? userTotal : 0);
            const scale = document.querySelector('[data-period-chart-scale]');
            if (scale) {
                scale.innerHTML = `
                    <span>${formatAdminNumber(maxValue)}</span>
                    <span>${formatAdminNumber(Math.round(maxValue * 0.75))}</span>
                    <span>${formatAdminNumber(Math.round(maxValue * 0.50))}</span>
                    <span>${formatAdminNumber(Math.round(maxValue * 0.25))}</span>
                    <span>0</span>
                `;
            }

            const bars = document.querySelector('[data-period-chart-bars]');
            if (!bars) return;

            const compact = series.length > 16;
            bars.classList.toggle('is-compact', compact);
            bars.innerHTML = '<div class="chart-row-lines"></div>' + series.map((item) => {
                const value = Number(item.value || 0);
                const height = Math.max(value > 0 ? 6 : 0, (value / maxValue) * 100);
                return `
                    <div class="chart-month">
                        <div class="bar-pair">
                            <span class="login-bar" title="${formatAdminNumber(value)}" style="height: ${height}%;">
                                ${!compact && value > 0 ? `<b>${formatAdminNumber(value)}</b>` : ''}
                            </span>
                        </div>
                        <small title="${item.label || ''}">${item.label || '-'}</small>
                    </div>
                `;
            }).join('');

            // Keep register comparison visible on all-time view as an extra bar.
            if (periodKey === 'all' && userTotal > 0) {
                const registerHeight = Math.max(6, (userTotal / maxValue) * 100);
                bars.insertAdjacentHTML('beforeend', `
                    <div class="chart-month">
                        <div class="bar-pair">
                            <span class="register-bar" title="${formatAdminNumber(userTotal)}" style="height: ${registerHeight}%;">
                                <b>${formatAdminNumber(userTotal)}</b>
                            </span>
                        </div>
                        <small>Daftar</small>
                    </div>
                `);
            }
        }

        document.querySelectorAll('[data-admin-period]').forEach((button) => {
            button.addEventListener('click', () => {
                applyAdminPeriod(button.getAttribute('data-admin-period') || 'today');
            });
        });

        applyAdminPeriod('today');

        const profileButton = document.getElementById('profileButton');
        const profileDropdown = document.getElementById('profileDropdown');

        profileButton.addEventListener('click', function(e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('show');
        });

        document.addEventListener('click', function() {
            profileDropdown.classList.remove('show');
        });

        const menuItems = document.querySelectorAll('[data-admin-section]');
        const panels = document.querySelectorAll('[data-admin-panel]');
        const sidebarToggles = document.querySelectorAll('[data-sidebar-toggle]');
        const sidebarClose = document.querySelector('[data-sidebar-close]');

        function initialiseTablePager(name) {
            const body = document.querySelector(`[data-table-body="${name}"]`);
            if (!body) return;

            const allRows = Array.from(body.querySelectorAll('tr'));
            const search = document.querySelector(`[data-table-search="${name}"]`);
            const previous = document.querySelector(`[data-page-previous="${name}"]`);
            const next = document.querySelector(`[data-page-next="${name}"]`);
            const summary = document.querySelector(`[data-page-summary="${name}"]`);
            const pageNumber = document.querySelector(`[data-page-number="${name}"]`);
            const pageSize = 5;
            let page = 0;

            function render() {
                const query = (search?.value || '').trim().toLowerCase();
                const rows = allRows.filter((row) => row.textContent.toLowerCase().includes(query));
                const pages = Math.max(1, Math.ceil(rows.length / pageSize));
                page = Math.min(page, pages - 1);
                allRows.forEach((row) => row.hidden = true);
                rows.slice(page * pageSize, (page + 1) * pageSize).forEach((row) => row.hidden = false);

                const start = rows.length ? page * pageSize + 1 : 0;
                const end = Math.min((page + 1) * pageSize, rows.length);
                if (summary) summary.textContent = `${start}-${end} daripada ${rows.length}`;
                if (pageNumber) pageNumber.textContent = `${page + 1} / ${pages}`;
                if (previous) previous.disabled = page === 0;
                if (next) next.disabled = page >= pages - 1;
            }

            search?.addEventListener('input', () => { page = 0; render(); });
            previous?.addEventListener('click', () => { if (page > 0) page--; render(); });
            next?.addEventListener('click', () => { page++; render(); });
            render();
        }

        initialiseTablePager('audit');
        initialiseTablePager('access');

        function setSidebarToggleState(isActive) {
            sidebarToggles.forEach((button) => {
                button.setAttribute('aria-expanded', isActive ? 'true' : 'false');
            });
        }

        menuItems.forEach((item) => {
            item.addEventListener('click', () => {
                const section = item.dataset.adminSection;

                menuItems.forEach((menuItem) => menuItem.classList.remove('active'));
                panels.forEach((panel) => panel.classList.remove('active'));

                item.classList.add('active');
                document.querySelector(`[data-admin-panel="${section}"]`)?.classList.add('active');

                if (window.matchMedia('(max-width: 820px)').matches) {
                    document.body.classList.remove('admin-sidebar-open');
                    setSidebarToggleState(false);
                }
            });
        });

        sidebarToggles.forEach((button) => {
            button.addEventListener('click', () => {
                const isMobile = window.matchMedia('(max-width: 820px)').matches;
                const className = isMobile ? 'admin-sidebar-open' : 'admin-sidebar-collapsed';
                const isActive = document.body.classList.toggle(className);

                setSidebarToggleState(isActive);
            });
        });

        sidebarClose?.addEventListener('click', () => {
            document.body.classList.remove('admin-sidebar-open');
            setSidebarToggleState(false);
        });

        const accessModal = document.getElementById('accessEditModal');
        const accessAddButton = document.getElementById('accessAddButton');
        const accessModalTitle = document.getElementById('accessModalTitle');
        const accessModalSubmit = document.getElementById('accessModalSubmit');
        const editButtons = document.querySelectorAll('.access-edit-button');
        const closeModalButtons = document.querySelectorAll('[data-close-access-modal]');
        const moduleChecks = document.querySelectorAll('[data-module-index]');
        const deleteModal = document.getElementById('accessDeleteModal');
        const deleteButtons = document.querySelectorAll('.access-delete-button');
        const closeDeleteButtons = document.querySelectorAll('[data-close-delete-modal]');
        const deleteUserName = document.getElementById('deleteUserName');
        const confirmAccessDelete = document.getElementById('confirmAccessDelete');
        let deletingUser = null;
        let editingUserId = null;
        function openAccessModal(button) {
            const accessValues = (button.dataset.access || '').split(',');

            accessModalTitle.textContent = 'Kemaskini Maklumat Pengguna';
            accessModalSubmit.textContent = 'Hantar';
            editingUserId = button.dataset.userId || null;
            document.getElementById('editUsername').value = button.dataset.username || '';
            document.getElementById('editName').value = button.dataset.name || '';
            document.getElementById('editEmail').value = button.dataset.email || '';
            document.getElementById('editPhone').value = button.dataset.phone || '';
            document.getElementById('editRole').value = button.dataset.role || 'authority';
            document.getElementById('editDepartment').value = button.dataset.department || '';
            document.getElementById('editPassword').value = '';
            document.getElementById('editPasswordConfirm').value = '';

            moduleChecks.forEach((checkbox) => {
                checkbox.checked = accessValues[Number(checkbox.dataset.moduleIndex)] === '1';
            });

            accessModal.classList.add('show');
            accessModal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('modal-open');
        }

        function openAddAccessModal() {
            editingUserId = null;
            accessModalTitle.textContent = 'Tambah Senarai Pengguna';
            accessModalSubmit.textContent = 'Hantar';
            document.getElementById('editUsername').value = '';
            document.getElementById('editName').value = '';
            document.getElementById('editEmail').value = '';
            document.getElementById('editPhone').value = '';
            document.getElementById('editRole').value = 'authority';
            document.getElementById('editDepartment').value = document.getElementById('editDepartment').options[0]?.value || '';
            document.getElementById('editPassword').value = '';
            document.getElementById('editPasswordConfirm').value = '';

            moduleChecks.forEach((checkbox) => {
                checkbox.checked = false;
            });

            accessModal.classList.add('show');
            accessModal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('modal-open');
            document.getElementById('editUsername').focus();
        }

        function closeAccessModal() {
            accessModal.classList.remove('show');
            accessModal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('modal-open');
        }

        accessAddButton.addEventListener('click', openAddAccessModal);

        editButtons.forEach((button) => {
            button.addEventListener('click', () => openAccessModal(button));
        });

        closeModalButtons.forEach((button) => {
            button.addEventListener('click', closeAccessModal);
        });

        document.querySelector('.access-modal-form').addEventListener('submit', async function(e) {
            e.preventDefault();

            const moduleValues = Array.from(moduleChecks).reduce((result, checkbox) => {
                const keys = ['assessment', 'facility', 'drone', 'license', 'marris', 'eis'];
                result[keys[Number(checkbox.dataset.moduleIndex)]] = checkbox.checked;
                return result;
            }, {});

            const headers = {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            };

            accessModalSubmit.disabled = true;
            try {
                if (!editingUserId) {
                    const password = document.getElementById('editPassword').value;
                    const passwordConfirm = document.getElementById('editPasswordConfirm').value;
                    if (!password) {
                        throw new Error('Sila isi kata laluan untuk pengguna baharu.');
                    }
                    if (password !== passwordConfirm) {
                        throw new Error('Kata laluan dan taip semula kata laluan tidak sepadan.');
                    }

                    const response = await fetch(@json(url('/admin/access')), {
                        method: 'POST',
                        headers,
                        body: JSON.stringify({
                            username: document.getElementById('editUsername').value.trim(),
                            name: document.getElementById('editName').value.trim(),
                            email: document.getElementById('editEmail').value.trim(),
                            phone: document.getElementById('editPhone').value.trim(),
                            password,
                            password_confirmation: passwordConfirm,
                            department_id: document.getElementById('editDepartment').value,
                            category: document.getElementById('editRole').value,
                            ...moduleValues,
                        }),
                    });
                    const payload = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        throw new Error(payload.message || payload.error || 'Gagal menambah pengguna.');
                    }
                    window.location.reload();
                    return;
                }

                const response = await fetch(`{{ url('/admin/access') }}/${editingUserId}`, {
                    method: 'PUT',
                    headers,
                    body: JSON.stringify(moduleValues),
                });
                if (!response.ok) throw new Error('Kemas kini akses gagal');
                window.location.reload();
            } catch (error) {
                alert(error.message);
            } finally {
                accessModalSubmit.disabled = false;
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && accessModal.classList.contains('show')) {
                closeAccessModal();
            }
        });

        function openDeleteModal(button) {
            deletingUser = {
                user_id: button.dataset.userId || null,
                username: button.dataset.username || '',
                email: button.dataset.email || '',
            };
            deleteUserName.textContent = deletingUser.username || deletingUser.email || 'pengguna ini';
            deleteModal.classList.add('show');
            deleteModal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('modal-open');
        }

        function closeDeleteModal() {
            deleteModal.classList.remove('show');
            deleteModal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('modal-open');
            deletingUser = null;
        }

        deleteButtons.forEach((button) => {
            button.addEventListener('click', () => openDeleteModal(button));
        });

        closeDeleteButtons.forEach((button) => {
            button.addEventListener('click', closeDeleteModal);
        });

        confirmAccessDelete.addEventListener('click', async () => {
            const email = String(deletingUser?.email || '').trim();
            if (!email || email.toUpperCase() === 'N/A') {
                alert('Emel pengguna tidak sah. Tidak dapat memadam.');
                return;
            }

            confirmAccessDelete.disabled = true;
            try {
                const response = await fetch(@json(url('/admin/access/delete')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        email,
                        user_id: deletingUser.user_id,
                        username: deletingUser.username,
                    }),
                });
                const payload = await response.json().catch(() => ({}));
                if (!response.ok) {
                    throw new Error(payload.message || payload.error || 'Gagal memadam pengguna.');
                }
                window.location.reload();
            } catch (error) {
                alert(error.message);
            } finally {
                confirmAccessDelete.disabled = false;
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && deleteModal.classList.contains('show')) {
                closeDeleteModal();
            }
        });

    </script>
</body>
</html>

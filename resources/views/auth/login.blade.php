<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    @include('partials.lock-page-zoom')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>MDBGIS Pro · Selamat Datang</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
@vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html,
        body {
            margin: 0;
            min-height: 100%;
            background: #050B18;
        }

        body {
            font-family: Inter, ui-sans-serif, system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        input.login-field:-webkit-autofill,
        input.login-field:-webkit-autofill:hover,
        input.login-field:-webkit-autofill:focus,
        input.login-field:-webkit-autofill:active {
            -webkit-text-fill-color: #fff !important;
            caret-color: #fff;
            transition: background-color 999999s ease-in-out 0s;
            box-shadow: 0 0 0 1000px rgba(255, 255, 255, .04) inset !important;
        }

        input.login-field {
            background-color: transparent !important;
        }

        .login-field-wrap.is-active {
            border-color: #4F8DFF;
            box-shadow: 0 0 0 4px rgba(79, 141, 255, .15);
        }
    </style>
</head>
<body>
    <div class="min-h-screen w-full bg-[#050B18] text-white font-body relative overflow-hidden">
        <div class="pointer-events-none absolute -top-40 -left-40 h-[520px] w-[520px] rounded-full bg-[#1E5AAF]/25 blur-[120px]"></div>
        <div class="pointer-events-none absolute top-1/2 -right-40 h-[480px] w-[480px] rounded-full bg-[#F4B942]/10 blur-[120px]"></div>

        <div class="relative z-10 grid min-h-screen grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.15fr)]">
            <div class="flex flex-col justify-between px-6 py-8 sm:px-10 lg:px-16 lg:py-10">
                <div class="flex items-center justify-between">
                    <a href="/" class="flex items-center gap-3" data-testid="brand-logo" aria-label="MDBGIS Pro home">
                        <div class="flex h-11 w-11 items-center justify-center overflow-hidden rounded-xl bg-white shadow-lg shadow-[#2E7DFF]/30 ring-1 ring-white/10">
                            <img src="{{ asset('images/logo.png') }}" alt="" class="h-full w-full object-contain p-1">
                        </div>
                        <div class="leading-tight">
                            <div class="font-display text-xl tracking-tight">
                                MDBGIS <span style="color: #4F8DFF;">Pro</span>
                            </div>
                            <div data-i18n="ministry" class="text-[11px] uppercase tracking-[0.18em] text-white/50">Portal Pihak Berkuasa Tempatan</div>
                        </div>
                    </a>

                    <div role="tablist" aria-label="language" class="flex items-center rounded-full border border-white/10 bg-white/5 p-1 backdrop-blur-md" data-testid="language-toggle">
                        <button type="button" role="tab" aria-selected="true" data-lang="ms" data-testid="lang-ms" class="relative px-3.5 py-1 text-xs font-medium tracking-wide transition-colors rounded-full bg-white text-[#050B18]">BM</button>
                        <button type="button" role="tab" aria-selected="false" data-lang="en" data-testid="lang-en" class="relative px-3.5 py-1 text-xs font-medium tracking-wide transition-colors rounded-full text-white/60 hover:text-white">EN</button>
                    </div>
                </div>

                <div class="mx-auto w-full max-w-md py-10">
                    <div class="mb-8 animate-[fadeUp_0.6s_ease-out]">
                        <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[11px] font-medium tracking-wide text-white/70 backdrop-blur">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 shadow-[0_0_8px_#34d399]"></span>
                            <span data-i18n="tag">Sistem Pengurusan Bandar Pintar</span>
                        </div>
                        <h1 class="font-display text-[42px] leading-[1.05] tracking-tight sm:text-[52px]">
                            <span data-i18n="welcome">Selamat Datang</span><span style="color: #F4B942;">.</span>
                        </h1>
                        <p data-i18n="subtitle" class="mt-3 text-sm text-white/60 sm:text-[15px]">Sila log masuk untuk meneruskan ke portal pentadbir.</p>
                    </div>

                    @if (session('status'))
                        <div class="mb-5 rounded-lg border border-emerald-400/30 bg-emerald-500/10 px-3.5 py-2.5 text-[13px] text-emerald-200">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-5 rounded-lg border border-amber-400/30 bg-amber-500/10 px-3.5 py-2.5 text-[13px] text-amber-200">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div data-testid="login-error" class="mb-5 rounded-lg border border-amber-400/30 bg-amber-500/10 px-3.5 py-2.5 text-[13px] text-amber-200">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-5" data-testid="login-form">
                        @csrf

                        <div>
                            <label for="email" class="mb-1.5 block text-xs font-medium uppercase tracking-[0.14em] text-white/50">
                                <span data-i18n="emailLabel">E-mel Rasmi</span>
                            </label>
                            <div class="login-field-wrap group relative rounded-xl border border-white/10 bg-white/[0.04] backdrop-blur transition-all hover:border-white/20 focus-within:border-[#4F8DFF] focus-within:shadow-[0_0_0_4px_rgba(79,141,255,0.15)]">
                                <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-white/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                </svg>
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="Masukkan e-mel rasmi"
                                    autocomplete="email"
                                    data-testid="email-input"
                                    class="login-field w-full bg-transparent py-3.5 pl-11 pr-4 text-[15px] text-white placeholder:text-white/30 outline-none border-0 focus:border-0 focus:ring-0"
                                    required
                                >
                            </div>
                        </div>

                        <div>
                            <div class="mb-1.5 flex items-end justify-between">
                                <label for="password" class="block text-xs font-medium uppercase tracking-[0.14em] text-white/50">
                                    <span data-i18n="passwordLabel">Kata Laluan</span>
                                </label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" data-testid="forgot-password-link" class="text-xs font-medium text-[#4F8DFF] transition hover:text-white">
                                        <span data-i18n="forgot">Lupa kata laluan?</span>
                                    </a>
                                @endif
                            </div>
                            <div class="login-field-wrap group relative rounded-xl border border-white/10 bg-white/[0.04] backdrop-blur transition-all hover:border-white/20 focus-within:border-[#4F8DFF] focus-within:shadow-[0_0_0_4px_rgba(79,141,255,0.15)]">
                                <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-white/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    placeholder="Masukkan kata laluan"
                                    autocomplete="current-password"
                                    data-testid="password-input"
                                    class="login-field w-full bg-transparent py-3.5 pl-11 pr-12 text-[15px] text-white placeholder:text-white/30 outline-none border-0 focus:border-0 focus:ring-0"
                                    required
                                >
                                <button
                                    type="button"
                                    aria-label="Papar kata laluan"
                                    data-testid="toggle-password-visibility"
                                    data-password-toggle
                                    class="absolute right-3 top-1/2 -translate-y-1/2 rounded-md p-1.5 text-white/50 transition hover:bg-white/10 hover:text-white"
                                >
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <label class="flex cursor-pointer select-none items-center gap-2.5 text-sm text-white/70">
                            <span class="relative inline-flex">
                                <input
                                    id="remember_me"
                                    type="checkbox"
                                    name="remember"
                                    checked
                                    data-testid="remember-checkbox"
                                    class="peer h-4 w-4 appearance-none rounded border border-white/25 bg-white/5 transition checked:border-[#4F8DFF] checked:bg-[#4F8DFF] focus:ring-0 focus:ring-offset-0"
                                >
                                <svg class="pointer-events-none absolute inset-0 m-auto h-3 w-3 text-white opacity-0 transition peer-checked:opacity-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </span>
                            <span data-i18n="remember">Kekalkan log masuk saya</span>
                        </label>

                        <button
                            type="submit"
                            data-testid="login-submit-btn"
                            class="group relative flex w-full items-center justify-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-[#2E7DFF] via-[#3B7BFF] to-[#0E3B8C] px-6 py-3.5 text-[15px] font-semibold tracking-wide text-white shadow-lg shadow-[#2E7DFF]/25 transition-all hover:shadow-xl hover:shadow-[#2E7DFF]/40 active:scale-[0.99] disabled:opacity-70"
                        >
                            <span class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/25 to-transparent transition-transform duration-700 group-hover:translate-x-full"></span>
                            <span data-i18n="signIn">Log Masuk</span>
                            <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg>
                        </button>

                        <div class="flex items-center justify-center gap-2 pt-2 text-[11px] text-white/40">
                            <svg class="h-3.5 w-3.5 text-emerald-400/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.68-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                            <span data-i18n="secure">Sesi disulitkan hujung-ke-hujung</span>
                        </div>
                    </form>
                </div>

                <div class="flex flex-col items-start justify-between gap-2 text-xs text-white/40 sm:flex-row sm:items-center">
                    <span>&copy; {{ date('Y') }} <span data-i18n="footer">MDBGIS Pro. Hak Cipta Terpelihara.</span></span>
                    <span data-i18n="version" class="tracking-widest">v3.2 · Rasmi</span>
                </div>
            </div>

            <div class="relative hidden overflow-hidden lg:block">
                <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/Background4.png') }}');"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-[#050B18] via-[#050B18]/40 to-transparent"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-[#050B18]/90 via-transparent to-transparent"></div>
                <div class="absolute inset-0 opacity-[0.08] mix-blend-overlay" style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(90deg, #fff 1px, transparent 1px); background-size: 56px 56px;"></div>

            </div>
        </div>
    </div>

    <script>
        const copy = {
            ms: {
                ministry: 'Portal Pihak Berkuasa Tempatan',
                tag: 'Sistem Pengurusan Bandar Pintar',
                welcome: 'Selamat Datang',
                subtitle: 'Sila log masuk untuk meneruskan ke portal pentadbir.',
                emailLabel: 'E-mel Rasmi',
                passwordLabel: 'Kata Laluan',
                forgot: 'Lupa kata laluan?',
                remember: 'Kekalkan log masuk saya',
                signIn: 'Log Masuk',
                secure: 'Sesi disulitkan hujung-ke-hujung',
                footer: 'MDBGIS Pro. Hak Cipta Terpelihara.',
                version: 'v3.2 · Rasmi',
                passwordPlaceholder: 'Masukkan kata laluan',
                emailPlaceholder: 'Masukkan e-mel rasmi',
                show: 'Papar kata laluan',
                hide: 'Sembunyi kata laluan',
            },
            en: {
                ministry: 'Local Authority Portal',
                tag: 'Smart City Management System',
                welcome: 'Welcome Back',
                subtitle: 'Please sign in to continue to the administrator portal.',
                emailLabel: 'Official Email',
                passwordLabel: 'Password',
                forgot: 'Forgot password?',
                remember: 'Keep me signed in',
                signIn: 'Sign In',
                secure: 'End-to-end encrypted session',
                footer: 'MDBGIS Pro. All Rights Reserved.',
                version: 'v3.2 · Official',
                passwordPlaceholder: 'Enter your password',
                emailPlaceholder: 'Enter official email',
                show: 'Show password',
                hide: 'Hide password',
            },
        };

        let currentLang = 'ms';
        const languageButtons = document.querySelectorAll('[data-lang]');
        const fieldWrappers = document.querySelectorAll('.login-field-wrap');
        const passwordInput = document.getElementById('password');
        const emailInput = document.getElementById('email');
        const passwordToggle = document.querySelector('[data-password-toggle]');

        function applyLanguage(lang) {
            currentLang = lang;
            document.documentElement.lang = lang === 'ms' ? 'ms' : 'en';
            document.title = `MDBGIS Pro · ${copy[lang].welcome}`;

            document.querySelectorAll('[data-i18n]').forEach((node) => {
                const key = node.dataset.i18n;
                if (copy[lang][key]) {
                    node.textContent = copy[lang][key];
                }
            });

            passwordInput.placeholder = copy[lang].passwordPlaceholder;
            emailInput.placeholder = copy[lang].emailPlaceholder;
            passwordToggle.setAttribute('aria-label', passwordInput.type === 'password' ? copy[lang].show : copy[lang].hide);

            languageButtons.forEach((button) => {
                const active = button.dataset.lang === lang;
                button.setAttribute('aria-selected', active ? 'true' : 'false');
                button.classList.toggle('bg-white', active);
                button.classList.toggle('text-[#050B18]', active);
                button.classList.toggle('text-white/60', !active);
                button.classList.toggle('hover:text-white', !active);
            });
        }

        languageButtons.forEach((button) => {
            button.addEventListener('click', () => applyLanguage(button.dataset.lang));
        });

        fieldWrappers.forEach((wrapper) => {
            const field = wrapper.querySelector('.login-field');

            wrapper.addEventListener('pointerdown', () => {
                fieldWrappers.forEach((item) => item.classList.remove('is-active'));
                wrapper.classList.add('is-active');
                field?.focus();
            });

            wrapper.addEventListener('focusin', () => {
                fieldWrappers.forEach((item) => item.classList.remove('is-active'));
                wrapper.classList.add('is-active');
            });

            wrapper.addEventListener('focusout', () => {
                window.setTimeout(() => {
                    if (!wrapper.contains(document.activeElement)) {
                        wrapper.classList.remove('is-active');
                    }
                }, 0);
            });
        });

        passwordToggle?.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            passwordToggle.setAttribute('aria-label', isPassword ? copy[currentLang].hide : copy[currentLang].show);
            passwordToggle.innerHTML = isPassword
                ? '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-.722-3.25"></path><path d="M2 8a10.645 10.645 0 0 0 20 0"></path><path d="m20 15-1.726-2.05"></path><path d="m4 15 1.726-2.05"></path><path d="m9 18 .722-3.25"></path></svg>'
                : '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path><circle cx="12" cy="12" r="3"></circle></svg>';
        });

        applyLanguage('ms');
    </script>
</body>
</html>

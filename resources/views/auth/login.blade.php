<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F7F5EF]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('ui.auth.login_title') }}</title>
    <x-theme-head />
</head>
<body class="min-h-screen bg-[#F7F5EF] text-[#283B2D] antialiased flex flex-col justify-between font-sans selection:bg-[#789477] selection:text-white">

    <!-- Top Header -->
    <header class="w-full bg-[#F7F5EF]/95 border-b border-[#E5E1D6]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-xl bg-[#344B3A] flex items-center justify-center text-white shadow-xs">
                    <i data-lucide="ship" class="w-5 h-5"></i>
                </div>
                <div class="flex flex-col">
                    <span class="text-lg font-bold tracking-tight text-[#283B2D] leading-none">
                        Cargo<span class="text-[#789477]">Trace</span>
                    </span>
                    <span class="text-[9.5px] uppercase font-semibold tracking-widest text-[#858477] mt-0.5">
                        {{ strtoupper(__('ui.meta.global_platform')) }}
                    </span>
                </div>
            </a>

            <div class="flex items-center gap-3">
                <a href="{{ route('tracking.public') }}" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-[#858477] hover:text-[#344B3A] transition">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    <span>{{ __('ui.auth.track_without_login') }}</span>
                </a>
                <x-language-switcher />
            </div>
        </div>
    </header>

    <!-- Main Split Layout -->
    <main class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8 py-8">
        <div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

            <!-- Left Editorial Showcase -->
            <section class="lg:col-span-7 space-y-5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#E8EFE5] border border-[#BAC8AF] text-[11px] font-semibold text-[#344B3A]">
                    <span class="w-2 h-2 rounded-full bg-[#789477]"></span>
                    <span>{{ __('ui.auth.hero_badge') }}</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-bold text-[#283B2D] tracking-tight leading-[1.1]">
                    {{ __('ui.auth.hero_heading_1') }}<br>
                    {{ __('ui.auth.hero_heading_2') }} <span class="text-[#A58B72]">{{ __('ui.auth.hero_heading_highlight') }}</span>
                </h1>

                <p class="text-sm sm:text-base text-[#586A5C] max-w-xl leading-relaxed">
                    {{ __('ui.auth.hero_description') }}
                </p>

                <!-- Automotive Ro-Ro Photography Card -->
                <div class="relative rounded-[18px] overflow-hidden border border-[#E5E1D6] bg-[#344B3A] shadow-saas-md">
                    <img src="{{ asset('images/dashboard-hero-roro.jpg') }}"
                         onerror="this.src='{{ asset('images/port-hub-crane.jpg') }}'"
                         alt="CargoTrace International Ro-Ro Vessel"
                         class="w-full h-64 sm:h-72 object-cover opacity-90">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#283B2D] via-[#283B2D]/25 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 right-4 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2 bg-white/95 backdrop-blur-xs px-3.5 py-2 rounded-xl border border-[#E5E1D6]">
                            <span class="w-2 h-2 rounded-full bg-[#789477]"></span>
                            <span class="text-[11px] font-semibold text-[#283B2D]">{{ __('ui.auth.plane_badge') }}</span>
                        </div>
                        <div class="flex items-center gap-2 bg-[#344B3A]/95 text-white px-3.5 py-2 rounded-xl border border-[#BAC8AF]/30">
                            <span class="w-2 h-2 rounded-full bg-[#D8C5AD]"></span>
                            <span class="text-[11px] font-semibold">{{ __('ui.auth.pallet_badge') }}</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Right Login Card -->
            <section class="lg:col-span-5 flex flex-col items-center">
                <div class="w-full max-w-md bg-white rounded-[18px] border border-[#E5E1D6] shadow-saas-md p-6 sm:p-8">
                    <div class="text-center mb-6">
                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#344B3A] text-white mb-3.5 shadow-xs">
                            <i data-lucide="truck" class="w-6 h-6"></i>
                        </div>
                        <h2 class="text-xl font-bold text-[#283B2D] tracking-tight">
                            {{ __('ui.auth.card_title_prefix') }} <span class="text-[#789477]">CargoTrace</span>
                        </h2>
                        <p class="text-xs text-[#858477] mt-1">
                            {{ __('ui.auth.card_subtitle') }}
                        </p>
                    </div>

                    @if(session('success'))
                        <div class="mb-4 flex items-start gap-2.5 rounded-xl bg-[#E8EFE5] border border-[#BAC8AF] p-3 text-xs text-[#283B2D]">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-[#344B3A] shrink-0 mt-0.5"></i>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                    @endif
                    @if(session('info'))
                        <div class="mb-4 flex items-start gap-2.5 rounded-xl bg-[#6F91A7]/12 border border-[#6F91A7]/35 p-3 text-xs text-[#283B2D]">
                            <i data-lucide="info" class="w-4 h-4 text-[#4E7187] shrink-0 mt-0.5"></i>
                            <span class="font-medium">{{ session('info') }}</span>
                        </div>
                    @endif
                    @if(session('error') || (isset($errors) && $errors->any()))
                        <div class="mb-4 flex items-start gap-2.5 rounded-xl bg-[#F6E6E3] border border-[#C77C70]/50 p-3 text-xs text-[#A45549]">
                            <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 mt-0.5"></i>
                            <span class="font-medium">{{ session('error') ?? $errors->first() }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="email" class="block text-xs font-semibold text-[#283B2D] mb-1.5">{{ __('ui.auth.email_label') }}</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#858477]">
                                    <i data-lucide="mail" class="w-4 h-4"></i>
                                </span>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                                       class="w-full pl-10 pr-3.5 py-2.5 bg-[#F7F5EF] focus:bg-white text-[#283B2D] text-sm rounded-xl border border-[#E5E1D6] placeholder-[#A5A497] focus:outline-none focus:border-[#789477] focus:ring-2 focus:ring-[#789477]/20 transition"
                                       placeholder="{{ __('ui.auth.email_placeholder') }}">
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="password" class="block text-xs font-semibold text-[#283B2D]">{{ __('ui.auth.password_label') }}</label>
                                <span class="text-[10px] text-[#6E5945] font-semibold bg-[#EFE5D8] px-2 py-0.5 rounded-md border border-[#D8C5AD]">
                                    {{ __('ui.auth.demo_password_hint') }} <span class="font-mono">password</span>
                                </span>
                            </div>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#858477]">
                                    <i data-lucide="lock" class="w-4 h-4"></i>
                                </span>
                                <input type="password" id="password" name="password" required autocomplete="current-password"
                                       class="w-full pl-10 pr-10 py-2.5 bg-[#F7F5EF] focus:bg-white text-[#283B2D] text-sm rounded-xl border border-[#E5E1D6] placeholder-[#A5A497] focus:outline-none focus:border-[#789477] focus:ring-2 focus:ring-[#789477]/20 transition"
                                       placeholder="{{ __('ui.auth.password_placeholder') }}">
                                <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 flex items-center pr-3 text-[#858477] hover:text-[#283B2D] cursor-pointer" aria-label="{{ __('ui.auth.toggle_password_aria') }}">
                                    <i id="eyeIcon" data-lucide="eye" class="w-4 h-4"></i>
                                    <i id="eyeSlashIcon" data-lucide="eye-off" class="w-4 h-4 hidden"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-xs">
                            <label class="flex items-center gap-2 cursor-pointer text-[#858477] hover:text-[#283B2D]">
                                <input type="checkbox" name="remember" class="w-4 h-4 rounded border-[#E5E1D6] text-[#344B3A] focus:ring-[#789477]/20">
                                <span>{{ __('ui.auth.remember_me') }}</span>
                            </label>
                            <a href="{{ route('tracking.public') }}" class="font-semibold text-[#A58B72] hover:text-[#344B3A] flex items-center gap-1 transition">
                                <span>{{ __('ui.auth.track_without_login') }}</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>

                        <button type="submit" class="w-full py-2.5 px-4 bg-[#344B3A] hover:bg-[#405747] text-white rounded-xl font-semibold text-sm shadow-xs transition flex items-center justify-center gap-2 cursor-pointer">
                            <span>{{ __('ui.auth.sign_in_btn') }}</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </form>

                    <!-- Demo Accounts -->
                    <div class="relative my-5">
                        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-[#E5E1D6]"></div></div>
                        <div class="relative flex justify-center text-[10px] uppercase tracking-wider text-[#858477] font-semibold">
                            <span class="bg-white px-2.5">{{ __('ui.auth.quick_demo_divider') }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" onclick="fillDemoCredentials('admin@cargotrace.test', 'password', 'admin')" id="demo-admin-btn"
                                class="demo-role-btn relative flex flex-col items-center justify-center p-2.5 rounded-xl bg-[#F7F5EF] hover:bg-[#E8EFE5] border border-[#E5E1D6] hover:border-[#789477] transition cursor-pointer">
                            <span class="active-badge absolute -top-1.5 -right-1.5 hidden w-4 h-4 bg-[#344B3A] text-white rounded-full text-[9px] font-bold flex items-center justify-center">✓</span>
                            <i data-lucide="shield-check" class="w-4 h-4 text-[#344B3A] mb-1"></i>
                            <span class="text-xs font-semibold text-[#283B2D]">Admin</span>
                            <span class="text-[9px] text-[#858477]">{{ __('ui.auth.demo_admin_sub') }}</span>
                        </button>
                        <button type="button" onclick="fillDemoCredentials('operator@cargotrace.test', 'password', 'operator')" id="demo-operator-btn"
                                class="demo-role-btn relative flex flex-col items-center justify-center p-2.5 rounded-xl bg-[#F7F5EF] hover:bg-[#E8EFE5] border border-[#E5E1D6] hover:border-[#789477] transition cursor-pointer">
                            <span class="active-badge absolute -top-1.5 -right-1.5 hidden w-4 h-4 bg-[#344B3A] text-white rounded-full text-[9px] font-bold flex items-center justify-center">✓</span>
                            <i data-lucide="route" class="w-4 h-4 text-[#789477] mb-1"></i>
                            <span class="text-xs font-semibold text-[#283B2D]">Operator</span>
                            <span class="text-[9px] text-[#858477]">{{ __('ui.auth.demo_operator_sub') }}</span>
                        </button>
                        <button type="button" onclick="fillDemoCredentials('customer@cargotrace.test', 'password', 'customer')" id="demo-customer-btn"
                                class="demo-role-btn relative flex flex-col items-center justify-center p-2.5 rounded-xl bg-[#F7F5EF] hover:bg-[#E8EFE5] border border-[#E5E1D6] hover:border-[#789477] transition cursor-pointer">
                            <span class="active-badge absolute -top-1.5 -right-1.5 hidden w-4 h-4 bg-[#344B3A] text-white rounded-full text-[9px] font-bold flex items-center justify-center">✓</span>
                            <i data-lucide="package" class="w-4 h-4 text-[#A58B72] mb-1"></i>
                            <span class="text-xs font-semibold text-[#283B2D]">{{ __('ui.roles.customer') }}</span>
                            <span class="text-[9px] text-[#858477]">{{ __('ui.auth.demo_customer_sub') }}</span>
                        </button>
                    </div>

                    <div id="demo-indicator-bar" class="hidden mt-3 p-2.5 rounded-xl bg-[#E8EFE5] border border-[#BAC8AF] text-[11px] text-[#283B2D]">
                        <span id="demo-indicator-text"></span>
                    </div>

                    <div class="text-center mt-5 pt-4 border-t border-[#E5E1D6] text-xs text-[#858477]">
                        {{ __('ui.auth.no_account') }}
                        <a href="{{ route('register') }}" class="text-[#A58B72] font-semibold hover:text-[#344B3A] ml-1 transition">
                            {{ __('ui.auth.register_here') }}
                        </a>
                    </div>
                </div>

                <div class="mt-4 text-center text-[11px] text-[#858477] flex items-center justify-center gap-1.5">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#789477]"></i>
                    <span>{{ __('ui.auth.tls_security') }}</span>
                </div>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-[#F7F5EF] border-t border-[#E5E1D6] py-3.5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between text-[11px] text-[#858477] gap-2">
            <div>&copy; {{ date('Y') }} CargoTrace Global Logistics. {{ __('ui.footer.all_rights') }}</div>
            <div class="flex items-center gap-3 font-medium">
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#789477]"></span>
                    <span>{{ __('ui.footer.system_operational') }}</span>
                </span>
                <span>&bull;</span>
                <a href="{{ route('tracking.public') }}" class="hover:text-[#344B3A] transition">{{ __('ui.footer.public_tracking') }}</a>
            </div>
        </div>
    </footer>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const eye = document.getElementById('eyeIcon');
            const slash = document.getElementById('eyeSlashIcon');
            if (input.type === 'password') {
                input.type = 'text';
                eye?.classList.add('hidden');
                slash?.classList.remove('hidden');
            } else {
                input.type = 'password';
                eye?.classList.remove('hidden');
                slash?.classList.add('hidden');
            }
        }

        function fillDemoCredentials(email, password, role) {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const indicatorBar = document.getElementById('demo-indicator-bar');
            const indicatorText = document.getElementById('demo-indicator-text');

            if (emailInput && passwordInput) {
                emailInput.value = email;
                passwordInput.value = password;
            }

            document.querySelectorAll('.demo-role-btn').forEach(btn => {
                btn.classList.remove('border-[#789477]', 'bg-[#E8EFE5]', 'ring-2', 'ring-[#789477]/20');
                btn.classList.add('border-[#E5E1D6]', 'bg-[#F7F5EF]');
                btn.querySelector('.active-badge')?.classList.add('hidden');
            });

            const activeBtn = document.getElementById('demo-' + role + '-btn');
            if (activeBtn) {
                activeBtn.classList.remove('border-[#E5E1D6]', 'bg-[#F7F5EF]');
                activeBtn.classList.add('border-[#789477]', 'bg-[#E8EFE5]', 'ring-2', 'ring-[#789477]/20');
                activeBtn.querySelector('.active-badge')?.classList.remove('hidden');
            }

            if (indicatorBar && indicatorText) {
                indicatorBar.classList.remove('hidden');
                const roleName = role.charAt(0).toUpperCase() + role.slice(1);
                indicatorText.innerHTML = `${@json(__('ui.auth.demo_filled_prefix'))} <strong>${roleName}</strong> (${email}) ${@json(__('ui.auth.demo_filled_suffix'))} <strong>"${@json(__('ui.auth.sign_in_btn'))}"</strong>.`;
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) lucide.createIcons();
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            if (emailInput && passwordInput && !emailInput.value.trim() && !passwordInput.value.trim()) {
                fillDemoCredentials('admin@cargotrace.test', 'password', 'admin');
            }
        });
    </script>
</body>
</html>

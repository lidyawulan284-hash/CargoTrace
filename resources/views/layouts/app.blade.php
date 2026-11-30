<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="min-h-full bg-[#F7F5EF]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CargoTrace') &mdash; {{ __('ui.meta.app_tagline') }}</title>

    <x-theme-head />

    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="text-[#283B2D] antialiased min-h-screen bg-[#F7F5EF] font-sans flex flex-col selection:bg-[#789477] selection:text-white overflow-x-hidden">

    <div class="flex min-h-screen w-full">

        <!-- Fixed Vertical Dark Forest Sidebar -->
        <x-sidebar />

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 bg-[#F7F5EF]">

            <!-- Clean Ivory Top Navigation -->
            <x-topbar />

            <!-- Toast Flash Notifications -->
            @if(session('success') || session('warning') || session('info') || session('error') || (isset($errors) && $errors->any()))
                <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-7 pt-4 w-full space-y-2.5">
                    @if(session('success'))
                        <div class="bg-white border border-[#789477]/35 border-l-4 border-l-[#789477] p-3.5 rounded-2xl shadow-saas flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 text-[#283B2D] text-xs sm:text-sm">
                                <div class="w-7 h-7 rounded-full bg-[#E8EFE5] text-[#344B3A] flex items-center justify-center shrink-0">
                                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                                </div>
                                <span class="font-medium">{{ session('success') }}</span>
                            </div>
                            <button type="button" onclick="this.parentElement.remove()" class="text-[#858477] hover:text-[#283B2D] transition cursor-pointer">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>
                    @endif

                    @if(session('info'))
                        <div class="bg-white border border-[#6F91A7]/35 border-l-4 border-l-[#6F91A7] p-3.5 rounded-2xl shadow-saas flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 text-[#283B2D] text-xs sm:text-sm">
                                <div class="w-7 h-7 rounded-full bg-[#6F91A7]/15 text-[#4E7187] flex items-center justify-center shrink-0">
                                    <i data-lucide="info" class="w-4 h-4"></i>
                                </div>
                                <span class="font-medium">{{ session('info') }}</span>
                            </div>
                            <button type="button" onclick="this.parentElement.remove()" class="text-[#858477] hover:text-[#283B2D] transition cursor-pointer">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>
                    @endif

                    @if(session('warning'))
                        <div class="bg-white border border-[#C6A36E]/40 border-l-4 border-l-[#C6A36E] p-3.5 rounded-2xl shadow-saas flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 text-[#283B2D] text-xs sm:text-sm">
                                <div class="w-7 h-7 rounded-full bg-[#E9DCCB]/70 text-[#8F6F3D] flex items-center justify-center shrink-0">
                                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                                </div>
                                <span class="font-medium">{{ session('warning') }}</span>
                            </div>
                            <button type="button" onclick="this.parentElement.remove()" class="text-[#858477] hover:text-[#283B2D] transition cursor-pointer">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>
                    @endif

                    @if(session('error') || (isset($errors) && $errors->any()))
                        <div class="bg-white border border-[#C77C70]/40 border-l-4 border-l-[#C77C70] p-3.5 rounded-2xl shadow-saas flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3 text-[#283B2D] text-xs sm:text-sm">
                                <div class="w-7 h-7 rounded-full bg-[#C77C70]/15 text-[#A5584C] flex items-center justify-center shrink-0 mt-0.5">
                                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    @if(session('error'))
                                        <p class="font-semibold text-[#A5584C]">{{ session('error') }}</p>
                                    @endif
                                    @if(isset($errors) && $errors->any())
                                        <ul class="list-disc list-inside text-xs text-[#283B2D] mt-1 space-y-0.5">
                                            @foreach($errors->all() as $err)
                                                <li>{{ $err }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </div>
                            <button type="button" onclick="this.parentElement.remove()" class="text-[#858477] hover:text-[#283B2D] transition cursor-pointer">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Page Content -->
            <main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 w-full max-w-[1440px] mx-auto">
                @hasSection('breadcrumb')
                    <nav class="flex items-center gap-1.5 text-xs text-[#858477] mb-4" aria-label="Breadcrumb">
                        <a href="{{ route('dashboard') }}" class="hover:text-[#344B3A] transition font-medium flex items-center gap-1">
                            <i data-lucide="home" class="w-3.5 h-3.5"></i>
                            <span>{{ __('ui.redesign.home') }}</span>
                        </a>
                        @yield('breadcrumb')
                    </nav>
                @endif

                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-[#F7F5EF] border-t border-[#E5E1D6] mt-auto py-4">
                <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-7 flex flex-col sm:flex-row items-center justify-between text-xs text-[#858477] gap-2">
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-[#283B2D]">Cargo<span class="text-[#789477]">Trace</span></span>
                        <span>&copy; {{ date('Y') }}</span>
                        <span class="text-[#D8C5AD]">&bull;</span>
                        <span>{{ __('ui.footer.copyright_suffix') }}</span>
                    </div>
                    <div class="flex items-center gap-3 text-[11px] text-[#A5A497]">
                        <span>{{ __('ui.footer.sla_threshold', ['hours' => config('cargotrace.delay_threshold_hours', 12)]) }}</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.lucide) {
            lucide.createIcons();
        }

        const hamburgerBtn = document.getElementById('hamburgerBtn');
        const mobileDrawer = document.getElementById('mobileDrawer');
        const mobileBackdrop = document.getElementById('mobileDrawerBackdrop');
        const closeDrawerBtn = document.getElementById('closeDrawerBtn');

        function openDrawer() {
            if (mobileDrawer && mobileBackdrop) {
                mobileDrawer.classList.remove('-translate-x-full');
                mobileBackdrop.classList.remove('hidden');
            }
        }
        function closeDrawer() {
            if (mobileDrawer && mobileBackdrop) {
                mobileDrawer.classList.add('-translate-x-full');
                mobileBackdrop.classList.add('hidden');
            }
        }

        if (hamburgerBtn) hamburgerBtn.addEventListener('click', openDrawer);
        if (closeDrawerBtn) closeDrawerBtn.addEventListener('click', closeDrawer);
        if (mobileBackdrop) mobileBackdrop.addEventListener('click', closeDrawer);

        const userMenuBtn = document.getElementById('userMenuBtn');
        const userMenuDropdown = document.getElementById('userMenuDropdown');

        if (userMenuBtn && userMenuDropdown) {
            userMenuBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                userMenuDropdown.classList.toggle('hidden');
            });

            document.addEventListener('click', function (e) {
                if (!document.getElementById('userMenuContainer')?.contains(e.target)) {
                    userMenuDropdown.classList.add('hidden');
                }
            });
        }
    });
    </script>

    @stack('scripts')
</body>
</html>

<!-- Desktop Sidebar (Dark Forest #344B3A, ~224px width) -->
<div class="hidden md:block w-[224px] bg-[#344B3A] shrink-0 border-r border-[#405747]">
<aside id="mainSidebar" class="flex flex-col w-[224px] bg-[#344B3A] text-white sticky top-0 h-screen overflow-y-auto z-40">

    <!-- Brand Logo -->
    <div class="px-4 pt-5 pb-4 border-b border-white/10">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
            <div class="w-9 h-9 rounded-xl bg-white/12 border border-white/15 flex items-center justify-center text-white shadow-xs group-hover:bg-[#405747] transition duration-200 shrink-0">
                <i data-lucide="ship" class="w-4.5 h-4.5"></i>
            </div>
            <div class="flex flex-col min-w-0">
                <span class="text-[16px] font-bold tracking-tight text-white leading-tight truncate">
                    CargoTrace
                </span>
                <span class="text-[10px] text-[#BAC8AF] font-medium tracking-wide truncate mt-0.5">
                    {{ __('ui.meta.brand_subtitle') }}
                </span>
            </div>
        </a>
    </div>

    <!-- Primary Navigation -->
    <nav class="flex-1 px-2.5 py-4 space-y-1 text-[12px] font-medium">
        <div class="px-2.5 pb-1.5 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#BAC8AF]/70">
            Operations
        </div>

        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition duration-200 {{ request()->routeIs('dashboard') ? 'bg-[#BAC8AF] text-[#283B2D] font-semibold shadow-xs' : 'text-white/90 hover:text-white hover:bg-[#405747]' }}">
            <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0 {{ request()->routeIs('dashboard') ? 'text-[#283B2D]' : 'text-[#BAC8AF]' }}"></i>
            <span class="truncate">{{ __('ui.nav.dashboard') }}</span>
        </a>

        <a href="{{ route('shipments.index') }}"
           class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition duration-200 {{ request()->routeIs('shipments.*') ? 'bg-[#BAC8AF] text-[#283B2D] font-semibold shadow-xs' : 'text-white/90 hover:text-white hover:bg-[#405747]' }}">
            <i data-lucide="truck" class="w-4 h-4 shrink-0 {{ request()->routeIs('shipments.*') ? 'text-[#283B2D]' : 'text-[#BAC8AF]' }}"></i>
            <span class="truncate">{{ __('ui.nav.vehicle_shipments') }}</span>
        </a>

        <a href="{{ route('carriers.index') }}"
           class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition duration-200 {{ request()->routeIs('carriers.*') ? 'bg-[#BAC8AF] text-[#283B2D] font-semibold shadow-xs' : 'text-white/90 hover:text-white hover:bg-[#405747]' }}">
            <i data-lucide="anchor" class="w-4 h-4 shrink-0 {{ request()->routeIs('carriers.*') ? 'text-[#283B2D]' : 'text-[#BAC8AF]' }}"></i>
            <span class="truncate">{{ __('ui.nav.carriers') }}</span>
        </a>

        <a href="{{ route('locations.index') }}"
           class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition duration-200 {{ request()->routeIs('locations.*') ? 'bg-[#BAC8AF] text-[#283B2D] font-semibold shadow-xs' : 'text-white/90 hover:text-white hover:bg-[#405747]' }}">
            <i data-lucide="map-pin" class="w-4 h-4 shrink-0 {{ request()->routeIs('locations.*') ? 'text-[#283B2D]' : 'text-[#BAC8AF]' }}"></i>
            <span class="truncate">{{ __('ui.nav.locations') }}</span>
        </a>

        @if(Auth::check() && Auth::user()->isAdmin())
            <div class="px-2.5 pt-4 pb-1.5 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#BAC8AF]/70">
                Governance
            </div>

            <a href="{{ route('users.index') }}"
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition duration-200 {{ request()->routeIs('users.*') ? 'bg-[#BAC8AF] text-[#283B2D] font-semibold shadow-xs' : 'text-white/90 hover:text-white hover:bg-[#405747]' }}">
                <i data-lucide="users" class="w-4 h-4 shrink-0 {{ request()->routeIs('users.*') ? 'text-[#283B2D]' : 'text-[#BAC8AF]' }}"></i>
                <span class="truncate">{{ __('ui.nav.users_roles') }}</span>
            </a>

            <a href="{{ route('audit_logs.index') }}"
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition duration-200 {{ request()->routeIs('audit_logs.*') ? 'bg-[#BAC8AF] text-[#283B2D] font-semibold shadow-xs' : 'text-white/90 hover:text-white hover:bg-[#405747]' }}">
                <i data-lucide="shield-check" class="w-4 h-4 shrink-0 {{ request()->routeIs('audit_logs.*') ? 'text-[#283B2D]' : 'text-[#BAC8AF]' }}"></i>
                <span class="truncate">{{ __('ui.nav.audit_logs') }}</span>
            </a>
        @endif

        <div class="px-2.5 pt-4 pb-1.5 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#BAC8AF]/70">
            System
        </div>

        <a href="{{ route('tracking.public') }}" target="_blank"
           class="flex items-center justify-between px-3 py-2.5 rounded-xl text-white/90 hover:text-white hover:bg-[#405747] transition duration-200 group">
            <div class="flex items-center gap-2.5 min-w-0">
                <i data-lucide="globe" class="w-4 h-4 shrink-0 text-[#BAC8AF] group-hover:text-white transition"></i>
                <span class="truncate">{{ __('ui.nav.public_portal') }}</span>
            </div>
            <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 text-[#BAC8AF]/70 group-hover:text-white transition shrink-0"></i>
        </a>

        <a href="{{ route('api_docs.index') }}"
           class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition duration-200 {{ request()->routeIs('api_docs.*') ? 'bg-[#BAC8AF] text-[#283B2D] font-semibold shadow-xs' : 'text-white/90 hover:text-white hover:bg-[#405747]' }}">
            <i data-lucide="code-2" class="w-4 h-4 shrink-0 {{ request()->routeIs('api_docs.*') ? 'text-[#283B2D]' : 'text-[#BAC8AF]' }}"></i>
            <span class="truncate">{{ __('ui.nav.api_docs') }}</span>
        </a>

        <a href="{{ route('settings.index') }}"
           class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition duration-200 {{ request()->routeIs('settings.*') ? 'bg-[#BAC8AF] text-[#283B2D] font-semibold shadow-xs' : 'text-white/90 hover:text-white hover:bg-[#405747]' }}">
            <i data-lucide="settings" class="w-4 h-4 shrink-0 {{ request()->routeIs('settings.*') ? 'text-[#283B2D]' : 'text-[#BAC8AF]' }}"></i>
            <span class="truncate">{{ __('ui.nav.settings') }}</span>
        </a>
    </nav>

    <!-- Bottom Promotional Automotive Fleet Card -->
    <div class="px-3 pb-4 pt-2 mt-auto">
        <div class="rounded-2xl overflow-hidden border border-white/12 relative group bg-[#283B2D] shadow-sm">
            <img src="{{ asset('images/port-hub-crane.jpg') }}"
                 onerror="this.src='{{ asset('images/dashboard-hero-roro.jpg') }}'"
                 alt="{{ __('ui.nav.promo_title') }}"
                 class="w-full h-36 object-cover block group-hover:scale-105 transition duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-[#243629] via-[#283B2D]/75 to-transparent"></div>
            <div class="absolute inset-x-0 bottom-0 p-3">
                <div class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-[#344B3A]/90 border border-[#BAC8AF]/30 text-[9px] font-bold text-[#E8EFE5] uppercase tracking-wider mb-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#BAC8AF] animate-pulse"></span>
                    <span>SLA {{ config('cargotrace.delay_threshold_hours', 12) }}H ACTIVE</span>
                </div>
                <div class="text-[12px] font-bold text-white leading-snug">{{ __('ui.nav.promo_title') }}</div>
                <div class="text-[9.5px] text-[#E8EFE5]/85 mt-0.5 leading-tight whitespace-nowrap">{{ __('ui.nav.promo_subtitle') }}</div>
            </div>
        </div>
    </div>
</aside>
</div>

<!-- Mobile Drawer -->
<div id="mobileDrawerBackdrop" class="fixed inset-0 bg-[#283B2D]/55 backdrop-blur-xs z-50 hidden transition-opacity"></div>
<aside id="mobileDrawer" class="fixed inset-y-0 left-0 w-64 bg-[#344B3A] text-white flex flex-col z-50 transform -translate-x-full transition-transform duration-200 ease-in-out md:hidden shadow-2xl">
    <div class="px-4 pt-5 pb-4 flex items-center justify-between border-b border-white/10">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-xl bg-white/12 border border-white/15 flex items-center justify-center text-white">
                <i data-lucide="ship" class="w-4 h-4"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-base font-bold text-white leading-tight">CargoTrace</span>
                <span class="text-[10px] text-[#BAC8AF]">{{ __('ui.meta.brand_subtitle') }}</span>
            </div>
        </div>
        <button type="button" id="closeDrawerBtn" class="p-1.5 text-[#BAC8AF] hover:text-white rounded-lg cursor-pointer">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
    </div>
    <nav class="flex-1 px-3 py-4 space-y-1 text-sm font-medium overflow-y-auto">
        <div class="px-2.5 pb-1 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#BAC8AF]/70">Operations</div>
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-[#BAC8AF] text-[#283B2D] font-semibold' : 'text-white/90 hover:bg-[#405747]' }}">
            <i data-lucide="layout-dashboard" class="w-4 h-4"></i><span>{{ __('ui.nav.dashboard') }}</span>
        </a>
        <a href="{{ route('shipments.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('shipments.*') ? 'bg-[#BAC8AF] text-[#283B2D] font-semibold' : 'text-white/90 hover:bg-[#405747]' }}">
            <i data-lucide="truck" class="w-4 h-4"></i><span>{{ __('ui.nav.vehicle_shipments') }}</span>
        </a>
        <a href="{{ route('carriers.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('carriers.*') ? 'bg-[#BAC8AF] text-[#283B2D] font-semibold' : 'text-white/90 hover:bg-[#405747]' }}">
            <i data-lucide="anchor" class="w-4 h-4"></i><span>{{ __('ui.nav.carriers') }}</span>
        </a>
        <a href="{{ route('locations.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('locations.*') ? 'bg-[#BAC8AF] text-[#283B2D] font-semibold' : 'text-white/90 hover:bg-[#405747]' }}">
            <i data-lucide="map-pin" class="w-4 h-4"></i><span>{{ __('ui.nav.locations') }}</span>
        </a>
        @if(Auth::check() && Auth::user()->isAdmin())
            <div class="px-2.5 pt-3 pb-1 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#BAC8AF]/70">Governance</div>
            <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('users.*') ? 'bg-[#BAC8AF] text-[#283B2D] font-semibold' : 'text-white/90 hover:bg-[#405747]' }}">
                <i data-lucide="users" class="w-4 h-4"></i><span>{{ __('ui.nav.users_roles') }}</span>
            </a>
            <a href="{{ route('audit_logs.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('audit_logs.*') ? 'bg-[#BAC8AF] text-[#283B2D] font-semibold' : 'text-white/90 hover:bg-[#405747]' }}">
                <i data-lucide="shield-check" class="w-4 h-4"></i><span>{{ __('ui.nav.audit_logs') }}</span>
            </a>
        @endif
        <div class="px-2.5 pt-3 pb-1 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#BAC8AF]/70">System</div>
        <a href="{{ route('tracking.public') }}" target="_blank" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white/90 hover:bg-[#405747]">
            <i data-lucide="globe" class="w-4 h-4"></i><span>{{ __('ui.nav.public_portal') }}</span>
        </a>
        <a href="{{ route('api_docs.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('api_docs.*') ? 'bg-[#BAC8AF] text-[#283B2D] font-semibold' : 'text-white/90 hover:bg-[#405747]' }}">
            <i data-lucide="code-2" class="w-4 h-4"></i><span>{{ __('ui.nav.api_docs') }}</span>
        </a>
        <a href="{{ route('settings.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('settings.*') ? 'bg-[#BAC8AF] text-[#283B2D] font-semibold' : 'text-white/90 hover:bg-[#405747]' }}">
            <i data-lucide="settings" class="w-4 h-4"></i><span>{{ __('ui.nav.settings') }}</span>
        </a>
    </nav>
</aside>

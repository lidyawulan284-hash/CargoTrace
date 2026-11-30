<header class="bg-[#F7F5EF]/95 backdrop-blur-sm border-b border-[#E5E1D6] h-16 px-4 sm:px-6 lg:px-7 flex items-center justify-between sticky top-0 z-30 gap-3">
    <!-- Left: Mobile Toggle & Rounded Global Search -->
    <div class="flex items-center gap-3 flex-1 min-w-0">
        <button type="button" id="hamburgerBtn" class="md:hidden p-2 text-[#858477] hover:text-[#283B2D] hover:bg-white rounded-xl border border-transparent hover:border-[#E5E1D6] transition cursor-pointer" title="{{ __('ui.header.toggle_navigation') }}">
            <i data-lucide="menu" class="w-5 h-5"></i>
        </button>

        <form action="{{ route('shipments.index') }}" method="GET" class="relative w-full max-w-md">
            <div class="relative flex items-center">
                <span class="absolute left-3.5 text-[#858477] pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="{{ __('ui.header.search_placeholder') }}"
                       class="w-full bg-white border border-[#E5E1D6] focus:border-[#789477] rounded-full pl-10 pr-4 py-2 text-xs font-medium text-[#283B2D] placeholder-[#A5A497] shadow-[0_1px_2px_rgba(40,59,45,0.03)] outline-none transition duration-200 focus:ring-2 focus:ring-[#789477]/20">
            </div>
        </form>
    </div>

    <!-- Right: Language Switcher, Notification Bell & Administrator Profile -->
    <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
        <x-language-switcher />

        <a href="{{ route('notifications.index') }}"
           class="relative w-9 h-9 bg-white text-[#283B2D] hover:text-[#344B3A] hover:bg-[#E8EFE5]/60 rounded-full border border-[#E5E1D6] transition duration-200 flex items-center justify-center shadow-[0_1px_2px_rgba(40,59,45,0.03)]"
           title="{{ __('ui.header.notifications') }}">
            <i data-lucide="bell" class="w-4 h-4"></i>
            @php
                $unread = Auth::check() ? Auth::user()->notifications()->whereNull('read_at')->count() : 0;
            @endphp
            @if($unread > 0)
                <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 bg-[#C77C70] text-[10px] font-bold text-white rounded-full flex items-center justify-center ring-2 ring-[#F7F5EF]">
                    {{ $unread }}
                </span>
            @endif
        </a>

        <div class="h-6 w-px bg-[#E5E1D6] hidden sm:block"></div>

        <!-- Administrator Profile Dropdown -->
        <div class="relative" id="userMenuContainer">
            <button type="button" id="userMenuBtn" class="flex items-center gap-2.5 py-1 pl-1 pr-2.5 rounded-full hover:bg-white border border-transparent hover:border-[#E5E1D6] transition duration-200 focus:outline-none cursor-pointer">
                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-[#344B3A] text-white font-semibold text-xs flex items-center justify-center ring-2 ring-[#BAC8AF] overflow-hidden shrink-0">
                    @if(file_exists(public_path('images/admin-avatar.png')) && Auth::check() && Auth::user()->isAdmin())
                        <img src="{{ asset('images/admin-avatar.png') }}" alt="{{ Auth::user()->name }}" class="w-full h-full object-cover">
                    @else
                        {{ Auth::check() ? strtoupper(substr(Auth::user()->name, 0, 2)) : 'GT' }}
                    @endif
                </div>
                <div class="hidden sm:flex flex-col text-left">
                    <span class="text-xs font-semibold text-[#283B2D] flex items-center gap-1 leading-tight">
                        <span>{{ Auth::check() ? Auth::user()->name : __('ui.header.guest') }}</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-[#858477]"></i>
                    </span>
                    <span class="text-[10.5px] text-[#858477] font-medium leading-none mt-0.5">
                        {{ Auth::check() ? __('ui.roles.' . Auth::user()->role) : __('ui.header.visitor') }}
                    </span>
                </div>
            </button>

            <div id="userMenuDropdown" class="hidden absolute right-0 mt-2 w-60 bg-white border border-[#E5E1D6] rounded-2xl shadow-saas-md py-2 z-50 text-xs text-[#283B2D]">
                <div class="px-4 py-2.5 border-b border-[#E5E1D6]">
                    <p class="font-semibold text-[#283B2D] truncate">{{ Auth::check() ? Auth::user()->name : __('ui.header.user') }}</p>
                    <p class="text-[11px] text-[#858477] truncate">{{ Auth::check() ? Auth::user()->email : '' }}</p>
                </div>

                <div class="px-2 py-1.5 border-b border-[#E5E1D6]">
                    <a href="{{ route('settings.index', ['tab' => 'profile']) }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl hover:bg-[#F7F5EF] font-medium text-[#283B2D] transition">
                        <i data-lucide="user-cog" class="w-4 h-4 text-[#858477]"></i>
                        <span>{{ __('ui.settings.tab_profile') }}</span>
                    </a>
                    <a href="{{ route('settings.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl hover:bg-[#F7F5EF] font-medium text-[#283B2D] transition">
                        <i data-lucide="settings" class="w-4 h-4 text-[#858477]"></i>
                        <span>{{ __('ui.nav.settings') }}</span>
                    </a>
                </div>

                @if(config('cargotrace.demo_login_enabled', true))
                    <div class="px-2 py-1.5 border-b border-[#E5E1D6]">
                        <div class="px-3 py-1 text-[10px] font-semibold text-[#A5A497] uppercase tracking-wider">{{ __('ui.header.quick_role_switch') }}</div>
                        <form method="POST" action="{{ route('demo.login', 'admin') }}">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center gap-2 px-3 py-1.5 rounded-lg hover:bg-[#E8EFE5]/70 font-medium text-[#283B2D] hover:text-[#344B3A] transition cursor-pointer">
                                <span class="w-2 h-2 rounded-full bg-[#344B3A]"></span>
                                <span>{{ __('ui.header.role_admin') }}</span>
                            </button>
                        </form>
                        <form method="POST" action="{{ route('demo.login', 'operator') }}">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center gap-2 px-3 py-1.5 rounded-lg hover:bg-[#E8EFE5]/70 font-medium text-[#283B2D] hover:text-[#344B3A] transition cursor-pointer">
                                <span class="w-2 h-2 rounded-full bg-[#789477]"></span>
                                <span>{{ __('ui.header.role_operator') }}</span>
                            </button>
                        </form>
                        <form method="POST" action="{{ route('demo.login', 'customer') }}">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center gap-2 px-3 py-1.5 rounded-lg hover:bg-[#E8EFE5]/70 font-medium text-[#283B2D] hover:text-[#344B3A] transition cursor-pointer">
                                <span class="w-2 h-2 rounded-full bg-[#A58B72]"></span>
                                <span>{{ __('ui.header.role_customer') }}</span>
                            </button>
                        </form>
                    </div>
                @endif

                <div class="px-2 pt-1.5">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 rounded-xl text-[#A5584C] hover:bg-[#C77C70]/12 font-semibold transition flex items-center gap-2 cursor-pointer">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            <span>{{ __('ui.header.log_out') }}</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

@extends('layouts.app')

@section('title', __('ui.dashboard.title'))

@section('content')
@php
    $statusChartData = $metrics['status_chart'] ?? [];
    $statusChartTotal = array_sum($statusChartData);
    $statusColorMap = [
        'CREATED' => '#D8C5AD',
        'BOOKED' => '#BAC8AF',
        'PICKED_UP' => '#A58B72',
        'IN_TRANSIT' => '#789477',
        'DELIVERED' => '#344B3A',
        'CANCELLED' => '#C77C70',
    ];
    $allCorridorsPayload = $mapShipments->map(function ($ms) {
        return [
            'id' => $ms->id,
            'shipment_number' => $ms->shipment_number,
            'status' => $ms->status,
            'carrier' => $ms->carrier?->name,
            'origin' => [
                'city' => $ms->origin?->city,
                'name' => $ms->origin?->name,
                'lat' => (float) ($ms->origin?->latitude ?? 0),
                'lng' => (float) ($ms->origin?->longitude ?? 0),
            ],
            'destination' => [
                'city' => $ms->destination?->city,
                'name' => $ms->destination?->name,
                'lat' => (float) ($ms->destination?->latitude ?? 0),
                'lng' => (float) ($ms->destination?->longitude ?? 0),
            ],
        ];
    })->values();
@endphp

<div class="space-y-5">

    <!-- Keyframes for Map Radar & GPS Pulse Rings -->
    <style>
        @keyframes radarPulse {
            0% { transform: scale(0.35); opacity: 0.85; }
            50% { opacity: 0.4; }
            100% { transform: scale(2.3); opacity: 0; }
        }
        .animate-radar-1 { animation: radarPulse 2.4s cubic-bezier(0.1, 0.4, 0.6, 1) infinite; }
        .animate-radar-2 { animation: radarPulse 2.4s cubic-bezier(0.1, 0.4, 0.6, 1) 0.8s infinite; }
        .animate-radar-3 { animation: radarPulse 2.4s cubic-bezier(0.1, 0.4, 0.6, 1) 1.6s infinite; }

        @keyframes userGpsPulse {
            0% { transform: scale(0.35); opacity: 0.95; }
            60% { opacity: 0.35; }
            100% { transform: scale(2.1); opacity: 0; }
        }
        .animate-user-gps { animation: userGpsPulse 2.1s cubic-bezier(0.1, 0.4, 0.6, 1) infinite; }
    </style>

    <!-- ========================================================================= -->
    <!-- 1. HERO / WELCOME BANNER (Soft Sage #E8EFE5 + Right Automotive Ro-Ro Art) -->
    <!-- ========================================================================= -->
    <section class="relative rounded-[18px] overflow-hidden bg-[#E8EFE5] border border-[#D7E3D2] shadow-saas min-h-[188px] flex items-center">
        <!-- Right-side Ro-Ro Ship Photography with Seamless Soft Sage Gradient Overlay -->
        <div class="hidden md:block absolute inset-y-0 right-0 w-[48%] lg:w-[45%] pointer-events-none select-none">
            <img src="{{ asset('images/dashboard-hero-roro.jpg') }}"
                 onerror="this.src='{{ asset('images/port-hub-crane.jpg') }}'"
                 alt="CargoTrace International Ro-Ro Vessel"
                 class="w-full h-full object-cover object-center opacity-90">
            <div class="absolute inset-0" style="background: linear-gradient(90deg, #E8EFE5 0%, rgba(232,239,229,0.92) 18%, rgba(232,239,229,0.28) 54%, rgba(52,75,58,0.14) 100%);"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#344B3A]/15 via-transparent to-transparent"></div>
        </div>

        <!-- Subtle Left Decorative Glow -->
        <div class="relative z-10 w-full px-6 py-6 sm:px-8 sm:py-7 max-w-2xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-semibold bg-white/85 text-[#283B2D] border border-[#D4DFCE] shadow-[0_1px_2px_rgba(40,59,45,0.04)] mb-3">
                <span class="w-2 h-2 rounded-full bg-[#789477] animate-pulse"></span>
                <span>{{ __('ui.dashboard.system_online') }}</span>
                <span class="text-[#BAC8AF]">&bull;</span>
                <span class="text-[#A58B72] font-bold">
                    @if(Auth::check() && Auth::user()->isAdmin())
                        {{ __('ui.dashboard.role_admin_badge') }}
                    @elseif(Auth::check() && Auth::user()->isOperator())
                        {{ __('ui.dashboard.role_operator_badge') }}
                    @else
                        {{ __('ui.dashboard.role_customer_badge') }}
                    @endif
                </span>
            </div>

            <h1 class="text-xl sm:text-2xl lg:text-[26px] font-bold text-[#283B2D] tracking-tight leading-snug">
                {{ __('ui.dashboard.welcome_title') }}
            </h1>
            <p class="text-xs sm:text-[13.5px] text-[#586A5C] mt-1.5 leading-relaxed max-w-xl">
                {{ __('ui.dashboard.welcome_subtitle') }}
            </p>

            <!-- Action Buttons Directly Beneath Description -->
            <div class="flex flex-wrap items-center gap-2.5 mt-5">
                @if(Auth::check() && Auth::user()->canManageShipments())
                    <a href="{{ route('shipments.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#A58B72] hover:bg-[#8E755D] text-white text-xs font-semibold rounded-xl shadow-xs transition duration-200">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        <span>{{ __('ui.shipments.new_booking') }}</span>
                    </a>
                @endif
                <a href="{{ route('shipments.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-white hover:bg-[#F7F5EF] text-[#283B2D] border border-[#D5DFD0] text-xs font-semibold rounded-xl shadow-[0_1px_2px_rgba(40,59,45,0.04)] transition duration-200">
                    <span>{{ __('ui.common.view_all') }}</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-[#789477]"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 2. FIVE EQUAL-WIDTH STATISTICS CARDS (Dynamic DB Metrics + Mini Charts)   -->
    <!-- ========================================================================= -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">

        <!-- Card 1: Total Pengiriman -->
        <a href="{{ route('shipments.index') }}#shipments-list" class="group bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas p-4 flex flex-col justify-between hover:border-[#789477] hover:-translate-y-0.5 transition duration-200 cursor-pointer">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-[#E8EFE5] text-[#344B3A] flex items-center justify-center shrink-0">
                        <i data-lucide="package" class="w-4 h-4"></i>
                    </div>
                    <span class="text-xs font-medium text-[#858477] truncate">{{ __('ui.dashboard.total_shipments') }}</span>
                </div>
                <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 text-[#A5A497] group-hover:text-[#344B3A] shrink-0 transition"></i>
            </div>
            <div class="mt-3.5 flex items-end justify-between gap-1.5">
                <div class="min-w-0">
                    <div class="text-[26px] 2xl:text-[28px] font-bold text-[#283B2D] leading-none tracking-tight">{{ $metrics['total_shipments'] ?? 0 }}</div>
                    <span class="inline-flex items-center gap-1 mt-2 text-[10px] font-semibold text-[#344B3A] bg-[#E8EFE5] px-2 py-0.5 rounded-full whitespace-nowrap">
                        {{ number_format($metrics['total_vehicles'] ?? 0) }} {{ __('ui.common.units') }}
                    </span>
                </div>
                <svg class="w-12 2xl:w-16 h-9 shrink-0" viewBox="0 0 64 36" fill="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="spark1" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#789477" stop-opacity="0.28"/>
                            <stop offset="100%" stop-color="#789477" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <path d="M2 28 C12 24, 18 26, 26 19 C34 12, 42 16, 50 10 C55 6, 59 8, 62 5 L62 34 L2 34 Z" fill="url(#spark1)"/>
                    <path d="M2 28 C12 24, 18 26, 26 19 C34 12, 42 16, 50 10 C55 6, 59 8, 62 5" stroke="#789477" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
        </a>

        <!-- Card 2: Dalam Perjalanan -->
        <a href="{{ route('shipments.index', ['status' => 'IN_TRANSIT']) }}#shipments-list" class="group bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas p-4 flex flex-col justify-between hover:border-[#A58B72] hover:-translate-y-0.5 transition duration-200 cursor-pointer">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-[#EFE5D8] text-[#A58B72] flex items-center justify-center shrink-0">
                        <i data-lucide="truck" class="w-4 h-4"></i>
                    </div>
                    <span class="text-xs font-medium text-[#858477] truncate">{{ __('ui.dashboard.in_transit') }}</span>
                </div>
                <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 text-[#A5A497] group-hover:text-[#A58B72] shrink-0 transition"></i>
            </div>
            <div class="mt-3.5 flex items-end justify-between gap-1.5">
                <div class="min-w-0">
                    <div class="text-[26px] 2xl:text-[28px] font-bold text-[#283B2D] leading-none tracking-tight">{{ $metrics['in_transit'] ?? 0 }}</div>
                    <span class="inline-flex items-center gap-1 mt-2 text-[10px] font-semibold {{ ($metrics['delayed'] ?? 0) > 0 ? 'text-[#8F6F3D] bg-[#E9DCCB]/80' : 'text-[#344B3A] bg-[#E8EFE5]' }} px-2 py-0.5 rounded-full whitespace-nowrap">
                        {{ __('ui.dashboard.delayed_count', ['count' => $metrics['delayed'] ?? 0]) }}
                    </span>
                </div>
                <svg class="w-12 2xl:w-16 h-9 shrink-0" viewBox="0 0 64 36" fill="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="spark2" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#A58B72" stop-opacity="0.28"/>
                            <stop offset="100%" stop-color="#A58B72" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <path d="M2 24 C10 26, 18 18, 28 20 C38 22, 44 12, 54 14 C58 15, 60 11, 62 9 L62 34 L2 34 Z" fill="url(#spark2)"/>
                    <path d="M2 24 C10 26, 18 18, 28 20 C38 22, 44 12, 54 14 C58 15, 60 11, 62 9" stroke="#A58B72" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
        </a>

        <!-- Card 3: Terkirim -->
        <a href="{{ route('shipments.index', ['status' => 'DELIVERED']) }}#shipments-list" class="group bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas p-4 flex flex-col justify-between hover:border-[#789477] hover:-translate-y-0.5 transition duration-200 cursor-pointer">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-[#E8EFE5] text-[#789477] flex items-center justify-center shrink-0">
                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                    </div>
                    <span class="text-xs font-medium text-[#858477] truncate">{{ __('ui.dashboard.delivered') }}</span>
                </div>
                <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 text-[#A5A497] group-hover:text-[#789477] shrink-0 transition"></i>
            </div>
            <div class="mt-3.5 flex items-end justify-between gap-1.5">
                <div class="min-w-0">
                    <div class="text-[26px] 2xl:text-[28px] font-bold text-[#283B2D] leading-none tracking-tight">{{ $metrics['delivered'] ?? 0 }}</div>
                    @php
                        $fleetVal = (float) ($metrics['total_declared_value'] ?? 0);
                        $isIdLocale = app()->getLocale() === 'id';
                        if ($fleetVal >= 1_000_000_000) {
                            $fleetValFormatted = number_format($fleetVal / 1_000_000_000, 2, ',', '.').($isIdLocale ? ' M' : 'B');
                        } elseif ($fleetVal >= 1_000_000) {
                            $fleetValFormatted = number_format($fleetVal / 1_000_000, 1, ',', '.').($isIdLocale ? ' Jt' : 'M');
                        } else {
                            $fleetValFormatted = number_format($fleetVal, 0, ',', '.');
                        }
                    @endphp
                    <span class="inline-flex items-center gap-1 mt-2 text-[10px] font-semibold text-[#344B3A] bg-[#E8EFE5] px-2 py-0.5 rounded-full whitespace-nowrap">
                        {{ __('ui.dashboard.fleet_value', ['value' => $fleetValFormatted]) }}
                    </span>
                </div>
                <svg class="w-12 2xl:w-16 h-9 shrink-0" viewBox="0 0 64 36" fill="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="spark3" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#405747" stop-opacity="0.24"/>
                            <stop offset="100%" stop-color="#405747" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <path d="M2 30 C14 27, 22 22, 32 18 C42 14, 50 11, 62 6 L62 34 L2 34 Z" fill="url(#spark3)"/>
                    <path d="M2 30 C14 27, 22 22, 32 18 C42 14, 50 11, 62 6" stroke="#405747" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
        </a>

        <!-- Card 4: Kendala Terbuka -->
        <a href="{{ route('shipments.index', ['has_exception' => '1']) }}#shipments-list" class="group bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas p-4 flex flex-col justify-between hover:border-[#C77C70] hover:-translate-y-0.5 transition duration-200 cursor-pointer">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-[#F6E6E3] text-[#C77C70] flex items-center justify-center shrink-0">
                        <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                    </div>
                    <span class="text-xs font-medium text-[#858477] truncate">{{ __('ui.dashboard.open_exceptions') }}</span>
                </div>
                <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 text-[#A5A497] group-hover:text-[#C77C70] shrink-0 transition"></i>
            </div>
            <div class="mt-3.5 flex items-end justify-between gap-1.5">
                <div class="min-w-0">
                    <div class="text-[26px] 2xl:text-[28px] font-bold text-[#283B2D] leading-none tracking-tight">{{ $metrics['open_exceptions'] ?? 0 }}</div>
                    <span class="inline-flex items-center gap-1 mt-2 text-[10px] font-semibold text-[#A45549] bg-[#F6E6E3] px-2 py-0.5 rounded-full whitespace-nowrap">
                        {{ __('ui.dashboard.exception_rate', ['rate' => $metrics['exception_rate'] ?? 0]) }}
                    </span>
                </div>
                <svg class="w-12 2xl:w-16 h-9 shrink-0" viewBox="0 0 64 36" fill="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="spark4" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#C77C70" stop-opacity="0.28"/>
                            <stop offset="100%" stop-color="#C77C70" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <path d="M2 16 C12 22, 20 12, 30 18 C40 24, 48 15, 62 21 L62 34 L2 34 Z" fill="url(#spark4)"/>
                    <path d="M2 16 C12 22, 20 12, 30 18 C40 24, 48 15, 62 21" stroke="#C77C70" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
        </a>

        <!-- Card 5: Rasio Tepat Waktu -->
        <a href="{{ route('shipments.index', ['is_delayed' => '0']) }}#shipments-list" class="group bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas p-4 flex flex-col justify-between hover:border-[#789477] hover:-translate-y-0.5 transition duration-200 cursor-pointer sm:col-span-2 lg:col-span-1">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-[#E8EFE5] text-[#405747] flex items-center justify-center shrink-0">
                        <i data-lucide="clock" class="w-4 h-4"></i>
                    </div>
                    <span class="text-xs font-medium text-[#858477] truncate">{{ __('ui.dashboard.on_time_kpi') }}</span>
                </div>
                <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 text-[#A5A497] group-hover:text-[#405747] shrink-0 transition"></i>
            </div>
            <div class="mt-3.5 flex items-end justify-between gap-1.5">
                <div class="min-w-0">
                    <div class="text-[26px] 2xl:text-[28px] font-bold text-[#283B2D] leading-none tracking-tight">{{ round($metrics['on_time_rate'] ?? 100) }}%</div>
                    <span class="inline-flex items-center gap-1 mt-2 text-[10px] font-semibold text-[#6E5945] bg-[#F7F5EF] border border-[#E5E1D6] px-2 py-0.5 rounded-full whitespace-nowrap">
                        {{ __('ui.dashboard.sla_hours', ['hours' => config('cargotrace.delay_threshold_hours', 12)]) }}
                    </span>
                </div>
                <svg class="w-12 2xl:w-16 h-9 shrink-0" viewBox="0 0 64 36" fill="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="spark5" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#344B3A" stop-opacity="0.22"/>
                            <stop offset="100%" stop-color="#344B3A" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <path d="M2 22 C14 20, 24 14, 36 12 C48 10, 54 9, 62 8 L62 34 L2 34 Z" fill="url(#spark5)"/>
                    <path d="M2 22 C14 20, 24 14, 36 12 C48 10, 54 9, 62 8" stroke="#344B3A" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
        </a>

    </section>

    <!-- ========================================================================= -->
    <!-- 3. TWO-COLUMN MAIN LAYOUT (62% Shipment Tracking Map / 38% Recent List)   -->
    <!-- ========================================================================= -->
    <section class="grid grid-cols-1 xl:grid-cols-[minmax(0,62fr)_minmax(0,38fr)] gap-5 items-stretch">

        <!-- LEFT COLUMN (~62%): Interactive Shipment Tracking Map -->
        <div class="bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas p-5 flex flex-col">

            <!-- Map Card Header -->
            <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3 pb-3.5 border-b border-[#E5E1D6]">
                <div class="flex items-start sm:items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-[#E8EFE5] text-[#344B3A] flex items-center justify-center shrink-0">
                        <i data-lucide="map-pin" class="w-4.5 h-4.5"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h2 class="text-sm sm:text-[15px] font-bold text-[#283B2D] tracking-tight">{{ __('ui.dashboard.map_title') }}</h2>
                            <span id="liveStatusBadge" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-semibold tracking-wide uppercase bg-[#E8EFE5] text-[#344B3A] border border-[#BAC8AF]">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#789477] animate-ping"></span>
                                <span id="liveStatusText">{{ __('ui.dashboard.live_simulation') }}</span>
                            </span>
                        </div>
                        <p class="text-[11px] text-[#858477] mt-0.5 leading-snug">{{ __('ui.dashboard.map_subtitle') }}</p>
                    </div>
                </div>

                <!-- Shipment Selector & "Semua" Fleet Overview Button -->
                <div class="flex items-center gap-2 shrink-0">
                    <div class="relative flex-1 sm:flex-none sm:w-[225px]">
                        <select id="liveShipmentSelector" class="w-full text-xs font-semibold bg-[#F7F5EF] border border-[#E5E1D6] rounded-xl px-3 py-1.5 text-[#283B2D] focus:outline-none focus:border-[#789477] focus:ring-2 focus:ring-[#789477]/20 cursor-pointer transition">
                            @forelse($mapShipments as $ms)
                                <option value="{{ $ms->id }}" {{ $ms->shipment_number === 'CT-2026-RORO-8841' || $loop->first ? 'selected' : '' }}>
                                    {{ $ms->shipment_number }} &bull; {{ $ms->origin->city }} &rarr; {{ $ms->destination->city }}
                                </option>
                            @empty
                                <option value="">{{ __('ui.dashboard.no_shipments_available') }}</option>
                            @endforelse
                        </select>
                    </div>
                    <button type="button" id="showAllRoutesBtn" title="{{ __('ui.dashboard.all_routes_title') }}"
                            class="px-3 py-1.5 rounded-xl bg-[#F7F5EF] hover:bg-[#E8EFE5] text-[#283B2D] border border-[#E5E1D6] text-xs font-semibold transition cursor-pointer shrink-0">
                        {{ __('ui.dashboard.all_routes') }}
                    </button>
                </div>
            </div>

            <!-- Telematics & Playback Controls Toolbar -->
            <div class="flex items-center justify-between gap-2 py-2.5 text-xs border-b border-[#E5E1D6]/70 flex-wrap">
                <div class="flex items-center gap-1.5 flex-wrap">
                    <button type="button" id="playPauseBtn" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#344B3A] hover:bg-[#405747] text-white font-semibold rounded-xl transition text-[11px] cursor-pointer">
                        <svg id="playIcon" class="w-3.5 h-3.5 hidden" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/></svg>
                        <svg id="pauseIcon" class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zM7 8a1 1 0 012 0v4a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v4a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        <span id="playPauseText">{{ __('ui.dashboard.pause') }}</span>
                    </button>

                    <button type="button" id="resetFlightBtn" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-[#F7F5EF] hover:bg-[#E9DCCB]/70 text-[#283B2D] border border-[#E5E1D6] font-semibold rounded-xl transition text-[11px] cursor-pointer" title="{{ __('ui.dashboard.reset_title') }}">
                        <i data-lucide="rotate-ccw" class="w-3 h-3 text-[#858477]"></i>
                        <span>{{ __('ui.dashboard.reset') }}</span>
                    </button>

                    <button type="button" id="autoFollowBtn" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-[#E8EFE5] text-[#344B3A] border border-[#BAC8AF] font-semibold rounded-xl transition text-[11px] cursor-pointer" title="{{ __('ui.dashboard.auto_follow_title') }}">
                        <span id="followDot" class="w-1.5 h-1.5 rounded-full bg-[#789477] animate-pulse"></span>
                        <span id="followText">{{ __('ui.dashboard.auto_follow_on') }}</span>
                    </button>

                    <div class="flex items-center rounded-xl border border-[#E5E1D6] bg-[#F7F5EF] p-0.5 text-[10.5px] font-semibold">
                        <button type="button" class="speed-btn px-2 py-1 rounded-lg bg-transparent text-[#858477] hover:text-[#283B2D] transition cursor-pointer" data-speed="1">1x</button>
                        <button type="button" class="speed-btn px-2 py-1 rounded-lg bg-[#A58B72] text-white transition cursor-pointer" data-speed="2">2x</button>
                        <button type="button" class="speed-btn px-2 py-1 rounded-lg bg-transparent text-[#858477] hover:text-[#283B2D] transition cursor-pointer" data-speed="5">5x</button>
                    </div>

                    <button type="button" id="liveUserGpsBtn" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-[#F7F5EF] hover:bg-[#E8EFE5] text-[#344B3A] border border-[#BAC8AF] font-semibold rounded-xl transition text-[11px] cursor-pointer" title="{{ __('ui.dashboard.live_my_location_title') }}">
                        <span class="relative flex h-2 w-2">
                            <span id="userGpsPing" class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#789477] opacity-75 hidden"></span>
                            <span id="userGpsDot" class="relative inline-flex rounded-full h-2 w-2 bg-[#789477]"></span>
                        </span>
                        <span id="userGpsText">{{ __('ui.dashboard.live_my_location') }}</span>
                    </button>

                    <div id="cameraFocusGroup" class="hidden items-center rounded-xl border border-[#E5E1D6] bg-[#F7F5EF] p-0.5 text-[10px] font-semibold">
                        <button type="button" id="focusCargoBtn" class="px-2 py-1 rounded-lg bg-[#344B3A] text-white transition cursor-pointer" title="{{ __('ui.dashboard.focus_cargo_title') }}">{{ __('ui.dashboard.focus_cargo') }}</button>
                        <button type="button" id="focusUserBtn" class="px-2 py-1 rounded-lg bg-transparent text-[#858477] hover:text-[#283B2D] transition cursor-pointer" title="{{ __('ui.dashboard.focus_me_title') }}">{{ __('ui.dashboard.focus_me') }}</button>
                        <button type="button" id="focusAllBtn" class="px-2 py-1 rounded-lg bg-transparent text-[#858477] hover:text-[#283B2D] transition cursor-pointer" title="{{ __('ui.dashboard.focus_both_title') }}">{{ __('ui.dashboard.focus_both') }}</button>
                    </div>
                </div>

                <!-- Active Corridor Tag -->
                <div class="text-[11px] font-semibold text-[#858477] flex items-center gap-1.5">
                    <span>{{ __('ui.dashboard.corridor') }}</span>
                    <span id="quickAirwayText" class="text-[#283B2D] font-bold">Jakarta &rarr; Rotterdam</span>
                </div>
            </div>

            <!-- Interactive Map Canvas -->
            <div class="relative w-full min-h-[410px] sm:min-h-[445px] flex-1 rounded-[14px] overflow-hidden mt-3 border border-[#E5E1D6] bg-[#EFECE3]">

                <div id="liveShipmentMap" class="w-full h-full min-h-[410px] sm:min-h-[445px] z-10 ct-map-soft"></div>

                <!-- Top-Left: Zoom Controls -->
                <div class="absolute top-3 left-3 flex flex-col bg-white/95 backdrop-blur-xs rounded-xl shadow-saas-md border border-[#E5E1D6] overflow-hidden z-20">
                    <button type="button" id="mapZoomIn" class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center text-[#283B2D] hover:bg-[#F7F5EF] font-bold text-sm border-b border-[#E5E1D6] transition cursor-pointer" title="Zoom in">+</button>
                    <button type="button" id="mapZoomOut" class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center text-[#283B2D] hover:bg-[#F7F5EF] font-bold text-sm transition cursor-pointer" title="Zoom out">&minus;</button>
                </div>

                <!-- Top-Left Offset: Live Shipment Location Pill (Zero Overlap at 1280px & 1440px) -->
                <div class="hidden xl:flex absolute top-3 left-14 bg-white/95 backdrop-blur-xs px-2.5 py-1.5 rounded-full shadow-saas-md border border-[#E5E1D6] z-20 items-center gap-1.5 pointer-events-none">
                    <span id="liveHeaderBadge" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[#E8EFE5] border border-[#BAC8AF] text-[#344B3A] text-[9px] font-bold tracking-wider uppercase">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#789477] animate-ping"></span>
                        {{ __('ui.dashboard.live_badge') }}
                    </span>
                    <span class="hidden min-[1400px]:inline text-[10px] font-bold text-[#283B2D] tracking-tight whitespace-nowrap" id="liveHeaderTitle">{{ __('ui.dashboard.live_header_title') }}</span>
                    <span class="hidden" id="liveLastUpdated">{{ __('ui.dashboard.live_last_updated') }}</span>
                </div>

                <!-- Top-Right: Map Layer Switcher -->
                <div class="absolute top-3 right-3 z-20 flex items-center bg-white/95 backdrop-blur-xs rounded-xl p-1 shadow-saas-md border border-[#E5E1D6] text-[10px] font-semibold gap-0.5">
                    <button type="button" id="layerStreetsBtn" class="layer-btn px-2 sm:px-2.5 py-1 rounded-lg bg-[#344B3A] text-white transition flex items-center gap-1 cursor-pointer">
                        <i data-lucide="map" class="w-3 h-3 shrink-0"></i>
                        <span class="hidden sm:inline">{{ __('ui.dashboard.layer_streets') }}</span>
                    </button>
                    <button type="button" id="layerSatelliteBtn" class="layer-btn px-2 sm:px-2.5 py-1 rounded-lg bg-transparent text-[#283B2D] hover:bg-[#F7F5EF] transition flex items-center gap-1 cursor-pointer">
                        <i data-lucide="satellite" class="w-3 h-3 shrink-0"></i>
                        <span class="hidden sm:inline">{{ __('ui.dashboard.layer_satellite') }}</span>
                    </button>
                    <button type="button" id="layerTerrainBtn" class="layer-btn px-2 sm:px-2.5 py-1 rounded-lg bg-transparent text-[#283B2D] hover:bg-[#F7F5EF] transition flex items-center gap-1 cursor-pointer">
                        <i data-lucide="mountain" class="w-3 h-3 shrink-0"></i>
                        <span class="hidden sm:inline">{{ __('ui.dashboard.layer_terrain') }}</span>
                    </button>
                </div>

                <!-- Tile Error Notice -->
                <div id="liveMapTileError" class="hidden absolute top-16 right-3.5 max-w-xs bg-[#283B2D]/95 text-[#F7F5EF] text-[10px] font-medium px-3 py-1.5 rounded-xl border border-[#C6A36E]/50 shadow-lg z-20">
                    {{ __('ui.shipments.map_tile_error') }}
                </div>

                <!-- User Live GPS Status Pill -->
                <div id="userGpsBanner" class="absolute top-14 left-1/2 -translate-x-1/2 bg-[#344B3A]/95 text-[#F7F5EF] backdrop-blur-md px-3.5 py-1.5 rounded-full shadow-lg border border-[#BAC8AF]/40 z-20 hidden items-center gap-2 text-[10px] font-semibold">
                    <span class="w-2 h-2 rounded-full bg-[#BAC8AF] animate-ping"></span>
                    <span>{{ __('ui.dashboard.your_gps') }} <span id="userGpsAcc" class="text-white font-mono">±12m</span></span>
                    <span class="text-[#BAC8AF]/60">&bull;</span>
                    <span id="userGpsDistanceTag" class="text-[#E8EFE5]">{{ __('ui.dashboard.calculating_distance') }}</span>
                </div>

                <!-- Bottom-Left: Legend Box -->
                <div class="absolute bottom-3 left-3 bg-white/95 backdrop-blur-xs px-2.5 py-1.5 rounded-full shadow-saas-md border border-[#E5E1D6] flex items-center gap-2.5 text-[10px] text-[#283B2D] font-semibold z-20">
                    <span class="flex items-center gap-1.5 whitespace-nowrap">
                        <span class="w-2 h-2 rounded-full bg-[#A58B72] shrink-0"></span>
                        <span id="legendOriginCity">{{ __('ui.dashboard.origin') }}</span>
                    </span>
                    <span class="flex items-center gap-1.5 whitespace-nowrap">
                        <span class="w-2 h-2 rounded-full bg-[#789477] shrink-0"></span>
                        <span>{{ __('ui.dashboard.in_transit') }}</span>
                    </span>
                    <span class="flex items-center gap-1.5 whitespace-nowrap">
                        <span class="w-2 h-2 rounded-full bg-[#344B3A] shrink-0"></span>
                        <span id="legendDestCity">{{ __('ui.dashboard.destination') }}</span>
                    </span>
                    <span id="legendUserGpsItem" class="hidden items-center gap-1.5 text-[#344B3A] font-semibold border-l border-[#E5E1D6] pl-2 whitespace-nowrap">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#789477] opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-[#405747]"></span>
                        </span>
                        <span>{{ __('ui.dashboard.your_location') }}</span>
                    </span>
                </div>

                <!-- Bottom-Right: Live GPS Coordinate Tag (Shown cleanly on >=1400px where it never collides with legend) -->
                <div class="hidden min-[1400px]:flex absolute bottom-3 right-3 bg-white/95 backdrop-blur-xs px-2.5 py-1.5 rounded-full shadow-saas-md border border-[#E5E1D6] text-[9.5px] font-mono font-semibold text-[#283B2D] z-20 items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#789477] animate-pulse"></span>
                    <span id="floatingGpsTag">LAT: 10.4283° N &bull; LON: 76.5422° E</span>
                </div>

                <!-- Map Synchronizing Loader -->
                <div id="liveMapLoader" class="absolute inset-0 bg-[#283B2D]/45 backdrop-blur-xs flex items-center justify-center z-30 transition-opacity hidden">
                    <div class="flex items-center gap-2.5 px-4 py-2.5 bg-[#344B3A] text-white text-xs font-semibold rounded-xl shadow-xl border border-[#BAC8AF]/30">
                        <svg class="animate-spin h-4 w-4 text-[#BAC8AF]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                        <span>{{ __('ui.dashboard.loading_coords') }}</span>
                    </div>
                </div>

            </div>
        </div>

        <!-- RIGHT COLUMN (~38%): Recent Shipments Panel -->
        <div class="bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas p-5 flex flex-col">

            <!-- Header -->
            <div class="flex items-center justify-between pb-3.5 border-b border-[#E5E1D6]">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full bg-[#EFE5D8] text-[#A58B72] flex items-center justify-center shrink-0">
                        <i data-lucide="list-checks" class="w-4 h-4"></i>
                    </div>
                    <h2 class="text-sm sm:text-[15px] font-bold text-[#283B2D] tracking-tight">{{ __('ui.dashboard.recent_shipments') }}</h2>
                </div>

                <a href="{{ route('shipments.index') }}" class="text-xs font-semibold text-[#A58B72] hover:text-[#344B3A] inline-flex items-center gap-1 transition">
                    <span>{{ __('ui.common.view_all') }}</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <!-- Shipment Rows -->
            <div class="mt-2 divide-y divide-[#E5E1D6]/75 flex-1 flex flex-col justify-between">
                @forelse($recentShipments as $rs)
                    @php
                        $hasOpenExc = $rs->exceptions->whereIn('status', ['OPEN', 'INVESTIGATING'])->isNotEmpty();

                        $iconStyle = match(true) {
                            $hasOpenExc || $rs->status === 'CANCELLED' => 'bg-[#F6E6E3] text-[#C77C70]',
                            $rs->status === 'DELIVERED' => 'bg-[#344B3A] text-white',
                            $rs->status === 'IN_TRANSIT' => 'bg-[#E8EFE5] text-[#405747]',
                            $rs->status === 'BOOKED' || $rs->status === 'PICKED_UP' => 'bg-[#E8EFE5] text-[#789477]',
                            default => 'bg-[#EFE5D8] text-[#8E755D]',
                        };

                        $iconName = match(true) {
                            $hasOpenExc || $rs->status === 'CANCELLED' => 'alert-triangle',
                            $rs->status === 'DELIVERED' => 'check-circle-2',
                            $rs->status === 'IN_TRANSIT' => 'truck',
                            default => 'package',
                        };

                        // Official Status Badge Mapping:
                        // Dibuat: Latte | Dipesan: Soft Sage | Dalam Perjalanan: Sage Green | Terkirim: Forest Green | Kendala: Muted Terracotta
                        $pillClass = match(true) {
                            $hasOpenExc || $rs->status === 'CANCELLED' => 'bg-[#F6E6E3] text-[#A45549] border-[#C77C70]/45',
                            $rs->status === 'DELIVERED' => 'bg-[#344B3A] text-white border-[#344B3A]',
                            $rs->status === 'IN_TRANSIT' => 'bg-[#789477] text-white border-[#789477]',
                            $rs->status === 'BOOKED' || $rs->status === 'PICKED_UP' => 'bg-[#E8EFE5] text-[#344B3A] border-[#BAC8AF]',
                            default => 'bg-[#EFE5D8] text-[#6E5945] border-[#D8C5AD]',
                        };

                        $pillLabel = $hasOpenExc ? __('ui.status.EXCEPTION') : __('ui.status.' . $rs->status);
                        $vehicleSummary = $rs->items->pluck('vehicle_model')->filter()->take(2)->implode(', ');
                        $unitCount = $rs->items->sum('quantity');
                        $lastTime = $rs->latestTrackingEvent?->event_time ?? $rs->created_at;
                    @endphp
                    <div class="recent-shipment-row py-3 px-2.5 -mx-2.5 first:mt-1 rounded-xl hover:bg-[#F7F5EF] transition duration-200 cursor-pointer flex items-center justify-between gap-3 text-xs group {{ $loop->first ? 'bg-[#E8EFE5]/55 ring-1 ring-[#BAC8AF]/70' : '' }}"
                         data-shipment-id="{{ $rs->id }}"
                         data-shipment-num="{{ $rs->shipment_number }}">
                        <div class="flex items-start gap-3 min-w-0 flex-1">
                            <div class="w-8 h-8 rounded-full {{ $iconStyle }} flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="{{ $iconName }}" class="w-4 h-4"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5 min-w-0">
                                    <a href="{{ route('shipments.show', $rs->id) }}" onclick="event.stopPropagation()" class="font-bold text-[#283B2D] group-hover:text-[#344B3A] hover:underline font-mono text-[12.5px] truncate">
                                        {{ $rs->shipment_number }}
                                    </a>
                                    @if($rs->is_delayed)
                                        <span class="text-[9.5px] px-1.5 py-0.5 rounded-full bg-[#E9DCCB] text-[#8A6936] font-semibold shrink-0">+{{ $rs->delay_hours }}h</span>
                                    @endif
                                </div>
                                <div class="text-[11px] text-[#586A5C] font-medium mt-0.5 truncate">
                                    {{ $rs->origin->city }} &rarr; {{ $rs->destination->city }}
                                    @if($vehicleSummary)
                                        <span class="text-[#A5A497]">&bull;</span> {{ $vehicleSummary }} ({{ $unitCount }})
                                    @endif
                                </div>
                                <div class="text-[10.5px] text-[#858477] mt-0.5 truncate">
                                    {{ $rs->carrier->name }} &bull; {{ $lastTime->format('M d, Y H:i') }}
                                </div>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10.5px] font-semibold border shrink-0 whitespace-nowrap {{ $pillClass }}">
                            {{ $pillLabel }}
                        </span>
                    </div>
                @empty
                    <div class="py-12 text-center text-xs text-[#858477]">
                        {{ __('ui.dashboard.no_recent_shipments') }}
                    </div>
                @endforelse
            </div>

        </div>

    </section>

    <!-- ========================================================================= -->
    <!-- 4. THREE-COLUMN ANALYTICS SECTION (Status Donut, Carrier Bar, Incidents)  -->
    <!-- ========================================================================= -->
    <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 items-stretch">

        <!-- COLUMN 1: Distribusi Status Pengiriman (Donut Chart + Percentages) -->
        <div class="bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas p-5 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h3 class="text-sm font-bold text-[#283B2D] tracking-tight">{{ __('ui.dashboard.status_distribution') }}</h3>
                    <p class="text-[11px] text-[#858477] mt-0.5">{{ $statusChartTotal }} {{ __('ui.dashboard.chart_shipments_label') }}</p>
                </div>
                <div class="w-8 h-8 rounded-full bg-[#E8EFE5] text-[#344B3A] flex items-center justify-center shrink-0">
                    <i data-lucide="pie-chart" class="w-4 h-4"></i>
                </div>
            </div>

            <div class="relative h-48 flex items-center justify-center my-1">
                <canvas id="statusChart"></canvas>
                <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                    <span class="text-2xl font-bold text-[#283B2D] leading-none">{{ $statusChartTotal }}</span>
                    <span class="text-[10px] font-medium text-[#858477] mt-1">{{ __('ui.dashboard.chart_shipments_label') }}</span>
                </div>
            </div>

            <!-- Percentage Legend -->
            <div class="mt-4 pt-3 border-t border-[#E5E1D6]/80 grid grid-cols-2 gap-x-3 gap-y-2 text-[11px]">
                @foreach($statusChartData as $stKey => $stCount)
                    @php
                        $pct = $statusChartTotal > 0 ? round(($stCount / $statusChartTotal) * 100) : 0;
                        $dotHex = $statusColorMap[$stKey] ?? '#789477';
                    @endphp
                    <div class="flex items-center justify-between gap-1.5 min-w-0">
                        <span class="flex items-center gap-1.5 min-w-0">
                            <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $dotHex }};"></span>
                            <span class="text-[#586A5C] font-medium truncate">{{ __('ui.status.' . $stKey) }}</span>
                        </span>
                        <span class="font-semibold text-[#283B2D] shrink-0">{{ $pct }}%</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- COLUMN 2: Konsinyasi Kendaraan per Mitra Ekspedisi (Bar Chart) -->
        <div class="bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas p-5 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h3 class="text-sm font-bold text-[#283B2D] tracking-tight">{{ __('ui.dashboard.carrier_distribution') }}</h3>
                    <p class="text-[11px] text-[#858477] mt-0.5">{{ count($metrics['carrier_chart'] ?? []) }} {{ __('ui.nav.carriers') }}</p>
                </div>
                <div class="w-8 h-8 rounded-full bg-[#EFE5D8] text-[#A58B72] flex items-center justify-center shrink-0">
                    <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                </div>
            </div>

            <div class="relative flex-1 min-h-[240px]">
                <canvas id="carrierChart"></canvas>
            </div>
        </div>

        <!-- COLUMN 3: Insiden Otomotif Aktif (Soft Sage Card + Shield + Automotive Visual) -->
        <div class="bg-[#E8EFE5] rounded-[16px] border border-[#D4E1CF] shadow-saas p-5 flex flex-col justify-between gap-3.5">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-full bg-[#344B3A] text-white flex items-center justify-center shrink-0 shadow-xs">
                            <i data-lucide="{{ $activeExceptions->count() > 0 ? 'shield-alert' : 'shield-check' }}" class="w-4.5 h-4.5"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm font-bold text-[#283B2D] tracking-tight">{{ __('ui.dashboard.active_incidents') }}</h3>
                            <p class="text-[10.5px] text-[#586A5C] leading-snug">{{ __('ui.dashboard.active_incidents_subtitle') }}</p>
                        </div>
                    </div>
                    <span class="text-[10.5px] font-bold px-2.5 py-1 rounded-full shrink-0 {{ $activeExceptions->count() > 0 ? 'bg-[#C77C70]/20 text-[#9A4B40] border border-[#C77C70]/40' : 'bg-white/80 text-[#344B3A] border border-[#BAC8AF]' }}">
                        {{ __('ui.dashboard.active_count', ['count' => $activeExceptions->count()]) }}
                    </span>
                </div>

                <!-- Automotive Visual Thumbnail -->
                <div class="relative rounded-xl overflow-hidden mt-3.5 border border-[#D4E1CF] bg-[#344B3A] h-28">
                    <img src="{{ asset('images/port-hub-crane.jpg') }}"
                         onerror="this.src='{{ asset('images/dashboard-hero-roro.jpg') }}'"
                         alt="{{ __('ui.dashboard.active_incidents') }}"
                         class="w-full h-full object-cover object-center opacity-85">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#283B2D]/90 via-[#283B2D]/35 to-transparent"></div>
                    <div class="absolute bottom-2.5 left-3 right-3 flex items-center justify-between text-[11px] text-white">
                        <span class="font-semibold flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full {{ $activeExceptions->count() > 0 ? 'bg-[#C6A36E] animate-pulse' : 'bg-[#BAC8AF]' }}"></span>
                            {{ $activeExceptions->count() > 0 ? __('ui.dashboard.active_count', ['count' => $activeExceptions->count()]) : __('ui.status.ON_SCHEDULE') }}
                        </span>
                        <span class="text-[10px] text-[#E8EFE5]/85 font-mono">SLA {{ config('cargotrace.delay_threshold_hours', 12) }}H</span>
                    </div>
                </div>

                <!-- Incident Summary List -->
                <div class="mt-3 space-y-2">
                    @forelse($activeExceptions->take(2) as $exc)
                        <div class="p-3 rounded-xl bg-white/90 border border-[#D9E3D4] text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-[#283B2D] truncate">{{ $exc->exception_type }}</span>
                                <span class="text-[9.5px] font-semibold px-2 py-0.5 rounded-full uppercase shrink-0 {{ $exc->severity === 'CRITICAL' || $exc->severity === 'HIGH' ? 'bg-[#F6E6E3] text-[#A45549]' : 'bg-[#EFE5D8] text-[#8A6936]' }}">
                                    {{ __('ui.severity.' . $exc->severity) }}
                                </span>
                            </div>
                            <p class="text-[11px] text-[#586A5C] mt-1 line-clamp-1">{{ $exc->description }}</p>
                            <div class="flex items-center justify-between gap-2 mt-2 pt-1.5 border-t border-[#E5E1D6]/70 text-[10.5px]">
                                <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="font-mono font-bold text-[#344B3A] hover:text-[#A58B72] transition">
                                    {{ $exc->shipment->shipment_number }} &bull; +{{ $exc->delay_impact_hours }}h
                                </a>
                                <span class="text-[10px] font-semibold text-[#858477]">{{ __('ui.status.' . $exc->status) }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="p-4 rounded-xl bg-white/80 border border-[#D9E3D4] text-center text-xs text-[#586A5C]">
                            {{ __('ui.dashboard.zero_exceptions') }}
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Action Footer -->
            <div class="flex items-center gap-2 pt-1">
                <button type="button" onclick="document.getElementById('activeIncidentsModal').classList.remove('hidden')"
                        class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-[#344B3A] hover:bg-[#405747] text-white text-xs font-semibold rounded-xl shadow-xs transition duration-200 cursor-pointer">
                    <span>{{ __('ui.dashboard.view_details') }}</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </button>
            </div>
        </div>

    </section>

    <!-- Active Incidents Detail & Mitigation Modal -->
    <div id="activeIncidentsModal" class="fixed inset-0 bg-[#283B2D]/55 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-2xl border border-[#E5E1D6] shadow-saas-md max-w-2xl w-full p-6 text-xs space-y-4 max-h-[85vh] flex flex-col">
            <div class="flex items-center justify-between border-b border-[#E5E1D6] pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full bg-[#E8EFE5] text-[#344B3A] flex items-center justify-center">
                        <i data-lucide="shield-alert" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-[#283B2D]">{{ __('ui.dashboard.active_incidents') }}</h3>
                        <p class="text-[11px] text-[#858477]">{{ __('ui.dashboard.active_count', ['count' => $activeExceptions->count()]) }}</p>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('activeIncidentsModal').classList.add('hidden')" class="text-[#858477] hover:text-[#283B2D] cursor-pointer">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="overflow-y-auto space-y-3 pr-1">
                @forelse($activeExceptions as $exc)
                    <div class="p-4 rounded-xl bg-[#F7F5EF] border border-[#E5E1D6] flex flex-col justify-between gap-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="font-bold text-[#283B2D] text-sm">{{ $exc->exception_type }}</div>
                                <p class="text-[#586A5C] mt-1 leading-relaxed">{{ $exc->description }}</p>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <span class="text-[9.5px] font-semibold px-2 py-0.5 rounded-full uppercase {{ $exc->status === 'INVESTIGATING' ? 'bg-[#E9DCCB] text-[#8A6936]' : 'bg-[#F6E6E3] text-[#A45549]' }}">
                                    {{ __('ui.status.' . $exc->status) }}
                                </span>
                                <span class="text-[9.5px] font-semibold px-2 py-0.5 rounded-full uppercase {{ $exc->severity === 'CRITICAL' ? 'bg-[#C77C70] text-white' : 'bg-[#EFE5D8] text-[#6E5945]' }}">
                                    {{ __('ui.severity.' . $exc->severity) }}
                                </span>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2 pt-2.5 border-t border-[#E5E1D6] text-[11px]">
                            <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="font-bold text-[#344B3A] hover:text-[#A58B72] hover:underline font-mono">
                                {{ $exc->shipment->shipment_number }} &bull; +{{ $exc->delay_impact_hours }}h
                            </a>
                            @if(Auth::user()->canManageShipments())
                                <div class="flex items-center gap-1.5">
                                    @if($exc->status === 'OPEN')
                                        <form method="POST" action="{{ route('exceptions.investigate', $exc->id) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-[10.5px] font-semibold px-2.5 py-1 bg-[#C6A36E] hover:bg-[#b08d59] text-white rounded-lg transition cursor-pointer">
                                                {{ __('ui.dashboard.investigate') }}
                                            </button>
                                        </form>
                                    @endif
                                    <button type="button" onclick="document.getElementById('activeIncidentsModal').classList.add('hidden'); openDashboardResolveModal({{ $exc->id }}, @js($exc->exception_type))" class="text-[10.5px] font-semibold px-2.5 py-1 bg-[#344B3A] hover:bg-[#405747] text-white rounded-lg transition cursor-pointer">
                                        {{ __('ui.dashboard.resolve') }}
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center text-xs text-[#858477]">
                        {{ __('ui.dashboard.zero_exceptions') }}
                    </div>
                @endforelse
            </div>

            <div class="flex justify-end pt-2 border-t border-[#E5E1D6]">
                <button type="button" onclick="document.getElementById('activeIncidentsModal').classList.add('hidden')" class="px-4 py-2 bg-[#F7F5EF] hover:bg-[#E9DCCB]/70 text-[#283B2D] border border-[#E5E1D6] font-semibold rounded-xl cursor-pointer">
                    {{ __('ui.common.close') }}
                </button>
            </div>
        </div>
    </div>

    <!-- Quick Resolve Exception Modal on Dashboard -->
    @if(Auth::check() && Auth::user()->canManageShipments())
    <div id="dashboardResolveModal" class="fixed inset-0 bg-[#283B2D]/55 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-2xl border border-[#E5E1D6] shadow-saas-md max-w-md w-full p-6 text-xs space-y-4">
            <div class="flex items-center justify-between border-b border-[#E5E1D6] pb-3">
                <h3 class="text-base font-bold text-[#283B2D]">{{ __('ui.dashboard.resolve_modal_title') }}</h3>
                <button type="button" onclick="document.getElementById('dashboardResolveModal').classList.add('hidden')" class="text-[#858477] hover:text-[#283B2D] cursor-pointer">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form id="dashboardResolveForm" method="POST" action="" class="space-y-3">
                @csrf
                @method('PATCH')
                <p class="text-[#586A5C]">{{ __('ui.dashboard.resolve_modal_prompt') }} <strong id="dashboardResolveType" class="text-[#283B2D]"></strong> {{ __('ui.dashboard.resolve_modal_prompt_suffix') }}</p>
                <div>
                    <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.dashboard.resolution_notes_label') }}</label>
                    <textarea name="resolution_notes" rows="3" required minlength="5" class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] focus:border-[#789477] focus:outline-none text-xs" placeholder="{{ __('ui.dashboard.resolution_notes_placeholder') }}"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('dashboardResolveModal').classList.add('hidden')" class="px-4 py-2 border border-[#E5E1D6] text-[#858477] hover:text-[#283B2D] rounded-xl font-semibold cursor-pointer">{{ __('ui.common.cancel') }}</button>
                    <button type="submit" class="px-5 py-2 bg-[#344B3A] hover:bg-[#405747] text-white rounded-xl font-semibold cursor-pointer">{{ __('ui.dashboard.confirm_resolution') }}</button>
                </div>
            </form>
        </div>
    </div>
    @endif

</div>
@endsection

@push('scripts')
@php
    $dashboardI18n = [
        'pause' => __('ui.dashboard.pause'),
        'resume' => __('ui.dashboard.resume'),
        'autoFollowOn' => __('ui.dashboard.auto_follow_on'),
        'autoFollowOff' => __('ui.dashboard.auto_follow_off'),
        'liveMyLocation' => __('ui.dashboard.live_my_location'),
        'gpsSearching' => __('ui.dashboard.gps_searching'),
        'gpsActive' => __('ui.dashboard.gps_active'),
        'gpsDemo' => __('ui.dashboard.gps_demo'),
        'distanceToCargo' => __('ui.dashboard.distance_to_cargo'),
        'distanceToDest' => __('ui.dashboard.distance_to_dest'),
        'myLocationPin' => __('ui.dashboard.my_location_pin'),
        'origin' => __('ui.dashboard.origin'),
        'destination' => __('ui.dashboard.destination'),
        'chartShipments' => __('ui.dashboard.chart_shipments_label'),
        'popupTelematics' => __('ui.dashboard.js_popup_telematics'),
        'popupGpsPos' => __('ui.dashboard.js_popup_gps_pos'),
        'popupSector' => __('ui.dashboard.js_popup_sector'),
        'popupSpeed' => __('ui.dashboard.js_popup_speed'),
        'popupProgress' => __('ui.dashboard.js_popup_progress'),
        'popupEta' => __('ui.dashboard.js_popup_eta'),
        'popupEnRoute' => __('ui.dashboard.js_popup_en_route'),
        'popupAirCharter' => __('ui.dashboard.js_popup_air_charter'),
        'popupRoroVessel' => __('ui.dashboard.js_popup_roro_vessel'),
        'popupSpeedPrefix' => __('ui.dashboard.js_popup_speed_prefix'),
        'popupUserTitle' => __('ui.dashboard.js_popup_user_title'),
        'popupCoords' => __('ui.dashboard.js_popup_coords'),
        'popupAccuracy' => __('ui.dashboard.js_popup_accuracy'),
        'popupStationary' => __('ui.dashboard.js_popup_stationary'),
        'gpsUnsupported' => __('ui.dashboard.js_gps_unsupported'),
        'gpsModalTitle' => __('ui.dashboard.js_gps_modal_title'),
        'gpsModalDesc' => __('ui.dashboard.js_gps_modal_desc'),
        'gpsDemoBtn' => __('ui.dashboard.js_gps_demo_btn'),
        'close' => __('ui.common.close'),
        'allRoutes' => __('ui.dashboard.all_routes'),
        'statuses' => __('ui.status'),
    ];
@endphp
<script>
document.addEventListener('DOMContentLoaded', function () {
    const I18N = @json($dashboardI18n);
    const ALL_CORRIDORS = @json($allCorridorsPayload);

    // =========================================================================
    // 1. LIVE SHIPMENT TRACKING MAP & GEODESIC SIMULATOR
    // =========================================================================
    const mapContainer = document.getElementById('liveShipmentMap');
    if (mapContainer && typeof L !== 'undefined') {

        const escapeHtml = (value) => String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');

        const liveMap = L.map('liveShipmentMap', {
            zoomControl: false,
            scrollWheelZoom: false,
            attributionControl: true
        }).setView([20, 55], 3);

        const osmTile = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            subdomains: 'abc',
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors'
        });

        const esriSatTile = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19,
            attribution: 'Tiles &copy; Esri &mdash; Source: Esri, Maxar, Earthstar Geographics'
        });

        const esriTopoTile = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 18,
            attribution: 'Tiles &copy; Esri &mdash; Esri, HERE, Garmin, OpenStreetMap contributors'
        });

        let currentTileLayer = osmTile;
        osmTile.addTo(liveMap);

        const tileErrorBanner = document.getElementById('liveMapTileError');
        [osmTile, esriSatTile, esriTopoTile].forEach(layer => {
            layer.on('tileerror', function () {
                if (tileErrorBanner) tileErrorBanner.classList.remove('hidden');
            });
            layer.on('load', function () {
                if (tileErrorBanner) tileErrorBanner.classList.add('hidden');
            });
        });

        function setMapLayer(type) {
            if (currentTileLayer) liveMap.removeLayer(currentTileLayer);

            document.querySelectorAll('.layer-btn').forEach(b => {
                b.classList.remove('bg-[#344B3A]', 'text-white');
                b.classList.add('bg-transparent', 'text-[#283B2D]');
            });

            if (type === 'satellite') {
                currentTileLayer = esriSatTile;
                mapContainer.classList.remove('ct-map-soft');
                const btn = document.getElementById('layerSatelliteBtn');
                if (btn) {
                    btn.classList.remove('bg-transparent', 'text-[#283B2D]');
                    btn.classList.add('bg-[#344B3A]', 'text-white');
                }
            } else if (type === 'terrain') {
                currentTileLayer = esriTopoTile;
                mapContainer.classList.remove('ct-map-soft');
                const btn = document.getElementById('layerTerrainBtn');
                if (btn) {
                    btn.classList.remove('bg-transparent', 'text-[#283B2D]');
                    btn.classList.add('bg-[#344B3A]', 'text-white');
                }
            } else {
                currentTileLayer = osmTile;
                mapContainer.classList.add('ct-map-soft');
                const btn = document.getElementById('layerStreetsBtn');
                if (btn) {
                    btn.classList.remove('bg-transparent', 'text-[#283B2D]');
                    btn.classList.add('bg-[#344B3A]', 'text-white');
                }
            }
            currentTileLayer.addTo(liveMap);
        }

        document.getElementById('layerSatelliteBtn')?.addEventListener('click', () => setMapLayer('satellite'));
        document.getElementById('layerStreetsBtn')?.addEventListener('click', () => setMapLayer('streets'));
        document.getElementById('layerTerrainBtn')?.addEventListener('click', () => setMapLayer('terrain'));

        document.getElementById('mapZoomIn')?.addEventListener('click', () => liveMap.zoomIn());
        document.getElementById('mapZoomOut')?.addEventListener('click', () => liveMap.zoomOut());

        const markersLayer = L.layerGroup().addTo(liveMap);
        const allCorridorsLayer = L.layerGroup().addTo(liveMap);
        let remainingPolyline = null;
        let traversedPolyline = null;
        let planeMarker = null;
        let showingAllRoutes = false;

        let animationFrameId = null;
        let isPlaying = true;
        let autoFollow = true;
        let speedMultiplier = 2;
        let flightProgress = 0.0;
        let lastTimestamp = null;
        let flightDurationMs = 40000;
        let fullFlightPath = [];
        let activeShipmentData = null;

        let userWatchId = null;
        let userMarker = null;
        let userAccuracyCircle = null;
        let userCargoConnector = null;
        let userCurrentCoords = null;
        let cameraMode = 'cargo';
        let demoInterval = null;

        function haversineDistanceKm(lat1, lon1, lat2, lon2) {
            const R = 6371;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                      Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                      Math.sin(dLon / 2) * Math.sin(dLon / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            return Math.round(R * c);
        }

        function toRad(deg) { return deg * Math.PI / 180; }
        function toDeg(rad) { return rad * 180 / Math.PI; }

        function interpolateGreatCircle(lat1, lon1, lat2, lon2, steps = 80) {
            const phi1 = toRad(lat1), lam1 = toRad(lon1);
            const phi2 = toRad(lat2), lam2 = toRad(lon2);

            const d = 2 * Math.asin(Math.sqrt(
                Math.pow(Math.sin((phi2 - phi1) / 2), 2) +
                Math.cos(phi1) * Math.cos(phi2) * Math.pow(Math.sin((lam2 - lam1) / 2), 2)
            ));

            if (d < 1e-6) return [[lat1, lon1]];

            const points = [];
            for (let i = 0; i <= steps; i++) {
                const f = i / steps;
                const A = Math.sin((1 - f) * d) / Math.sin(d);
                const B = Math.sin(f * d) / Math.sin(d);
                const x = A * Math.cos(phi1) * Math.cos(lam1) + B * Math.cos(phi2) * Math.cos(lam2);
                const y = A * Math.cos(phi1) * Math.sin(lam1) + B * Math.cos(phi2) * Math.sin(lam2);
                const z = A * Math.sin(phi1) + B * Math.sin(phi2);
                const phi = Math.atan2(z, Math.sqrt(x * x + y * y));
                const lam = Math.atan2(y, x);
                points.push([toDeg(phi), toDeg(lam)]);
            }
            return points;
        }

        // Mocha Origin Marker (#A58B72)
        function createOriginMarker(city) {
            return L.divIcon({
                className: 'custom-origin-marker',
                html: `
                    <div style="position: relative; width: 0; height: 0;">
                        <div style="position: absolute; transform: translate(-50%, -100%); display: flex; flex-direction: column; align-items: center; cursor: pointer;">
                            <div style="background: #A58B72; width: 26px; height: 26px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 10.5px; border: 2.5px solid white; box-shadow: 0 4px 10px rgba(165,139,114,0.45);">
                                O
                            </div>
                            <div style="background: rgba(40,59,45,0.92); border: 1px solid rgba(186,200,175,0.35); padding: 2px 7px; border-radius: 8px; font-size: 9px; font-weight: 700; color: #F7F5EF; margin-top: 3px; white-space: nowrap; box-shadow: 0 2px 6px rgba(40,59,45,0.22);">
                                ${escapeHtml(city).toUpperCase()}
                            </div>
                        </div>
                    </div>
                `,
                iconSize: [0, 0],
                iconAnchor: [0, 0]
            });
        }

        // Dark Forest Destination Marker (#344B3A) with Sage Pulse Rings
        function createDestinationMarker(city) {
            return L.divIcon({
                className: 'custom-dest-marker',
                html: `
                    <div style="position: relative; width: 0; height: 0; display: flex; align-items: center; justify-content: center;">
                        <div class="animate-radar-1" style="position: absolute; left: -20px; top: -20px; width: 40px; height: 40px; border-radius: 50%; border: 2px solid rgba(120, 148, 119, 0.7); pointer-events: none;"></div>
                        <div class="animate-radar-2" style="position: absolute; left: -32px; top: -32px; width: 64px; height: 64px; border-radius: 50%; border: 1.5px solid rgba(52, 75, 58, 0.45); pointer-events: none;"></div>
                        <div style="position: absolute; transform: translate(-50%, -100%); display: flex; flex-direction: column; align-items: center; cursor: pointer;">
                            <div style="background: #344B3A; width: 26px; height: 26px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 10.5px; border: 2.5px solid white; box-shadow: 0 4px 10px rgba(52,75,58,0.45);">
                                D
                            </div>
                            <div style="background: rgba(40,59,45,0.92); border: 1px solid rgba(186,200,175,0.35); padding: 2px 7px; border-radius: 8px; font-size: 9px; font-weight: 700; color: #F7F5EF; margin-top: 3px; white-space: nowrap; box-shadow: 0 2px 6px rgba(40,59,45,0.22);">
                                ${escapeHtml(city).toUpperCase()}
                            </div>
                        </div>
                    </div>
                `,
                iconSize: [0, 0],
                iconAnchor: [0, 0]
            });
        }

        // Sage Transit Checkpoint Marker (#789477)
        function createTransitMarker(name) {
            return L.divIcon({
                className: 'custom-transit-marker',
                html: `
                    <div style="position: relative; width: 0; height: 0;">
                        <div style="position: absolute; transform: translate(-50%, -100%); display: flex; flex-direction: column; align-items: center;">
                            <div style="background: #789477; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 10px; border: 2px solid white; box-shadow: 0 2px 6px rgba(120,148,119,0.45);">
                                &bull;
                            </div>
                            <div style="background: rgba(255,255,255,0.95); border: 1px solid #E5E1D6; padding: 1px 6px; border-radius: 6px; font-size: 8.5px; font-weight: 600; color: #283B2D; margin-top: 2px; white-space: nowrap;">
                                ${escapeHtml(name)}
                            </div>
                        </div>
                    </div>
                `,
                iconSize: [0, 0],
                iconAnchor: [0, 0]
            });
        }

        // User GPS Location Beacon
        function createUserMarkerIcon() {
            return L.divIcon({
                className: 'custom-user-gps-marker',
                html: `
                    <div style="position: relative; width: 0; height: 0; display: flex; align-items: center; justify-content: center;">
                        <div class="animate-user-gps" style="position: absolute; left: -22px; top: -22px; width: 44px; height: 44px; border-radius: 50%; border: 2px solid rgba(120, 148, 119, 0.8); background: rgba(120, 148, 119, 0.16); pointer-events: none;"></div>
                        <div style="position: absolute; transform: translate(-50%, -50%); display: flex; flex-direction: column; align-items: center; cursor: pointer; z-index: 60;">
                            <div style="background: #405747; width: 26px; height: 26px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; border: 2.5px solid #FFFFFF; box-shadow: 0 4px 12px rgba(52,75,58,0.5);">
                                <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.6">
                                    <circle cx="12" cy="12" r="3" fill="currentColor"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 2v3m0 14v3m10-10h-3M5 12H2"/>
                                </svg>
                            </div>
                            <div style="background: #344B3A; color: #F7F5EF; border: 1px solid #BAC8AF; padding: 2px 8px; border-radius: 9999px; font-size: 9px; font-weight: 700; margin-top: 4px; white-space: nowrap;">
                                ${I18N.myLocationPin}
                            </div>
                        </div>
                    </div>
                `,
                iconSize: [0, 0],
                iconAnchor: [0, 0]
            });
        }

        // Live Vessel / Aircraft Tracking Marker (Dark Forest + Sage Pulse + Crisp Label)
        const planeIcon = L.divIcon({
            className: 'custom-live-plane-marker',
            html: `
                <div style="position: relative; width: 0; height: 0;">
                    <div class="animate-radar-1" style="position: absolute; left: -20px; top: -20px; width: 40px; height: 40px; border-radius: 50%; border: 2px solid rgba(120, 148, 119, 0.7); pointer-events: none;"></div>
                    <div class="animate-radar-2" style="position: absolute; left: -32px; top: -32px; width: 64px; height: 64px; border-radius: 50%; border: 1.5px solid rgba(120, 148, 119, 0.4); pointer-events: none;"></div>
                    <div id="livePlaneRotator" style="position: absolute; left: -17px; top: -17px; width: 34px; height: 34px; border-radius: 50%; background: #344B3A; display: flex; align-items: center; justify-content: center; border: 2.5px solid #FFFFFF; box-shadow: 0 4px 12px rgba(40,59,45,0.45); cursor: pointer; transition: transform 0.08s linear; z-index: 50;">
                        <svg style="width: 17px; height: 17px; color: #FFFFFF;" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
                        </svg>
                    </div>
                    <div class="telemetry-tooltip-box" style="position: absolute; left: 22px; top: -15px; white-space: nowrap; pointer-events: none; z-index: 60;">
                        <div style="background: rgba(52, 75, 58, 0.95); backdrop-filter: blur(6px); padding: 4px 11px; border-radius: 9999px; border: 1px solid rgba(186,200,175,0.45); box-shadow: 0 4px 12px rgba(40,59,45,0.28); font-family: 'Inter', sans-serif; display: flex; align-items: center; gap: 6px; font-size: 10.5px;">
                            <span style="font-weight: 700; color: #FFFFFF;" id="tooltipFlightNumber">CT-2026</span>
                            <span style="color: #BAC8AF;">&bull;</span>
                            <span style="color: #E8EFE5;" id="tooltipSpeed">19 knots</span>
                            <span style="font-weight: 700; color: #283B2D; background: #BAC8AF; padding: 1px 7px; border-radius: 9999px; font-size: 9.5px;" id="tooltipStatus">EN ROUTE</span>
                        </div>
                    </div>
                </div>
            `,
            iconSize: [0, 0],
            iconAnchor: [0, 0]
        });

        function onUserLocationUpdate(lat, lng, accuracy, speed) {
            userCurrentCoords = [lat, lng];
            const latStr = `${Math.abs(lat).toFixed(4)}° ${lat >= 0 ? 'N' : 'S'}`;
            const lngStr = `${Math.abs(lng).toFixed(4)}° ${lng >= 0 ? 'E' : 'W'}`;

            const banner = document.getElementById('userGpsBanner');
            if (banner) { banner.classList.remove('hidden'); banner.classList.add('flex'); }
            const accEl = document.getElementById('userGpsAcc');
            if (accEl) accEl.innerText = `±${Math.round(accuracy)}m`;

            const legendGps = document.getElementById('legendUserGpsItem');
            if (legendGps) { legendGps.classList.remove('hidden'); legendGps.classList.add('flex'); }

            const focusGroup = document.getElementById('cameraFocusGroup');
            if (focusGroup) { focusGroup.classList.remove('hidden'); focusGroup.classList.add('flex'); }

            if (!userMarker) {
                userMarker = L.marker([lat, lng], { icon: createUserMarkerIcon(), zIndexOffset: 4000 }).addTo(liveMap);
                userAccuracyCircle = L.circle([lat, lng], {
                    radius: Math.max(accuracy, 25),
                    color: '#789477',
                    fillColor: '#789477',
                    fillOpacity: 0.16,
                    weight: 1.5
                }).addTo(liveMap);
                cameraMode = 'user';
                setCameraFocusUI('user');
                liveMap.flyTo([lat, lng], 14, { duration: 1.4 });
            } else {
                userMarker.setLatLng([lat, lng]);
                if (userAccuracyCircle) {
                    userAccuracyCircle.setLatLng([lat, lng]);
                    userAccuracyCircle.setRadius(Math.max(accuracy, 25));
                }
            }

            let distCargo = null;
            let distDest = null;
            if (planeMarker) {
                const cPos = planeMarker.getLatLng();
                distCargo = haversineDistanceKm(lat, lng, cPos.lat, cPos.lng);
            }
            if (activeShipmentData?.destination) {
                distDest = haversineDistanceKm(lat, lng, activeShipmentData.destination.lat, activeShipmentData.destination.lng);
            }

            const distTag = document.getElementById('userGpsDistanceTag');
            if (distTag) {
                if (distCargo !== null) distTag.innerText = `${I18N.distanceToCargo} ${distCargo.toLocaleString()} km`;
                else if (distDest !== null) distTag.innerText = `${I18N.distanceToDest} ${distDest.toLocaleString()} km`;
            }

            if (planeMarker) {
                const cPos = planeMarker.getLatLng();
                if (!userCargoConnector) {
                    userCargoConnector = L.polyline([[lat, lng], [cPos.lat, cPos.lng]], {
                        color: '#789477',
                        weight: 2,
                        dashArray: '5, 5',
                        opacity: 0.85
                    }).addTo(liveMap);
                } else {
                    userCargoConnector.setLatLngs([[lat, lng], [cPos.lat, cPos.lng]]);
                }
            }

            userMarker.bindPopup(`
                <div style="font-family: 'Inter', sans-serif; font-size: 12px; min-width: 220px; padding: 4px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #E5E1D6; padding-bottom: 6px; margin-bottom: 8px;">
                        <strong style="color: #344B3A; font-size: 12px;">${I18N.popupUserTitle}</strong>
                        <span style="font-size: 9px; font-weight: 700; background: #E8EFE5; color: #344B3A; padding: 1px 7px; border-radius: 9999px;">LIVE GPS</span>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 4px; color: #586A5C;">
                        <div style="display: flex; justify-content: space-between;"><span style="color: #858477;">${I18N.popupCoords}</span><strong style="color: #283B2D; font-family: monospace;">${latStr}, ${lngStr}</strong></div>
                        <div style="display: flex; justify-content: space-between;"><span style="color: #858477;">${I18N.popupAccuracy}</span><strong style="color: #283B2D;">±${Math.round(accuracy)} m</strong></div>
                        <div style="display: flex; justify-content: space-between;"><span style="color: #858477;">${I18N.popupSpeed}</span><strong style="color: #283B2D;">${speed ? speed + ' km/h' : I18N.popupStationary}</strong></div>
                        ${distCargo !== null ? `<div style="display: flex; justify-content: space-between; margin-top: 4px; padding-top: 4px; border-top: 1px dashed #E5E1D6;"><span style="color: #A58B72; font-weight: 600;">${I18N.distanceToCargo}</span><strong style="color: #A58B72;">${distCargo.toLocaleString()} km</strong></div>` : ''}
                        ${distDest !== null ? `<div style="display: flex; justify-content: space-between;"><span style="color: #344B3A; font-weight: 600;">${I18N.distanceToDest}</span><strong style="color: #344B3A;">${distDest.toLocaleString()} km</strong></div>` : ''}
                    </div>
                </div>
            `);

            if (cameraMode === 'user') {
                liveMap.panTo([lat, lng], { animate: false });
            } else if (cameraMode === 'both' && planeMarker) {
                const cPos = planeMarker.getLatLng();
                liveMap.fitBounds(L.latLngBounds([[lat, lng], [cPos.lat, cPos.lng]]), { padding: [60, 60], maxZoom: 14 });
            }
        }

        function startUserLiveLocation() {
            const btn = document.getElementById('liveUserGpsBtn');
            const text = document.getElementById('userGpsText');
            const ping = document.getElementById('userGpsPing');
            const dot = document.getElementById('userGpsDot');

            if (text) text.innerText = I18N.gpsSearching;
            if (ping) ping.classList.remove('hidden');

            if (!navigator.geolocation) {
                showGpsFallbackModal(I18N.gpsUnsupported);
                return;
            }

            userWatchId = navigator.geolocation.watchPosition(
                (pos) => {
                    if (text) text.innerText = I18N.gpsActive;
                    if (btn) {
                        btn.classList.remove('bg-[#F7F5EF]', 'text-[#344B3A]', 'border-[#BAC8AF]');
                        btn.classList.add('bg-[#344B3A]', 'text-white', 'border-[#344B3A]');
                    }
                    if (dot) dot.classList.replace('bg-[#789477]', 'bg-white');
                    onUserLocationUpdate(pos.coords.latitude, pos.coords.longitude, pos.coords.accuracy || 20, pos.coords.speed ? Math.round(pos.coords.speed * 3.6) : null);
                },
                (err) => {
                    console.warn('GPS Geolocation watch failed:', err);
                    showGpsFallbackModal(err.message);
                },
                { enableHighAccuracy: true, timeout: 12000, maximumAge: 3000 }
            );
        }

        function stopUserLiveLocation() {
            if (userWatchId !== null) { navigator.geolocation.clearWatch(userWatchId); userWatchId = null; }
            if (demoInterval !== null) { clearInterval(demoInterval); demoInterval = null; }

            const btn = document.getElementById('liveUserGpsBtn');
            const text = document.getElementById('userGpsText');
            const ping = document.getElementById('userGpsPing');
            const dot = document.getElementById('userGpsDot');
            const banner = document.getElementById('userGpsBanner');
            const legendGps = document.getElementById('legendUserGpsItem');
            const focusGroup = document.getElementById('cameraFocusGroup');

            if (btn) {
                btn.classList.remove('bg-[#344B3A]', 'text-white', 'border-[#344B3A]');
                btn.classList.add('bg-[#F7F5EF]', 'text-[#344B3A]', 'border-[#BAC8AF]');
            }
            if (text) text.innerText = I18N.liveMyLocation;
            if (dot) dot.classList.replace('bg-white', 'bg-[#789477]');
            if (ping) ping.classList.add('hidden');
            if (banner) banner.classList.add('hidden');
            if (legendGps) legendGps.classList.add('hidden');
            if (focusGroup) focusGroup.classList.add('hidden');

            if (userMarker) { liveMap.removeLayer(userMarker); userMarker = null; }
            if (userAccuracyCircle) { liveMap.removeLayer(userAccuracyCircle); userAccuracyCircle = null; }
            if (userCargoConnector) { liveMap.removeLayer(userCargoConnector); userCargoConnector = null; }

            userCurrentCoords = null;
            cameraMode = 'cargo';
        }

        function toggleUserLiveLocation() {
            if (userWatchId !== null || demoInterval !== null) stopUserLiveLocation();
            else startUserLiveLocation();
        }

        function startDemoGps() {
            stopUserLiveLocation();
            const btn = document.getElementById('liveUserGpsBtn');
            const text = document.getElementById('userGpsText');
            const ping = document.getElementById('userGpsPing');
            const dot = document.getElementById('userGpsDot');

            if (btn) {
                btn.classList.remove('bg-[#F7F5EF]', 'text-[#344B3A]', 'border-[#BAC8AF]');
                btn.classList.add('bg-[#344B3A]', 'text-white', 'border-[#344B3A]');
            }
            if (text) text.innerText = I18N.gpsDemo;
            if (dot) dot.classList.replace('bg-[#789477]', 'bg-white');
            if (ping) ping.classList.remove('hidden');

            let demoLat = -6.1214, demoLng = 106.8822, step = 0;
            onUserLocationUpdate(demoLat, demoLng, 18, 28);
            demoInterval = setInterval(() => {
                step++;
                demoLat += (Math.sin(step / 3) * 0.0006);
                demoLng += (Math.cos(step / 3) * 0.0006);
                onUserLocationUpdate(demoLat, demoLng, 15 + Math.round(Math.random() * 8), 32);
            }, 2200);
        }

        function showGpsFallbackModal(reason) {
            const existing = document.getElementById('gpsFallbackAlert');
            if (existing) existing.remove();

            const alertDiv = document.createElement('div');
            alertDiv.id = 'gpsFallbackAlert';
            alertDiv.className = 'fixed bottom-6 right-6 max-w-sm bg-[#344B3A] text-white p-4 rounded-2xl shadow-saas-md border border-[#BAC8AF]/30 z-50 flex flex-col gap-2.5';
            alertDiv.innerHTML = `
                <div class="flex items-start justify-between">
                    <div>
                        <h4 class="font-bold text-xs text-white">${I18N.gpsModalTitle}</h4>
                        <p class="text-[11px] text-[#E8EFE5]/85 mt-0.5">${I18N.gpsModalDesc}</p>
                    </div>
                    <button type="button" onclick="this.closest('#gpsFallbackAlert').remove()" class="text-[#BAC8AF] hover:text-white text-sm font-bold ml-2 cursor-pointer">&times;</button>
                </div>
                <div class="flex items-center gap-2 pt-2 border-t border-white/10">
                    <button type="button" id="btnRunDemoGps" class="w-full py-1.5 px-3 bg-[#A58B72] hover:bg-[#8E755D] text-white rounded-xl font-semibold text-xs transition cursor-pointer">
                        ${I18N.gpsDemoBtn}
                    </button>
                    <button type="button" onclick="this.closest('#gpsFallbackAlert').remove()" class="py-1.5 px-3 bg-white/10 hover:bg-white/20 text-[#E8EFE5] rounded-xl text-xs font-semibold transition cursor-pointer">
                        ${I18N.close}
                    </button>
                </div>
            `;
            document.body.appendChild(alertDiv);
            document.getElementById('btnRunDemoGps')?.addEventListener('click', () => {
                alertDiv.remove();
                startDemoGps();
            });
        }

        function setCameraFocusUI(mode) {
            cameraMode = mode;
            const cargoBtn = document.getElementById('focusCargoBtn');
            const userBtn = document.getElementById('focusUserBtn');
            const allBtn = document.getElementById('focusAllBtn');

            [cargoBtn, userBtn, allBtn].forEach(b => {
                b?.classList.remove('bg-[#344B3A]', 'text-white');
                b?.classList.add('bg-transparent', 'text-[#858477]');
            });

            if (mode === 'cargo') {
                cargoBtn?.classList.replace('bg-transparent', 'bg-[#344B3A]');
                cargoBtn?.classList.replace('text-[#858477]', 'text-white');
                if (planeMarker) liveMap.panTo(planeMarker.getLatLng(), { animate: true });
            } else if (mode === 'user') {
                userBtn?.classList.replace('bg-transparent', 'bg-[#344B3A]');
                userBtn?.classList.replace('text-[#858477]', 'text-white');
                if (userCurrentCoords) liveMap.flyTo(userCurrentCoords, 14, { duration: 1.2 });
            } else if (mode === 'both') {
                allBtn?.classList.replace('bg-transparent', 'bg-[#344B3A]');
                allBtn?.classList.replace('text-[#858477]', 'text-white');
                if (userCurrentCoords && planeMarker) {
                    const cPos = planeMarker.getLatLng();
                    liveMap.fitBounds(L.latLngBounds([userCurrentCoords, [cPos.lat, cPos.lng]]), { padding: [60, 60] });
                }
            }
        }

        document.getElementById('liveUserGpsBtn')?.addEventListener('click', toggleUserLiveLocation);
        document.getElementById('focusCargoBtn')?.addEventListener('click', () => setCameraFocusUI('cargo'));
        document.getElementById('focusUserBtn')?.addEventListener('click', () => setCameraFocusUI('user'));
        document.getElementById('focusAllBtn')?.addEventListener('click', () => setCameraFocusUI('both'));

        // Toggle "Semua" (All Corridors Overview)
        const showAllBtn = document.getElementById('showAllRoutesBtn');
        function setAllRoutesMode(enable) {
            showingAllRoutes = enable;
            allCorridorsLayer.clearLayers();
            if (!enable) {
                showAllBtn?.classList.remove('bg-[#344B3A]', 'text-white', 'border-[#344B3A]');
                showAllBtn?.classList.add('bg-[#F7F5EF]', 'text-[#283B2D]', 'border-[#E5E1D6]');
                return;
            }

            showAllBtn?.classList.remove('bg-[#F7F5EF]', 'text-[#283B2D]', 'border-[#E5E1D6]');
            showAllBtn?.classList.add('bg-[#344B3A]', 'text-white', 'border-[#344B3A]');

            const bounds = [];
            ALL_CORRIDORS.forEach(c => {
                if (!c.origin?.lat && !c.origin?.lng) return;
                if (!c.destination?.lat && !c.destination?.lng) return;
                const pts = interpolateGreatCircle(c.origin.lat, c.origin.lng, c.destination.lat, c.destination.lng, 40);
                bounds.push([c.origin.lat, c.origin.lng], [c.destination.lat, c.destination.lng]);
                L.polyline(pts, {
                    color: '#789477',
                    weight: 2,
                    dashArray: '4, 6',
                    opacity: 0.7
                }).addTo(allCorridorsLayer).bindPopup(`<strong>${escapeHtml(c.shipment_number)}</strong><br/>${escapeHtml(c.origin.city)} &rarr; ${escapeHtml(c.destination.city)}<br/><span>${escapeHtml(c.carrier || '')}</span>`);
            });

            if (bounds.length > 1) {
                autoFollow = false;
                if (autoFollowBtn && followDot && followText) {
                    autoFollowBtn.className = 'inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-[#F7F5EF] text-[#858477] border border-[#E5E1D6] font-semibold rounded-xl transition text-[11px] cursor-pointer';
                    followDot.className = 'w-1.5 h-1.5 rounded-full bg-[#A5A497]';
                    followText.innerText = I18N.autoFollowOff;
                }
                liveMap.fitBounds(bounds, { padding: [45, 45], maxZoom: 4 });
            }
        }

        showAllBtn?.addEventListener('click', () => setAllRoutesMode(!showingAllRoutes));

        async function loadShipmentRoute(shipmentId) {
            if (!shipmentId) return;
            const loader = document.getElementById('liveMapLoader');
            if (loader) loader.classList.remove('hidden');

            try {
                const response = await fetch(`/shipments/${shipmentId}/coordinates`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!response.ok) throw new Error('Network error');
                const result = await response.json();
                if (!result.success || !result.data) throw new Error('Invalid data');

                activeShipmentData = result.data;
                setupFlightCorridor(activeShipmentData);
            } catch (err) {
                console.error('Failed to load shipment coordinates:', err);
                setupDefaultDemoRoute();
            } finally {
                if (loader) loader.classList.add('hidden');
            }
        }

        function setupFlightCorridor(d) {
            setAllRoutesMode(false);
            markersLayer.clearLayers();
            if (remainingPolyline) { liveMap.removeLayer(remainingPolyline); remainingPolyline = null; }
            if (traversedPolyline) { liveMap.removeLayer(traversedPolyline); traversedPolyline = null; }
            if (planeMarker) { liveMap.removeLayer(planeMarker); planeMarker = null; }

            const origin = d.origin;
            const dest = d.destination;
            if (!origin || !dest) return;

            fullFlightPath = [];
            const waypoints = [[origin.lat, origin.lng]];

            if (d.events && d.events.length > 0) {
                d.events.forEach(evt => {
                    if (evt.lat && evt.lng &&
                        (Math.abs(evt.lat - origin.lat) > 0.1 || Math.abs(evt.lng - origin.lng) > 0.1) &&
                        (Math.abs(evt.lat - dest.lat) > 0.1 || Math.abs(evt.lng - dest.lng) > 0.1)) {
                        waypoints.push([evt.lat, evt.lng]);
                        L.marker([evt.lat, evt.lng], {
                            icon: createTransitMarker(evt.location_name ? evt.location_name.split(' ')[0] : 'Transit')
                        }).addTo(markersLayer).bindPopup(`<strong>Checkpoint:</strong> ${escapeHtml(evt.location_name)}<br/>${escapeHtml(evt.description)}`);
                    }
                });
            }
            waypoints.push([dest.lat, dest.lng]);

            for (let i = 0; i < waypoints.length - 1; i++) {
                const seg = interpolateGreatCircle(waypoints[i][0], waypoints[i][1], waypoints[i+1][0], waypoints[i+1][1], 80);
                if (i > 0) seg.shift();
                fullFlightPath = fullFlightPath.concat(seg);
            }

            L.marker([origin.lat, origin.lng], {
                icon: createOriginMarker(origin.city || 'Origin')
            }).addTo(markersLayer).bindPopup(`<strong>ORIGIN:</strong> ${escapeHtml(origin.name)} (${escapeHtml(origin.city)}, ${escapeHtml(origin.country)})`);

            L.marker([dest.lat, dest.lng], {
                icon: createDestinationMarker(dest.city || 'Destination')
            }).addTo(markersLayer).bindPopup(`<strong>DESTINATION:</strong> ${escapeHtml(dest.name)} (${escapeHtml(dest.city)}, ${escapeHtml(dest.country)})`);

            // Remaining corridor (Soft Sage-Blue dashed)
            remainingPolyline = L.polyline(fullFlightPath, {
                color: '#6F91A7',
                weight: 2.5,
                dashArray: '6, 6',
                opacity: 0.8
            }).addTo(liveMap);

            // Traversed route line (Sage Green #789477)
            traversedPolyline = L.polyline([], {
                color: '#789477',
                weight: 3.5,
                opacity: 0.95
            }).addTo(liveMap);

            const startPoint = fullFlightPath[0];
            planeMarker = L.marker(startPoint, {
                icon: planeIcon,
                zIndexOffset: 3000
            }).addTo(liveMap);

            planeMarker.bindPopup(`
                <div style="font-family: 'Inter', sans-serif; font-size: 12px; min-width: 220px; padding: 4px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #E5E1D6; padding-bottom: 6px; margin-bottom: 8px;">
                        <div>
                            <span style="font-size: 9px; font-weight: 700; color: #789477; text-transform: uppercase;">${I18N.popupTelematics}</span>
                            <div style="font-weight: 700; font-size: 13px; color: #283B2D;" id="popShipmentNum">${escapeHtml(d.shipment_number)}</div>
                        </div>
                        <span style="font-size: 9px; font-weight: 700; background: #E8EFE5; color: #344B3A; padding: 2px 8px; border-radius: 9999px; border: 1px solid #BAC8AF;">${escapeHtml(I18N.statuses[d.status] || d.status || I18N.popupEnRoute)}</span>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 4px; color: #586A5C;">
                        <div style="display: flex; justify-content: space-between;"><span style="color: #858477;">${I18N.popupGpsPos}</span><strong style="color: #283B2D; font-family: monospace;" id="popCoords">--</strong></div>
                        <div style="display: flex; justify-content: space-between;"><span style="color: #858477;">${I18N.popupSector}</span><strong style="color: #283B2D; text-align: right; max-width: 130px;" id="popSector">${I18N.popupEnRoute}</strong></div>
                        <div style="display: flex; justify-content: space-between;"><span style="color: #858477;">${I18N.popupSpeed}</span><strong style="color: #283B2D;" id="popSpeed">19 knots</strong></div>
                        <div style="display: flex; justify-content: space-between;"><span style="color: #858477;">${I18N.popupProgress}</span><strong style="color: #A58B72;" id="popProgress">0.0%</strong></div>
                        <div style="display: flex; justify-content: space-between;"><span style="color: #858477;">${I18N.popupEta}</span><strong style="color: #344B3A;" id="popEta">${d.estimated_arrival || d.expected_arrival || '--'}</strong></div>
                    </div>
                </div>
            `);

            liveMap.fitBounds(remainingPolyline.getBounds(), { padding: [50, 50], maxZoom: 6 });

            const isAirFreight = d.service_type === 'AIR_FREIGHT';
            document.getElementById('quickAirwayText').innerText = `${origin.city} → ${dest.city}`;
            document.getElementById('legendOriginCity').innerText = `${I18N.origin} (${origin.city})`;
            document.getElementById('legendDestCity').innerText = `${I18N.destination} (${dest.city})`;
            const ttFlight = document.getElementById('tooltipFlightNumber');
            if (ttFlight) ttFlight.innerText = `${isAirFreight ? I18N.popupAirCharter : I18N.popupRoroVessel} ${d.shipment_number}`;
            const ttSpeedEl = document.getElementById('tooltipSpeed');
            if (ttSpeedEl) ttSpeedEl.innerText = isAirFreight ? `${I18N.popupSpeedPrefix} 840 km/h` : `${I18N.popupSpeedPrefix} 19 knots`;
            const popSpeedEl = document.getElementById('popSpeed');
            if (popSpeedEl) popSpeedEl.innerText = isAirFreight ? '840 km/h' : '19 knots (Ro-Ro)';

            flightProgress = 0.0;
            lastTimestamp = performance.now();
            if (!animationFrameId) {
                animationFrameId = requestAnimationFrame(animateFlight);
            }
        }

        function setupDefaultDemoRoute() {
            setupFlightCorridor({
                shipment_number: 'CT-2026-RORO-8841',
                status: 'IN_TRANSIT',
                carrier: 'Wallenius Wilhelmsen',
                service_type: 'RORO_SEA',
                origin: { name: 'Jakarta / Tanjung Priok Car Terminal (IKT)', city: 'Jakarta', country: 'Indonesia', lat: -6.0967, lng: 106.8858 },
                destination: { name: 'Rotterdam Ro-Ro & EV Hub', city: 'Rotterdam', country: 'Netherlands', lat: 51.9054, lng: 4.4666 },
                events: [
                    { location_name: 'Singapore PSA Automotive Transshipment Hub', lat: 1.2640, lng: 103.8220, description: 'CBU EV transit verification' }
                ],
                estimated_arrival: 'Pending'
            });
        }

        function animateFlight(now) {
            if (!lastTimestamp) lastTimestamp = now;
            const dt = (now - lastTimestamp) / 1000;
            lastTimestamp = now;

            if (isPlaying && fullFlightPath.length > 1) {
                const step = (dt / (flightDurationMs / 1000)) * speedMultiplier;
                flightProgress += step;

                if (flightProgress >= 1.0) {
                    flightProgress = 1.0;
                    setTimeout(() => {
                        if (flightProgress >= 1.0) flightProgress = 0.0;
                    }, 2000);
                }

                const totalSteps = fullFlightPath.length - 1;
                const floatIdx = Math.max(0, Math.min(flightProgress, 1)) * totalSteps;
                const curIdx = Math.max(0, Math.min(Math.floor(floatIdx), totalSteps - 1));
                const alpha = floatIdx - curIdx;

                const p1 = fullFlightPath[curIdx];
                if (!p1) {
                    animationFrameId = requestAnimationFrame(animateFlight);
                    return;
                }
                const p2 = fullFlightPath[curIdx + 1] || p1;

                const curLat = p1[0] + alpha * (p2[0] - p1[0]);
                const curLng = p1[1] + alpha * (p2[1] - p1[1]);

                if (planeMarker) {
                    planeMarker.setLatLng([curLat, curLng]);
                    const pt1 = liveMap.latLngToContainerPoint(p1);
                    const pt2 = liveMap.latLngToContainerPoint(p2);
                    const rad = Math.atan2(pt2.y - pt1.y, pt2.x - pt1.x);
                    const screenAngle = (rad * 180 / Math.PI) + 90;
                    const rotator = document.getElementById('livePlaneRotator');
                    if (rotator) rotator.style.transform = `rotate(${screenAngle}deg)`;
                }

                if (traversedPolyline) {
                    const traversedCoords = fullFlightPath.slice(0, curIdx + 1);
                    traversedCoords.push([curLat, curLng]);
                    traversedPolyline.setLatLngs(traversedCoords);
                }

                if (userCurrentCoords) {
                    if (userCargoConnector) userCargoConnector.setLatLngs([userCurrentCoords, [curLat, curLng]]);
                    const distCargo = haversineDistanceKm(userCurrentCoords[0], userCurrentCoords[1], curLat, curLng);
                    const distTag = document.getElementById('userGpsDistanceTag');
                    if (distTag) distTag.innerText = `${I18N.distanceToCargo} ${distCargo.toLocaleString()} km`;
                }

                if (autoFollow && !showingAllRoutes && flightProgress < 1.0 && cameraMode === 'cargo') {
                    liveMap.panTo([curLat, curLng], { animate: false });
                }

                const latStr = `${Math.abs(curLat).toFixed(4)}° ${curLat >= 0 ? 'N' : 'S'}`;
                const lngStr = `${Math.abs(curLng).toFixed(4)}° ${curLng >= 0 ? 'E' : 'W'}`;
                const percentStr = (flightProgress * 100).toFixed(1) + '%';

                const gpsTag = document.getElementById('floatingGpsTag');
                if (gpsTag) gpsTag.innerText = `LAT: ${latStr} • LON: ${lngStr}`;

                const ttSpeed = document.getElementById('tooltipSpeed');
                if (ttSpeed) ttSpeed.innerText = activeShipmentData?.service_type === 'AIR_FREIGHT' ? `${I18N.popupSpeedPrefix} 840 km/h` : `${I18N.popupSpeedPrefix} 19 knots`;

                const popCoords = document.getElementById('popCoords');
                if (popCoords) popCoords.innerText = `${latStr}, ${lngStr}`;

                const popProgress = document.getElementById('popProgress');
                if (popProgress) popProgress.innerText = percentStr;
            }

            animationFrameId = requestAnimationFrame(animateFlight);
        }

        const playPauseBtn = document.getElementById('playPauseBtn');
        const playIcon = document.getElementById('playIcon');
        const pauseIcon = document.getElementById('pauseIcon');
        const playPauseText = document.getElementById('playPauseText');

        playPauseBtn?.addEventListener('click', function () {
            isPlaying = !isPlaying;
            if (isPlaying) {
                playIcon.classList.add('hidden');
                pauseIcon.classList.remove('hidden');
                playPauseText.innerText = I18N.pause;
                lastTimestamp = performance.now();
            } else {
                playIcon.classList.remove('hidden');
                pauseIcon.classList.add('hidden');
                playPauseText.innerText = I18N.resume;
            }
        });

        document.getElementById('resetFlightBtn')?.addEventListener('click', function () {
            flightProgress = 0.0;
            lastTimestamp = performance.now();
            if (traversedPolyline) traversedPolyline.setLatLngs([]);
            if (fullFlightPath.length > 0 && planeMarker) {
                planeMarker.setLatLng(fullFlightPath[0]);
                liveMap.panTo(fullFlightPath[0], { animate: true });
            }
        });

        const autoFollowBtn = document.getElementById('autoFollowBtn');
        const followDot = document.getElementById('followDot');
        const followText = document.getElementById('followText');

        autoFollowBtn?.addEventListener('click', function () {
            autoFollow = !autoFollow;
            if (autoFollow) {
                autoFollowBtn.className = 'inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-[#E8EFE5] text-[#344B3A] border border-[#BAC8AF] font-semibold rounded-xl transition text-[11px] cursor-pointer';
                followDot.className = 'w-1.5 h-1.5 rounded-full bg-[#789477] animate-pulse';
                followText.innerText = I18N.autoFollowOn;
            } else {
                autoFollowBtn.className = 'inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-[#F7F5EF] text-[#858477] border border-[#E5E1D6] font-semibold rounded-xl transition text-[11px] cursor-pointer';
                followDot.className = 'w-1.5 h-1.5 rounded-full bg-[#A5A497]';
                followText.innerText = I18N.autoFollowOff;
            }
        });

        document.querySelectorAll('.speed-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.speed-btn').forEach(b => {
                    b.classList.remove('bg-[#A58B72]', 'text-white');
                    b.classList.add('bg-transparent', 'text-[#858477]');
                });
                this.classList.remove('bg-transparent', 'text-[#858477]');
                this.classList.add('bg-[#A58B72]', 'text-white');
                speedMultiplier = parseFloat(this.getAttribute('data-speed')) || 2;
            });
        });

        const selector = document.getElementById('liveShipmentSelector');
        selector?.addEventListener('change', function () {
            loadShipmentRoute(this.value);
        });

        document.querySelectorAll('.recent-shipment-row').forEach(row => {
            row.addEventListener('click', function () {
                const shipId = this.getAttribute('data-shipment-id');
                if (selector && shipId) {
                    selector.value = shipId;
                    loadShipmentRoute(shipId);
                }
                document.querySelectorAll('.recent-shipment-row').forEach(r => r.classList.remove('bg-[#E8EFE5]/55', 'ring-1', 'ring-[#BAC8AF]/70'));
                this.classList.add('bg-[#E8EFE5]/55', 'ring-1', 'ring-[#BAC8AF]/70');
            });
        });

        if (selector && selector.value) {
            loadShipmentRoute(selector.value);
        } else {
            setupDefaultDemoRoute();
        }
    }

    // =========================================================================
    // 2. ANALYTICS CHARTS (Official Sage, Forest, Mocha & Latte Palette)
    // =========================================================================
    window.openDashboardResolveModal = function (id, type) {
        const modal = document.getElementById('dashboardResolveModal');
        const form = document.getElementById('dashboardResolveForm');
        const label = document.getElementById('dashboardResolveType');
        if (modal && form && label) {
            label.innerText = type;
            form.action = '/exceptions/' + id + '/resolve';
            modal.classList.remove('hidden');
        }
    };

    if (typeof Chart !== 'undefined') {
        Chart.defaults.font.family = "'Inter', ui-sans-serif, system-ui, sans-serif";
        Chart.defaults.color = '#858477';

        const statusEl = document.getElementById('statusChart');
        if (statusEl) {
            const statusData = @json($metrics['status_chart']);
            const statusKeys = Object.keys(statusData);
            const statusPalette = {
                CREATED: '#D8C5AD',
                BOOKED: '#BAC8AF',
                PICKED_UP: '#A58B72',
                IN_TRANSIT: '#789477',
                DELIVERED: '#344B3A',
                CANCELLED: '#C77C70',
            };
            new Chart(statusEl.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: statusKeys.map(k => I18N.statuses[k] || k),
                    datasets: [{
                        data: Object.values(statusData),
                        backgroundColor: statusKeys.map(k => statusPalette[k] || '#789477'),
                        borderWidth: 2,
                        borderColor: '#FFFFFF',
                        hoverOffset: 4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '72%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#283B2D',
                            titleColor: '#FFFFFF',
                            bodyColor: '#E8EFE5',
                            padding: 10,
                            cornerRadius: 10,
                        }
                    }
                }
            });
        }

        const carrierEl = document.getElementById('carrierChart');
        if (carrierEl) {
            const carrierData = @json($metrics['carrier_chart']);
            const barColors = ['#789477', '#A58B72', '#405747', '#D8C5AD', '#6F91A7', '#BAC8AF'];
            const shortCarrierLabel = (name) => {
                const clean = String(name || '').replace(/\s*\([^)]*\)/g, '').trim();
                const words = clean.split(/\s+/);
                if (words.length <= 1) return clean;
                if (words.length === 2) return [words[0], words[1]];
                return [words.slice(0, 2).join(' '), words.slice(2).join(' ')];
            };
            new Chart(carrierEl.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: carrierData.map(c => shortCarrierLabel(c.name)),
                    datasets: [{
                        label: I18N.chartShipments,
                        data: carrierData.map(c => c.count),
                        backgroundColor: carrierData.map((_, i) => barColors[i % barColors.length]),
                        borderRadius: 8,
                        maxBarThickness: 36,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0, font: { size: 10.5 }, color: '#858477' },
                            grid: { color: '#EFECE3' },
                            border: { display: false }
                        },
                        x: {
                            ticks: { autoSkip: false, font: { size: 10 }, color: '#586A5C', maxRotation: 0, minRotation: 0 },
                            grid: { display: false },
                            border: { display: false }
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#283B2D',
                            titleColor: '#FFFFFF',
                            bodyColor: '#E8EFE5',
                            padding: 10,
                            cornerRadius: 10,
                            callbacks: {
                                title: (items) => carrierData[items[0]?.dataIndex]?.name || ''
                            }
                        }
                    }
                }
            });
        }
    }
});
</script>
@endpush

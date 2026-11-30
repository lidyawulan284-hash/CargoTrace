@extends('layouts.app')

@section('title', __('ui.shipments.index_title'))

@section('breadcrumb')
    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-[#A5A497]"></i>
    <span class="font-semibold text-[#283B2D]">{{ __('ui.nav.vehicle_shipments') }}</span>
@endsection

@section('content')
<div class="space-y-5">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#283B2D] tracking-tight">{{ __('ui.shipments.heading') }}</h1>
            <p class="text-xs sm:text-sm text-[#858477] mt-0.5">{{ __('ui.shipments.subheading') }}</p>
        </div>
        @if(Auth::user()->canManageShipments())
            <a href="{{ route('shipments.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#A58B72] hover:bg-[#8E755D] text-white text-xs font-semibold rounded-xl shadow-xs transition duration-200 self-start sm:self-auto">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>{{ __('ui.shipments.new_booking') }}</span>
            </a>
        @endif
    </div>

    <!-- 5 KPI Stat Cards (Clickable Quick Filters) -->
    @php
        $isAllShipments = ! request()->filled('status') && ! request()->filled('status_group') && ! request()->filled('has_exception') && ! request()->filled('is_delayed') && ! request()->filled('search') && ! request()->filled('carrier_id') && ! request()->filled('origin_id') && ! request()->filled('destination_id');
        $isBookedGroup = request('status_group') === 'booked';
        $isInTransitGroup = request('status_group') === 'in_transit' || request('status') === 'IN_TRANSIT';
        $isDeliveredFilter = request('status') === 'DELIVERED';
        $isExceptionFilter = request('has_exception') === '1';
    @endphp
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        <a href="{{ route('shipments.index') }}#shipments-list"
           class="group bg-white rounded-[16px] border {{ $isAllShipments ? 'border-[#344B3A] ring-2 ring-[#344B3A]/20' : 'border-[#E5E1D6] hover:border-[#344B3A]' }} shadow-saas p-4 flex items-center justify-between gap-2.5 transition duration-200 hover:-translate-y-0.5 cursor-pointer">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-full bg-[#E8EFE5] text-[#344B3A] flex items-center justify-center shrink-0">
                    <i data-lucide="package" class="w-4.5 h-4.5"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[11px] font-medium text-[#858477] truncate">{{ __('ui.dashboard.total_shipments') }}</div>
                    <div class="text-xl font-bold text-[#283B2D]">{{ $stats['total'] ?? $shipments->total() }}</div>
                </div>
            </div>
            <i data-lucide="arrow-up-right" class="w-4 h-4 text-[#A5A497] group-hover:text-[#344B3A] shrink-0 transition"></i>
        </a>

        <a href="{{ route('shipments.index', ['status_group' => 'booked']) }}#shipments-list"
           class="group bg-white rounded-[16px] border {{ $isBookedGroup ? 'border-[#789477] ring-2 ring-[#789477]/20' : 'border-[#E5E1D6] hover:border-[#789477]' }} shadow-saas p-4 flex items-center justify-between gap-2.5 transition duration-200 hover:-translate-y-0.5 cursor-pointer">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-full bg-[#E8EFE5] text-[#789477] flex items-center justify-center shrink-0">
                    <i data-lucide="calendar-check" class="w-4.5 h-4.5"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[11px] font-medium text-[#858477] truncate">{{ __('ui.redesign.booked_shipments') }}</div>
                    <div class="text-xl font-bold text-[#283B2D]">{{ $stats['booked'] ?? 0 }}</div>
                </div>
            </div>
            <i data-lucide="arrow-up-right" class="w-4 h-4 text-[#A5A497] group-hover:text-[#789477] shrink-0 transition"></i>
        </a>

        <a href="{{ route('shipments.index', ['status_group' => 'in_transit']) }}#shipments-list"
           class="group bg-white rounded-[16px] border {{ $isInTransitGroup ? 'border-[#A58B72] ring-2 ring-[#A58B72]/20' : 'border-[#E5E1D6] hover:border-[#A58B72]' }} shadow-saas p-4 flex items-center justify-between gap-2.5 transition duration-200 hover:-translate-y-0.5 cursor-pointer">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-full bg-[#EFE5D8] text-[#A58B72] flex items-center justify-center shrink-0">
                    <i data-lucide="truck" class="w-4.5 h-4.5"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[11px] font-medium text-[#858477] truncate">{{ __('ui.dashboard.in_transit') }}</div>
                    <div class="text-xl font-bold text-[#283B2D]">{{ $stats['in_transit'] ?? 0 }}</div>
                </div>
            </div>
            <i data-lucide="arrow-up-right" class="w-4 h-4 text-[#A5A497] group-hover:text-[#A58B72] shrink-0 transition"></i>
        </a>

        <a href="{{ route('shipments.index', ['status' => 'DELIVERED']) }}#shipments-list"
           class="group bg-white rounded-[16px] border {{ $isDeliveredFilter ? 'border-[#405747] ring-2 ring-[#405747]/20' : 'border-[#E5E1D6] hover:border-[#405747]' }} shadow-saas p-4 flex items-center justify-between gap-2.5 transition duration-200 hover:-translate-y-0.5 cursor-pointer">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-full bg-[#E8EFE5] text-[#405747] flex items-center justify-center shrink-0">
                    <i data-lucide="check-circle-2" class="w-4.5 h-4.5"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[11px] font-medium text-[#858477] truncate">{{ __('ui.dashboard.delivered') }}</div>
                    <div class="text-xl font-bold text-[#283B2D]">{{ $stats['delivered'] ?? 0 }}</div>
                </div>
            </div>
            <i data-lucide="arrow-up-right" class="w-4 h-4 text-[#A5A497] group-hover:text-[#405747] shrink-0 transition"></i>
        </a>

        <a href="{{ route('shipments.index', ['has_exception' => '1']) }}#shipments-list"
           class="group bg-white rounded-[16px] border {{ $isExceptionFilter ? 'border-[#C77C70] ring-2 ring-[#C77C70]/25' : 'border-[#E5E1D6] hover:border-[#C77C70]' }} shadow-saas p-4 flex items-center justify-between gap-2.5 col-span-2 sm:col-span-1 transition duration-200 hover:-translate-y-0.5 cursor-pointer">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-full bg-[#F6E6E3] text-[#C77C70] flex items-center justify-center shrink-0">
                    <i data-lucide="alert-triangle" class="w-4.5 h-4.5"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[11px] font-medium text-[#858477] truncate">{{ __('ui.redesign.exception_shipments') }}</div>
                    <div class="text-xl font-bold text-[#283B2D]">{{ $stats['exceptions'] ?? 0 }}</div>
                </div>
            </div>
            <i data-lucide="arrow-up-right" class="w-4 h-4 text-[#A5A497] group-hover:text-[#C77C70] shrink-0 transition"></i>
        </a>
    </div>

    <!-- Server-Side Filter, Search & Sorting Bar -->
    <div class="bg-white p-5 rounded-[16px] border border-[#E5E1D6] shadow-saas">
        <form method="GET" action="{{ route('shipments.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-12 gap-3 text-xs">

            <div class="lg:col-span-3">
                <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.search_label') }}</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="{{ __('ui.shipments.search_placeholder') }}"
                       class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] focus:border-[#789477] text-[#283B2D] placeholder-[#A5A497] focus:outline-none focus:ring-2 focus:ring-[#789477]/20 transition">
            </div>

            <div class="lg:col-span-2">
                <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.common.status') }}</label>
                <select name="status" class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] focus:border-[#789477] text-[#283B2D] focus:outline-none">
                    <option value="">{{ __('ui.shipments.all_statuses') }}</option>
                    @foreach(\App\Models\Shipment::STATUSES as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ __('ui.status.' . $st) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.carrier') }}</label>
                <select name="carrier_id" class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] focus:border-[#789477] text-[#283B2D] focus:outline-none">
                    <option value="">{{ __('ui.shipments.all_carriers') }}</option>
                    @foreach($carriers as $c)
                        <option value="{{ $c->id }}" {{ (string) request('carrier_id') === (string) $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.origin_hub') }}</label>
                <select name="origin_id" class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] focus:border-[#789477] text-[#283B2D] focus:outline-none">
                    <option value="">{{ __('ui.shipments.all_origins') }}</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ (string) request('origin_id') === (string) $loc->id ? 'selected' : '' }}>{{ $loc->code }} &bull; {{ $loc->city }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-3">
                <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.destination_hub') }}</label>
                <select name="destination_id" class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] focus:border-[#789477] text-[#283B2D] focus:outline-none">
                    <option value="">{{ __('ui.shipments.all_destinations') }}</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ (string) request('destination_id') === (string) $loc->id ? 'selected' : '' }}>{{ $loc->code }} &bull; {{ $loc->city }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.delay_state') }}</label>
                <select name="is_delayed" class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] focus:border-[#789477] text-[#283B2D] focus:outline-none">
                    <option value="">{{ __('ui.shipments.all_schedules') }}</option>
                    <option value="1" {{ request('is_delayed') === '1' ? 'selected' : '' }}>{{ __('ui.shipments.delayed_only') }}</option>
                    <option value="0" {{ request('is_delayed') === '0' ? 'selected' : '' }}>{{ __('ui.shipments.on_time_only') }}</option>
                </select>
            </div>

            <div class="lg:col-span-2">
                <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.departure_from') }}</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] focus:border-[#789477] focus:outline-none">
            </div>
            <div class="lg:col-span-2">
                <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.arrival_to') }}</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] focus:border-[#789477] focus:outline-none">
            </div>
            <div class="lg:col-span-2">
                <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.sort_by') }}</label>
                <select name="sort_by" class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] focus:border-[#789477] focus:outline-none">
                    <option value="created_at" {{ request('sort_by', 'created_at') === 'created_at' ? 'selected' : '' }}>{{ __('ui.shipments.sort_newest') }}</option>
                    <option value="shipment_number" {{ request('sort_by') === 'shipment_number' ? 'selected' : '' }}>{{ __('ui.shipments.sort_number') }}</option>
                    <option value="status" {{ request('sort_by') === 'status' ? 'selected' : '' }}>{{ __('ui.shipments.sort_status') }}</option>
                    <option value="expected_arrival" {{ request('sort_by') === 'expected_arrival' ? 'selected' : '' }}>{{ __('ui.shipments.sort_eta') }}</option>
                    <option value="delay_hours" {{ request('sort_by') === 'delay_hours' ? 'selected' : '' }}>{{ __('ui.shipments.sort_delay') }}</option>
                </select>
            </div>
            <div class="lg:col-span-2">
                <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.sort_dir') }}</label>
                <select name="sort_dir" class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] focus:border-[#789477] focus:outline-none">
                    <option value="desc" {{ request('sort_dir', 'desc') === 'desc' ? 'selected' : '' }}>{{ __('ui.shipments.sort_desc') }}</option>
                    <option value="asc" {{ request('sort_dir') === 'asc' ? 'selected' : '' }}>{{ __('ui.shipments.sort_asc') }}</option>
                </select>
            </div>

            <div class="lg:col-span-2 flex items-end gap-2">
                <button type="submit" class="flex-1 py-2 px-3 bg-[#344B3A] hover:bg-[#405747] text-white rounded-xl font-semibold transition cursor-pointer whitespace-nowrap">
                    {{ __('ui.common.filter') }}
                </button>
                <a href="{{ route('shipments.index') }}" class="py-2 px-3 bg-[#F7F5EF] hover:bg-[#E9DCCB]/70 text-[#283B2D] border border-[#E5E1D6] rounded-xl font-semibold transition text-center whitespace-nowrap">
                    {{ __('ui.common.reset') }}
                </a>
            </div>
        </form>
    </div>

    <!-- Active Exceptions Panel (shown directly when clicking the Kendala KPI card) -->
    <div id="shipments-list" class="scroll-mt-24 space-y-5">
        @if($isExceptionFilter)
            @php
                $filteredActiveExceptions = $shipments->flatMap(function ($shipmentItem) {
                    return $shipmentItem->exceptions
                        ->whereIn('status', [\App\Models\ShipmentException::STATUS_OPEN, \App\Models\ShipmentException::STATUS_INVESTIGATING])
                        ->map(fn ($exc) => ['shipment' => $shipmentItem, 'exception' => $exc]);
                });
            @endphp
            <div class="bg-[#F6E6E3]/55 rounded-[16px] border border-[#C77C70]/45 shadow-saas p-5 space-y-3.5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-full bg-[#C77C70] text-white flex items-center justify-center shrink-0">
                            <i data-lucide="alert-triangle" class="w-4.5 h-4.5"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-[#283B2D]">{{ __('ui.redesign.active_exceptions_heading') }} ({{ $filteredActiveExceptions->count() }})</h2>
                            <p class="text-[11px] text-[#586A5C]">{{ __('ui.redesign.active_exceptions_subheading') }}</p>
                        </div>
                    </div>
                    <a href="{{ route('shipments.index') }}" class="px-3 py-1.5 rounded-xl bg-white hover:bg-[#F7F5EF] border border-[#E5E1D6] text-xs font-semibold text-[#283B2D] transition">
                        {{ __('ui.common.view_all') }}
                    </a>
                </div>

                @if($filteredActiveExceptions->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($filteredActiveExceptions as $entry)
                            @php
                                $excShip = $entry['shipment'];
                                $exc = $entry['exception'];
                            @endphp
                            <a href="{{ route('shipments.show', $excShip->id) }}#exceptions-section"
                               class="group bg-white rounded-xl border border-[#E5E1D6] hover:border-[#C77C70] p-3.5 flex flex-col justify-between gap-2.5 transition duration-200 hover:-translate-y-0.5">
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-mono font-bold text-xs text-[#283B2D] group-hover:text-[#A45549] transition">{{ $excShip->shipment_number }}</span>
                                        <span class="text-[9.5px] uppercase font-semibold px-2 py-0.5 rounded-full {{ $exc->status === 'OPEN' ? 'bg-[#C77C70] text-white' : 'bg-[#C6A36E] text-white' }}">
                                            {{ __('ui.status.' . $exc->status) }}
                                        </span>
                                    </div>
                                    <div class="text-[11px] font-bold text-[#A45549]">
                                        {{ $exc->exception_type }} &bull; {{ __('ui.severity.' . $exc->severity) }}
                                    </div>
                                    <p class="text-[11px] text-[#586A5C] line-clamp-2">{{ $exc->description }}</p>
                                </div>
                                <div class="pt-2 border-t border-[#E5E1D6]/80 flex items-center justify-between text-[10.5px]">
                                    <span class="font-semibold text-[#8A6936]">+{{ $exc->delay_impact_hours }}h</span>
                                    <span class="inline-flex items-center gap-1 font-semibold text-[#344B3A] group-hover:text-[#A45549]">
                                        <span>{{ __('ui.redesign.view_exception_detail') }}</span>
                                        <i data-lucide="arrow-right" class="w-3 h-3"></i>
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        <!-- Shipments Data Table -->
        <div class="bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F7F5EF] text-[#858477] uppercase text-[10px] font-semibold tracking-wider border-b border-[#E5E1D6]">
                    <tr>
                        <th class="px-3 py-3">{{ __('ui.shipments.col_number') }}</th>
                        <th class="px-2.5 py-3">{{ __('ui.shipments.col_customer_vehicles') }}</th>
                        <th class="px-2.5 py-3">{{ __('ui.shipments.col_route') }}</th>
                        <th class="px-2.5 py-3">{{ __('ui.shipments.col_carrier') }}</th>
                        <th class="px-2.5 py-3">{{ __('ui.shipments.col_eta_delay') }}</th>
                        <th class="px-2.5 py-3">{{ __('ui.common.status') }}</th>
                        <th class="px-3 py-3 text-right">{{ __('ui.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E1D6]/80 font-medium text-[#283B2D]">
                    @forelse($shipments as $s)
                        <tr class="hover:bg-[#F7F5EF]/70 transition duration-150">
                            <td class="px-3 py-3.5 whitespace-nowrap">
                                <a href="{{ route('shipments.show', $s->id) }}" class="font-bold text-[#283B2D] hover:text-[#A58B72] text-[12.5px] block font-mono transition">
                                    {{ $s->shipment_number }}
                                </a>
                                <span class="text-[10px] text-[#858477] font-mono">{{ $s->cargo_type }} &bull; {{ $s->items->sum('quantity') }} {{ __('ui.common.units_lower') }}</span>
                            </td>

                            <td class="px-2.5 py-3.5">
                                <div class="font-semibold text-[#283B2D] truncate max-w-[138px]">{{ $s->customer->company_name ?? $s->customer->name }}</div>
                                <div class="text-[10.5px] text-[#858477] truncate max-w-[138px]">
                                    {{ $s->items->pluck('vehicle_model')->filter()->implode(', ') ?: $s->cargo_type }}
                                </div>
                            </td>

                            <td class="px-2.5 py-3.5 whitespace-nowrap">
                                <div class="font-semibold text-[#283B2D]">{{ $s->origin->city }} &rarr; {{ $s->destination->city }}</div>
                                <span class="text-[10px] text-[#858477] font-mono">{{ $s->origin->code }} &rarr; {{ $s->destination->code }} &bull; {{ $s->expected_departure->format('M d') }}</span>
                            </td>

                            <td class="px-2.5 py-3.5">
                                <span class="font-semibold text-[#283B2D] block truncate max-w-[115px]">{{ $s->carrier->name }}</span>
                                <span class="text-[10px] block text-[#858477]">{{ $s->carrier->code }} &bull; {{ $s->carrier->service_type }}</span>
                            </td>

                            <td class="px-2.5 py-3.5 whitespace-nowrap">
                                @if($s->is_delayed)
                                    <span class="inline-flex items-center gap-1.5 text-[10.5px] font-semibold text-[#8A6936] bg-[#E9DCCB]/80 px-2.5 py-0.5 rounded-full border border-[#C6A36E]/50 whitespace-nowrap">
                                        <span>{{ __('ui.shipments.hours_late', ['hours' => $s->delay_hours]) }}</span>
                                        <span class="text-[9px] uppercase px-1.5 py-0.5 rounded-full bg-[#C6A36E] text-white font-bold leading-none">{{ __('ui.severity.' . ($s->delay_severity ?? 'NONE')) }}</span>
                                    </span>
                                    <div class="text-[10.5px] text-[#858477] mt-0.5">
                                        {{ __('ui.shipments.est_label') }} {{ $s->estimated_arrival ? $s->estimated_arrival->format('M d, H:i') : '-' }}
                                    </div>
                                @else
                                    <div class="text-[#344B3A] font-semibold text-[11px]">
                                        {{ __('ui.status.ON_SCHEDULE') }}
                                    </div>
                                    <div class="text-[10.5px] text-[#858477]">
                                        ETA: {{ $s->expected_arrival->format('M d, Y') }}
                                    </div>
                                @endif
                            </td>

                            <td class="px-3 py-3.5">
                                @php
                                    $badge = match($s->status) {
                                        'CREATED' => 'bg-[#EFE5D8] text-[#6E5945] border-[#D8C5AD]',
                                        'BOOKED', 'PICKED_UP' => 'bg-[#E8EFE5] text-[#344B3A] border-[#BAC8AF]',
                                        'IN_TRANSIT' => 'bg-[#789477] text-white border-[#789477]',
                                        'DELIVERED' => 'bg-[#344B3A] text-white border-[#344B3A]',
                                        default => 'bg-[#F6E6E3] text-[#A45549] border-[#C77C70]/50',
                                    };
                                    $activeExcCount = $s->exceptions
                                        ->whereIn('status', [\App\Models\ShipmentException::STATUS_OPEN, \App\Models\ShipmentException::STATUS_INVESTIGATING])
                                        ->count();
                                @endphp
                                <div class="flex flex-col items-start gap-1">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-semibold uppercase border whitespace-nowrap {{ $badge }}">
                                        {{ __('ui.status.' . $s->status) }}
                                    </span>
                                    @if($activeExcCount > 0)
                                        <a href="{{ route('shipments.show', $s->id) }}#exceptions-section"
                                           class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9.5px] font-semibold bg-[#F6E6E3] text-[#A45549] border border-[#C77C70]/50 hover:bg-[#C77C70] hover:text-white transition whitespace-nowrap">
                                            <i data-lucide="alert-triangle" class="w-2.5 h-2.5"></i>
                                            <span>{{ __('ui.redesign.open_exception_badge', ['count' => $activeExcCount]) }}</span>
                                        </a>
                                    @endif
                                </div>
                            </td>

                            <td class="px-2.5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('shipments.show', $s->id) }}"
                                       class="inline-flex items-center gap-1 px-2 py-1.5 rounded-lg bg-[#E8EFE5] text-[#344B3A] hover:bg-[#344B3A] hover:text-white font-semibold transition">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        <span>{{ __('ui.common.details') }}</span>
                                    </a>
                                    @if(Auth::user()->canManageShipments())
                                        <a href="{{ route('shipments.edit', $s->id) }}"
                                           class="p-1.5 rounded-xl bg-[#F7F5EF] text-[#858477] hover:text-[#283B2D] hover:bg-[#E9DCCB]/70 border border-[#E5E1D6] transition" title="{{ __('ui.common.edit') }}">
                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                        </a>
                                    @endif
                                    @if(Auth::user()->isAdmin())
                                        <form method="POST" action="{{ route('shipments.destroy', $s->id) }}" class="inline" onsubmit="return confirm(@js(__('ui.shipments.confirm_delete')));">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-xl bg-[#F6E6E3] text-[#A45549] hover:bg-[#C77C70] hover:text-white transition cursor-pointer" title="{{ __('ui.common.delete') }}">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-14 text-center">
                                <x-ui.empty-state icon="inbox" :message="__('ui.shipments.empty')" />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($shipments->hasPages())
            <div class="p-4 border-t border-[#E5E1D6] bg-[#F7F5EF]/50">
                {{ $shipments->links() }}
            </div>
        @endif
        </div>
    </div>

</div>
@endsection

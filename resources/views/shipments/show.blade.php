@extends('layouts.app')

@section('title', __('ui.shipments.show_title', ['number' => $shipment->shipment_number]))

@section('breadcrumb')
    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-[#A5A497]"></i>
    <a href="{{ route('shipments.index') }}" class="hover:text-[#344B3A] transition font-medium">{{ __('ui.nav.vehicle_shipments') }}</a>
    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-[#A5A497]"></i>
    <span class="font-semibold text-[#283B2D] font-mono">{{ $shipment->shipment_number }}</span>
@endsection

@section('content')
<div class="space-y-5">

    <!-- Header Navigation & Status Ribbon -->
    <div class="bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-2xl font-bold text-[#283B2D] tracking-tight font-mono">
                        {{ $shipment->shipment_number }}
                    </h1>

                    @php
                        $badge = match($shipment->status) {
                            'CREATED' => 'bg-[#EFE5D8] text-[#6E5945] border-[#D8C5AD]',
                            'BOOKED', 'PICKED_UP' => 'bg-[#E8EFE5] text-[#344B3A] border-[#BAC8AF]',
                            'IN_TRANSIT' => 'bg-[#789477] text-white border-[#789477]',
                            'DELIVERED' => 'bg-[#344B3A] text-white border-[#344B3A]',
                            default => 'bg-[#F6E6E3] text-[#A45549] border-[#C77C70]/50',
                        };
                    @endphp
                    <span class="px-3 py-1 rounded-full text-xs font-semibold uppercase border {{ $badge }}">
                        {{ __('ui.status.' . $shipment->status) }}
                    </span>

                    @if($shipment->is_delayed)
                        <span class="px-3 py-1 rounded-full text-xs font-semibold uppercase bg-[#E9DCCB]/80 text-[#8A6936] border border-[#C6A36E]/50 flex items-center gap-1.5">
                            <span>{{ __('ui.shipments.delayed_badge', ['hours' => $shipment->delay_hours]) }}</span>
                            <span class="text-[9.5px] bg-[#C6A36E] text-white px-1.5 py-0.5 rounded-full">{{ __('ui.severity.' . ($shipment->delay_severity ?? 'NONE')) }}</span>
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-semibold uppercase bg-[#E8EFE5] text-[#344B3A] border border-[#BAC8AF]">
                            {{ __('ui.shipments.on_schedule_badge') }}
                        </span>
                    @endif
                </div>

                <div class="text-xs text-[#858477] mt-2.5 flex flex-wrap items-center gap-x-3 gap-y-1">
                    <span>{{ __('ui.shipments.shipper') }} <strong class="text-[#283B2D]">{{ $shipment->customer->company_name ?? $shipment->customer->name }}</strong></span>
                    <span class="text-[#D8C5AD]">&bull;</span>
                    <span>{{ __('ui.shipments.carrier_label') }} <strong class="text-[#283B2D]">{{ $shipment->carrier->name }}</strong> ({{ $shipment->carrier->code }} &bull; {{ $shipment->carrier->service_type }})</span>
                    <span class="text-[#D8C5AD]">&bull;</span>
                    <span>{{ __('ui.shipments.route_label') }} <strong class="text-[#283B2D]">{{ $shipment->origin->city }} ({{ $shipment->origin->code }})</strong> &rarr; <strong class="text-[#283B2D]">{{ $shipment->destination->city }} ({{ $shipment->destination->code }})</strong></span>
                    <span class="text-[#D8C5AD]">&bull;</span>
                    <span class="inline-flex items-center gap-1">{{ __('ui.shipments.current_location_label') }} <strong class="text-[#A58B72]">{{ $summary['current_location'] ?? $shipment->origin->name }}</strong></span>
                </div>
            </div>

            <!-- Operator Action Buttons -->
            @if(Auth::user()->canManageShipments())
                <div class="flex flex-wrap items-center gap-2">
                    @if(!$shipment->isTerminal())
                        <button type="button" onclick="document.getElementById('checkpointModal').classList.remove('hidden')"
                                class="px-3.5 py-2 bg-[#344B3A] hover:bg-[#405747] text-white text-xs font-semibold rounded-xl shadow-xs transition flex items-center gap-1.5 cursor-pointer">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            <span>{{ __('ui.shipments.add_checkpoint') }}</span>
                        </button>
                        <button type="button" onclick="document.getElementById('exceptionModal').classList.remove('hidden')"
                                class="px-3.5 py-2 bg-[#C77C70] hover:bg-[#B2665A] text-white text-xs font-semibold rounded-xl shadow-xs transition flex items-center gap-1.5 cursor-pointer">
                            <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                            <span>{{ __('ui.shipments.flag_incident') }}</span>
                        </button>
                    @endif
                    <a href="{{ route('shipments.edit', $shipment->id) }}" class="px-3.5 py-2 bg-[#F7F5EF] hover:bg-[#E9DCCB]/70 text-[#283B2D] border border-[#E5E1D6] text-xs font-semibold rounded-xl transition flex items-center gap-1.5">
                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                        <span>{{ __('ui.common.edit') }}</span>
                    </a>
                </div>
            @endif

        </div>

        <!-- Schedule & Deterministic Delay Bar -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6 pt-5 border-t border-[#E5E1D6] text-xs">
            <div>
                <span class="text-[#858477] block text-[10px] uppercase font-semibold">{{ __('ui.shipments.scheduled_departure') }}</span>
                <span class="font-bold text-[#283B2D] text-sm mt-0.5 block">{{ $shipment->expected_departure->format('M d, Y H:i') }}</span>
                <span class="text-[10.5px] text-[#A5A497]">{{ __('ui.shipments.actual_label') }} {{ $shipment->actual_departure ? $shipment->actual_departure->format('M d, H:i') : __('ui.common.pending') }}</span>
            </div>
            <div>
                <span class="text-[#858477] block text-[10px] uppercase font-semibold">{{ __('ui.shipments.baseline_eta') }}</span>
                <span class="font-bold text-[#283B2D] text-sm mt-0.5 block">{{ $shipment->expected_arrival->format('M d, Y H:i') }}</span>
                <span class="text-[10.5px] text-[#A5A497]">{{ __('ui.shipments.sla_threshold_label', ['hours' => $summary['sla_threshold_hours'] ?? 12]) }}</span>
            </div>
            <div>
                <span class="text-[#858477] block text-[10px] uppercase font-semibold">{{ __('ui.shipments.dynamic_eta') }}</span>
                <span class="font-bold {{ $shipment->is_delayed ? 'text-[#8A6936]' : 'text-[#344B3A]' }} text-sm mt-0.5 block">
                    {{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('M d, Y H:i') : $shipment->expected_arrival->format('M d, Y H:i') }}
                </span>
                <span class="text-[10.5px] text-[#A5A497]">{{ __('ui.shipments.deterministic_eta') }}</span>
            </div>
            <div>
                <span class="text-[#858477] block text-[10px] uppercase font-semibold">{{ __('ui.shipments.delay_discrepancy') }}</span>
                @if($shipment->is_delayed)
                    <div class="mt-0.5">
                        <span class="font-bold text-[#8A6936] text-sm">{{ __('ui.shipments.hours_late_full', ['hours' => $shipment->delay_hours]) }}</span>
                        <span class="text-[10.5px] block text-[#A58B72] font-semibold">
                            {{ __('ui.shipments.severity_label') }} {{ __('ui.severity.' . ($shipment->delay_severity ?? 'NONE')) }}
                            @if($summary['exceeds_sla_threshold'] ?? false)
                                &bull; {{ __('ui.shipments.exceeds_sla', ['hours' => $summary['sla_threshold_hours']]) }}
                            @endif
                        </span>
                    </div>
                @else
                    <span class="font-bold text-[#344B3A] text-sm mt-0.5 block">{{ __('ui.shipments.nominal_hours') }}</span>
                    <span class="text-[10.5px] text-[#789477]">{{ __('ui.shipments.within_sla', ['hours' => $summary['sla_threshold_hours'] ?? 12]) }}</span>
                @endif
            </div>
        </div>

        @if(!empty($summary['delay_reason']))
            <div class="mt-4 px-4 py-2.5 rounded-xl border text-xs flex flex-wrap items-center justify-between gap-2 {{ $shipment->is_delayed ? 'bg-[#E9DCCB]/60 border-[#C6A36E]/50 text-[#6E542B]' : 'bg-[#E8EFE5]/70 border-[#BAC8AF] text-[#283B2D]' }}">
                <div>
                    <strong class="font-semibold">{{ __('ui.shipments.delay_reason_label') }}</strong>
                    <span>{{ $summary['delay_reason'] }}</span>
                </div>
                <span class="font-mono text-[10px] opacity-80">
                    Expected: {{ $shipment->expected_arrival->format('Y-m-d H:i') }} | Estimated: {{ ($shipment->estimated_arrival ?? $shipment->expected_arrival)->format('Y-m-d H:i') }} | SLA: {{ $summary['sla_threshold_hours'] ?? 12 }}h
                </span>
            </div>
        @endif
    </div>

    <!-- Map & Weather Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        <div class="lg:col-span-2 bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas p-5 flex flex-col">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#789477] animate-ping"></span>
                    <h3 class="text-sm font-bold text-[#283B2D]">{{ __('ui.shipments.route_map_title') }}</h3>
                </div>
                <span class="text-[10.5px] text-[#858477]">Leaflet.js &bull; OpenStreetMap Tiles</span>
            </div>

            <div id="shipmentMapTileError" class="hidden mb-2 px-3 py-2 rounded-xl bg-[#E9DCCB]/70 border border-[#C6A36E]/50 text-[11px] text-[#6E542B] font-medium">
                {{ __('ui.shipments.map_tile_error') }}
            </div>

            <div id="shipmentMap" class="w-full h-80 rounded-[14px] border border-[#E5E1D6] z-10 flex-1 ct-map-soft"></div>

            <div class="flex items-center justify-between text-[11px] text-[#858477] mt-3">
                <div class="flex items-center gap-4">
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#A58B72] inline-block"></span> {{ __('ui.dashboard.origin') }}</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#789477] inline-block"></span> {{ __('ui.shipments.checkpoint_fix') }}</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#344B3A] inline-block"></span> {{ __('ui.dashboard.destination') }}</span>
                </div>
                <span>{{ __('ui.shipments.geographic_checkpoints', ['count' => count($mapPoints)]) }}</span>
            </div>
        </div>

        <!-- Live Meteorological Conditions -->
        <div class="bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-[#E5E1D6]">
                    <div>
                        <h3 class="text-sm font-bold text-[#283B2D]">{{ __('ui.shipments.weather_title') }}</h3>
                        <p class="text-[11px] text-[#858477]">{{ __('ui.shipments.weather_subtitle') }}</p>
                    </div>
                    <span class="text-2xl">{{ $weather['icon'] ?? '🌤️' }}</span>
                </div>

                @if($weather)
                    <div class="mt-4 space-y-3 text-xs">
                        <div class="bg-[#F7F5EF] p-3 rounded-xl border border-[#E5E1D6]">
                            <span class="text-[10px] uppercase font-semibold text-[#858477] block">{{ __('ui.shipments.telemetry_location') }}</span>
                            <span class="font-bold text-[#283B2D] text-sm mt-0.5 block">{{ $weather['location'] }}</span>
                            <span class="text-[10.5px] text-[#A58B72] font-medium">{{ __('ui.shipments.source_label') }} {{ $weather['source'] }}</span>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5 text-center">
                            <div class="bg-[#EFE5D8]/60 p-3 rounded-xl border border-[#D8C5AD]">
                                <span class="text-[10px] font-semibold text-[#6E5945] uppercase block">{{ __('ui.shipments.ambient_temp') }}</span>
                                <span class="text-lg font-bold text-[#283B2D]">{{ $weather['temperature'] }}{{ $weather['temperature_unit'] }}</span>
                            </div>
                            <div class="bg-[#E8EFE5]/70 p-3 rounded-xl border border-[#BAC8AF]">
                                <span class="text-[10px] font-semibold text-[#344B3A] uppercase block">{{ __('ui.shipments.wind_velocity') }}</span>
                                <span class="text-lg font-bold text-[#283B2D]">{{ $weather['wind_speed'] }} <span class="text-xs font-normal text-[#858477]">{{ $weather['wind_speed_unit'] }}</span></span>
                            </div>
                        </div>

                        <div class="p-3 rounded-xl border {{ $weather['is_adverse'] ? 'bg-[#E9DCCB]/65 text-[#6E542B] border-[#C6A36E]/50' : 'bg-[#E8EFE5]/70 text-[#283B2D] border-[#BAC8AF]' }}">
                            <div class="font-semibold flex items-center justify-between">
                                <span>{{ __('ui.shipments.condition_label') }} {{ $weather['condition'] }}</span>
                                <span class="text-[10px] uppercase px-2 py-0.5 rounded-full {{ $weather['is_adverse'] ? 'bg-[#C6A36E] text-white' : 'bg-[#789477] text-white' }}">
                                    {{ $weather['is_adverse'] ? __('ui.common.caution') : __('ui.common.normal') }}
                                </span>
                            </div>
                            <p class="text-[11px] mt-1 opacity-85">
                                {{ $weather['is_adverse'] ? __('ui.shipments.adverse_weather_desc') : __('ui.shipments.normal_weather_desc') }}
                            </p>
                        </div>
                    </div>
                @else
                    <div class="py-8 text-center text-xs text-[#858477]">
                        {{ __('ui.shipments.weather_unavailable') }}
                    </div>
                @endif
            </div>

            <div class="mt-4 pt-3 border-t border-[#E5E1D6] text-[10px] text-[#A5A497] text-center space-y-0.5">
                <div>{{ __('ui.shipments.weather_footer') }}</div>
                <div class="italic">{{ __('ui.shipments.weather_disclaimer') }}</div>
            </div>
        </div>

    </div>

    <!-- Dual Lower Section: Tracking Timeline & Incident/Vehicle Manifest -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        <!-- Tracking Timeline (2 cols) -->
        <div class="lg:col-span-2 bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-sm font-bold text-[#283B2D]">{{ __('ui.shipments.timeline_title') }}</h3>
                    <p class="text-xs text-[#858477]">{{ __('ui.shipments.timeline_subtitle') }}</p>
                </div>
                <span class="text-xs font-semibold text-[#344B3A] bg-[#E8EFE5] border border-[#BAC8AF] px-3 py-1 rounded-full">
                    {{ __('ui.shipments.checkpoints_count', ['count' => $shipment->trackingEvents->count()]) }}
                </span>
            </div>

            <div class="relative pl-6 space-y-5 before:content-[''] before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-[#E5E1D6]">
                @forelse($shipment->trackingEvents as $index => $event)
                    @php
                        $isLatest = ($index === $shipment->trackingEvents->count() - 1);
                    @endphp
                    <div class="relative text-xs">
                        <div class="absolute -left-6 top-1 w-5 h-5 rounded-full border-2 border-white {{ $isLatest ? 'bg-[#344B3A] shadow-sm animate-pulse' : ($event->is_exception ? 'bg-[#C77C70]' : 'bg-[#BAC8AF]') }}"></div>

                        <div class="p-4 rounded-xl border {{ $isLatest ? 'bg-[#E8EFE5]/60 border-[#BAC8AF]' : 'bg-[#F7F5EF]/75 border-[#E5E1D6]' }}">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 mb-1">
                                <div class="font-bold text-[#283B2D] text-sm flex items-center gap-2 flex-wrap">
                                    <span>{{ $event->location_name }}</span>
                                    <span class="text-[10px] uppercase font-semibold px-2 py-0.5 rounded-full {{ $event->is_exception ? 'bg-[#F6E6E3] text-[#A45549]' : 'bg-white text-[#344B3A] border border-[#E5E1D6]' }}">
                                        {{ $event->event_type }} &bull; {{ __('ui.status.' . $event->status) }}
                                    </span>
                                </div>
                                <span class="text-[11px] font-mono text-[#858477] font-semibold">
                                    {{ $event->event_time->format('M d, Y H:i') }}
                                </span>
                            </div>

                            <p class="text-[#586A5C] mt-1">
                                {{ $event->description }}
                            </p>

                            <div class="mt-2.5 pt-2 border-t border-[#E5E1D6]/70 flex items-center justify-between text-[10.5px] text-[#858477]">
                                <span>{{ __('ui.shipments.logged_by') }} {{ $event->creator->name ?? __('ui.shipments.system_process') }}</span>
                                @if($event->latitude && $event->longitude)
                                    <span class="font-mono">{{ __('ui.shipments.fix_label') }} {{ number_format($event->latitude, 4) }}, {{ number_format($event->longitude, 4) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-[#858477] text-xs py-4">{{ __('ui.shipments.no_checkpoints') }}</div>
                @endforelse
            </div>
        </div>

        <!-- Right Side: Incidents & Vehicle Manifest -->
        <div class="space-y-5">

            <!-- Exceptions & Incidents Card -->
            <div id="exceptions-section" class="scroll-mt-24 bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas p-5">
                <div class="flex items-center justify-between mb-4 pb-2.5 border-b border-[#E5E1D6]">
                    <h3 class="text-sm font-bold text-[#283B2D]">{{ __('ui.shipments.incidents_title') }}</h3>
                    <span class="text-xs font-semibold text-[#A45549] bg-[#F6E6E3] px-2.5 py-0.5 rounded-full">
                        {{ __('ui.shipments.logged_count', ['count' => $shipment->exceptions->count()]) }}
                    </span>
                </div>

                <div class="space-y-3">
                    @forelse($shipment->exceptions as $exc)
                        <div class="p-3.5 rounded-xl border text-xs {{ $exc->isOpen() ? 'bg-[#F6E6E3]/55 border-[#C77C70]/45' : 'bg-[#F7F5EF] border-[#E5E1D6]' }}">
                            <div class="flex items-center justify-between font-bold gap-2">
                                <span class="text-[#283B2D]">{{ $exc->exception_type }}</span>
                                <span class="text-[9.5px] uppercase font-semibold px-2 py-0.5 rounded-full {{ $exc->status === 'OPEN' ? 'bg-[#C77C70] text-white' : ($exc->status === 'INVESTIGATING' ? 'bg-[#C6A36E] text-white' : 'bg-[#789477] text-white') }}">
                                    {{ __('ui.status.' . $exc->status) }}
                                </span>
                            </div>

                            <p class="text-[#586A5C] mt-1">
                                {{ $exc->description }}
                            </p>

                            <div class="mt-2 text-[10.5px] text-[#858477] flex items-center justify-between">
                                <span>{{ __('ui.shipments.detected_label') }} {{ $exc->detected_at->format('M d, H:i') }}</span>
                                <span class="font-semibold text-[#8A6936]">{{ __('ui.shipments.delay_impact', ['hours' => $exc->delay_impact_hours]) }}</span>
                            </div>

                            @if($exc->isResolved())
                                <div class="mt-2.5 pt-2 border-t border-[#E5E1D6] text-[10.5px] text-[#344B3A] bg-[#E8EFE5]/70 p-2.5 rounded-lg">
                                    <strong>{{ __('ui.shipments.resolved_label') }}</strong> {{ $exc->resolution_notes }}
                                    <div class="text-[9.5px] text-[#858477] mt-0.5">{{ __('ui.shipments.resolved_by_on', ['name' => $exc->resolver->name ?? 'Ops', 'date' => $exc->resolved_at?->format('M d, H:i')]) }}</div>
                                </div>
                            @elseif(Auth::user()->canManageShipments())
                                <div class="mt-2.5 pt-2 border-t border-[#C77C70]/25 flex items-center justify-end gap-2">
                                    @if($exc->status === 'OPEN')
                                        <form method="POST" action="{{ route('exceptions.investigate', $exc->id) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-2.5 py-1 bg-[#C6A36E] hover:bg-[#b08d59] text-white rounded-lg text-[10px] font-semibold transition cursor-pointer">
                                                {{ __('ui.dashboard.investigate') }}
                                            </button>
                                        </form>
                                    @endif
                                    <button type="button" onclick="openResolveModal('{{ $exc->id }}', '{{ $exc->exception_type }}')"
                                            class="px-2.5 py-1 bg-[#344B3A] hover:bg-[#405747] text-white rounded-lg text-[10px] font-semibold transition cursor-pointer">
                                        {{ __('ui.dashboard.resolve') }} &rarr;
                                    </button>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="py-6 text-center text-xs text-[#858477]">
                            {{ __('ui.shipments.no_exceptions') }}
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Vehicle Items Manifest -->
            <div class="bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-[#283B2D]">{{ __('ui.shipments.manifest_title') }}</h3>
                    <span class="text-[11px] font-semibold text-[#344B3A] bg-[#E8EFE5] px-2.5 py-0.5 rounded-full">
                        {{ $summary['total_vehicles'] ?? 0 }} {{ __('ui.common.units') }}
                    </span>
                </div>
                <div class="space-y-2.5">
                    @forelse($shipment->items as $item)
                        <div class="p-3 rounded-xl bg-[#F7F5EF] border border-[#E5E1D6] text-xs space-y-1">
                            <div class="flex items-start justify-between gap-2">
                                <div class="font-bold text-[#283B2D]">{{ $item->vehicle_model ?? $item->item_description }}</div>
                                <span class="text-[9px] font-semibold uppercase px-2 py-0.5 rounded-full bg-[#EFE5D8] text-[#6E5945] shrink-0">{{ $item->cargo_category }}</span>
                            </div>
                            @if($item->vin_number)
                                <div class="text-[11px] font-mono text-[#858477]">VIN: <strong class="text-[#283B2D]">{{ $item->vin_number }}</strong></div>
                            @endif
                            <div class="flex items-center justify-between text-[11px] text-[#858477] pt-1">
                                <span>{{ __('ui.common.qty') }}: <strong class="text-[#283B2D]">{{ $item->quantity }}</strong></span>
                                <span>{{ number_format($item->weight_kg) }} kg</span>
                                <span class="font-semibold text-[#344B3A]">Rp {{ number_format($item->declared_value ?? 0, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-xs text-[#858477]">{{ __('ui.shipments.no_units') }}</div>
                    @endforelse
                </div>

                <div class="mt-4 pt-3 border-t border-[#E5E1D6] space-y-1 text-xs font-semibold text-[#283B2D]">
                    <div class="flex items-center justify-between">
                        <span>{{ __('ui.shipments.total_weight_colon') }}</span>
                        <span>{{ number_format($summary['total_weight_kg'] ?? $shipment->total_weight_kg) }} KG</span>
                    </div>
                    <div class="flex items-center justify-between text-[#344B3A]">
                        <span>{{ __('ui.shipments.total_value_colon') }}</span>
                        <span>Rp {{ number_format($summary['total_declared_value'] ?? 0, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

<!-- Operator Modal 1: Add Tracking Checkpoint -->
<div id="checkpointModal" class="fixed inset-0 bg-[#283B2D]/55 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl border border-[#E5E1D6] shadow-saas-md max-w-lg w-full p-6 text-xs space-y-4">
        <div class="flex items-center justify-between border-b border-[#E5E1D6] pb-3">
            <h3 class="text-base font-bold text-[#283B2D]">{{ __('ui.shipments.modal_checkpoint_title') }}</h3>
            <button type="button" onclick="document.getElementById('checkpointModal').classList.add('hidden')" class="text-[#858477] hover:text-[#283B2D] cursor-pointer"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>

        <form method="POST" action="{{ route('tracking.store', $shipment->id) }}" class="space-y-3">
            @csrf

            <div>
                <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.target_status_label') }}</label>
                <select name="status" required class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] text-xs font-semibold text-[#283B2D]">
                    <option value="{{ $shipment->status }}" selected>{{ __('ui.shipments.keep_current_status', ['status' => __('ui.status.' . $shipment->status)]) }}</option>
                    @foreach($allowedTransitions as $trans)
                        <option value="{{ $trans }}">{{ __('ui.shipments.advance_to', ['status' => __('ui.status.' . $trans)]) }}</option>
                    @endforeach
                </select>
                <span class="text-[10px] text-[#858477]">{{ __('ui.shipments.terminal_hint') }}</span>
            </div>

            <div>
                <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.event_type_label') }}</label>
                <input type="text" name="event_type" required value="IN_TRANSIT"
                       class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] text-xs text-[#283B2D]"
                       placeholder="{{ __('ui.shipments.event_type_placeholder') }}">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.predefined_hub') }}</label>
                    <select name="location_id" id="locSelect" class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] text-xs text-[#283B2D]" onchange="autoFillCoords(this)">
                        <option value="">{{ __('ui.shipments.custom_location') }}</option>
                        @foreach($locations as $l)
                            <option value="{{ $l->id }}" data-name="{{ $l->name }}" data-lat="{{ $l->latitude }}" data-lng="{{ $l->longitude }}">{{ $l->code }} &bull; {{ $l->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.location_name') }}</label>
                    <input type="text" name="location_name" id="locName" required
                           class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] text-xs text-[#283B2D]" placeholder="{{ __('ui.shipments.checkpoint_name_placeholder') }}">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.latitude') }}</label>
                    <input type="number" step="0.0000001" name="latitude" id="locLat" class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] text-xs" placeholder="e.g. 1.2640">
                </div>
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block font-semibold text-[#283B2D]">{{ __('ui.shipments.longitude') }}</label>
                        <button type="button" id="checkpointGeocodeBtn" onclick="lookupCheckpointCoords()" class="text-[10px] font-semibold text-[#A58B72] hover:text-[#344B3A] underline cursor-pointer">
                            {{ __('ui.shipments.lookup_coords_btn') }}
                        </button>
                    </div>
                    <input type="number" step="0.0000001" name="longitude" id="locLng" class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] text-xs" placeholder="e.g. 103.8220">
                </div>
            </div>
            <p id="checkpointGeocodeMsg" class="hidden text-[10px] text-[#8A6936] font-medium"></p>

            <div>
                <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.checkpoint_timestamp') }}</label>
                <input type="datetime-local" name="event_time" required value="{{ now()->format('Y-m-d\TH:i') }}"
                       class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] text-xs">
            </div>

            <div>
                <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.operator_notes_label') }}</label>
                <textarea name="description" rows="2" required class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] text-xs" placeholder="{{ __('ui.shipments.operator_notes_placeholder') }}"></textarea>
            </div>

            <label class="flex items-center gap-2 text-[#283B2D] font-medium cursor-pointer">
                <input type="checkbox" name="is_exception" value="1" class="rounded border-[#E5E1D6] text-[#C77C70] focus:ring-[#C77C70]">
                <span>{{ __('ui.shipments.mark_as_exception') }}</span>
            </label>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('checkpointModal').classList.add('hidden')" class="px-4 py-2 border border-[#E5E1D6] text-[#858477] rounded-xl font-semibold cursor-pointer">{{ __('ui.common.cancel') }}</button>
                <button type="submit" class="px-5 py-2 bg-[#344B3A] hover:bg-[#405747] text-white rounded-xl font-semibold cursor-pointer">{{ __('ui.shipments.record_checkpoint') }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Operator Modal 2: Log Exception -->
<div id="exceptionModal" class="fixed inset-0 bg-[#283B2D]/55 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl border border-[#E5E1D6] shadow-saas-md max-w-lg w-full p-6 text-xs space-y-4">
        <div class="flex items-center justify-between border-b border-[#E5E1D6] pb-3">
            <h3 class="text-base font-bold text-[#A45549]">{{ __('ui.shipments.modal_exception_title') }}</h3>
            <button type="button" onclick="document.getElementById('exceptionModal').classList.add('hidden')" class="text-[#858477] hover:text-[#283B2D] cursor-pointer"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>

        <form method="POST" action="{{ route('exceptions.store', $shipment->id) }}" class="space-y-3">
            @csrf

            <div>
                <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.incident_category') }}</label>
                <select name="exception_type" required class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] text-xs font-semibold">
                    @foreach($exceptionTypes as $type)
                        <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.severity_field') }}</label>
                    <select name="severity" required class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] text-xs">
                        <option value="LOW">{{ __('ui.shipments.sev_low') }}</option>
                        <option value="MEDIUM" selected>{{ __('ui.shipments.sev_medium') }}</option>
                        <option value="HIGH">{{ __('ui.shipments.sev_high') }}</option>
                        <option value="CRITICAL">{{ __('ui.shipments.sev_critical') }}</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.estimated_delay_hours') }}</label>
                    <input type="number" name="delay_impact_hours" value="12" min="0" required
                           class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] text-xs">
                </div>
            </div>

            <div>
                <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.detection_datetime') }}</label>
                <input type="datetime-local" name="detected_at" value="{{ now()->format('Y-m-d\TH:i') }}"
                       class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] text-xs">
            </div>

            <div>
                <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.incident_narrative') }}</label>
                <textarea name="description" rows="3" required class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] text-xs" placeholder="{{ __('ui.shipments.incident_narrative_placeholder') }}"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('exceptionModal').classList.add('hidden')" class="px-4 py-2 border border-[#E5E1D6] text-[#858477] rounded-xl font-semibold cursor-pointer">{{ __('ui.common.cancel') }}</button>
                <button type="submit" class="px-5 py-2 bg-[#C77C70] hover:bg-[#B2665A] text-white rounded-xl font-semibold cursor-pointer">{{ __('ui.shipments.flag_exception_btn') }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Operator Modal 3: Resolve Exception -->
<div id="resolveModal" class="fixed inset-0 bg-[#283B2D]/55 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl border border-[#E5E1D6] shadow-saas-md max-w-md w-full p-6 text-xs space-y-4">
        <div class="flex items-center justify-between border-b border-[#E5E1D6] pb-3">
            <h3 class="text-base font-bold text-[#283B2D]">{{ __('ui.shipments.modal_resolve_title') }}</h3>
            <button type="button" onclick="document.getElementById('resolveModal').classList.add('hidden')" class="text-[#858477] hover:text-[#283B2D] cursor-pointer"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>

        <form id="resolveForm" method="POST" action="" class="space-y-3">
            @csrf
            @method('PATCH')

            <p class="text-[#586A5C]">
                {{ __('ui.shipments.modal_resolve_prefix') }} <strong id="resolveTypeLabel" class="text-[#283B2D]"></strong> {{ __('ui.shipments.modal_resolve_suffix') }}
            </p>

            <div>
                <label class="block font-semibold text-[#283B2D] mb-1">{{ __('ui.shipments.resolution_protocol_label') }}</label>
                <textarea name="resolution_notes" rows="3" required class="w-full px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] text-xs" placeholder="{{ __('ui.shipments.resolution_protocol_placeholder') }}"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('resolveModal').classList.add('hidden')" class="px-4 py-2 border border-[#E5E1D6] text-[#858477] rounded-xl font-semibold cursor-pointer">{{ __('ui.common.cancel') }}</button>
                <button type="submit" class="px-5 py-2 bg-[#344B3A] hover:bg-[#405747] text-white rounded-xl font-semibold cursor-pointer">{{ __('ui.dashboard.confirm_resolution') }}</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
@php
    $showI18n = [
        'location' => __('ui.shipments.map_popup_location'),
        'status' => __('ui.shipments.map_popup_status'),
        'time' => __('ui.shipments.map_popup_time'),
    ];
@endphp
<script>
const SHOW_I18N = @json($showI18n);
const GEOCODE_URL = @json(route('geocode.lookup'));
const GEOCODE_I18N = {
    btn: @json(__('ui.shipments.lookup_coords_btn')),
    loading: @json(__('ui.shipments.lookup_coords_loading')),
    failed: @json(__('ui.shipments.lookup_coords_failed')),
};

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

async function lookupCheckpointCoords() {
    const query = (document.getElementById('locName')?.value || '').trim();
    const btn = document.getElementById('checkpointGeocodeBtn');
    const msg = document.getElementById('checkpointGeocodeMsg');
    if (query.length < 2 || !btn) return;

    btn.disabled = true;
    btn.innerText = GEOCODE_I18N.loading;
    if (msg) msg.classList.add('hidden');

    try {
        const res = await fetch(`${GEOCODE_URL}?q=${encodeURIComponent(query)}`, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        const json = await res.json();
        if (json.success && json.data && json.data.latitude !== null && json.data.longitude !== null) {
            document.getElementById('locLat').value = json.data.latitude;
            document.getElementById('locLng').value = json.data.longitude;
        } else if (msg) {
            msg.innerText = json.data?.message || GEOCODE_I18N.failed;
            msg.classList.remove('hidden');
        }
    } catch (err) {
        if (msg) {
            msg.innerText = GEOCODE_I18N.failed;
            msg.classList.remove('hidden');
        }
    } finally {
        btn.disabled = false;
        btn.innerText = GEOCODE_I18N.btn;
    }
}

function autoFillCoords(select) {
    const option = select.options[select.selectedIndex];
    if (option.value) {
        document.getElementById('locName').value = option.dataset.name;
        document.getElementById('locLat').value = option.dataset.lat;
        document.getElementById('locLng').value = option.dataset.lng;
    }
}

function openResolveModal(id, type) {
    document.getElementById('resolveTypeLabel').innerText = type;
    document.getElementById('resolveForm').action = '/exceptions/' + id + '/resolve';
    document.getElementById('resolveModal').classList.remove('hidden');
}

document.addEventListener('DOMContentLoaded', function () {
    const mapPoints = @json($mapPoints);
    if (mapPoints.length === 0) return;

    const first = mapPoints[0];
    const map = L.map('shipmentMap').setView([first.lat, first.lng], 4);

    const tiles = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors'
    }).addTo(map);

    const tileErrorEl = document.getElementById('shipmentMapTileError');
    tiles.on('tileerror', () => tileErrorEl?.classList.remove('hidden'));
    tiles.on('load', () => tileErrorEl?.classList.add('hidden'));

    const latLngs = [];
    const isAir = @json($shipment->carrier->service_type === 'AIR_FREIGHT');
    const vehicleEmoji = isAir ? '✈️' : '🚢';

    const createIcon = (color, symbol) => L.divIcon({
        className: 'custom-div-icon',
        html: `<div style="background-color: ${color}; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 11px; border: 2px solid white; box-shadow: 0 2px 6px rgba(40,59,45,0.3);">${symbol}</div>`,
        iconSize: [28, 28],
        iconAnchor: [14, 14]
    });

    mapPoints.forEach((pt) => {
        latLngs.push([pt.lat, pt.lng]);

        let icon = createIcon('#789477', vehicleEmoji);
        if (pt.type === 'origin') icon = createIcon('#A58B72', 'O');
        if (pt.type === 'destination') icon = createIcon('#344B3A', 'D');
        if (pt.type === 'exception') icon = createIcon('#C77C70', '!');

        const marker = L.marker([pt.lat, pt.lng], { icon: icon }).addTo(map);
        marker.bindPopup(`
            <div style="font-size: 12px; font-family: inherit; min-width: 190px;">
                <strong style="color: #283B2D;">${escapeHtml(pt.name)}</strong><br/>
                <span style="color: #858477;">${escapeHtml(SHOW_I18N.location)} ${escapeHtml(pt.city)}</span><br/>
                <span style="color: #283B2D; font-weight: 700;">${escapeHtml(SHOW_I18N.status)} ${escapeHtml(pt.status || 'CHECKPOINT')}</span><br/>
                <span style="color: #A58B72; font-weight: 600;">${escapeHtml(SHOW_I18N.time)} ${escapeHtml(pt.time)}</span>
                ${pt.desc ? `<p style="margin-top: 4px; color: #586A5C;">${escapeHtml(pt.desc)}</p>` : ''}
            </div>
        `);
    });

    if (latLngs.length > 1) {
        const polyline = L.polyline(latLngs, {
            color: '#789477',
            weight: 3.5,
            dashArray: '6, 8',
            opacity: 0.9
        }).addTo(map);

        map.fitBounds(polyline.getBounds(), { padding: [40, 40] });
    }
});
</script>
@endpush

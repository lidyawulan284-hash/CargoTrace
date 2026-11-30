@extends('layouts.app')

@section('title', __('ui.audit_logs.title'))

@section('breadcrumb')
    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-[#A5A497]"></i>
    <span class="font-semibold text-[#283B2D]">{{ __('ui.nav.audit_logs') }}</span>
@endsection

@section('content')
<div class="space-y-5">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#283B2D] tracking-tight">{{ __('ui.audit_logs.heading') }}</h1>
            <p class="text-xs sm:text-sm text-[#858477] mt-0.5">{{ __('ui.audit_logs.subheading') }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <span class="text-[11px] font-semibold text-[#344B3A] bg-[#E8EFE5] px-3 py-2 rounded-xl border border-[#BAC8AF] inline-flex items-center gap-1.5">
                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#344B3A]"></i>
                <span>{{ __('ui.audit_logs.clearance_badge') }}</span>
            </span>
            <a href="{{ route('audit_logs.export', request()->query()) }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-[#A58B72] hover:bg-[#8E755D] text-white text-xs font-semibold rounded-xl shadow-xs transition duration-200">
                <i data-lucide="download" class="w-4 h-4"></i>
                <span>{{ __('ui.redesign.export_csv') }}</span>
            </a>
        </div>
    </div>

    <!-- 4 KPI Cards (Clickable Quick Filters) -->
    @php
        $isAllAudit = ! request()->filled('category') && ! request()->filled('action') && ! request()->filled('entity_type') && ! request()->filled('user_id') && ! request()->filled('search') && ! request()->filled('date_from');
        $isLoginAudit = request('category') === 'logins';
        $isChangesAudit = request('category') === 'changes';
        $isSecurityAudit = request('category') === 'security';
    @endphp
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('audit_logs.index') }}#auditTableView"
           class="group bg-white rounded-[16px] border {{ $isAllAudit ? 'border-[#A58B72] ring-2 ring-[#A58B72]/20' : 'border-[#E5E1D6] hover:border-[#A58B72]' }} shadow-saas p-4 flex items-center justify-between gap-3 transition duration-200 hover:-translate-y-0.5 cursor-pointer">
            <div class="flex items-center gap-3.5 min-w-0">
                <div class="w-10 h-10 rounded-full bg-[#EFE5D8] text-[#A58B72] flex items-center justify-center shrink-0">
                    <i data-lucide="activity" class="w-4.5 h-4.5"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[11px] font-medium text-[#858477] truncate">{{ __('ui.redesign.total_activities') }}</div>
                    <div class="text-xl font-bold text-[#283B2D]">{{ $stats['total'] ?? $logs->total() }}</div>
                </div>
            </div>
            <i data-lucide="arrow-up-right" class="w-4 h-4 text-[#A5A497] group-hover:text-[#A58B72] shrink-0 transition"></i>
        </a>

        <a href="{{ route('audit_logs.index', ['category' => 'logins']) }}#auditTableView"
           class="group bg-white rounded-[16px] border {{ $isLoginAudit ? 'border-[#4E7187] ring-2 ring-[#6F91A7]/25' : 'border-[#E5E1D6] hover:border-[#6F91A7]' }} shadow-saas p-4 flex items-center justify-between gap-3 transition duration-200 hover:-translate-y-0.5 cursor-pointer">
            <div class="flex items-center gap-3.5 min-w-0">
                <div class="w-10 h-10 rounded-full bg-[#6F91A7]/15 text-[#4E7187] flex items-center justify-center shrink-0">
                    <i data-lucide="log-in" class="w-4.5 h-4.5"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[11px] font-medium text-[#858477] truncate">{{ __('ui.redesign.login_activities') }}</div>
                    <div class="text-xl font-bold text-[#283B2D]">{{ $stats['logins'] ?? 0 }}</div>
                </div>
            </div>
            <i data-lucide="arrow-up-right" class="w-4 h-4 text-[#A5A497] group-hover:text-[#4E7187] shrink-0 transition"></i>
        </a>

        <a href="{{ route('audit_logs.index', ['category' => 'changes']) }}#auditTableView"
           class="group bg-white rounded-[16px] border {{ $isChangesAudit ? 'border-[#789477] ring-2 ring-[#789477]/20' : 'border-[#E5E1D6] hover:border-[#789477]' }} shadow-saas p-4 flex items-center justify-between gap-3 transition duration-200 hover:-translate-y-0.5 cursor-pointer">
            <div class="flex items-center gap-3.5 min-w-0">
                <div class="w-10 h-10 rounded-full bg-[#E8EFE5] text-[#789477] flex items-center justify-center shrink-0">
                    <i data-lucide="database" class="w-4.5 h-4.5"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[11px] font-medium text-[#858477] truncate">{{ __('ui.redesign.data_changes') }}</div>
                    <div class="text-xl font-bold text-[#283B2D]">{{ $stats['changes'] ?? 0 }}</div>
                </div>
            </div>
            <i data-lucide="arrow-up-right" class="w-4 h-4 text-[#A5A497] group-hover:text-[#789477] shrink-0 transition"></i>
        </a>

        <a href="{{ route('audit_logs.index', ['category' => 'security']) }}#auditTableView"
           class="group bg-white rounded-[16px] border {{ $isSecurityAudit ? 'border-[#C77C70] ring-2 ring-[#C77C70]/25' : 'border-[#E5E1D6] hover:border-[#C77C70]' }} shadow-saas p-4 flex items-center justify-between gap-3 transition duration-200 hover:-translate-y-0.5 cursor-pointer">
            <div class="flex items-center gap-3.5 min-w-0">
                <div class="w-10 h-10 rounded-full bg-[#F6E6E3] text-[#C77C70] flex items-center justify-center shrink-0">
                    <i data-lucide="shield-alert" class="w-4.5 h-4.5"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[11px] font-medium text-[#858477] truncate">{{ __('ui.redesign.security_events') }}</div>
                    <div class="text-xl font-bold text-[#283B2D]">{{ $stats['security'] ?? 0 }}</div>
                </div>
            </div>
            <i data-lucide="arrow-up-right" class="w-4 h-4 text-[#A5A497] group-hover:text-[#C77C70] shrink-0 transition"></i>
        </a>
    </div>

    <!-- Filter & View Switcher Toolbar -->
    <div class="bg-white p-4 rounded-[16px] border border-[#E5E1D6] shadow-saas space-y-3">
        <form method="GET" action="{{ route('audit_logs.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-2.5 text-xs">
            <div class="lg:col-span-2 relative">
                <i data-lucide="search" class="w-4 h-4 text-[#858477] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('ui.redesign.search_audit') }}"
                       class="w-full pl-9 pr-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] focus:border-[#789477] text-[#283B2D] placeholder-[#A5A497] focus:outline-none">
            </div>
            <select name="user_id" class="px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] focus:border-[#789477] text-[#283B2D] focus:outline-none">
                <option value="">{{ __('ui.redesign.all_users') }}</option>
                @foreach($users ?? [] as $usr)
                    <option value="{{ $usr->id }}" {{ (string) request('user_id') === (string) $usr->id ? 'selected' : '' }}>{{ $usr->name }}</option>
                @endforeach
            </select>
            <select name="action" class="px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] focus:border-[#789477] text-[#283B2D] focus:outline-none">
                <option value="">{{ __('ui.audit_logs.all_actions') }}</option>
                @foreach($actions ?? [] as $act)
                    <option value="{{ $act }}" {{ request('action') === $act ? 'selected' : '' }}>{{ $act }}</option>
                @endforeach
            </select>
            <select name="entity_type" class="px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] focus:border-[#789477] text-[#283B2D] focus:outline-none">
                <option value="">{{ __('ui.audit_logs.all_entities') }}</option>
                @foreach($entityTypes ?? [] as $etype)
                    <option value="{{ $etype }}" {{ request('entity_type') === $etype ? 'selected' : '' }}>{{ $etype }}</option>
                @endforeach
            </select>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="px-3 py-2 rounded-xl bg-[#F7F5EF] focus:bg-white border border-[#E5E1D6] focus:border-[#789477] focus:outline-none">
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 bg-[#344B3A] hover:bg-[#405747] text-white rounded-xl font-semibold transition cursor-pointer">{{ __('ui.common.filter') }}</button>
                <a href="{{ route('audit_logs.index') }}" class="py-2 px-3 bg-[#F7F5EF] hover:bg-[#E9DCCB]/70 text-[#283B2D] border border-[#E5E1D6] rounded-xl font-semibold transition">{{ __('ui.common.reset') }}</a>
            </div>
        </form>

        <div class="flex items-center justify-end">
            <div class="inline-flex items-center rounded-xl bg-[#F7F5EF] border border-[#E5E1D6] p-1 text-xs font-semibold">
                <button type="button" id="btnAuditTable" onclick="setAuditView('table')" class="px-3 py-1 rounded-lg bg-[#344B3A] text-white transition cursor-pointer">{{ __('ui.redesign.view_table') }}</button>
                <button type="button" id="btnAuditFeed" onclick="setAuditView('feed')" class="px-3 py-1 rounded-lg text-[#858477] hover:text-[#283B2D] transition cursor-pointer">{{ __('ui.redesign.view_feed') }}</button>
            </div>
        </div>
    </div>

    <!-- Table View -->
    <div id="auditTableView" class="scroll-mt-24 bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F7F5EF] text-[#858477] uppercase text-[10px] font-semibold tracking-wider border-b border-[#E5E1D6]">
                    <tr>
                        <th class="px-5 py-3.5">ID</th>
                        <th class="px-4 py-3.5">{{ __('ui.audit_logs.col_actor') }}</th>
                        <th class="px-4 py-3.5">{{ __('ui.audit_logs.col_action') }}</th>
                        <th class="px-4 py-3.5">{{ __('ui.audit_logs.col_entity') }}</th>
                        <th class="px-4 py-3.5">{{ __('ui.audit_logs.col_ip') }}</th>
                        <th class="px-4 py-3.5">{{ __('ui.audit_logs.col_timestamp') }}</th>
                        <th class="px-5 py-3.5 text-right">{{ __('ui.audit_logs.col_diff') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E1D6]/80 font-medium text-[#283B2D]">
                    @forelse($logs as $log)
                        @php
                            $actionClass = match(true) {
                                str_contains($log->action, 'DELETE') => 'bg-[#F6E6E3] text-[#A45549] border-[#C77C70]/50',
                                str_starts_with($log->action, 'CREATE') || $log->action === 'REGISTER' => 'bg-[#E8EFE5] text-[#344B3A] border-[#BAC8AF]',
                                str_contains($log->action, 'LOGIN') => 'bg-[#6F91A7]/15 text-[#48687E] border-[#6F91A7]/35',
                                default => 'bg-[#EFE5D8] text-[#6E5945] border-[#D8C5AD]',
                            };
                        @endphp
                        <tr class="hover:bg-[#F7F5EF]/70 transition">
                            <td class="px-5 py-3.5 font-mono text-[11px] text-[#858477]">#{{ $log->id }}</td>
                            <td class="px-4 py-3.5 font-semibold text-[#283B2D]">{{ $log->user_name }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-semibold uppercase border {{ $actionClass }}">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 font-mono text-[#283B2D]">{{ $log->entity_type }} #{{ $log->entity_id }}</td>
                            <td class="px-4 py-3.5 font-mono text-[11px] text-[#858477]">{{ $log->ip_address }}</td>
                            <td class="px-4 py-3.5 font-mono text-[11px] text-[#858477]">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <button type="button"
                                        onclick="openAuditDetailModal({{ $log->id }}, @js($log->user_name), @js($log->action), @js($log->entity_type . ' #' . $log->entity_id), @js($log->ip_address), @js($log->created_at->format('Y-m-d H:i:s')), @js($log->old_values), @js($log->new_values))"
                                        class="px-2.5 py-1 rounded-xl bg-[#E8EFE5] text-[#344B3A] hover:bg-[#344B3A] hover:text-white font-semibold transition cursor-pointer">
                                    {{ __('ui.audit_logs.view_diff') }}
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-[#858477]">{{ __('ui.audit_logs.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="p-4 border-t border-[#E5E1D6] bg-[#F7F5EF]/50">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

    <!-- Activity Timeline Feed View -->
    <div id="auditFeedView" class="hidden bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas p-6">
        <div class="relative pl-6 space-y-5 before:content-[''] before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-[#E5E1D6]">
            @forelse($logs as $log)
                <div class="relative text-xs">
                    <div class="absolute -left-6 top-1 w-5 h-5 rounded-full bg-[#789477] border-2 border-white shadow-xs"></div>
                    <div class="p-4 rounded-xl bg-[#F7F5EF]/75 border border-[#E5E1D6] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <div class="font-semibold text-[#283B2D]">
                                {{ $log->user_name }}
                                <span class="font-mono text-[10px] px-2 py-0.5 rounded-full bg-white border border-[#E5E1D6] text-[#A58B72] mx-1">{{ $log->action }}</span>
                                <span class="font-mono text-[#858477]">{{ $log->entity_type }} #{{ $log->entity_id }}</span>
                            </div>
                            <div class="text-[11px] text-[#858477] mt-1 font-mono">IP: {{ $log->ip_address }} &bull; {{ $log->created_at->format('Y-m-d H:i:s') }}</div>
                        </div>
                        <button type="button"
                                onclick="openAuditDetailModal({{ $log->id }}, @js($log->user_name), @js($log->action), @js($log->entity_type . ' #' . $log->entity_id), @js($log->ip_address), @js($log->created_at->format('Y-m-d H:i:s')), @js($log->old_values), @js($log->new_values))"
                                class="px-3 py-1.5 rounded-xl bg-white border border-[#E5E1D6] hover:border-[#789477] text-[#283B2D] font-semibold transition cursor-pointer self-start">
                            {{ __('ui.redesign.activity_details') }}
                        </button>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-[#858477] text-xs">{{ __('ui.audit_logs.empty') }}</div>
            @endforelse
        </div>
    </div>

</div>

<!-- Audit Activity Details Modal -->
<div id="auditDetailModal" class="fixed inset-0 bg-[#283B2D]/55 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl border border-[#E5E1D6] shadow-saas-md max-w-lg w-full p-6 text-xs space-y-4">
        <div class="flex items-center justify-between border-b border-[#E5E1D6] pb-3">
            <h3 class="text-base font-bold text-[#283B2D]" id="auditDetailTitle">{{ __('ui.redesign.activity_details') }}</h3>
            <button type="button" onclick="document.getElementById('auditDetailModal').classList.add('hidden')" class="text-[#858477] hover:text-[#283B2D] cursor-pointer"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <div class="grid grid-cols-2 gap-2 text-[11px] bg-[#F7F5EF] p-3 rounded-xl border border-[#E5E1D6]">
            <div><span class="text-[#858477] block">{{ __('ui.audit_logs.col_actor') }}</span><strong id="adActor" class="text-[#283B2D]"></strong></div>
            <div><span class="text-[#858477] block">{{ __('ui.audit_logs.col_action') }}</span><strong id="adAction" class="font-mono text-[#A58B72]"></strong></div>
            <div><span class="text-[#858477] block">{{ __('ui.audit_logs.col_entity') }}</span><strong id="adEntity" class="font-mono text-[#283B2D]"></strong></div>
            <div><span class="text-[#858477] block">{{ __('ui.audit_logs.col_timestamp') }}</span><strong id="adTime" class="font-mono text-[#283B2D]"></strong></div>
        </div>
        <div class="space-y-2.5">
            <div>
                <span class="text-[10px] uppercase font-semibold text-[#A45549] block mb-1">{{ __('ui.audit_logs.old_label') }}</span>
                <pre id="adOld" class="bg-[#283B2D] text-[#E9DCCB] p-3 rounded-xl overflow-x-auto text-[10px] max-h-40"></pre>
            </div>
            <div>
                <span class="text-[10px] uppercase font-semibold text-[#344B3A] block mb-1">{{ __('ui.audit_logs.new_label') }}</span>
                <pre id="adNew" class="bg-[#283B2D] text-[#BAC8AF] p-3 rounded-xl overflow-x-auto text-[10px] max-h-40"></pre>
            </div>
        </div>
        <div class="flex justify-end">
            <button type="button" onclick="document.getElementById('auditDetailModal').classList.add('hidden')" class="px-4 py-2 bg-[#344B3A] text-white font-semibold rounded-xl cursor-pointer">{{ __('ui.common.close') }}</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function setAuditView(mode) {
    const tableEl = document.getElementById('auditTableView');
    const feedEl = document.getElementById('auditFeedView');
    const btnTable = document.getElementById('btnAuditTable');
    const btnFeed = document.getElementById('btnAuditFeed');

    if (mode === 'feed') {
        tableEl?.classList.add('hidden');
        feedEl?.classList.remove('hidden');
        btnFeed?.classList.add('bg-[#344B3A]', 'text-white');
        btnFeed?.classList.remove('text-[#858477]');
        btnTable?.classList.remove('bg-[#344B3A]', 'text-white');
        btnTable?.classList.add('text-[#858477]');
    } else {
        feedEl?.classList.add('hidden');
        tableEl?.classList.remove('hidden');
        btnTable?.classList.add('bg-[#344B3A]', 'text-white');
        btnTable?.classList.remove('text-[#858477]');
        btnFeed?.classList.remove('bg-[#344B3A]', 'text-white');
        btnFeed?.classList.add('text-[#858477]');
    }
}

function openAuditDetailModal(id, actor, action, entity, ip, time, oldVal, newVal) {
    document.getElementById('auditDetailTitle').innerText = `${@json(__('ui.redesign.activity_details'))} #${id}`;
    document.getElementById('adActor').innerText = actor;
    document.getElementById('adAction').innerText = action;
    document.getElementById('adEntity').innerText = entity;
    document.getElementById('adTime').innerText = `${time} (${ip || 'local'})`;
    document.getElementById('adOld').textContent = oldVal ? JSON.stringify(oldVal, null, 2) : 'null';
    document.getElementById('adNew').textContent = newVal ? JSON.stringify(newVal, null, 2) : 'null';
    document.getElementById('auditDetailModal').classList.remove('hidden');
}
</script>
@endpush

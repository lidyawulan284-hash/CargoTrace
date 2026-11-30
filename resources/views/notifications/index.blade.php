@extends('layouts.app')

@section('title', __('ui.notifications.title'))

@section('breadcrumb')
    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-[#A5A497]"></i>
    <span class="font-semibold text-[#283B2D]">{{ __('ui.notifications.heading') }}</span>
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#283B2D] tracking-tight">{{ __('ui.notifications.heading') }}</h1>
            <p class="text-xs sm:text-sm text-[#858477] mt-0.5">{{ __('ui.notifications.subheading') }}</p>
        </div>
        <form method="POST" action="{{ route('notifications.read_all') }}">
            @csrf
            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-[#344B3A] hover:bg-[#405747] text-white rounded-xl text-xs font-semibold transition cursor-pointer">
                <i data-lucide="check-check" class="w-4 h-4"></i>
                <span>{{ __('ui.notifications.mark_all_read') }}</span>
            </button>
        </form>
    </div>

    <!-- Notification List -->
    <div class="bg-white rounded-[16px] border border-[#E5E1D6] shadow-saas overflow-hidden divide-y divide-[#E5E1D6]/80">
        @forelse($notifications as $n)
            @php
                $isUnread = is_null($n->read_at);
                [$iconName, $iconClass] = match($n->type) {
                    'EXCEPTION_OPENED' => ['alert-triangle', 'bg-[#F6E6E3] text-[#C77C70]'],
                    'EXCEPTION_RESOLVED' => ['check-circle-2', 'bg-[#E8EFE5] text-[#344B3A]'],
                    'STATUS_UPDATE' => ['truck', 'bg-[#E8EFE5] text-[#789477]'],
                    default => ['bell', 'bg-[#EFE5D8] text-[#A58B72]'],
                };
            @endphp
            <div class="p-4 sm:p-5 flex items-start justify-between gap-4 {{ $isUnread ? 'bg-[#E8EFE5]/40' : '' }} hover:bg-[#F7F5EF]/70 transition">
                <div class="flex items-start gap-3.5 text-xs">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center shrink-0 {{ $iconClass }}">
                        <i data-lucide="{{ $iconName }}" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <div class="font-semibold text-[#283B2D] flex items-center gap-2 text-sm">
                            <span>{{ $n->title }}</span>
                            @if($isUnread)
                                <span class="w-2 h-2 rounded-full bg-[#A58B72] inline-block"></span>
                            @endif
                        </div>
                        <p class="text-[#586A5C] mt-1 leading-relaxed">{{ $n->message }}</p>
                        <span class="text-[10.5px] text-[#858477] font-mono mt-1.5 block">{{ $n->created_at->diffForHumans() }}</span>
                    </div>
                </div>

                @if($n->link)
                    <form method="POST" action="{{ route('notifications.read', $n->id) }}" class="shrink-0">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 bg-[#E8EFE5] text-[#344B3A] hover:bg-[#344B3A] hover:text-white rounded-xl text-xs font-semibold transition cursor-pointer">
                            <span>{{ __('ui.common.view') }}</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <x-ui.empty-state icon="bell-off" :message="__('ui.notifications.empty')" />
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div class="bg-white p-4 rounded-[16px] border border-[#E5E1D6]">
            {{ $notifications->links() }}
        </div>
    @endif

</div>
@endsection

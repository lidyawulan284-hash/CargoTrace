@props(['size' => 'md'])

@php
    $currentLocale = app()->getLocale();
    $isCompact = $size === 'sm';
@endphp

<form method="POST" action="{{ route('locale.switch') }}" {{ $attributes->merge(['class' => 'inline-flex items-center']) }}>
    @csrf
    <div class="inline-flex items-center gap-0.5 rounded-full bg-white border border-[#E5E1D6] p-0.5 shadow-[0_1px_2px_rgba(40,59,45,0.03)]" role="group" aria-label="{{ __('ui.header.switch_language') }}">
        <span class="pl-2 pr-1 text-[#858477] hidden sm:inline-flex items-center" aria-hidden="true">
            <i data-lucide="globe" class="w-3.5 h-3.5"></i>
        </span>
        <button
            type="submit"
            name="locale"
            value="en"
            title="English"
            aria-label="Switch language to English"
            aria-pressed="{{ $currentLocale === 'en' ? 'true' : 'false' }}"
            class="{{ $isCompact ? 'px-2 py-1 text-[10px]' : 'px-2.5 py-1 text-[11px]' }} rounded-full font-semibold tracking-wide transition duration-200 cursor-pointer {{ $currentLocale === 'en' ? 'bg-[#344B3A] text-white shadow-xs' : 'text-[#858477] hover:text-[#283B2D] hover:bg-[#F7F5EF]' }}"
        >
            EN
        </button>
        <button
            type="submit"
            name="locale"
            value="id"
            title="Bahasa Indonesia"
            aria-label="Ubah bahasa ke Bahasa Indonesia"
            aria-pressed="{{ $currentLocale === 'id' ? 'true' : 'false' }}"
            class="{{ $isCompact ? 'px-2 py-1 text-[10px]' : 'px-2.5 py-1 text-[11px]' }} rounded-full font-semibold tracking-wide transition duration-200 cursor-pointer {{ $currentLocale === 'id' ? 'bg-[#344B3A] text-white shadow-xs' : 'text-[#858477] hover:text-[#283B2D] hover:bg-[#F7F5EF]' }}"
        >
            ID
        </button>
    </div>
</form>

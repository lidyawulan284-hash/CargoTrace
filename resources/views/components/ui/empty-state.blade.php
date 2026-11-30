@props([
    'icon' => 'inbox',
    'message',
])

<div {{ $attributes->merge(['class' => 'py-12 text-center flex flex-col items-center justify-center gap-2.5 text-[#858477]']) }}>
    <div class="w-11 h-11 rounded-full bg-[#F7F5EF] border border-[#E5E1D6] flex items-center justify-center text-[#A5A497]">
        <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
    </div>
    <span class="text-xs font-medium">{{ $message }}</span>
</div>

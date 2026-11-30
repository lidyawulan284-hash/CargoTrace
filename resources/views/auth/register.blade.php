<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F7F5EF]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('ui.auth.register_title') }}</title>
    <x-theme-head />
</head>
<body class="min-h-full bg-[#F7F5EF] text-[#283B2D] antialiased flex flex-col justify-center py-10 px-4 sm:px-6 lg:px-8 font-sans selection:bg-[#789477] selection:text-white">

    <div class="fixed top-4 right-4 sm:top-6 sm:right-8 z-30">
        <x-language-switcher />
    </div>

    <div class="w-full max-w-md mx-auto">
        <div class="bg-white rounded-[18px] border border-[#E5E1D6] shadow-saas-md p-8">
            <div class="text-center mb-6">
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#344B3A] text-white mb-3.5 hover:bg-[#405747] transition">
                    <i data-lucide="user-plus" class="w-6 h-6"></i>
                </a>
                <h1 class="text-xl font-bold tracking-tight text-[#283B2D]">
                    {{ __('ui.auth.register_heading_1') }} <span class="text-[#789477]">{{ __('ui.auth.register_heading_2') }}</span>
                </h1>
                <p class="text-xs text-[#858477] mt-1">{{ __('ui.auth.register_subtitle') }}</p>
            </div>

            @if(isset($errors) && $errors->any())
                <div class="mb-5 flex items-start gap-2.5 rounded-xl bg-[#F6E6E3] border border-[#C77C70]/50 p-3 text-xs text-[#A45549]">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 mt-0.5"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-3.5">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-semibold text-[#283B2D] mb-1">{{ __('ui.auth.full_name') }}</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                           class="w-full px-3.5 py-2.5 bg-[#F7F5EF] focus:bg-white text-[#283B2D] text-sm rounded-xl border border-[#E5E1D6] placeholder-[#A5A497] focus:outline-none focus:border-[#789477] focus:ring-2 focus:ring-[#789477]/20 transition"
                           placeholder="{{ __('ui.auth.full_name_placeholder') }}">
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-[#283B2D] mb-1">{{ __('ui.auth.corporate_email') }}</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-3.5 py-2.5 bg-[#F7F5EF] focus:bg-white text-[#283B2D] text-sm rounded-xl border border-[#E5E1D6] placeholder-[#A5A497] focus:outline-none focus:border-[#789477] focus:ring-2 focus:ring-[#789477]/20 transition"
                           placeholder="{{ __('ui.auth.corporate_email_placeholder') }}">
                </div>

                <div>
                    <label for="company_name" class="block text-xs font-semibold text-[#283B2D] mb-1">{{ __('ui.auth.company_shipper') }}</label>
                    <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}"
                           class="w-full px-3.5 py-2.5 bg-[#F7F5EF] focus:bg-white text-[#283B2D] text-sm rounded-xl border border-[#E5E1D6] placeholder-[#A5A497] focus:outline-none focus:border-[#789477] focus:ring-2 focus:ring-[#789477]/20 transition"
                           placeholder="{{ __('ui.auth.company_placeholder') }}">
                </div>

                <div>
                    <label for="phone" class="block text-xs font-semibold text-[#283B2D] mb-1">{{ __('ui.auth.contact_phone') }}</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                           class="w-full px-3.5 py-2.5 bg-[#F7F5EF] focus:bg-white text-[#283B2D] text-sm rounded-xl border border-[#E5E1D6] placeholder-[#A5A497] focus:outline-none focus:border-[#789477] focus:ring-2 focus:ring-[#789477]/20 transition"
                           placeholder="+62 812 3456 7890">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="password" class="block text-xs font-semibold text-[#283B2D] mb-1">{{ __('ui.auth.password_label') }}</label>
                        <input type="password" id="password" name="password" required
                               class="w-full px-3.5 py-2.5 bg-[#F7F5EF] focus:bg-white text-[#283B2D] text-sm rounded-xl border border-[#E5E1D6] focus:outline-none focus:border-[#789477] focus:ring-2 focus:ring-[#789477]/20 transition"
                               placeholder="••••••••">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-[#283B2D] mb-1">{{ __('ui.auth.confirm_password') }}</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                               class="w-full px-3.5 py-2.5 bg-[#F7F5EF] focus:bg-white text-[#283B2D] text-sm rounded-xl border border-[#E5E1D6] focus:outline-none focus:border-[#789477] focus:ring-2 focus:ring-[#789477]/20 transition"
                               placeholder="••••••••">
                    </div>
                </div>

                <button type="submit" class="w-full mt-2 py-2.5 bg-[#344B3A] hover:bg-[#405747] text-white rounded-xl font-semibold text-sm shadow-xs transition cursor-pointer">
                    {{ __('ui.auth.register_btn') }}
                </button>
            </form>

            <div class="text-center mt-6 pt-4 border-t border-[#E5E1D6] text-xs text-[#858477]">
                {{ __('ui.auth.have_account') }}
                <a href="{{ route('login') }}" class="text-[#A58B72] font-semibold hover:text-[#344B3A] ml-1 transition">
                    {{ __('ui.auth.sign_in_here') }}
                </a>
            </div>
        </div>

        <div class="mt-4 text-center text-[11px] text-[#858477] flex items-center justify-center gap-1.5">
            <i data-lucide="lock" class="w-3.5 h-3.5 text-[#789477]"></i>
            <span>{{ __('ui.auth.register_security') }}</span>
        </div>
    </div>
    <script>document.addEventListener('DOMContentLoaded', () => { if (window.lucide) lucide.createIcons(); });</script>
</body>
</html>

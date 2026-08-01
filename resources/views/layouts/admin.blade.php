<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Admin') | {{ $settings['business_name'] ?? 'TrueYe Gaming' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gaming-darker text-slate-200">
<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <aside class="hidden lg:flex flex-col w-60 admin-sidebar h-screen sticky top-0">
        <div class="px-4 py-5 border-b border-white/5">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-linear-to-br from-[#006FCE] to-[#00AEEF] flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 11h4m-2-2v4m7-1h.01M16 10h.01M7.5 4h9a4.5 4.5 0 0 1 4.44 5.25l-1.06 6.36a2.7 2.7 0 0 1-4.94 1L13.5 14.5h-3l-1.44 2.11a2.7 2.7 0 0 1-4.94-1L3.06 9.25A4.5 4.5 0 0 1 7.5 4Z"/></svg>
                </div>
                <div>
                    <div class="font-display text-sm font-bold gradient-text">TRUEYE ADMIN</div>
                    <div class="text-[10px] text-white/30">Control Panel</div>
                </div>
            </a>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            @foreach ([
                ['admin.dashboard', 'Dashboard'],
                ['admin.slots', 'Slot Manager'],
                ['admin.consoles', 'Consoles'],
                ['admin.games', 'Games'],
                ['admin.pricing', 'Pricing'],
                ['admin.enquiries', 'Enquiries'],
                ['admin.content', 'FAQs & Reviews'],
                ['admin.settings', 'Settings'],
            ] as [$routeName, $label])
                <a href="{{ route($routeName) }}" class="admin-nav-item {{ request()->routeIs($routeName.'*') && ($routeName !== 'admin.dashboard' || request()->routeIs('admin.dashboard')) ? 'active' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="px-3 py-4 border-t border-white/5 space-y-1">
            <a href="{{ route('home') }}" target="_blank" class="admin-nav-item">View Live Site</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="admin-nav-item w-full text-left text-red-400/60 hover:text-red-400 hover:bg-red-500/10">Sign Out</button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex-1 min-w-0">
        <div class="h-14 px-6 flex items-center justify-between border-b border-white/5 sticky top-0 z-30 bg-gaming-darker/80 backdrop-blur-xl">
            <div>
                <span class="text-sm text-white/30">Welcome back,</span>
                <span class="text-sm text-white/70 font-medium">{{ auth()->user()->email ?? '' }}</span>
            </div>
            <div class="lg:hidden">
                <a href="{{ route('admin.dashboard') }}" class="font-display text-sm font-bold gradient-text">TRUEYE ADMIN</a>
            </div>
        </div>

        {{-- Mobile nav strip --}}
        <div class="lg:hidden px-4 py-2 flex gap-2 overflow-x-auto border-b border-white/5 bg-gaming-darker">
            @foreach ([
                ['admin.dashboard', 'Dashboard'], ['admin.slots', 'Slots'], ['admin.consoles', 'Consoles'],
                ['admin.games', 'Games'], ['admin.pricing', 'Pricing'], ['admin.enquiries', 'Enquiries'],
                ['admin.content', 'Content'], ['admin.settings', 'Settings'],
            ] as [$routeName, $label])
                <a href="{{ route($routeName) }}" class="admin-nav-item whitespace-nowrap text-xs {{ request()->routeIs($routeName.'*') ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
        </div>

        <main class="p-6">
            @if (session('saved'))
                <div class="mb-5 px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/25 text-emerald-400 text-sm">Saved.</div>
            @endif
            @if ($errors->any())
                <div class="mb-5 px-4 py-3 rounded-xl bg-red-500/10 border border-red-500/25 text-red-400 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>

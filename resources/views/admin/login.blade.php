<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Admin Login | {{ $settings['business_name'] ?? 'TrueYe Gaming' }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="antialiased bg-gaming-dark text-slate-200">
<div class="min-h-screen flex items-center justify-center relative overflow-hidden px-6">
    <div class="bg-ambient" aria-hidden="true"></div>
    <div class="broadcast-grid absolute inset-0 pointer-events-none" aria-hidden="true"></div>

    <div class="relative z-10 w-full max-w-md">
        <div class="text-center mb-8">
            <div class="inline-flex items-center gap-3 mb-4">
                <div class="w-12 h-12 rounded-xl bg-linear-to-br from-[#006FCE] to-[#00AEEF] flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 11h4m-2-2v4m7-1h.01M16 10h.01M7.5 4h9a4.5 4.5 0 0 1 4.44 5.25l-1.06 6.36a2.7 2.7 0 0 1-4.94 1L13.5 14.5h-3l-1.44 2.11a2.7 2.7 0 0 1-4.94-1L3.06 9.25A4.5 4.5 0 0 1 7.5 4Z"/></svg>
                </div>
                <span class="font-display text-xl font-bold gradient-text">TRUEYE ADMIN</span>
            </div>
            <h1 class="font-display text-2xl font-bold text-white mb-1 uppercase">Admin Dashboard</h1>
            <p class="text-sm text-white/40">Sign in to manage your gaming lounge</p>
        </div>

        <div class="gaming-card p-8">
            <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="text-xs font-medium text-white/50 uppercase tracking-wider block mb-2">Email Address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="admin@trueyegaming.com" class="gaming-input" required autocomplete="email">
                </div>
                <div>
                    <label for="password" class="text-xs font-medium text-white/50 uppercase tracking-wider block mb-2">Password</label>
                    <input id="password" name="password" type="password" placeholder="••••••••••" class="gaming-input" required autocomplete="current-password">
                </div>
                @error('email')
                    <div class="px-4 py-3 rounded-lg bg-red-500/10 border border-red-500/20 text-red-400 text-sm">{{ $message }}</div>
                @enderror
                <button type="submit" class="btn-primary w-full mt-2">Sign In to Dashboard</button>
            </form>
        </div>

        <p class="text-center text-xs text-white/20 mt-6">This page is only accessible to authorized administrators.</p>
    </div>
</div>
</body>
</html>

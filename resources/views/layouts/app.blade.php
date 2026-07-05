<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'UniTracker') — University Contract Tracker</title>
     @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen flex">

    {{-- ── Sidebar ──────────────────────────────────────────────────────── --}}
    <aside class="w-64 min-h-screen bg-blue-900 text-white flex flex-col fixed top-0 left-0">

        {{-- Logo / App Name --}}
        <div class="px-6 py-6 border-b border-blue-800">
            <span class="text-2xl font-bold tracking-tight">🎓 UniTracker</span>
            <p class="text-blue-300 text-xs mt-1 uppercase tracking-wide">Contract Management</p>
        </div>

        {{-- Navigation Links --}}
        <nav class="flex-1 px-4 py-6 space-y-1">
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition duration-150
                      {{ request()->is('temp-teachers') ? 'bg-blue-700' : 'hover:bg-blue-700' }}">
                📊 Temp Teachers
            </a>
            <a href="{{ route('permanent.index') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition duration-150
                      {{ request()->is('permanent-teachers*') ? 'bg-blue-700' : 'hover:bg-blue-700' }}">
                🏛️ Permanent Teachers
            </a>
            <a href="{{ route('teachers.create') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition duration-150
                      {{ request()->is('teachers/create') ? 'bg-blue-700' : 'hover:bg-blue-700' }}">
                ➕ Add Temp Teacher
            </a>
            <a href="{{ route('permanent.create') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition duration-150
                      {{ request()->is('permanent-teachers/create') ? 'bg-blue-700' : 'hover:bg-blue-700' }}">
                ➕ Add Permanent
            </a>
        </nav>

        {{-- Logout at bottom --}}
        <div class="px-4 py-6 border-t border-blue-800">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full text-left flex items-center gap-3 px-4 py-2.5 rounded-lg
                               text-sm font-medium text-blue-200 hover:bg-blue-700 transition duration-150">
                    🚪 Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- ── Main Area (offset sidebar) ─────────────────────────────────── --}}
    <div class="flex-1 flex flex-col ml-64">

        {{-- Top Bar --}}
        <header class="bg-white shadow px-6 py-4 flex items-center justify-between sticky top-0 z-10">
            <h1 class="text-xl font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h1>
            <span class="text-sm text-gray-500 font-medium">Chief Accounting Officer</span>
        </header>

        {{-- Flash Messages --}}
        <div class="px-6 pt-4">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-800 p-3 rounded mb-4">
                    ✅ {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-800 p-3 rounded mb-4">
                    ❌ {{ session('error') }}
                </div>
            @endif
        </div>

        {{-- Page Content --}}
        <main class="p-6 flex-1">
            @yield('content')
        </main>
    </div>

</body>
</html>
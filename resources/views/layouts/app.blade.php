<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aswana Hidroponik')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-emerald-50/50 text-slate-800 min-h-screen">
    @auth
    <nav class="bg-emerald-700 text-white shadow">
        <div class="max-w-5xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="font-bold text-lg tracking-wide">Aswana Hidroponik</a>
                <div class="flex items-center gap-4 text-sm">
                    <a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a>
                    <a href="{{ route('inventory.index') }}" class="hover:underline font-medium">Inventaris</a>
                    @if(auth()->user()->role === 'owner')
                        <a href="{{ route('users.index') }}" class="hover:underline font-medium">Manajemen User</a>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-3 text-sm">
                <span class="bg-emerald-800 px-2.5 py-1 rounded-full text-xs">
                    {{ auth()->user()->name }} ({{ strtoupper(auth()->user()->role) }})
                </span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded text-xs font-semibold">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>
    @endauth

    <main class="max-w-5xl mx-auto px-4 py-6">
        @if(session('success'))
            <div class="mb-4 p-3 rounded-lg bg-emerald-100 border border-emerald-300 text-emerald-800 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-3 rounded-lg bg-red-100 border border-red-300 text-red-800 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
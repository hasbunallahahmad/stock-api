<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Stock Monitoring</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">

    <div class="flex h-screen overflow-hidden">

        {{-- SIDEBAR --}}
        <aside class="w-64 bg-slate-900 text-white flex flex-col shrink-0">
            <div class="px-6 py-5 border-b border-slate-700">
                <h1 class="text-lg font-bold tracking-tight">📦 StockMonitor</h1>
                <p class="text-xs text-slate-400 mt-0.5">Panel Administrator</p>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                @php
                    $menu = [
                        ['route' => 'admin.dashboard', 'icon' => '▦', 'label' => 'Dashboard'],
                        ['route' => 'admin.items.index', 'icon' => '◫', 'label' => 'Kelola Barang'],
                        ['route' => 'admin.requests.index', 'icon' => '✉', 'label' => 'Permintaan'],
                    ];
                @endphp

                @foreach ($menu as $item)
                    @php $active = request()->routeIs($item['route'] . '*'); @endphp
                    <a href="{{ route($item['route']) }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
                          {{ $active ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>{{ $item['icon'] }}</span>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="px-4 py-4 border-t border-slate-700">
                <p class="text-xs text-slate-400 mb-1">Login sebagai</p>
                <p class="text-sm font-semibold">{{ auth()->user()->name }}</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button class="w-full text-left text-xs text-red-400 hover:text-red-300 transition">
                        ⏻ Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- MAIN CONTENT --}}
        <main class="flex-1 overflow-y-auto">
            {{-- Top Bar --}}
            <header
                class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between sticky top-0 z-10">
                <h2 class="text-lg font-semibold text-gray-700">@yield('title', 'Dashboard')</h2>
                <span class="text-sm text-gray-500">{{ now()->isoFormat('dddd, D MMMM Y') }}</span>
            </header>

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="mx-8 mt-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
                    ✓ {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mx-8 mt-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                    ✕ {{ session('error') }}
                </div>
            @endif

            <div class="p-8">
                @yield('content')
            </div>
        </main>
    </div>
    @stack('scripts')
</body>

</html>

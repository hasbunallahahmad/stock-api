@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        @php
            $cards = [
                ['label' => 'Total Barang', 'value' => $summary['total_items'], 'color' => 'blue', 'icon' => '◫'],
                ['label' => 'Stok Menipis', 'value' => $summary['low_stock_items'], 'color' => 'red', 'icon' => '⚠'],
                [
                    'label' => 'Permintaan Pending',
                    'value' => $summary['pending_requests'],
                    'color' => 'yellow',
                    'icon' => '✉',
                ],
                ['label' => 'Total Pengguna', 'value' => $summary['total_users'], 'color' => 'green', 'icon' => '👤'],
            ];
            $colors = [
                'blue' => 'bg-blue-50 text-blue-600 border-blue-100',
                'red' => 'bg-red-50 text-red-600 border-red-100',
                'yellow' => 'bg-yellow-50 text-yellow-600 border-yellow-100',
                'green' => 'bg-green-50 text-green-600 border-green-100',
            ];
        @endphp

        @foreach ($cards as $card)
            <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4">
                <div
                    class="w-12 h-12 rounded-xl flex items-center justify-center text-xl {{ $colors[$card['color']] }} border">
                    {{ $card['icon'] }}
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-800">{{ $card['value'] }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $card['label'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

        {{-- Chart --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-semibold text-gray-700 mb-4">Transaksi 6 Bulan Terakhir</h3>
            <canvas id="transactionChart" height="100"></canvas>
        </div>

        {{-- Pending Requests --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-700">Permintaan Pending</h3>
                <a href="{{ route('admin.requests.index') }}" class="text-xs text-blue-600 hover:underline">Lihat semua</a>
            </div>
            @forelse($latestRequests as $req)
                <div class="py-3 border-b border-gray-100 last:border-0">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $req->item->name }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $req->user->name }} · {{ $req->quantity_requested }}
                                {{ $req->item->unit }}</p>
                        </div>
                        <a href="{{ route('admin.requests.index') }}"
                            class="text-xs px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full">Pending</a>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-400 text-center py-4">Tidak ada permintaan pending</p>
            @endforelse
        </div>
    </div>

    {{-- Low Stock --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-700">⚠ Barang Stok Menipis</h3>
            <a href="{{ route('admin.items.index', ['stock' => 'low']) }}"
                class="text-xs text-blue-600 hover:underline">Lihat semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-xs text-gray-500 border-b border-gray-100">
                        <th class="pb-2 text-left font-medium">Nama Barang</th>
                        <th class="pb-2 text-left font-medium">Kategori</th>
                        <th class="pb-2 text-center font-medium">Stok</th>
                        <th class="pb-2 text-center font-medium">Min</th>
                        <th class="pb-2 text-left font-medium">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lowStock as $item)
                        <tr class="border-b border-gray-50 hover:bg-gray-50">
                            <td class="py-2.5 font-medium">{{ $item->name }}</td>
                            <td class="py-2.5 text-gray-500">{{ $item->category->name }}</td>
                            <td class="py-2.5 text-center font-bold text-red-600">{{ $item->stock_current }}</td>
                            <td class="py-2.5 text-center text-gray-400">{{ $item->stock_minimum }}</td>
                            <td class="py-2.5">
                                <span class="px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-xs">Menipis</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-gray-400">Semua stok aman ✓</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        const ctx = document.getElementById('transactionChart');
        const labels = @json($chartData->pluck('month'));
        const dataIn = @json($chartData->pluck('total_in'));
        const dataOut = @json($chartData->pluck('total_out'));

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                        label: 'Stok Masuk',
                        data: dataIn,
                        backgroundColor: '#3b82f6'
                    },
                    {
                        label: 'Stok Keluar',
                        data: dataOut,
                        backgroundColor: '#f97316'
                    },
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                }
            }
        });
    </script>
@endpush

@extends('layouts.admin')
@section('title', 'Permintaan Barang')

@section('content')

    {{-- Filter Status --}}
    <div class="flex gap-2 mb-6">
        @php
            $statuses = ['' => 'Semua', 'pending' => 'Pending', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'];
            $colors = ['pending' => 'yellow', 'approved' => 'green', 'rejected' => 'red', '' => 'gray'];
        @endphp
        @foreach ($statuses as $val => $label)
            <a href="{{ route('admin.requests.index', ['status' => $val]) }}"
                class="px-4 py-1.5 rounded-full text-sm font-medium transition
              {{ request('status') === $val ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Request</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pemohon</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Barang</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($requests as $req)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 font-mono text-xs">{{ $req->request_number }}</td>
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ $req->user->name }}</p>
                            <p class="text-xs text-gray-400">{{ $req->user->division?->name }}</p>
                        </td>
                        <td class="px-4 py-3">{{ $req->item->name }}</td>
                        <td class="px-4 py-3 text-center font-medium">{{ $req->quantity_requested }} {{ $req->item->unit }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            @php
                                $badge = [
                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                    'approved' => 'bg-green-100 text-green-700',
                                    'rejected' => 'bg-red-100 text-red-700',
                                ];
                                $label = ['pending' => 'Pending', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'];
                            @endphp
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $badge[$req->status] ?? '' }}">
                                {{ $label[$req->status] ?? $req->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-500 text-xs">{{ $req->created_at->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3">
                            @if ($req->status === 'pending')
                                <div class="flex items-center justify-center gap-2">
                                    <form method="POST" action="{{ route('admin.requests.approve', $req) }}">
                                        @csrf
                                        <button
                                            class="text-xs px-2 py-1 bg-green-100 text-green-700 rounded hover:bg-green-200 transition">
                                            ✓ Setuju
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.requests.reject', $req) }}"
                                        onsubmit="return confirm('Tolak permintaan ini?')">
                                        @csrf
                                        <button
                                            class="text-xs px-2 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200 transition">
                                            ✕ Tolak
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-xs text-gray-400 block text-center">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-400">Tidak ada data permintaan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $requests->links() }}
        </div>
    </div>
@endsection

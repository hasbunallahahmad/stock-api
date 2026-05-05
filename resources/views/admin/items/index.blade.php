@extends('layouts.admin')
@section('title', 'Kelola Barang')

@section('content')

    {{-- Filter & Tombol Tambah --}}
    <div class="flex flex-col sm:flex-row gap-3 mb-6">
        <form method="GET" class="flex gap-2 flex-1">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / kode..."
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <select name="category" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            <select name="stock" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
                <option value="">Semua Stok</option>
                <option value="low" {{ request('stock') === 'low' ? 'selected' : '' }}>Stok Menipis</option>
            </select>
            <button class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm transition">Cari</button>
        </form>
        <a href="{{ route('admin.items.create') }}"
            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition whitespace-nowrap">
            + Tambah Barang
        </a>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Barang</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Stok</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Min</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($items as $item)
                    <tr class="hover:bg-gray-50 transition" x-data="{ showStock: false }">
                        <td class="px-4 py-3 font-mono text-xs text-gray-500">{{ $item->code }}</td>
                        <td class="px-4 py-3 font-medium">{{ $item->name }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $item->category->name }}</td>
                        <td
                            class="px-4 py-3 text-center font-bold {{ $item->is_low_stock ? 'text-red-600' : 'text-gray-800' }}">
                            {{ $item->stock_current }} <span
                                class="font-normal text-gray-400 text-xs">{{ $item->unit }}</span>
                        </td>
                        <td class="px-4 py-3 text-center text-gray-400">{{ $item->stock_minimum }}</td>
                        <td class="px-4 py-3 text-center">
                            @if ($item->is_low_stock)
                                <span class="px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-xs">Menipis</span>
                            @else
                                <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs">Aman</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                {{-- Tambah Stok --}}
                                <button @click="showStock = !showStock"
                                    class="text-xs px-2 py-1 bg-blue-100 text-blue-700 rounded hover:bg-blue-200 transition">
                                    + Stok
                                </button>
                                <a href="{{ route('admin.items.edit', $item) }}"
                                    class="text-xs px-2 py-1 bg-gray-100 text-gray-700 rounded hover:bg-gray-200 transition">Edit</a>
                                <form method="POST" action="{{ route('admin.items.destroy', $item) }}"
                                    onsubmit="return confirm('Hapus barang ini?')">
                                    @csrf @method('DELETE')
                                    <button
                                        class="text-xs px-2 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200 transition">Hapus</button>
                                </form>
                            </div>

                            {{-- Form Tambah Stok (dropdown) --}}
                            <div x-show="showStock" x-cloak class="mt-2">
                                <form method="POST" action="{{ route('admin.items.stock', $item) }}" class="flex gap-2">
                                    @csrf
                                    <input type="number" name="quantity" min="1" placeholder="Jumlah"
                                        class="w-20 px-2 py-1 border border-gray-300 rounded text-xs">
                                    <input type="text" name="notes" placeholder="Catatan"
                                        class="flex-1 px-2 py-1 border border-gray-300 rounded text-xs">
                                    <button class="text-xs px-2 py-1 bg-blue-600 text-white rounded">Simpan</button>
                                </form>
                            </div>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-400">Tidak ada barang ditemukan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $items->links() }}
        </div>
    </div>
@endsection

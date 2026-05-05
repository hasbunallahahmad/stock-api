@extends('layouts.admin')
@section('title', 'Edit Barang')

@section('content')
    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <form method="POST" action="{{ route('admin.items.update', $item) }}">
                @csrf @method('PUT')

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Barang</label>
                        <input type="text" name="name" value="{{ old('name', $item->name) }}" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Kode Barang</label>
                        <input type="text" name="code" value="{{ old('code', $item->code) }}" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Kategori</label>
                        <select name="category_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ $item->category_id == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Satuan</label>
                        <input type="text" name="unit" value="{{ old('unit', $item->unit) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Stok Minimum</label>
                        <input type="number" name="stock_minimum" value="{{ old('stock_minimum', $item->stock_minimum) }}"
                            min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                        <select name="is_active"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
                            <option value="1" {{ $item->is_active ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ !$item->is_active ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition">
                        Update Barang
                    </button>
                    <a href="{{ route('admin.items.index') }}"
                        class="px-5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

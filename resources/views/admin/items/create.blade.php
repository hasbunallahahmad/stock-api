@extends('layouts.admin')
@section('title', 'Tambah Barang')

@section('content')
    {{-- ============================================================
     INLINE STYLES — tidak butuh @stack('styles') di layout
     ============================================================ --}}
    <style>
        .input-field {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            background: #f9fafb;
            color: #111827;
            transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
            font-family: inherit;
        }

        .input-field:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
            background: #fff;
            outline: none;
        }

        .input-field::placeholder {
            color: #9ca3af;
        }

        .input-with-icon {
            padding-left: 36px;
        }

        .input-mono {
            font-family: 'Courier New', monospace;
        }

        .sec-card {
            background: #fff;
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 0;
        }

        .sec-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 20px;
            border-bottom: 1.5px solid #e5e7eb;
        }

        .sec-ico {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }

        .sec-body {
            padding: 20px;
        }

        .field-wrap {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .field-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #6b7280;
        }

        .field-label .req {
            color: #ef4444;
            margin-left: 2px;
        }

        .field-hint {
            font-size: 11px;
            color: #9ca3af;
        }

        .field-error {
            font-size: 11px;
            color: #ef4444;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .icon-wrap {
            position: relative;
        }

        .icon-pre {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 13px;
            color: #9ca3af;
            pointer-events: none;
            line-height: 1;
            display: flex;
            align-items: center;
        }

        .sel-wrap {
            position: relative;
        }

        .sel-wrap select {
            appearance: none;
            -webkit-appearance: none;
        }

        .sel-arrow {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
            color: #9ca3af;
        }

        .sbar-track {
            height: 8px;
            background: #e5e7eb;
            border-radius: 999px;
            overflow: hidden;
        }

        .sbar-fill {
            height: 100%;
            border-radius: 999px;
            transition: width 0.4s ease, background-color 0.3s;
        }

        .prev-card {
            background: linear-gradient(145deg, #1e293b 0%, #0f172a 100%);
            border-radius: 12px;
            padding: 20px;
            color: #fff;
            position: sticky;
            top: 88px;
        }

        .tip-row {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            padding: 9px 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .tip-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 22px;
            background: #2563eb;
            color: #fff;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: background 0.15s, box-shadow 0.15s;
            box-shadow: 0 1px 3px rgba(37, 99, 235, 0.25);
        }

        .btn-primary:hover {
            background: #1d4ed8;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 20px;
            background: #fff;
            color: #374151;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 500;
            border: 1.5px solid #e5e7eb;
            cursor: pointer;
            transition: background 0.15s;
            text-decoration: none;
        }

        .btn-secondary:hover {
            background: #f9fafb;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 16px;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .anim-1 {
            animation: fadeUp 0.3s ease 0.00s both;
        }

        .anim-2 {
            animation: fadeUp 0.3s ease 0.07s both;
        }

        .anim-3 {
            animation: fadeUp 0.3s ease 0.14s both;
        }

        .anim-4 {
            animation: fadeUp 0.3s ease 0.21s both;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: #9ca3af;
            margin-bottom: 20px;
        }

        .breadcrumb a {
            color: #6b7280;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            color: #2563eb;
        }

        .breadcrumb .sep {
            font-size: 10px;
        }

        .breadcrumb .current {
            color: #374151;
            font-weight: 600;
        }
    </style>

    {{-- Breadcrumb --}}
    <div class="breadcrumb anim-1">
        <a href="{{ route('admin.items.index') }}">Kelola Barang</a>
        <span class="sep">›</span>
        <span class="current">Tambah Barang Baru</span>
    </div>

    <div x-data="{
        name: '',
        code: '',
        unit: '',
        stock_current: 0,
        stock_minimum: 5,
        stock_maximum: '',
        description: '',
        get fillPct() {
            const c = parseInt(this.stock_current) || 0,
                m = parseInt(this.stock_maximum) || 0;
            if (!m) return Math.min(100, c > 0 ? 40 : 0);
            return Math.min(100, Math.round(c / m * 100));
        },
        get status() {
            const c = parseInt(this.stock_current) || 0,
                mn = parseInt(this.stock_minimum) || 0;
            if (c === 0) return { label: 'Kosong', bar: '#ef4444', text: 'color:#ef4444', badge: 'background:rgba(239,68,68,.15);color:#dc2626' };
            if (c <= mn) return { label: 'Menipis', bar: '#f97316', text: 'color:#f97316', badge: 'background:rgba(249,115,22,.15);color:#ea580c' };
            return { label: 'Aman', bar: '#22c55e', text: 'color:#22c55e', badge: 'background:rgba(34,197,94,.15);color:#16a34a' };
        }
    }" style="display:flex; gap:24px; align-items:flex-start;">

        {{-- ===== KOLOM KIRI: FORM ===== --}}
        <div style="flex:1; min-width:0; display:flex; flex-direction:column; gap:16px;">

            <form method="POST" action="{{ route('admin.items.store') }}" id="mainForm">
                @csrf

                {{-- SEKSI 1: Identitas Barang --}}
                <div class="sec-card anim-1">
                    <div class="sec-head" style="background:#eff6ff;">
                        <div class="sec-ico" style="background:#dbeafe;">📋</div>
                        <div style="flex:1;">
                            <div style="font-size:14px;font-weight:700;color:#1e40af;">Identitas Barang</div>
                            <div style="font-size:12px;color:#93c5fd;margin-top:1px;">Nama, kode, dan kategori barang</div>
                        </div>
                        <span
                            style="font-size:11px;color:#60a5fa;background:#dbeafe;border-radius:999px;padding:2px 10px;font-weight:600;">Wajib
                            diisi</span>
                    </div>
                    <div class="sec-body">
                        <div class="grid-2" style="margin-bottom:16px;">
                            {{-- Nama Barang --}}
                            <div class="field-wrap">
                                <label class="field-label">Nama Barang <span class="req">*</span></label>
                                <div class="icon-wrap">
                                    <span class="icon-pre">📦</span>
                                    <input type="text" name="name" x-model="name" value="{{ old('name') }}" required
                                        placeholder="mis. Kertas HVS A4" class="input-field input-with-icon">
                                </div>
                                @error('name')
                                    <div class="field-error">⚠ {{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Kode Barang --}}
                            <div class="field-wrap">
                                <label class="field-label">Kode Barang <span class="req">*</span></label>
                                <div class="icon-wrap">
                                    <span class="icon-pre"
                                        style="font-family:monospace;font-size:12px;font-weight:700;">#</span>
                                    <input type="text" name="code" x-model="code" value="{{ old('code') }}" required
                                        placeholder="ATK-001" class="input-field input-with-icon input-mono">
                                </div>
                                @error('code')
                                    <div class="field-error">⚠ {{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="grid-2">
                            {{-- Kategori --}}
                            <div class="field-wrap">
                                <label class="field-label">Kategori <span class="req">*</span></label>
                                <div class="icon-wrap sel-wrap">
                                    <span class="icon-pre">🏷</span>
                                    <select name="category_id" required class="input-field input-with-icon">
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}"
                                                {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <svg class="sel-arrow" width="14" height="14" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>

                            {{-- Satuan --}}
                            <div class="field-wrap">
                                <label class="field-label">Satuan <span class="req">*</span></label>
                                <div class="icon-wrap">
                                    <span class="icon-pre" style="font-size:11px;font-weight:700;color:#6b7280;">Sat</span>
                                    <input type="text" name="unit" x-model="unit" value="{{ old('unit') }}" required
                                        placeholder="pcs / rim / box / buah" class="input-field" style="padding-left:34px;">
                                </div>
                                <span class="field-hint">Gunakan satuan terkecil yang bisa dihitung</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SEKSI 2: Manajemen Stok --}}
                <div class="sec-card anim-2">
                    <div class="sec-head" style="background:#f0fdf4;">
                        <div class="sec-ico" style="background:#dcfce7;">📊</div>
                        <div style="flex:1;">
                            <div style="font-size:14px;font-weight:700;color:#15803d;">Manajemen Stok</div>
                            <div style="font-size:12px;color:#86efac;margin-top:1px;">Jumlah dan batas stok barang</div>
                        </div>
                        <span
                            style="font-size:11px;color:#16a34a;background:#dcfce7;border-radius:999px;padding:2px 10px;font-weight:600;">Stok
                            Awal</span>
                    </div>
                    <div class="sec-body">
                        <div class="grid-3" style="margin-bottom:16px;">
                            {{-- Stok Awal --}}
                            <div class="field-wrap">
                                <label class="field-label">Stok Awal <span class="req">*</span></label>
                                <input type="number" name="stock_current" x-model="stock_current"
                                    value="{{ old('stock_current', 0) }}" min="0" required class="input-field"
                                    style="text-align:center;font-size:20px;font-weight:700;color:#111827;padding:10px 12px;">
                                <span class="field-hint" style="text-align:center;">Jumlah saat ini</span>
                            </div>

                            {{-- Stok Minimum --}}
                            <div class="field-wrap">
                                <label class="field-label">Stok Minimum <span class="req">*</span></label>
                                <input type="number" name="stock_minimum" x-model="stock_minimum"
                                    value="{{ old('stock_minimum', 5) }}" min="0" required class="input-field"
                                    style="text-align:center;font-size:20px;font-weight:700;color:#ea580c;padding:10px 12px;">
                                <span class="field-hint" style="text-align:center;">Batas peringatan</span>
                            </div>

                            {{-- Stok Maksimum --}}
                            <div class="field-wrap">
                                <label class="field-label">
                                    Stok Maksimum
                                    <span
                                        style="font-weight:400;text-transform:none;color:#9ca3af;letter-spacing:0;">(opsional)</span>
                                </label>
                                <input type="number" name="stock_maximum" x-model="stock_maximum"
                                    value="{{ old('stock_maximum') }}" min="0" class="input-field"
                                    style="text-align:center;font-size:20px;font-weight:700;color:#2563eb;padding:10px 12px;"
                                    placeholder="—">
                                <span class="field-hint" style="text-align:center;">Kapasitas gudang</span>
                            </div>
                        </div>

                        {{-- Visualisasi stok bar --}}
                        <div style="background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:10px;padding:14px 16px;">
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                                <span style="font-size:12px;font-weight:600;color:#64748b;">Visualisasi Stok</span>
                                <span style="font-size:11px;font-weight:700;border-radius:999px;padding:3px 10px;"
                                    :style="status.badge" x-text="status.label"></span>
                            </div>
                            <div class="sbar-track">
                                <div class="sbar-fill" :style="`width:${fillPct}%; background:${status.bar}`"></div>
                            </div>
                            <div style="display:flex;justify-content:space-between;margin-top:8px;">
                                <span style="font-size:11px;color:#9ca3af;">0</span>
                                <span style="font-size:13px;font-weight:700;" :style="status.text">
                                    <span x-text="stock_current || 0"></span>
                                    <span style="font-weight:400;color:#9ca3af;" x-text="unit ? ' ' + unit : ''"></span>
                                </span>
                                <span style="font-size:11px;color:#9ca3af;" x-text="stock_maximum || '∞'"></span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SEKSI 3: Informasi Tambahan --}}
                <div class="sec-card anim-3">
                    <div class="sec-head" style="background:#faf5ff;">
                        <div class="sec-ico" style="background:#ede9fe;">📝</div>
                        <div style="flex:1;">
                            <div style="font-size:14px;font-weight:700;color:#6d28d9;">Informasi Tambahan</div>
                            <div style="font-size:12px;color:#c4b5fd;margin-top:1px;">Deskripsi opsional untuk barang ini
                            </div>
                        </div>
                        <span
                            style="font-size:11px;color:#7c3aed;background:#ede9fe;border-radius:999px;padding:2px 10px;font-weight:600;">Opsional</span>
                    </div>
                    <div class="sec-body">
                        <div class="field-wrap">
                            <label class="field-label">Deskripsi</label>
                            <textarea name="description" x-model="description" rows="3"
                                placeholder="Keterangan tambahan, spesifikasi, atau catatan khusus tentang barang ini..." class="input-field"
                                style="resize:vertical;line-height:1.6;">{{ old('description') }}</textarea>
                            <span class="field-hint" style="text-align:right;"
                                x-text="`${(description||'').length} karakter`"></span>
                        </div>
                    </div>
                </div>

                {{-- ACTION BUTTONS --}}
                <div class="anim-4" style="display:flex;align-items:center;gap:10px;padding-top:4px;">
                    <button type="submit" class="btn-primary">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan Barang
                    </button>
                    <a href="{{ route('admin.items.index') }}" class="btn-secondary">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Batal
                    </a>
                    <span style="margin-left:auto;font-size:11px;color:#9ca3af;">
                        <span style="color:#ef4444;">*</span> Kolom wajib diisi
                    </span>
                </div>

            </form>
        </div>

        {{-- ===== KOLOM KANAN ===== --}}
        <div style="width:268px;flex-shrink:0;display:flex;flex-direction:column;gap:14px;">

            {{-- Preview Card --}}
            <div class="prev-card anim-2">
                <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px;margin-bottom:18px;">
                    <div style="flex:1;min-width:0;">
                        <div
                            style="font-size:10px;letter-spacing:0.1em;text-transform:uppercase;color:#64748b;margin-bottom:4px;">
                            Preview Barang</div>
                        <div style="font-size:15px;font-weight:700;line-height:1.3;word-break:break-word;"
                            :style="name ? 'color:#fff' : 'color:#475569'" x-text="name || 'Nama Barang'"></div>
                    </div>
                    <span style="font-size:11px;font-weight:700;border-radius:999px;padding:3px 10px;flex-shrink:0;"
                        :style="status.badge" x-text="status.label"></span>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px;">
                    <div>
                        <div style="font-size:10px;color:#475569;margin-bottom:3px;">Kode</div>
                        <div style="font-size:13px;font-family:monospace;font-weight:700;color:#cbd5e1;"
                            x-text="code||'—'"></div>
                    </div>
                    <div>
                        <div style="font-size:10px;color:#475569;margin-bottom:3px;">Satuan</div>
                        <div style="font-size:13px;font-weight:700;color:#cbd5e1;" x-text="unit||'—'"></div>
                    </div>
                    <div>
                        <div style="font-size:10px;color:#475569;margin-bottom:3px;">Stok Awal</div>
                        <div style="font-size:28px;font-weight:800;line-height:1;" :style="status.text">
                            <span x-text="stock_current||0"></span>
                            <span style="font-size:12px;font-weight:400;color:#64748b;margin-left:3px;"
                                x-text="unit"></span>
                        </div>
                    </div>
                    <div>
                        <div style="font-size:10px;color:#475569;margin-bottom:3px;">Min / Maks</div>
                        <div style="font-size:13px;font-weight:700;color:#cbd5e1;">
                            <span x-text="stock_minimum||0"></span>
                            <span style="color:#334155;"> / </span>
                            <span x-text="stock_maximum||'∞'"></span>
                        </div>
                    </div>
                </div>

                <div style="border-top:1px solid #1e3a5f;padding-top:12px;" x-show="description">
                    <div style="font-size:10px;color:#475569;margin-bottom:4px;">Deskripsi</div>
                    <div style="font-size:12px;color:#94a3b8;line-height:1.6;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;"
                        x-text="description"></div>
                </div>

                <div
                    style="border-top:1px solid #1e3a5f;margin-top:12px;padding-top:10px;display:flex;align-items:center;gap:8px;">
                    <div
                        style="width:24px;height:24px;border-radius:50%;background:#2563eb;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span style="font-size:11px;color:#64748b;">{{ auth()->user()->name }}</span>
                    <span style="margin-left:auto;font-size:11px;color:#334155;">{{ now()->format('d M Y') }}</span>
                </div>
            </div>

            {{-- Tips Card --}}
            <div class="sec-card anim-3" style="margin-bottom:0;">
                <div class="sec-head" style="background:#fffbeb;">
                    <div class="sec-ico" style="background:#fef3c7;">💡</div>
                    <div style="font-size:13px;font-weight:700;color:#92400e;">Panduan Pengisian</div>
                </div>
                <div style="padding:12px 16px;">
                    <div class="tip-row">
                        <span style="font-size:14px;margin-top:1px;">🔢</span>
                        <div>
                            <div style="font-size:12px;font-weight:700;color:#374151;">Kode Barang</div>
                            <div style="font-size:11px;color:#6b7280;margin-top:2px;">Format konsisten, mis. <span
                                    style="font-family:monospace;background:#f3f4f6;padding:1px 5px;border-radius:4px;">ATK-001</span>
                            </div>
                        </div>
                    </div>
                    <div class="tip-row">
                        <span style="font-size:14px;margin-top:1px;">📉</span>
                        <div>
                            <div style="font-size:12px;font-weight:700;color:#374151;">Stok Minimum</div>
                            <div style="font-size:11px;color:#6b7280;margin-top:2px;">Ambang batas — sistem akan tandai
                                <em>Menipis</em>
                            </div>
                        </div>
                    </div>
                    <div class="tip-row">
                        <span style="font-size:14px;margin-top:1px;">📈</span>
                        <div>
                            <div style="font-size:12px;font-weight:700;color:#374151;">Stok Maksimum</div>
                            <div style="font-size:11px;color:#6b7280;margin-top:2px;">Opsional. Isi jika kapasitas gudang
                                terbatas</div>
                        </div>
                    </div>
                    <div class="tip-row">
                        <span style="font-size:14px;margin-top:1px;">⚖️</span>
                        <div>
                            <div style="font-size:12px;font-weight:700;color:#374151;">Satuan</div>
                            <div style="font-size:11px;color:#6b7280;margin-top:2px;">Gunakan satuan terkecil: pcs, rim,
                                box, buah</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection

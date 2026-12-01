@extends('layouts.app')

@section('title', 'Edit Produk - Aplikasi Toko')

@section('content')
    <div class="form-container mx-auto">
        <div class="mb-3">
            <a href="{{ route('products.index') }}" class="text-decoration-none text-secondary small fw-medium d-inline-flex align-items-center gap-1">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Daftar Produk</span>
            </a>
        </div>

        <div class="app-card p-4 p-md-5">
            <div class="border-bottom pb-3 mb-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                <div>
                    <h1 class="h4 fw-bold mb-1 text-dark">Edit Produk</h1>
                    <p class="text-secondary small mb-0">Perbarui rincian produk, harga, atau jumlah stok yang tersedia.</p>
                </div>
                @if (!empty($product->kode_produk))
                    <span class="code-pill font-mono-num align-self-start align-self-sm-center">
                        {{ $product->kode_produk }}
                    </span>
                @endif
            </div>

            <form action="{{ route('products.update', $product) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-5">
                        <label for="kode_produk" class="form-label">Kode Produk</label>
                        <input
                            type="text"
                            class="form-control font-mono-num"
                            id="kode_produk"
                            name="kode_produk"
                            value="{{ old('kode_produk', $product->kode_produk) }}"
                            placeholder="Contoh: PRD-001"
                        >
                    </div>

                    <div class="col-md-7">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select class="form-select" id="kategori" name="kategori">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach (['Makanan', 'Minuman', 'Alat Tulis', 'Elektronik', 'Lainnya'] as $kategori)
                                <option value="{{ $kategori }}" @selected(old('kategori', $product->kategori) === $kategori)>
                                    {{ $kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="nama_produk" class="form-label">Nama Produk</label>
                        <input
                            type="text"
                            class="form-control"
                            id="nama_produk"
                            name="nama_produk"
                            value="{{ old('nama_produk', $product->nama_produk) }}"
                            placeholder="Masukkan nama produk"
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="harga" class="form-label">Harga (Rp)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input
                                type="number"
                                class="form-control tabular-nums"
                                id="harga"
                                name="harga"
                                value="{{ old('harga', $product->harga) }}"
                                placeholder="0"
                            >
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="stok" class="form-label">Stok</label>
                        <input
                            type="number"
                            class="form-control tabular-nums"
                            id="stok"
                            name="stok"
                            value="{{ old('stok', $product->stok) }}"
                        >
                    </div>

                    <div class="col-12">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea
                            class="form-control"
                            id="deskripsi"
                            name="deskripsi"
                            rows="4"
                            placeholder="Tambahkan catatan atau keterangan singkat mengenai produk (opsional)"
                        >{{ old('deskripsi', $product->deskripsi) }}</textarea>
                    </div>
                </div>

                <div class="d-flex flex-column-reverse flex-sm-row justify-content-end gap-2 border-top pt-4 mt-4">
                    <a href="{{ route('products.index') }}" class="btn btn-toko-outline px-4">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-toko px-4 d-inline-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-check2"></i>
                        <span>Update</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Daftar Produk - Aplikasi Toko')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1 text-dark">Daftar Produk</h1>
            <p class="text-secondary mb-0 small">Kelola katalog barang, harga jual, dan ketersediaan stok toko.</p>
        </div>
        <div>
            <a href="{{ route('products.create') }}" class="btn btn-toko d-inline-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Produk</span>
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="stat-icon" style="background-color: #f0fdfa; color: #0f766e;">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <div class="text-muted small fw-medium">Total Produk</div>
                    <div class="fs-5 fw-bold tabular-nums text-dark">{{ $products->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="stat-icon" style="background-color: #eff6ff; color: #1d4ed8;">
                    <i class="bi bi-layers"></i>
                </div>
                <div>
                    <div class="text-muted small fw-medium">Total Stok</div>
                    <div class="fs-5 fw-bold tabular-nums text-dark">{{ number_format($products->sum('stok'), 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="stat-icon" style="background-color: #fef3c7; color: #b45309;">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div>
                    <div class="text-muted small fw-medium">Nilai Inventori</div>
                    <div class="fs-5 fw-bold tabular-nums text-dark">
                        Rp {{ number_format($products->sum(fn ($item) => $item->harga * $item->stok), 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="app-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-toko mb-0">
                <thead>
                    <tr>
                        <th style="width: 56px;">No</th>
                        <th>Kode Produk</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th class="text-end">Harga</th>
                        <th class="text-end">Stok</th>
                        <th class="text-end" style="width: 165px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        @php
                            $badgeClass = match ($product->kategori) {
                                'Makanan' => 'badge-kategori-makanan',
                                'Minuman' => 'badge-kategori-minuman',
                                'Alat Tulis' => 'badge-kategori-alat-tulis',
                                'Elektronik' => 'badge-kategori-elektronik',
                                default => 'badge-kategori-lainnya',
                            };
                        @endphp
                        <tr>
                            <td class="text-muted tabular-nums">{{ $loop->iteration }}</td>
                            <td>
                                <span class="code-pill font-mono-num">{{ $product->kode_produk ?: '-' }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $product->nama_produk ?: '-' }}</div>
                                @if (!empty($product->deskripsi))
                                    <div class="text-muted small text-truncate" style="max-width: 280px;">
                                        {{ $product->deskripsi }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="badge-kategori {{ $badgeClass }}">
                                    {{ $product->kategori ?: 'Lainnya' }}
                                </span>
                            </td>
                            <td class="text-end fw-semibold tabular-nums text-dark text-nowrap">
                                Rp {{ number_format($product->harga, 0, ',', '.') }}
                            </td>
                            <td class="text-end tabular-nums">
                                @if ($product->stok <= 0)
                                    <span class="badge rounded-pill text-bg-danger bg-opacity-10 text-danger border border-danger-subtle fw-semibold px-2 py-1">
                                        {{ $product->stok }}
                                    </span>
                                @elseif ($product->stok <= 5)
                                    <span class="badge rounded-pill text-bg-warning bg-opacity-10 text-warning-emphasis border border-warning-subtle fw-semibold px-2 py-1">
                                        {{ $product->stok }}
                                    </span>
                                @else
                                    <span class="fw-medium text-dark">{{ $product->stok }}</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-toko-outline btn-sm px-2 py-1 d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-pencil-square"></i>
                                        <span>Edit</span>
                                    </a>

                                    <form id="delete-form-{{ $product->id }}" action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="button"
                                            class="btn btn-outline-danger btn-sm px-2 py-1 d-inline-flex align-items-center gap-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteConfirmModal"
                                            data-form-id="delete-form-{{ $product->id }}"
                                            data-product-name="{{ $product->nama_produk ?: 'produk ini' }}"
                                            data-product-code="{{ $product->kode_produk }}"
                                        >
                                            <i class="bi bi-trash3"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Belum ada data produk</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h2 class="modal-title fs-5 fw-bold text-dark" id="deleteConfirmModalLabel">
                        Konfirmasi Hapus Produk
                    </h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body pt-2 text-secondary">
                    Apakah Anda yakin ingin menghapus produk
                    <strong class="text-dark" id="deleteProductName"></strong>
                    <span class="font-mono-num small text-muted" id="deleteProductCode"></span>?
                    Tindakan ini tidak dapat dibatalkan.
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-toko-outline px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger fw-semibold px-3" id="confirmDeleteBtn">
                        <i class="bi bi-trash3 me-1"></i>Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteModal = document.getElementById('deleteConfirmModal');
        if (!deleteModal) return;

        let targetFormId = null;
        const nameEl = document.getElementById('deleteProductName');
        const codeEl = document.getElementById('deleteProductCode');
        const confirmBtn = document.getElementById('confirmDeleteBtn');

        deleteModal.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            targetFormId = trigger.getAttribute('data-form-id');
            const productName = trigger.getAttribute('data-product-name') || 'produk ini';
            const productCode = trigger.getAttribute('data-product-code');

            nameEl.textContent = productName;
            codeEl.textContent = productCode ? '(' + productCode + ')' : '';
        });

        confirmBtn.addEventListener('click', function () {
            if (!targetFormId) return;
            const form = document.getElementById(targetFormId);
            if (form) {
                form.submit();
            }
        });
    });
</script>
@endpush

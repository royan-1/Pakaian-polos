@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-body">

            {{-- ===== Header ===== --}}
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h3 class="fw-bold mb-0">
                    <i class="bi bi-box-seam"></i> Daftar Produk
                </h3>
                <div class="d-flex gap-2">
                    <a href="{{ route('products.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Produk
                    </a>
                    <a href="{{ route('categories.create') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-tags"></i> Tambah Kategori
                    </a>
                </div>
            </div>

            {{-- ===== Notifikasi sukses ===== --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- ===== Filter + Pencarian ===== --}}
            <form method="GET" action="{{ route('products.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control"
                               placeholder="Cari nama atau warna..."
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-4">
                        <select name="category" class="form-select">
                            <option value="">-- Semua Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search"></i> Filter
                        </button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary flex-fill">
                            <i class="bi bi-arrow-clockwise"></i> Reset
                        </a>
                    </div>
                </div>
            </form>

            {{-- ===== Tabel produk (desktop) ===== --}}
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle table-bordered">
                    <thead class="table-primary text-center">
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Gambar</th>
                            <th>Nama</th>
                            <th>Warna</th>
                            <th>Ukuran</th>
                            <th>Harga</th>
                            <th>Deskripsi</th>
                            <th>Kategori</th>
                            <th style="width: 200px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $index => $product)
                            <tr>
                                <td class="text-center">{{ $products->firstItem() + $index }}</td>
                                <td class="text-center">
                                    @if($product->foto)
                                        <img src="{{ asset('storage/' . $product->foto) }}"
                                             alt="{{ $product->nama_produk }}"
                                             class="img-thumbnail zoomable-image"
                                             style="width: 60px; height: 60px; object-fit: cover; cursor: pointer;">
                                    @else
                                        <span class="text-muted">Tidak ada</span>
                                    @endif
                                </td>
                                <td>{{ $product->nama_produk }}</td>
                                <td>{{ $product->warna }}</td>
                                <td class="text-center">{{ $product->ukuran }}</td>
                                <td class="text-end">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                                <td>{{ $product->deskripsi ?? '-' }}</td>
                                <td class="text-center">
                                    @if($product->category)
                                        <span class="badge bg-info text-dark">
                                            {{ $product->category->name }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm me-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('products.destroy', $product) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin hapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">Belum ada produk</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ===== Cards produk (mobile/tablet) ===== --}}
            <div class="row g-3 d-flex d-md-none">
                @forelse($products as $product)
                    <div class="col-6 col-sm-6">
                        <div class="card h-100 shadow-sm">
                            @if($product->foto)
                                <img src="{{ asset('storage/' . $product->foto) }}" 
                                     class="card-img-top zoomable-image" 
                                     alt="{{ $product->nama_produk }}"
                                     style="height: 180px; object-fit: cover; cursor: pointer;">
                            @else
                                <div class="bg-light text-muted text-center py-5">
                                    Tidak ada gambar
                                </div>
                            @endif

                            <div class="card-body">
                                <h6 class="card-title mb-2">{{ $product->nama_produk }}</h6>
                                <p class="mb-1"><strong>Warna:</strong> {{ $product->warna }}</p>
                                <p class="mb-1"><strong>Ukuran:</strong> {{ $product->ukuran }}</p>
                                <p class="mb-1"><strong>Harga:</strong> Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                                <p class="mb-1"><strong>Deskripsi:</strong> {{ Str::limit($product->deskripsi, 40) }}</p>
                                <p class="mb-1"><strong>Kategori:</strong> 
                                    @if($product->category)
                                        <span class="badge bg-info text-dark">
                                            {{ $product->category->name }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </p>
                            </div>

                            <div class="card-footer d-flex justify-content-between">
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm w-50 me-1">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('products.destroy', $product) }}" 
                                      method="POST" class="w-50"
                                      onsubmit="return confirm('Yakin hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm w-100">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted">Belum ada produk</div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $products->appends(request()->query())->links() }}
            </div>

        </div>
    </div>
</div>

{{-- Modal untuk zoom gambar --}}
<div class="modal fade" id="imageZoomModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0 shadow-none">
            <button type="button" class="btn-close btn-close-white ms-auto me-2 mt-2" data-bs-dismiss="modal"></button>
            <img id="zoomImage" src="" class="w-100 rounded shadow">
        </div>
    </div>
</div>

{{-- Script Zoom --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".zoomable-image").forEach(img => {
            img.addEventListener("click", function () {
                document.getElementById("zoomImage").src = this.getAttribute("src");
                var myModal = new bootstrap.Modal(document.getElementById("imageZoomModal"));
                myModal.show();
            });
        });
    });
</script>
@endsection

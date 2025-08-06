@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">
                <i class="bi bi-pencil-square"></i> Edit Produk
            </h5>
        </div>
        <div class="card-body">

            {{-- Notifikasi error validasi --}}
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li><i class="bi bi-exclamation-circle"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form id="productEditForm" action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Nama Produk --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Produk</label>
                    <input type="text" name="nama_produk"
                           class="form-control @error('nama_produk') is-invalid @enderror"
                           value="{{ old('nama_produk', $product->nama_produk) }}"
                           placeholder="Contoh: Kaos Polos Hitam" required>
                    @error('nama_produk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Warna --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Warna</label>
                    <input type="text" name="warna"
                           class="form-control @error('warna') is-invalid @enderror"
                           value="{{ old('warna', $product->warna) }}"
                           placeholder="Contoh: Hitam" required>
                    @error('warna')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Ukuran --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Ukuran</label>
                    <select name="ukuran"
                            class="form-select @error('ukuran') is-invalid @enderror" required>
                        <option value="">-- Pilih Ukuran --</option>
                        <option value="M" {{ old('ukuran', $product->ukuran) == 'M' ? 'selected' : '' }}>M</option>
                        <option value="L" {{ old('ukuran', $product->ukuran) == 'L' ? 'selected' : '' }}>L</option>
                        <option value="XL" {{ old('ukuran', $product->ukuran) == 'XL' ? 'selected' : '' }}>XL</option>
                    </select>
                    @error('ukuran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Harga --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Harga</label>
                    <input type="number" name="harga" 
                           class="form-control @error('harga') is-invalid @enderror"
                           value="{{ old('harga', $product->harga) }}"
                           placeholder="Contoh: 75000" min="0" required>
                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Foto --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Foto Produk</label>
                    @if($product->foto)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $product->foto) }}" 
                                 alt="Foto Produk"
                                 class="img-thumbnail shadow-sm"
                                 style="max-width: 150px;">
                        </div>
                    @endif
                    <input type="file" name="foto"
                           class="form-control @error('foto') is-invalid @enderror"
                           accept="image/*">
                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" rows="3"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              placeholder="Contoh: Kaos bahan cotton combed 30s, nyaman dipakai">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-between">
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-warning text-dark">
                        <i class="bi bi-save"></i> Update
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- Validasi Client-side --}}
<script>
document.getElementById('productEditForm').addEventListener('submit', function(e) {
    let nama = document.querySelector('[name="nama_produk"]').value.trim();
    let warna = document.querySelector('[name="warna"]').value.trim();
    let ukuran = document.querySelector('[name="ukuran"]').value;
    let harga = document.querySelector('[name="harga"]').value.trim();
    let kategori = document.querySelector('[name="category_id"]').value;

    if (!nama || !warna || !ukuran || !harga || !kategori) {
        e.preventDefault();
        alert("Harap isi semua field yang wajib diisi!");
    }
});
</script>
@endsection

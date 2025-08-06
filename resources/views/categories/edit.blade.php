@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-body">

            {{-- Judul Halaman --}}
            <h4 class="fw-bold mb-4 pb-2 border-bottom text-warning">
                <i class="bi bi-pencil-square me-2"></i> Edit Kategori
            </h4>

            {{-- Notifikasi error validasi --}}
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li><i class="bi bi-exclamation-circle me-1"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Form edit kategori --}}
            <form action="{{ route('categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Input Nama Kategori --}}
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Nama Kategori</label>
                    <input type="text" 
                           name="name" 
                           id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $category->name) }}"
                           placeholder="Contoh: Pakaian Dewasa Pria"
                           required
                           autofocus>
                    @error('name')
                        <div class="invalid-feedback">
                            <i class="bi bi-exclamation-triangle me-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Tombol Simpan dan Kembali --}}
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-warning text-white">
                        <i class="bi bi-save"></i> Update
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

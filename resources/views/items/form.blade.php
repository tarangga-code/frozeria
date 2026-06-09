@extends('layouts.app')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 900px;">
    <div class="card-header bg-white border-bottom py-3">
        <div class="d-flex align-items-center">
            <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary me-3">‹ Kembali</a>
            <h5 class="m-0 fw-bold text-dark">{{ isset($item) ? 'Edit Data Barang' : 'Tambah Barang Baru' }}</h5>
        </div>
    </div>
    <div class="card-body p-4">
        <form action="{{ isset($item) ? route('items.update', $item->id) : route('items.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($item))
                @method('PUT')
            @endif

            <div class="mb-4">
                <label class="form-label text-muted small fw-bold">Foto barang</label>
                <div class="border d-flex flex-column align-items-center justify-content-center p-4 rounded bg-light position-relative" style="border-style: dashed !important;">
                    <span class="fs-2 mb-1 text-secondary">🖼️</span>
                    <small class="text-muted text-center d-block mb-2">Klik untuk memilih foto, atau seret file ke sini<br><span class="small opacity-75">Format: JPG, JPEG, PNG — Maks. 2 MB</span></small>
                    
                    @if(isset($item) && $item->photo)
                        <div class="mb-2 text-center">
                            <img src="{{ asset('storage/' . $item->photo) }}" class="img-thumbnail" style="height: 80px;">
                            <span class="d-block small text-success">Foto saat ini terpasang</span>
                        </div>
                    @endif
                    
                    <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror" accept="image/*">
                    @error('photo') <div class="invalid-feedback text-center">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Nama barang <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $item->name ?? '') }}" required placeholder="Masukkan nama produk makanan beku">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Kategori <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">Pilih kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $item->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Satuan <span class="text-danger">*</span></label>
                    <input type="text" name="unit" class="form-control @error('unit') is-invalid @enderror" value="{{ old('unit', $item->unit ?? 'pcs') }}" required placeholder="Contoh: pcs, pack, kg">
                    @error('unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Jumlah stok <span class="text-danger">*</span></label>
                    <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $item->stock ?? '') }}" min="0" required placeholder="0">
                    @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Stok minimum</label>
                    <input type="number" name="min_stock" class="form-control @error('min_stock') is-invalid @enderror" value="{{ old('min_stock', $item->min_stock ?? '20') }}" min="0" placeholder="20">
                    @error('min_stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Harga jual (Rp)</label>
                    <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $item->price ?? '') }}" min="0" required placeholder="0">
                    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Harga beli (Rp)</label>
                    <input type="number" name="purchase_price" class="form-control @error('purchase_price') is-invalid @enderror" value="{{ old('purchase_price', $item->purchase_price ?? '') }}" min="0" placeholder="0">
                    @error('purchase_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Berat / ukuran</label>
                    <input type="text" name="weight" class="form-control" value="{{ old('weight', $item->weight ?? '') }}" placeholder="Contoh: 500 gram">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Lokasi simpan</label>
                    <input type="text" name="storage_location" class="form-control" value="{{ old('storage_location', $item->storage_location ?? '') }}" placeholder="Contoh: Rak A-3">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold">Deskripsi</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Masukkan keterangan tambahan produk..."></textarea>
            </div>

            <div class="d-flex justify-content-end gap-2 border-top pt-3">
                <a href="{{ route('dashboard') }}" class="btn btn-light px-4 border text-dark">Batal</a>
                <button type="submit" class="btn btn-success px-4" style="background-color: #76C853; border-color: #76C853;">Simpan Barang</button>
            </div>
        </form>
    </div>
</div>
@endsection
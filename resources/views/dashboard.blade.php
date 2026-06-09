@extends('layouts.app')

@section('content')
<div class="container pt-4"> @if(session('success'))
        <div class="alert alert-light border-success border-start border-4 text-success rounded-3 shadow-sm mb-4" role="alert">
            {{ session('success') }}
        </div>
    @endif

<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="bg-white rounded-4 p-4 shadow-sm h-100 border-0">
            <span class="text-muted small fw-medium d-block mb-1">Total barang</span>
            <h2 class="fw-bold text-dark m-0">{{ $totalItems }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bg-white rounded-4 p-4 shadow-sm h-100 border-0">
            <span class="text-muted small fw-medium d-block mb-1">Total kategori</span>
            <h2 class="fw-bold text-dark m-0">{{ $totalCategories }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bg-white rounded-4 p-4 shadow-sm h-100 border-0">
            <span class="text-muted small fw-medium d-block mb-1">Stok menipis</span>
            <h2 class="fw-bold text-warning m-0">{{ $lowStock }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bg-white rounded-4 p-4 shadow-sm h-100 border-0">
            <span class="text-muted small fw-medium d-block mb-1">Stok habis</span>
            <h2 class="fw-bold text-danger m-0">{{ $outOfStock }}</h2>
        </div>
    </div>
</div>

<div class="bg-white rounded-pill shadow-sm p-2 mb-4">
    <form action="{{ route('dashboard') }}" method="GET" class="d-flex w-100 align-items-center m-0">
        <div class="flex-grow-1 px-4 border-end">
            <input type="text" name="search" class="form-control border-0 shadow-none bg-transparent px-0" value="{{ request('search') }}" placeholder="Cari nama barang...">
        </div>
        
        <div class="px-3" style="min-width: 200px;">
            <select name="category_id" class="form-select border-0 shadow-none bg-transparent text-muted cursor-pointer" onchange="this.form.submit()">
                <option value="">Semua kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="ps-2 pe-1 d-flex gap-2">
            @if(request('search') || request('category_id'))
                <a href="{{ route('dashboard') }}" class="btn btn-light rounded-pill px-4 text-muted">Reset</a>
            @endif
            <button type="submit" class="btn btn-dark rounded-pill px-4">Cari</button>
        </div>
    </form>
</div>

<div class="bg-white rounded-4 shadow-sm overflow-hidden mb-5">
    <div class="table-responsive p-3">
        <table class="table table-borderless align-middle mb-0">
            <thead class="text-muted small">
                <tr class="border-bottom">
                    <th class="px-4 py-3 fw-medium">Nama Barang</th>
                    <th class="py-3 fw-medium">Kategori</th>
                    <th class="py-3 fw-medium">Stok</th>
                    <th class="py-3 fw-medium">Satuan</th>
                    <th class="py-3 fw-medium">Harga Jual</th>
                    <th class="px-4 py-3 fw-medium text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr class="border-bottom">
                    <td class="px-4 py-3 fw-bold text-dark">{{ $item->name }}</td>
                    <td class="py-3">
                        <span class="text-muted bg-light px-3 py-1.5 rounded-pill small">{{ $item->category->name }}</span>
                    </td>
                    <td class="py-3">
                        @if($item->stock == 0)
                            <span class="text-danger fw-bold">Habis</span>
                        @elseif($item->stock < 20)
                            <span class="text-warning fw-bold">{{ $item->stock }}</span>
                        @else
                            <span class="text-success fw-bold">{{ $item->stock }}</span>
                        @endif
                    </td>
                    <td class="py-3 text-muted small">{{ $item->unit }}</td>
                    <td class="py-3 fw-semibold text-dark">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-end">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('items.show', $item->id) }}" class="btn btn-sm btn-light text-secondary rounded-pill px-3">Detail</a>
                            <a href="{{ route('items.edit', $item->id) }}" class="btn btn-sm btn-light text-secondary rounded-pill px-3">Edit</a>
                            
                            <button type="button" class="btn btn-sm btn-light text-danger rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $item->id }}">
                                Hapus
                            </button>
                        </div>
                    </td>
                </tr>

                <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content rounded-4 border-0 shadow">
                            <div class="modal-body text-center p-5">
                                <div class="text-danger mb-4" style="font-size: 3rem;">⚠️</div>
                                <h5 class="fw-bold mb-3">Hapus Data Barang?</h5>
                                <p class="text-muted mb-4">Apakah Anda yakin ingin menghapus <strong>{{ $item->name }}</strong>? Tindakan ini tidak dapat dikembalikan.</p>
                                <div class="d-flex justify-content-center gap-3">
                                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                    <form action="{{ route('items.destroy', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger rounded-pill px-4">Ya, Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        Belum ada data barang atau hasil pencarian tidak ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
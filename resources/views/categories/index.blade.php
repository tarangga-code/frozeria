@extends('layouts.app')

@section('content')
<div class="container pt-4">
    @if(session('success'))
        <div class="alert alert-light border-success border-start border-4 text-success rounded-3 shadow-sm mb-4" role="alert">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pencarian Minimalis Gaya Kapsul --}}
    <div class="bg-white rounded-pill shadow-sm p-2 mb-4">
        <form action="{{ route('categories.index') }}" method="GET" class="d-flex w-100 align-items-center m-0">
            <div class="flex-grow-1 px-4">
                <input type="text" name="search" class="form-control border-0 shadow-none bg-transparent px-0" value="{{ request('search') }}" placeholder="Cari nama kategori...">
            </div>
            
            <div class="ps-2 pe-1 d-flex gap-2">
                @if(request('search'))
                    <a href="{{ route('categories.index') }}" class="btn btn-light rounded-pill px-4 text-muted">Reset</a>
                @endif
                <button type="submit" class="btn btn-dark rounded-pill px-4">Cari</button>
            </div>
        </form>
    </div>

    {{-- Tabel Kategori Minimalis --}}
    <div class="bg-white rounded-4 shadow-sm overflow-hidden mb-5">
        <div class="table-responsive p-3">
            <table class="table table-borderless align-middle mb-0">
                <thead class="text-muted small">
                    <tr class="border-bottom">
                        <th class="px-4 py-3 fw-medium" width="80">No</th>
                        <th class="py-3 fw-medium">Nama Kategori</th>
                        <th class="px-4 py-3 fw-medium text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $index => $category)
                    <tr class="border-bottom">
                        <td class="px-4 py-3 text-muted small">{{ $index + 1 }}</td>
                        <td class="py-3 fw-bold text-dark">{{ $category->name }}</td>
                        <td class="px-4 py-3 text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-light text-secondary rounded-pill px-3">Edit</a>
                                
                                <button type="button" class="btn btn-sm btn-light text-danger rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal{{ $category->id }}">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>

                    {{-- Modal Konfirmasi Hapus --}}
                    <div class="modal fade" id="deleteCategoryModal{{ $category->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content rounded-4 border-0 shadow">
                                <div class="modal-body text-center p-5">
                                    <div class="text-danger mb-4" style="font-size: 3rem;">⚠️</div>
                                    <h5 class="fw-bold mb-3">Hapus Kategori?</h5>
                                    <p class="text-muted mb-4">Menghapus kategori <strong>{{ $category->name }}</strong> tidak akan menghapus barang di dalamnya, namun barang tersebut akan kehilangan kategorinya.</p>
                                    <div class="d-flex justify-content-center gap-3">
                                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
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
                        <td colspan="3" class="text-center py-5 text-muted small">
                            Tidak ada kategori ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
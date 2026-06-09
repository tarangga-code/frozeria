@extends('layouts.app')

@section('content')
<div class="card shadow" style="max-width: 900px; margin: 0 auto;">
    <div class="card-header bg-info text-white">
        Detail Barang Frozeria
    </div>
    <div class="card-body">
        <div class="row align-items-center">
            
            <div class="col-md-4 text-center border-end py-3">
                @if($item->photo)
                    <img src="{{ asset('storage/' . $item->photo) }}" alt="{{ $item->name }}" class="img-fluid rounded shadow-sm" style="max-height: 300px; object-fit: cover;">
                @else
                    <div class="bg-light border rounded d-flex align-items-center justify-content-center" style="height: 250px;">
                        <div class="text-center text-muted">
                            <h1 class="display-1">❄️</h1>
                            No Photo
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-md-8 ps-md-5 py-3">
                <h2 class="mb-3 text-primary">{{ $item->name }}</h2>
                
                <table class="table table-sm table-borderless">
                    <tr>
                        <th width="150" class="text-muted">Kategori</th>
                        <td><span class="badge bg-primary fs-6">{{ $item->category->name }}</span></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Jumlah Stok</th>
                        <td><h4 class="text-dark">{{ $item->stock }} <span class="fs-6 text-muted">{{ $item->unit }}</span></h4></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Harga Jual</th>
                        <td><h3 class="text-success">Rp {{ number_format($item->price, 0, ',', '.') }} <span class="fs-6 text-muted">/ {{ $item->unit }}</span></h3></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Terakhir Update</th>
                        <td>{{ $item->updated_at->format('d M Y, H:i') }} WIB</td>
                    </tr>
                </table>

                <div class="mt-4 p-3 bg-light rounded border">
                    <h6 class="text-muted mb-2">Keterangan / Deskripsi</h6>
                    <p class="mb-0 text-secondary">{{ $item->description ?? 'Tidak ada deskripsi ditambahkan.' }}</p>
                </div>
            </div>
        </div>
        
        <hr>
        <div class="d-flex justify-content-between">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
            <a href="{{ route('items.edit', $item->id) }}" class="btn btn-warning">Edit Data</a>
        </div>
    </div>
</div>
@endsection
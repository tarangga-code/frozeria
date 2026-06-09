@extends('layouts.app')

@section('content')
<div class="card shadow-sm mx-auto mb-5" style="max-width: 900px;">
    <div class="card-header bg-white py-3 border-bottom">
        <h5 class="m-0 fw-bold text-dark">Panduan Penggunaan Sistem</h5>
    </div>
    <div class="card-body p-4">

        <div class="border rounded p-3 mb-4">
            <h6 class="fw-bold mb-2">Cara menambah barang baru</h6>
            <ol class="mb-0 ps-3">
                <li class="mb-1">Buka halaman <strong>Dashboard</strong>, klik tombol <strong>+ Tambah Barang</strong> di kanan atas.</li>
                <li class="mb-1">Unggah foto barang (opsional), lalu isi formulir: nama, kategori, satuan, jumlah stok, harga, dan lainnya.</li>
                <li>Klik <strong>Simpan Barang</strong>. Barang akan muncul di daftar dashboard.</li>
            </ol>
        </div>

        <div class="border rounded p-3 mb-4">
            <h6 class="fw-bold mb-2">Cara update stok barang masuk</h6>
            <ol class="mb-0 ps-3">
                <li class="mb-1">Temukan barang di dashboard menggunakan kolom pencarian atau filter kategori.</li>
                <li class="mb-1">Klik tombol <strong>Edit</strong> pada baris barang tersebut.</li>
                <li>Ubah nilai <strong>Jumlah stok</strong> sesuai kondisi saat ini, lalu klik <strong>Simpan Barang</strong>.</li>
            </ol>
        </div>

        <div class="border rounded p-3 mb-4">
            <h6 class="fw-bold mb-2">Cara mengelola kategori</h6>
            <ol class="mb-0 ps-3">
                <li class="mb-1">Buka halaman <strong>Kategori</strong> dari navigasi atas.</li>
                <li class="mb-1">Tambah, edit, atau hapus kategori sesuai kebutuhan toko.</li>
                <li>Menghapus kategori tidak akan menghapus barang — barang akan menjadi tidak berkategori.</li>
            </ol>
        </div>

        <div class="border rounded p-3 bg-light text-secondary mb-5 d-flex align-items-center">
            <span class="fs-5 me-3">ⓘ</span>
            <span>Satuan barang diisi bebas sesuai kebutuhan — misalnya: <strong>pcs, pack, box, kg, liter</strong>, dan lain-lain.</span>
        </div>

        <div class="mt-5">
            <h5 class="fw-bold text-dark border-bottom pb-2 mb-3">Informasi Detail Mahasiswa</h5>
            <div class="table-responsive">
                <table class="table table-borderless table-sm w-auto">
                    <tr>
                        <td class="fw-semibold text-muted" width="150">Nama</td>
                        <td class="fw-bold">: Tarangga Wisesa Bhamakerti</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">NIM</td>
                        <td class="fw-bold">: 2331740027</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Kelas</td>
                        <td class="fw-bold">: 3B</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Alamat</td>
                        <td class="fw-bold">: Jln. Panglima Besar Sudirman</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Nomor Telepon</td>
                        <td class="fw-bold">: 0895-2568-1168</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Email</td>
                        <td class="fw-bold">: 2331740027@student.polinema.ac.id</td>
                    </tr>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
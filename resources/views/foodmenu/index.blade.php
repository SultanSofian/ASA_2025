@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #f8f9fa;
    }

    h2 {
        font-weight: 600;
        color: #333;
    }

    .container {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        padding: 30px;
        margin-top: 30px;
    }

    .btn-success {
        background-color: #28a745;
        border: none;
        border-radius: 6px;
    }

    .btn-success:hover {
        background-color: #218838;
    }

    table.table {
        border-radius: 10px;
        overflow: hidden;
    }

    table.table thead {
        background-color: #343a40;
        color: #fff;
    }

    table.table tbody tr:hover {
        background-color: #f2f2f2;
    }

    table.table td, table.table th {
        vertical-align: middle !important;
    }

    .btn-primary, .btn-danger {
        border-radius: 6px;
        transition: 0.3s;
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }

    .btn-danger:hover {
        background-color: #c82333;
    }

    img.rounded {
        border-radius: 8px;
        box-shadow: 0 1px 5px rgba(0,0,0,0.15);
    }

    .alert-success {
        border-left: 5px solid #28a745;
        background-color: #e6f4ea;
        color: #256029;
        font-weight: 500;
    }
</style>

<div class="container">
    <h2 class="mb-4">Daftar Menu Makanan</h2>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Tombol tambah menu baru --}}
    <div class="mb-3 text-end">
        <a href="{{ route('foodmenu.create') }}" class="btn btn-success">
            + Tambah Menu Baru
        </a>
    </div>

    {{-- Tabel data --}}
    <table class="table table-bordered table-striped align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Menu</th>
                <th>Deskripsi</th>
                <th>Harga</th>
                <th>Gambar</th>
                <th style="width: 140px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($foodMenus as $index => $menu)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-semibold">{{ $menu->name }}</td>
                    <td>{{ $menu->description ?? '-' }}</td>
                    <td class="text-success fw-semibold">
                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                    </td>
                    <td>
                        @if($menu->image)
                            <img src="{{ asset('storage/food_images/' . $menu->image) }}" 
                                 alt="{{ $menu->name }}" width="80" class="rounded">
                        @else
                            <span class="text-muted">Tidak ada</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('foodmenu.edit', $menu->id) }}" 
                           class="btn btn-sm btn-primary mb-1">Edit</a>

                        <form action="{{ route('foodmenu.destroy', $menu->id) }}" 
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        Tidak ada data menu 🍱
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

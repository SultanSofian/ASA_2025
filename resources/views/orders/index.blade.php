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

    .btn-info {
        background-color: #17a2b8;
        border: none;
        border-radius: 6px;
    }

    .btn-info:hover {
        background-color: #138496;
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

    .alert-success {
        border-left: 5px solid #28a745;
        background-color: #e6f4ea;
        color: #256029;
        font-weight: 500;
    }

    .badge {
        font-size: 0.9rem;
        padding: 6px 10px;
        border-radius: 6px;
    }

    .badge.bg-warning {
        background-color: #ffc107 !important;
        color: #212529 !important;
    }

    .badge.bg-info {
        background-color: #17a2b8 !important;
    }

    .badge.bg-success {
        background-color: #28a745 !important;
    }

    .badge.bg-danger {
        background-color: #dc3545 !important;
    }

    .text-muted {
        font-size: 0.95rem;
    }

    .pagination {
        justify-content: center;
    }
</style>

<div class="container">
    <h2 class="mb-4">Daftar Pesanan</h2>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Info role pengguna --}}
    @if($user->role === 'merchant')
        <p class="text-muted; mb-2">
            Anda login sebagai <strong>Merchant</strong> — menampilkan semua pesanan pelanggan.
        </p>
    @else
        <div class="mb-2" style="display: flex; justify-content:space-between; align-items:center;">
            <p class="text-muted">
                Anda login sebagai <strong>Customer</strong> — menampilkan pesanan Anda.
            </p>
            <a href="{{ route('orders.create') }}" class="btn btn-success">
                + Tambah Pesanan
            </a>
        </div>
    @endif

    {{-- Tabel daftar pesanan --}}
    <table class="table table-bordered table-striped align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>ID Pesanan</th>
                <th>Pemesan</th>
                <th>Tanggal</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Detail</th>
                @if($user->role === 'merchant')
                    <th style="width: 180px;">Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $index => $order)
                <tr>
                    <td>{{ $orders->firstItem() + $index }}</td>
                    <td class="fw-semibold">#{{ $order->id }}</td>
                    <td>{{ $order->user->name ?? '—' }}</td>
                    <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td class="text-success fw-semibold">
                        Rp{{ number_format($order->total_price, 0, ',', '.') }}
                    </td>
                    <td>
                        @if($order->status === 'pending')
                            <span class="badge bg-warning">Pending</span>
                        @elseif($order->status === 'onprogress')
                            <span class="badge bg-info">On Progress</span>
                        @elseif($order->status === 'done')
                            <span class="badge bg-success">Selesai</span>
                        @elseif($order->status === 'cancelled')
                            <span class="badge bg-danger">Dibatalkan</span>
                        @else
                            <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('orders.show', $order) }}" 
                           class="btn btn-sm btn-outline-primary">
                            Lihat
                        </a>
                    </td>

                    @if($user->role === 'merchant')
                    <td>
                        <div class="d-flex gap-2 flex-wrap">
                            {{-- Jika status masih pending → tampilkan Set On Progress --}}
                            @if($order->status === 'pending')
                                <form action="{{ route('orders.updateStatus', $order) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="onprogress">
                                    <button type="submit" class="btn btn-sm btn-info">
                                        Set On Progress
                                    </button>
                                </form>

                            {{-- Jika status sudah onprogress → tampilkan Set Done --}}
                            @elseif($order->status === 'onprogress')
                                <form action="{{ route('orders.updateStatus', $order) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="done">
                                    <button type="submit" class="btn btn-sm btn-success">
                                        Set Done
                                    </button>
                                </form>

                            {{-- Jika sudah selesai atau dibatalkan → tidak ada aksi --}}
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </div>
                    </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $user->role === 'merchant' ? 8 : 7 }}" class="text-center text-muted py-4">
                        Belum ada pesanan
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $orders->links() }}
    </div>
</div>
@endsection

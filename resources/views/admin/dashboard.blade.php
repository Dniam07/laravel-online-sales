@extends('layouts.admin') @section('title', 'Dashboard Admin') @section('content')
    <h1>Dashboard</h1>
    <div class="grid">
        <div class="card"> <strong>{{ $productCount }}</strong> <br>Produk</div>
        <div class="card"> <strong>{{ $lowStockCount }}</strong> <br>Stok <= 5</div>
                <div class="card"> <strong>{{ $pendingOrderCount }}</strong> <br>Pesanan Pending</div>
                <div class="card"> <strong>Rp{{ number_format($todaySales, 2, ',', '.') }}</strong> <br>Penjualan Hari Ini
                </div>
        </div>
        <div class="card">
            <h3>Transaksi Terbaru</h3>
            <div class="table-scroll">
                <table>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>@foreach($latestOrders as $order)
                        <tr>
                            <td>{{ $order->code }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>Rp{{ number_format($order->grand_total, 2, ',', '.') }}</td>
                            <td>{{ $order->status }}</td>
                    </tr>@endforeach
                </table>
            </div>
</div>@endsection


    File: resources/views/admin/orders/index.blade.php

    @extends('layouts.admin') @section('title', 'Transaksi') @section('content')
        <h1>Transaksi</h1>
        <div class="card">
            <form class="row" method="GET"> <input class="input" style="max-width:280px" name="q" value="{{ request('q') }}"
                    placeholder="Kode / pelanggan"> <select name="status">
                    <option value="">Semua status</option>
                    @foreach(['pending', 'confirmed', 'processed', 'shipped', 'completed', 'cancelled'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select> <button class="btn">Filter</button> </form>
        </div>
        <div class="card">
            <div class="table-scroll">
                <table>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th> </th>
                    </tr>@foreach($orders as $order)
                        <tr>
                            <td>{{ $order->code }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>{{ $order->ordered_at->format('d-m-Y H:i') }}</td>
                            <td>Rp{{ number_format($order->grand_total, 2, ',', '.') }}</td>
                            <td>{{ strtoupper($order->status) }}</td>
                            <td> <a href="{{ route('admin.orders.show', $order) }}">Detail</a> </td>
                    </tr>@endforeach
                </table>
            </div>{{ $orders->links() }}
    </div>@endsection
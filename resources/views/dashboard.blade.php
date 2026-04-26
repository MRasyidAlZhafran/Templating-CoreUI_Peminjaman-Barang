@extends('templates.layout')

@section('title', 'Dashboard')

@section('content')
<div class="mt-5">
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <strong>Dashboard</strong>
        </div>
        <div class="card-body">
            <h5>Halo, {{ Auth::user()->name ?? 'noname' }} 👋</h5>
            <p>Selamat datang di dashboard. Kamu berhasil login!</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card text-white bg-info mb-3">
                <div class="card-header">Jumlah Barang</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $jumlahBarang ?? 0 }}</h5>
                    <p class="card-text">Barang aktif di sistem.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Barang Dipinjam</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $barangDipinjam ?? 0 }}</h5>
                    <p class="card-text">Sedang dipinjam oleh user.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-header">Barang Dikembalikan</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $barangDikembalikan ?? 0}}</h5>
                    <p class="card-text">Sudah dikembalikan ke sistem.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">Peminjaman Terbaru</div>
        <div class="card-body">
            <ul>
                @foreach($peminjamen ?? [] as $peminjaman)
                <li>{{ $peminjaman->barang->nama }} - {{ $peminjaman->status }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
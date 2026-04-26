{{-- resources/views/barang/show.blade.php --}}
@extends('templates.layout')
@section('title', 'Detail Barang')
@section('content')
<style>
    /* Penyesuaian khusus untuk tema Dark agar benar-benar menyatu */
    .card-dark-custom {
        background-color: #2a303d !important; /* Warna khas CoreUI Dark */
        color: #fff;
    }
    .table-dark-custom thead {
        background-color: #3c44b1 !important; /* Warna aksen biru gelap */
        color: #fff;
    }
    .table-dark-custom tbody tr {
        background-color: #2a303d !important;
        color: #d8dbe0;
        border-bottom: 1px solid #3c4b64;
    }
    .table-dark-custom tbody tr:hover {
        background-color: #323a49 !important;
    }
    .bg-light-dark {
        background-color: #323a49 !important;
        border: 1px solid #3c4b64 !important;
    }
</style>

<div class="container mt-4">
    <div class="row">
        {{-- Card Informasi Barang --}}
        <div class="col-md-4">
            <div class="card shadow border-0 mb-4 card-dark-custom">
                <div class="card-header border-bottom border-secondary py-3">
                    <h5 class="mb-0 fw-bold">Informasi Barang</h5>
                </div>
                <div class="card-body text-center p-4">
                    <h3 class="fw-bold text-white mb-1">{{ $barang->nama }}</h3>
                    <div class="badge bg-primary px-3 py-1 mb-4" style="font-size: 0.9rem;">{{ $barang->kode }}</div>
                    
                    <div class="row mt-3 border-top border-secondary pt-3">
                        <div class="col-6 border-end border-secondary">
                            <p class="text-muted mb-0 small text-uppercase fw-bold">Stok</p>
                            <h2 class="fw-bold text-info mb-0">{{ $barang->stok }}</h2>
                        </div>
                        <div class="col-6">
                            <p class="text-muted mb-0 small text-uppercase fw-bold">Status</p>
                            @if($barang->stok > 0)
                                <span class="badge bg-success mt-1">Tersedia</span>
                            @else
                                <span class="badge bg-danger mt-1">Habis</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-footer border-top border-secondary p-3">
                    <a href="{{ route('barang.index') }}" class="btn btn-primary w-100 fw-bold">
                        <svg class="icon me-1" style="width:14px; height:14px;">
                            <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg') }}#cil-arrow-left"></use>
                        </svg>
                        Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>

        {{-- Card Riwayat Peminjaman --}}
        <div class="col-md-8">
            <div class="card shadow border-0 card-dark-custom">
                <div class="card-header border-bottom border-secondary py-3">
                    <h5 class="mb-0 fw-bold">Riwayat Peminjaman</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 table-dark-custom">
                            <thead class="border-bottom border-secondary text-white">
                                <tr class="text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;">
                                    <th class="ps-3 py-3">Peminjam</th>
                                    <th class="py-3">Tgl Pinjam</th>
                                    <th class="py-3">Tgl Kembali</th>
                                    <th class="py-3 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($barang->peminjamans as $p)
                                <tr>
                                    <td class="ps-3 py-3">
                                        <div class="fw-bold text-white">{{ $p->user->name }}</div>
                                        <small class="text-muted">{{ $p->user->email }}</small>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
                                    <td>{{ $p->tanggal_kembali ? \Carbon\Carbon::parse($p->tanggal_kembali)->format('d/m/Y') : '<span class="text-muted">-</span>' }}</td>
                                    <td class="text-center">
                                        @if($p->status == 'dipinjam')
                                            <span class="badge bg-danger">Dipinjam</span>
                                        @elseif($p->status == 'proses_kembali')
                                            <span class="badge bg-warning text-dark">Proses Kembali</span>
                                        @else
                                            <span class="badge bg-success">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <svg class="icon mb-3 text-secondary" style="width:48px; height:48px;">
                                            <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg') }}#cil-history"></use>
                                        </svg>
                                        <p class="mb-0">Belum ada riwayat peminjaman barang ini.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

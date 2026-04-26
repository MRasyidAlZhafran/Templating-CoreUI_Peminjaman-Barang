{{-- resources/views/peminjaman/index.blade.php --}}
@extends('templates.layout')
@section('title', 'Daftar Peminjaman')
@section('content')
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Daftar Peminjaman Barang</h4>
    @role('peminjam')
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
      <svg class="nav-icon" style="width:16px; height:16px; margin-right: 5px;">
        <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg') }}#cil-plus"></use>
      </svg>
      Pinjam Barang
    </a>
    @endrole
  </div>

  @if(session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  @endif

  @if(session('error'))
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  @endif

  <div class="table-responsive">
    <table class="table table-bordered table-striped table-hover align-middle">
      <thead class="table-dark text-center">
        <tr>
          <th width="5%">No</th>
          <th width="20%">Nama Barang</th>
          <th width="20%">Peminjam</th>
          <th width="15%">Tgl Pinjam</th>
          <th width="15%">Tgl Kembali</th>
          <th width="10%">Status</th>
          <th width="15%">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($peminjamen as $index => $p)
        <tr>
          <td class="text-center">{{ $index + $peminjamen->firstItem() }}</td>
          <td><strong>{{ $p->barang->nama }}</strong></td>
          <td>{{ $p->user->name }}</td>
          <td class="text-center small">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
          <td class="text-center small">{{ $p->tanggal_kembali ? \Carbon\Carbon::parse($p->tanggal_kembali)->format('d/m/Y') : '-' }}</td>
          <td class="text-center">
            @if($p->status == 'dipinjam')
              <span class="badge bg-danger">Dipinjam</span>
            @elseif($p->status == 'proses_kembali')
              <span class="badge bg-warning text-dark">Proses Kembali</span>
            @else
              <span class="badge bg-success">Dikembalikan</span>
            @endif
          </td>
          <td class="text-center">
            <div class="d-flex justify-content-center gap-1">
              
              {{-- Tombol untuk Peminjam --}}
              @role('peminjam')
                @if($p->status == 'dipinjam')
                <form action="{{ route('peminjaman.kembalikan', $p->id) }}" method="POST">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="btn btn-sm btn-info text-white" onclick="return confirm('Ajukan pengembalian barang ini?')">
                    Kembalikan
                  </button>
                </form>
                @endif
              @endrole

              {{-- Tombol untuk Staff/Admin/SuperAdmin --}}
              @hasanyrole(['super-admin', 'admin', 'staff'])
                @if($p->status == 'proses_kembali' || $p->status == 'dipinjam')
                <div class="d-flex gap-1">
                  <form action="{{ route('peminjaman.kembalikan', $p->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-success fw-bold" onclick="return confirm('Konfirmasi bahwa barang sudah diterima kembali?')">
                      Konfirmasi
                    </button>
                  </form>

                  @if($p->status == 'proses_kembali')
                  <form action="{{ route('peminjaman.tolak', $p->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-danger fw-bold" onclick="return confirm('Batalkan pengajuan kembali ini?')">
                      Batal
                    </button>
                  </form>
                  @endif
                </div>
                @endif
                
                @role('super-admin')
                @if($p->status == 'dikembalikan')
                <form action="{{ route('peminjaman.destroy', $p->id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-danger d-flex align-items-center gap-1" onclick="return confirm('Hapus permanen riwayat ini?')">
                    <svg class="icon text-white" style="width:14px; height:14px;">
                      <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg') }}#cil-trash"></use>
                    </svg>
                    Hapus
                  </button>
                </form>
                @endif
                @endrole
              @endhasanyrole

            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="7" class="text-center text-muted py-4">Belum ada data peminjaman.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="d-flex justify-content-center mt-3">
    {{ $peminjamen->links() }}
  </div>
</div>
@endsection
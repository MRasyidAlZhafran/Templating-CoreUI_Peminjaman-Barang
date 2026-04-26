{{-- resources/views/barang/index.blade.php --}}
@extends('templates.layout')
@section('title', 'Daftar Barang')
@section('content')
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Daftar Barang</h4>
    <a href="{{ route('barang.create') }}" class="btn btn-primary">
      <svg class="nav-icon" style="width:16px; height:16px; margin-right: 5px;">
        <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg') }}#cil-plus"></use>
      </svg>
      Tambah Barang
    </a>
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
    <table class="table table-bordered table-striped table-hover">
      <thead class="table-dark">
        <tr>
          <th width="5%">No</th>
          <th width="20%">Kode Barang</th>
          <th width="35%">Nama Barang</th>
          <th width="15%">Stok</th>
          <th width="10%">Status</th>
          <th width="15%">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($barangs as $index => $barang)
        <tr>
          <td class="text-center">{{ $index + $barangs->firstItem() }}</td>
          <td><strong>{{ $barang->kode }}</strong></td>
          <td>{{ $barang->nama }}</td>
          <td class="text-center">
            @if($barang->stok <= 0)
              <span class="badge bg-danger">0</span>
              @elseif($barang->stok <= 10)
                <span class="badge bg-warning">{{ $barang->stok }}</span>
                @else
                <span class="badge bg-success">{{ number_format($barang->stok) }}</span>
                @endif
          </td>
          <td class="text-center">
            @if($barang->stok <= 0)
              <span class="badge bg-danger">Habis</span>
              @elseif($barang->stok <= 10)
                <span class="badge bg-warning">Menipis</span>
                @else
                <span class="badge bg-success">Tersedia</span>
                @endif
          </td>
          <td class="text-center">
            <div class="d-flex justify-content-center gap-1">
              <a href="{{ route('barang.show', $barang->id) }}" class="btn btn-sm btn-info" title="Detail">
                <svg class="icon text-white" style="width:16px; height:16px;">
                  <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg') }}#cil-search"></use>
                </svg>
              </a>
              <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-sm btn-warning" title="Edit">
                <svg class="icon" style="width:16px; height:16px;">
                  <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg') }}#cil-pencil"></use>
                </svg>
              </a>
              <button type="button"
                class="btn btn-sm btn-danger delete-btn"
                title="Hapus"
                data-id="{{ $barang->id }}"
                data-nama="{{ $barang->nama }}">
                <svg class="icon text-white" style="width:16px; height:16px;">
                  <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg') }}#cil-trash"></use>
                </svg>
              </button>
              <form id="delete-form-{{ $barang->id }}"
                action="{{ route('barang.destroy', $barang->id) }}"
                method="POST"
                style="display: none;">
                @csrf
                @method('DELETE')
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" class="text-center text-muted py-4">
            <i class="fas fa-box-open fa-3x mb-3 d-block"></i>
            <h5>Belum ada data barang</h5>
            <p>Silakan tambah barang baru dengan mengklik tombol "Tambah Barang"</p>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="d-flex justify-content-center mt-3">
    {{ $barangs->links() }}
  </div>
</div>

<script>
  // Menggunakan event listener yang lebih aman
  document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.delete-btn');

    deleteButtons.forEach(function(button) {
      button.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        const nama = this.getAttribute('data-nama');

        if (confirm('Apakah Anda yakin ingin menghapus barang "' + nama + '"?')) {
          document.getElementById('delete-form-' + id).submit();
        }
      });
    });
  });
</script>
@endsection
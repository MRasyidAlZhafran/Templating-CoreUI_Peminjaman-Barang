{{-- resources/views/peminjaman/create.blade.php --}}
@extends('templates.layout')

@section('title', 'Form Peminjaman')

@section('content')
<div class="container mt-5">
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0">Form Peminjaman Barang</h5>
    </div>
    <div class="card-body">

      {{-- Alert Error --}}
      @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      @endif

      <form action="{{ route('peminjaman.store') }}" method="POST">
        @csrf

        <div class="mb-3">
          <label for="barang_id" class="form-label">Pilih Barang</label>
          <select name="barang_id" id="barang_id" class="form-select @error('barang_id') is-invalid @enderror" required>
            <option value="" disabled selected>-- Pilih Barang --</option>
            @foreach($barangs as $barang)
            <option value="{{ $barang->id }}" {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
              {{ $barang->nama }} (Stok: {{ $barang->stok }})
            </option>
            @endforeach
          </select>
          @error('barang_id')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="d-grid gap-2">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-hand-holding"></i> Pinjam Barang
          </button>
          <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
          </a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
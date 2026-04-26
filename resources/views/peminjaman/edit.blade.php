@extends('templates.layout')
@section('title', 'Edit Peminjaman')
@section('content')
<div class="container mt-4">
  <h4>Edit Peminjaman</h4>
  <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
      <input type="date" name="tanggal_pinjam" class="form-control" value="{{ $peminjaman->tanggal_pinjam }}" required>
    </div>
    <div class="mb-3">
      <label for="status" class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="dipinjam" {{ $peminjaman->status == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
        <option value="dikembalikan" {{ $peminjaman->status == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
      </select>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
  </form>
</div>
@endsection
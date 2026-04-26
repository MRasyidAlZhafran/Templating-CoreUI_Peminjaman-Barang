{{-- resources/views/user/index.blade.php --}}
@extends('templates.layout')

@section('title', 'Manajemen Akun')

@section('content')
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Manajemen Akun</h4>
    @role('super-admin')
    <a href="{{ route('users.create') }}" class="btn btn-primary">
      <svg class="nav-icon" style="width:16px; height:16px; margin-right: 5px;">
        <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg') }}#cil-plus"></use>
      </svg>
      Tambah User Baru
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
          <th width="25%">Nama</th>
          <th width="25%">Email</th>
          <th width="15%">Role</th>
          <th width="15%">Status</th>
          @role('super-admin')
          <th width="15%">Aksi</th>
          @endrole
        </tr>
      </thead>
      <tbody>
        @forelse($users as $index => $u)
        <tr>
          <td class="text-center">{{ $index + $users->firstItem() }}</td>
          <td>{{ $u->name }}</td>
          <td>{{ $u->email }}</td>
          <td class="text-center">
            @foreach($u->roles as $role)
            <span class="badge bg-info text-dark" style="font-size: 0.75rem;">{{ $role->name }}</span>
            @endforeach
          </td>
          <td class="text-center">
            @if($u->email_verified_at)
            <span class="badge bg-success">Aktif</span>
            @else
            <span class="badge bg-warning text-dark">Belum Aktivasi</span>
            @endif
          </td>
          @role('super-admin')
          <td class="text-center">
            <div class="d-flex justify-content-center gap-1">
              <a href="{{ route('users.edit', $u->id) }}" class="btn btn-sm btn-warning" title="Edit">
                <svg class="icon" style="width:16px; height:16px;">
                  <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg') }}#cil-pencil"></use>
                </svg>
              </a>
              @if($u->id !== auth()->id())
              <button type="button" 
                      class="btn btn-sm btn-danger delete-user-btn" 
                      title="Hapus" 
                      data-id="{{ $u->id }}" 
                      data-nama="{{ $u->name }}">
                <svg class="icon text-white me-1" style="width:14px; height:14px;">
                  <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg') }}#cil-trash"></use>
                </svg>
                Hapus
              </button>
              <form id="delete-user-form-{{ $u->id }}" action="{{ route('users.destroy', $u->id) }}" method="POST" style="display: none;">
                @csrf
                @method('DELETE')
              </form>
              @endif
            </div>
          </td>
          @endrole
        </tr>
        @empty
        <tr>
          <td colspan="6" class="text-center text-muted py-4">
            <i class="fas fa-users-slash fa-3x mb-3 d-block"></i>
            <h5>Belum ada data user</h5>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="d-flex justify-content-center mt-3">
    {{ $users->links() }}
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.delete-user-btn');
    deleteButtons.forEach(function(button) {
      button.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        const nama = this.getAttribute('data-nama');
        if (confirm('Apakah Anda yakin ingin menghapus user "' + nama + '"?')) {
          document.getElementById('delete-user-form-' + id).submit();
        }
      });
    });
  });
</script>
@endsection
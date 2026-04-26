{{-- resources/views/user/profile.blade.php --}}
@extends('templates.layout')

@section('title', 'Profil Saya')

@section('content')
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
          <h4 class="mb-0">Profil Saya</h4>
        </div>
        <div class="card-body">

          {{-- Alert Success --}}
          @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          @endif

          {{-- Alert Error --}}
          @if(session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          @endif

          {{-- Error Validasi --}}
          @if($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
          @endif

          {{-- Profile Information --}}
          <div class="text-center mb-4">
            {{-- Foto Profil --}}
            @if($user->photo)
            <img src="{{ asset('storage/' . $user->photo) }}"
              class="rounded-circle img-fluid mb-3"
              style="width: 150px; height: 150px; object-fit: cover; border: 3px solid #fff; box-shadow: 0 0 10px rgba(0,0,0,0.1);"
              alt="Foto Profil">
            @else
            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
              style="width:150px; height:150px; font-size:64px; color:white; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
              {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            @endif

            {{-- Nama & Email --}}
            <h3 class="mt-2">{{ $user->name }}</h3>
            <p class="text-muted">{{ $user->email }}</p>
            <p class="text-muted small">
              <i class="fas fa-calendar-alt"></i> Bergabung sejak: {{ $user->created_at->format('d F Y') }}
            </p>
          </div>

          <hr>

          {{-- Form Update Profil (Nama & Foto) --}}
          <h5 class="mb-3">Edit Profil</h5>
          <form action="{{ route('profile.user.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('POST')

            <div class="mb-3">
              <label for="name" class="form-label">Nama Lengkap</label>
              <input type="text"
                name="name"
                id="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $user->name) }}"
                required>
              @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="photo" class="form-label">Foto Profil</label>
              <input type="file"
                name="photo"
                id="photo"
                class="form-control @error('photo') is-invalid @enderror"
                accept="image/*">
              <small class="text-muted">Format: JPG, PNG, JPEG. Maksimal 2MB</small>
              @error('photo')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- Link ke Breeze Profile untuk edit email & password --}}

            <div class="d-flex justify-content-between gap-2">
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update Profil
              </button>
              <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
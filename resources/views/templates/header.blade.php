{{-- resources/views/templates/header.blade.php --}}
<header class="header header-sticky p-0 mb-4">
  <div class="container-fluid border-bottom px-4">
    <button class="header-toggler" type="button" onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()" style="margin-inline-start: -14px;">
      <svg class="icon icon-lg">
        <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-menu') }}"></use>
      </svg>
    </button>

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb my-0">
        @if(isset($breadcrumb))
        @foreach($breadcrumb as $item)
        @if(isset($item['url']) && !$loop->last)
        <li class="breadcrumb-item"><a href="{{ $item['url'] }}">{{ $item['name'] }}</a></li>
        @else
        <li class="breadcrumb-item active" aria-current="page">{{ $item['name'] }}</li>
        @endif
        @endforeach
        @else
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active">
          <span>@yield('title', 'Dashboard')</span>
        </li>
        @endif
      </ol>
    </nav>

    {{-- User Dropdown --}}
    <ul class="header-nav ms-auto">
      <li class="nav-item dropdown">
        <a class="nav-link py-0 d-flex align-items-center" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          @if(auth()->user()->photo)
          <img src="{{ asset('storage/' . auth()->user()->photo) }}"
            class="rounded-circle"
            style="width: 40px; height: 40px; object-fit: cover; margin-right: 8px;">
          @else
          <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white"
            style="width: 40px; height: 40px;">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
          </div>
          @endif
          <span class="ms-2 d-none d-md-block">{{ auth()->user()->name }}</span>
        </a>
        <div class="dropdown-menu dropdown-menu-end pt-0">
          <div class="dropdown-header bg-light py-2">
            <strong>{{ auth()->user()->name }}</strong>
            <small class="d-block text-muted">{{ auth()->user()->email }}</small>
          </div>
          <a class="dropdown-item" href="{{ route('profile.user') }}">
            <svg class="icon me-2">
              <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-user') }}"></use>
            </svg>
            Profil Saya
          </a>
          <a class="dropdown-item" href="{{ route('profile.edit') }}">
            <svg class="icon me-2">
              <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-key') }}"></use>
            </svg>
            Pengaturan Akun
          </a>
          <div class="dropdown-divider"></div>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="dropdown-item text-danger">
              <svg class="icon me-2">
                <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-account-logout') }}"></use>
              </svg>
              Logout
            </button>
          </form>
        </div>
      </li>
    </ul>
  </div>
</header>
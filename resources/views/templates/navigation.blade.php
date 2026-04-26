{{-- resources/views/templates/navigation.blade.php --}}
<div class="sidebar sidebar-dark sidebar-fixed border-end" id="sidebar">
  <div class="sidebar-header border-bottom">
    <div class="sidebar-brand">
      <svg class="sidebar-brand-full" width="88" height="32" alt="CoreUI Logo">
        <use xlink:href="{{ asset('assets/brand/coreui.svg#full') }}"></use>
      </svg>
    </div>
    <button class="btn-close d-lg-none" type="button" data-coreui-theme="dark" aria-label="Close" onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()"></button>
  </div>

  <ul class="sidebar-nav" data-coreui="navigation" data-simplebar="">
    {{-- Dashboard --}}
    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
        <svg class="nav-icon">
          <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-home') }}"></use>
        </svg>
        Dashboard
      </a>
    </li>

    {{-- Barang Menu --}}
    @hasanyrole(['super-admin', 'admin-inventaris'])
    <li class="nav-group {{ request()->routeIs('barang.*') ? 'show' : '' }}">
      <a class="nav-link nav-group-toggle" href="#">
        <svg class="nav-icon">
          <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-storage') }}"></use>
        </svg>
        Barang
      </a>
      <ul class="nav-group-items">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('barang.index') ? 'active' : '' }}" href="{{ route('barang.index') }}">
            <svg class="nav-icon">
              <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-list') }}"></use>
            </svg>
            Daftar Barang
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('barang.create') ? 'active' : '' }}" href="{{ route('barang.create') }}">
            <svg class="nav-icon">
              <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-plus') }}"></use>
            </svg>
            Tambah Barang
          </a>
        </li>
      </ul>
    </li>
    @endhasanyrole

    {{-- Peminjaman Menu --}}
    <li class="nav-group {{ request()->routeIs('peminjaman.*') ? 'show' : '' }}">
      <a class="nav-link nav-group-toggle" href="#">
        <svg class="nav-icon">
          <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-loop') }}"></use>
        </svg>
        Peminjaman
      </a>
      <ul class="nav-group-items">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('peminjaman.index') ? 'active' : '' }}" href="{{ route('peminjaman.index') }}">
            <svg class="nav-icon">
              <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-list') }}"></use>
            </svg>
            Daftar Peminjaman
          </a>
        </li>
        @role('peminjam')
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('peminjaman.create') ? 'active' : '' }}" href="{{ route('peminjaman.create') }}">
            <svg class="nav-icon">
              <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-plus') }}"></use>
            </svg>
            Tambah Peminjaman
          </a>
        </li>
        @endrole
      </ul>
    </li>

    {{-- User Management Menu (Super Admin & Admin) --}}
    @hasanyrole(['super-admin', 'admin'])
    <li class="nav-group {{ request()->routeIs('users.*') ? 'show' : '' }}">
      <a class="nav-link nav-group-toggle" href="#">
        <svg class="nav-icon">
          <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-people') }}"></use>
        </svg>
        Manajemen Akun
      </a>
      <ul class="nav-group-items">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('users.index') ? 'active' : '' }}" href="{{ route('users.index') }}">
            <svg class="nav-icon">
              <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-list') }}"></use>
            </svg>
            Daftar Akun
          </a>
        </li>
      </ul>
    </li>
    @endhasanyrole

    {{-- Profile Menu --}}
    <li class="nav-group">
      <a class="nav-link nav-group-toggle" href="#">
        <svg class="nav-icon">
          <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-user') }}"></use>
        </svg>
        Profil
      </a>
      <ul class="nav-group-items">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('profile.user') ? 'active' : '' }}" href="{{ route('profile.user') }}">
            <svg class="nav-icon">
              <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-account-logout') }}"></use>
            </svg>
            Profil Saya
          </a>
        </li>
      </ul>
    </li>

    {{-- Logout --}}
    <li class="nav-item mt-auto">
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="nav-link text-danger" style="background: none; border: none; width: 100%; text-align: left;">
          <svg class="nav-icon">
            <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-account-logout') }}"></use>
          </svg>
          Logout
        </button>
      </form>
    </li>
  </ul>

  <div class="sidebar-footer border-top d-none d-md-flex">
    <button class="sidebar-toggler" type="button" data-coreui-toggle="unfoldable"></button>
  </div>
</div>
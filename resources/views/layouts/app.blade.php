<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.ico') }}">
  <title>@yield('title', 'EKSKUL')</title>

  {{-- CSS --}}
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/plugins/datatables/datatables.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/select2.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datetimepicker.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>
@php
  $lvl  = (int) session('user_level');   // 1 admin, 2 siswa, 3 instruktur, 4 walikelas
  $nama = session('user_nama', 'User');
@endphp

<div class="main-wrapper">

  {{-- HEADER --}}
  <div class="header">
    <div class="header-left">
      <a href="{{ route('dashboard') }}" class="logo">
        <img src="{{ asset('assets/img/logo-icon.png') }}" width="40" height="40" alt="">
        <span>EKSKUL</span>
      </a>
    </div>

    <a id="toggle_btn" href="javascript:void(0);">
      <i class="fas fa-chevron-left"></i>
    </a>

    <a id="mobile_btn" class="mobile_btn" href="#sidebar">
      <i class="fas fa-bars"></i>
    </a>

    <div class="header-nav-blk">
      <h4>@yield('header_title', 'Dashboard')</h4>
      <span>@yield('header_subtitle', 'Sistem Ekstrakurikuler') — {{ $nama }}</span>
    </div>
  </div>
  {{-- /HEADER --}}

  {{-- SIDEBAR --}}
  <div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
      <div id="sidebar-menu" class="sidebar-menu">

        <ul>

          {{-- DASHBOARD (semua) --}}
          <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}">
              <i class="fas fa-home"></i>
              <span>Dashboard</span>
            </a>
          </li>

          {{-- ADMIN: DATA MASTER + JADWAL --}}
          @if($lvl === 1)
            <li class="submenu {{ request()->routeIs('master.*') ? 'active' : '' }}">
              <a href="#">
                <i class="fas fa-database"></i>
                <span>Data Master</span>
                <span class="menu-arrow"></span>
              </a>
              <ul>
                <li><a href="{{ route('master.index','user') }}">User</a></li>
                <li><a href="{{ route('master.index','level') }}">Level</a></li>
                <li><a href="{{ route('master.index','kelas') }}">Kelas</a></li>
                <li><a href="{{ route('master.index','jurusan') }}">Jurusan</a></li>
                <li><a href="{{ route('master.index','rombel') }}">Rombel</a></li>
                <li><a href="{{ route('master.index','siswa') }}">Siswa</a></li>
                <li><a href="{{ route('master.index','guru') }}">Guru</a></li>
                <li><a href="{{ route('master.index','ekskul') }}">Ekskul</a></li>
                <li><a href="{{ route('master.index','jadwal') }}">Jadwal</a></li>
                <li><a href="{{ route('master.index','pendaftaran') }}">Pendaftaran</a></li>
                <li><a href="{{ route('master.index','absensi') }}">Absensi</a></li>
              </ul>
            </li>

            <li class="{{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
              <a href="{{ route('jadwal.index') }}">
                <i class="fas fa-calendar"></i>
                <span>Jadwal Ekskul</span>
              </a>
            </li>
          @endif
          
          @if(in_array($lvl, [3,4], true))
            <li class="submenu {{ request()->routeIs('master.*') ? 'active' : '' }}">
              <a href="#">
                <i class="fas fa-database"></i>
                <span>Data Master</span>
                <span class="menu-arrow"></span>
              </a>
              <ul>
                <li><a href="{{ route('master.index','kelas') }}">Kelas</a></li>
                <li><a href="{{ route('master.index','jurusan') }}">Jurusan</a></li>
                <li><a href="{{ route('master.index','rombel') }}">Rombel</a></li>
              </ul>
            </li>
          @endif

          @if(in_array($lvl, [3,4], true))
          <li class="{{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
              <a href="{{ route('jadwal.index') }}">
                <i class="fas fa-calendar"></i>
                <span>Jadwal Ekskul</span>
              </a>
            </li>
             @endif

          {{-- PENDAFTARAN (admin, siswa, instruktur) --}}
          @if(in_array($lvl, [1,2,3], true))
            <li class="{{ request()->routeIs('pendaftaran.*') ? 'active' : '' }}">
              <a href="{{ route('pendaftaran.index') }}">
                <i class="fas fa-edit"></i>
                <span>Pendaftaran</span>
              </a>
            </li>
          @endif

          {{-- ABSENSI (admin, instruktur) --}}
          @if(in_array($lvl, [1,3], true))
            <li class="{{ request()->routeIs('absensi.*') ? 'active' : '' }}">
              <a href="{{ route('absensi.index') }}">
                <i class="fas fa-check-square"></i>
                <span>Absensi</span>
              </a>
            </li>
          @endif

          {{-- SISWA: LIHAT ABSENSI (read-only) --}}
          @if($lvl === 2)
            <li class="{{ request()->is('absensi-siswa*') ? 'active' : '' }}">
              <a href="{{ url('/absensi-siswa') }}">
                <i class="fas fa-clipboard-check"></i>
                <span>Lihat Absensi</span>
              </a>
            </li>
          @endif

          {{-- NILAI (admin + instruktur): input & cetak --}}
          @if(in_array($lvl, [1,3], true))
            <li class="submenu {{ request()->is('nilai*') ? 'active' : '' }}">
              <a href="#">
                <i class="fas fa-star"></i>
                <span>Nilai</span>
                <span class="menu-arrow"></span>
              </a>
              <ul>
                <li><a href="{{ route('nilai.index') }}">Input Nilai</a></li>
<li><a href="{{ route('nilai.cetak') }}">Cetak Nilai per Ekskul</a></li>

              </ul>
            </li>
          @endif

          {{-- NILAI (siswa): lihat & cetak --}}
          @if($lvl === 2)
            <li class="submenu {{ request()->is('nilai-siswa*') ? 'active' : '' }}">
              <a href="#">
                <i class="fas fa-star"></i>
                <span>Nilai</span>
                <span class="menu-arrow"></span>
              </a>
              <ul>
                <li><a href="{{ route('nilai-siswa.index') }}">Lihat Nilai</a></li>
<li><a href="{{ route('nilai-siswa.cetak') }}">Cetak Nilai</a></li>

              </ul>
            </li>
          @endif

          @if($lvl === 1)
            <li class="{{ request()->routeIs('lihat-ekskul-siswa.*') ? 'active' : '' }}">
              <a href="{{ route('lihat-ekskul-siswa.index') }}">
                <i class="fas fa-users"></i>
                <span>Lihat Ekskul Siswa</span>
              </a>
            </li>
          @endif

          {{-- WALIKELAS: lihat ekskul siswa --}}
          @if($lvl === 3)
            <li class="{{ request()->routeIs('lihat-ekskul-siswa.*') ? 'active' : '' }}">
              <a href="{{ route('lihat-ekskul-siswa.index') }}">
                <i class="fas fa-users"></i>
                <span>Lihat Ekskul Siswa</span>
              </a>
            </li>
          @endif

          {{-- LOGOUT --}}
          <li>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="btn btn-link w-100 text-start" style="text-decoration:none;">
                <i class="fas fa-sign-out-alt"></i> Logout
              </button>
            </form>
          </li>

        </ul>

      </div>
    </div>
  </div>
  {{-- /SIDEBAR --}}

  {{-- CONTENT --}}
  <div class="page-wrapper bg-wrapper">
    <div class="content">
      @yield('content')
    </div>
  </div>
  {{-- /CONTENT --}}

</div>

<div class="sidebar-overlay" data-reff=""></div>

{{-- JS --}}
<script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/js/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.slimscroll.js') }}"></script>
<script src="{{ asset('assets/js/select2.min.js') }}"></script>
<script src="{{ asset('assets/js/moment.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap-datetimepicker.min.js') }}"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>

@stack('scripts')
</body>
</html>

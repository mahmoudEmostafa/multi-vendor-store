
 <!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name') }}</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="{{  asset('plugins/fontawesome-free/css/all.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{  asset('dist/css/adminlte.min.css')}}">
  <style>
    .nav-link-creative {
      position: relative;
      background: linear-gradient(135deg, #1fb6ff 0%, #2563eb 100%);
      border-radius: 0.7rem;
      color: #fff !important;
      font-weight: 700;
      box-shadow: 0 8px 18px rgba(37, 99, 235, 0.25);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .nav-link-creative::before {
      content: '';
      position: absolute;
      left: 0.45rem;
      top: 50%;
      width: 0.45rem;
      height: 0.45rem;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.18);
      transform: translateY(-50%) scale(0.85);
      transition: background 0.2s ease, transform 0.2s ease;
    }

    .nav-link-creative.active {
      box-shadow: 0 12px 24px rgba(37, 99, 235, 0.38);
      transform: translateY(-1px);
    }

    .nav-link-creative.active::before {
      background: #fff;
      transform: translateY(-50%) scale(1.15);
    }

    .nav-link-creative:hover {
      transform: translateY(-1px);
      box-shadow: 0 12px 22px rgba(37, 99, 235, 0.32);
    }

    .nav-link-creative .nav-icon,
    .nav-link-creative p {
      color: #fff !important;
    }

    .nav-link-creative.active .nav-icon {
      color: #fff !important;
      transform: scale(1.08);
    }

    .nav-link-creative.active p {
      letter-spacing: 0.02em;
    }
  </style>
  @stack('styles')
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  @include('layouts.partials.nav')

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
      <img src="{{  asset('dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">{{ config('app.name') }}</span>
    </a>

    <!-- Sidebar -->
    @auth
      
    
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{  asset('dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">{{ Auth::user()->name }}</a>
          <form method="POST" action="{{ route('logout') }}" class="mt-2">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm btn-block d-flex align-items-center justify-content-center shadow-sm rounded-pill">
              <i class="fas fa-sign-out-alt mr-2"></i>
              <span>Logout</span>
            </button>
          </form>
        </div>
      </div>
 @endauth
      <!-- SidebarSearch Form -->
      

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          
          <li class="nav-item mt-2">
            <a href="{{ route('dashboard.categories.index') }}" class="nav-link nav-link-creative {{ request()->routeIs('dashboard.categories.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-layer-group"></i>
              <p>Categories</p>
            </a>
          </li>

          <li class="nav-item mt-2">
            <a href="{{ route('dashboard.products.index') }}" class="nav-link nav-link-creative {{ request()->routeIs('dashboard.products.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-layer-group"></i>
              <p>Products</p>
            </a>
          </li>
          
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">@yield('title','page title') </h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              @section('breadcrumb')
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              @show
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
  @yield("content")

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
    <div class="p-3">
      <h5>Title</h5>
      <p>Sidebar content</p>
    </div>
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
  <footer class="main-footer">
    <!-- To the right -->
    <div class="float-right d-none d-sm-inline">
      Anything you want
    </div>
    <!-- Default to the left -->
    <strong>Copyright &copy; 2014-2021 <a href="https://adminlte.io">AdminLTE.io</a>.</strong> All rights reserved.
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->

<!-- jQuery -->
<script src="{{  asset('plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap 4 -->
<script src="{{  asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{  asset('dist/js/adminlte.min.js') }}"></script>
@stack('scripts')


</body>
</html>

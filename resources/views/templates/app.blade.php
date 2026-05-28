<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <meta name="csrf-token" content="{{ csrf_token()  }}">
  <title>Ecommerce Dashboard &mdash; Stisla</title>

  <!-- General CSS Files -->
  <link rel="stylesheet" href="{{asset('modules/bootstrap/css/bootstrap.min.css')}}">
  <link rel="stylesheet" href="{{asset('modules/fontawesome/css/all.min.css')}}">

  <!-- CSS Libraries -->
  <link rel="stylesheet" href="{{asset('modules/jqvmap/dist/jqvmap.min.css')}}">
  <link rel="stylesheet" href="{{asset('modules/summernote/summernote-bs4.css')}}">
  <link rel="stylesheet" href="{{asset('modules/owlcarousel2/dist/assets/owl.carousel.min.css')}}">
  <link rel="stylesheet" href="{{asset('modules/owlcarousel2/dist/assets/owl.theme.default.min.css')}}">

  <!--datatables -->
  <link rel="stylesheet" href="{{asset('modules/datatables/datatables.min.css')}}">
  <link rel="stylesheet" href="{{asset('modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css')}}">
  <link rel="stylesheet" href="{{asset('modules/datatables/Select-1.2.4/css/select.bootstrap4.min.css')}}">

  <!-- Template CSS -->
  <link rel="stylesheet" href="{{asset('css/style.css')}}">
  <link rel="stylesheet" href="{{asset('css/components.css')}}">

  <!-- Start GA -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=UA-94034622-3"></script>
  <script src="{{asset('modules/jquery.min.js')}}"></script>
  <script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'UA-94034622-3');
</script>
<!-- /END GA --></head>
<body>
<div id="app">

  <div class="navbar-bg"></div>
  <nav class="navbar navbar-expand-lg main-navbar">
    <a href="/dashboard" class="navbar-brand">🏸 Padel Sewa</a>
    <ul class="navbar-nav navbar-right ml-auto">
      <li class="nav-item"><a href="/lapangan"   class="nav-link">Lapangan</a></li>
      <li class="nav-item"><a href="/member"     class="nav-link">Member</a></li>
      <li class="nav-item"><a href="/booking"    class="nav-link">Booking</a></li>
      <li class="nav-item"><a href="/pembayaran" class="nav-link">Pembayaran</a></li>
      <li class="nav-item"><a href="/laporan"    class="nav-link">Laporan</a></li>
      <li class="nav-item"><a href="/user"       class="nav-link">User</a></li>
      <li class="nav-item">
        <a href="/logout" class="nav-link text-danger">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </li>
    </ul>
  </nav>
   @include('templates/menu')
  <div class="main-content">
    <section class="section">
      <div class="section-header">
        <h1>@yield('title')</h1>
      </div>
      <div class="section-body">

        @if(session('sukses'))
          <div class="alert alert-success alert-dismissible show fade">
            <div class="alert-body">
              <button class="close" data-dismiss="alert"><span>&times;</span></button>
              {{ session('sukses') }}
            </div>
          </div>
        @endif

        @if(session('gagal'))
          <div class="alert alert-danger alert-dismissible show fade">
            <div class="alert-body">
              <button class="close" data-dismiss="alert"><span>&times;</span></button>
              {{ session('gagal') }}
            </div>
          </div>
        @endif

        @yield('content')
      </div>
    </section>
  </div>

</div>
<script src="{{asset('modules/popper.js')}}"></script>
  <script src="{{asset('modules/tooltip.js')}}"></script>
  <script src="{{asset('modules/bootstrap/js/bootstrap.min.js')}}"></script>
  <script src="{{asset('modules/nicescroll/jquery.nicescroll.min.js')}}"></script>
  <script src="{{asset('modules/moment.min.js')}}"></script>
  <script src="{{asset('js/stisla.js')}}"></script>
  
  <!-- JS Libraies -->
  <script src="{{asset('modules/jquery.sparkline.min.js')}}"></script>
  <script src="{{asset('modules/chart.min.js')}}"></script>
  <script src="{{asset('modules/owlcarousel2/dist/owl.carousel.min.js')}}"></script>
  <script src="{{asset('modules/summernote/summernote-bs4.js')}}"></script>
  <script src="{{asset('modules/chocolat/dist/js/jquery.chocolat.min.js')}}"></script>

  <!-- Page Specific JS File -->
  <script src="{{asset('js/page/index.js')}}"></script>

  <!--datatables -->
  <script src="{{asset('modules/datatables/datatables.min.js')}}"></script>
  <script src="{{asset('modules/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js')}}"></script>
  <script src="{{asset('modules/datatables/Select-1.2.4/js/dataTables.select.min.js')}}"></script>
  
  <!-- Template JS File -->
  <script src="{{asset('js/scripts.js')}}"></script>
  <script src="{{asset('js/custom.js')}}"></script>
</body>
</html>
</body>
</html>
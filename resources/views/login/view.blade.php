<!-- resources/views/login/view.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - Padel Sewa</title>
  <link rel="stylesheet" href="{{ asset('modules/assets/css/app.min.css') }}">
  <link rel="stylesheet" href="{{ asset('modules/assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('modules/assets/css/components.css') }}">
   <link rel="stylesheet" href="{{asset('modules/bootstrap/css/bootstrap.min.css')}}">
  <link rel="stylesheet" href="{{asset('modules/fontawesome/css/all.min.css')}}">
</head>
<body>
<div id="app">
<section class="section">
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card">
          <div class="card-header text-center">
            <h4>🏸 Login Padel Sewa</h4>
          </div>
          <div class="card-body">

            @if(session('gagal'))
              <div class="alert alert-danger">{{ session('gagal') }}</div>
            @endif

            <form method="POST" action="/login/proses">
              @csrf
              <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email') }}" required autofocus>
              </div>
              <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-sign-in-alt"></i> Login
              </button>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</div>
<script src="{{ asset('stisla/assets/js/app.min.js') }}"></script>
<script src="{{asset('modules/popper.js')}}"></script>
  <script src="{{asset('modules/tooltip.js')}}"></script>
  <script src="{{asset('modules/bootstrap/js/bootstrap.min.js')}}"></script>
  <script src="{{asset('modules/nicescroll/jquery.nicescroll.min.js')}}"></script>
  <script src="{{asset('modules/moment.min.js')}}"></script>
  <script src="{{asset('js/stisla.js')}}"></script>
  
</body>
</html>
      <div class="main-sidebar sidebar-style-2">
        <aside id="sidebar-wrapper">
          <div class="sidebar-brand">
            <a href="index.html">Stisla</a>
          </div>
          <div class="sidebar-brand sidebar-brand-sm">
            <a href="index.html">St</a>
          </div>
          <ul class="sidebar-menu">
                <li class=active>
                    <a class="nav-link" href="{{ route('dashboard') }}">
                        <i class="fas fa-fire"></i>
                        <span>Dashboard</span>
                    </a>
            </li>
            <li class="dropdown">
              <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-columns"></i> 
              <span>Data Master</span></a>
              <ul class="dropdown-menu">
                <li><a class="nav-link" href="{{ url('lapangan') }}">Data Lapangan</a></li>
                <li><a class="nav-link" href="{{ url('member') }}">Data Member</a></li>
                <li><a class="nav-link" href="{{ url('user') }}">User</a></li>
              </ul>
            </li>
            <li class="dropdown">
              <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-truck"></i><span>Data Transaksi</span></a>
              <ul class="dropdown-menu">
                <li><a class="nav-link" href="{{ url('booking') }}">Booking</a></li>
                <li><a class="nav-link" href="{{ url('pembayaran') }}">Pembayaran</a></li>
              </ul>
            </li>
        </ul>       
    </aside>
</div>
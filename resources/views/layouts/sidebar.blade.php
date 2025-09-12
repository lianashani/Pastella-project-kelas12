<div class="sidebar pe-4 pb-3">
    <nav class="navbar bg-secondary navbar-dark">
        <div class="d-flex align-items-center ms-4 mb-4">
            <div class="position-relative">
                <a href="/"><img style="height: 200px" src="../../assets/img/logo.png" alt="Logo" srcset=""></a>
            </div>
        </div>
        <div class="d-flex align-items-center ms-4 mb-4">
            <div class="position-relative">
                <a href="/user"><img  class="rounded-circle"  src="../../assets/img/user1.ico" alt="" style="width: 40px; height: 40px;"></a>
                {{-- <img href="/user" class="rounded-circle" src="../../assets/img/user1.ico" alt="" style="width: 40px; height: 40px;"> --}}
                <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
            </div>
            <div class="ms-3">
                <h6 class="mb-0">{{Auth::user()->name}}</h6>
                <span>{{Auth::user()->role}}</span>
            </div>
        </div>
       <div class="navbar-nav w-100">


           <div class="nav-item ">
                <a href="/" class="nav-link dropdown-toggle" data-bs-toggle="">Dashboard</a>
                {{-- <h6 style="color: #f31616; background-color: #6e6565; " align="center">Kelola Data</h6> --}}

                @if (Auth()->user()->role == 'admin')
                <a href="/user" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Kelola data user</a>
                <a href="/jenis" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Kelola data jenis</a>
                <a href="/produk" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Kelola data produk</a>
                <a href="/laporan/barang-terlaris" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Kelola data barang terlaris</a>
                <a href="/pelanggan/sering-beli" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Kelola data pembeli</a>
                @endif
                <a href="/penjualan" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Kelola data penjualan</a>
                <a href="/katalog" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Katalog</a>


                {{-- <div class="dropdown-menu bg-transparent border-0">
                    <a href="button.html" class="dropdown-item">User</a>
                    <a href="typography.html" class="dropdown-item">Produk</a>
                </div>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="fa fa-cogs me-2"></i>Sistem</a>
                    <div class="dropdown-menu bg-transparent border-0">
                        <a href="button.html" class="dropdown-item">Penjualan</a>
                    </div> --}}
            </div>
            <a href="logout" onclick="return confirm('Yakin keluar??')" class="nav-item nav-link">Log Out</a>

            </div>
        </div>

        <div class="collapse navbar-collapse  w-auto " id="sidenav-collapse-main">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" href="./pages/dashboard.html">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-tv-2 text-primary text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="./pages/tables.html">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-calendar-grid-58 text-warning text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">Tables</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="./pages/billing.html">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-credit-card text-success text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">Billing</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="./pages/virtual-reality.html">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-app text-info text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">Virtual Reality</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="./pages/rtl.html">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-world-2 text-danger text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">RTL</span>
                    </a>
                </li>
                <li class="nav-item mt-3">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Account pages</h6>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="./pages/profile.html">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-single-02 text-dark text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">Profile</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="./pages/sign-in.html">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-single-copy-04 text-warning text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">Sign In</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="./pages/sign-up.html">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-collection text-info text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">Sign Up</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
</div>

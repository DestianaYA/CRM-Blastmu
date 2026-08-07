<style>
    /* Modern Premium Sidebar styling overrides */
    #accordionSidebar {
        background: linear-gradient(135deg, #4e73df 0%, #2e59d9 100%) !important; /* Premium Blue Gradient */
        border-right: 1px solid rgba(255, 255, 255, 0.08);
        font-family: 'Nunito', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }
    
    /* Brand styling */
    .sidebar-brand {
        height: 70px !important;
        margin-bottom: 15px;
        background: rgba(0, 0, 0, 0.06);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        transition: all 0.2s ease;
    }
    
    .sidebar-brand img {
        max-height: 30px !important;
        width: auto !important;
        object-fit: contain;
    }
    
    .sidebar-brand-text {
        font-weight: 800 !important;
        letter-spacing: 1.2px;
        color: #ffffff !important;
        font-size: 0.95rem !important;
        margin-left: 4px;
        background: none !important;
        -webkit-text-fill-color: initial !important;
    }
    
    /* Nav Items styling */
    .sidebar .nav-item {
        margin: 4px 12px !important;
    }
    
    .sidebar .nav-item .nav-link {
        padding: 11px 16px !important;
        border-radius: 10px !important;
        color: rgba(255, 255, 255, 0.8) !important; /* Soft light text */
        font-size: 0.88rem !important;
        font-weight: 600 !important;
        display: flex;
        align-items: center;
        transition: all 0.2s ease-in-out !important;
    }
    
    .sidebar .nav-item .nav-link i {
        font-size: 1rem !important;
        margin-right: 12px !important;
        width: 20px;
        text-align: center;
        color: rgba(255, 255, 255, 0.6) !important;
        transition: all 0.2s ease-in-out !important;
    }
    
    /* Hover state */
    .sidebar .nav-item .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.08) !important;
        color: #ffffff !important;
    }
    
    .sidebar .nav-item .nav-link:hover i {
        color: #ffffff !important;
    }
    
    /* Active state */
    .sidebar .nav-item.active .nav-link {
        background-color: rgba(255, 255, 255, 0.16) !important;
        color: #ffffff !important;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.15);
    }
    
    .sidebar .nav-item.active .nav-link i {
        color: #ffffff !important;
    }
    
    /* Dividers styling */
    .sidebar-divider {
        border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
        margin: 15px 0 !important;
    }
    
    /* Submenu (Collapse inner) styling */
    #accordionSidebar .collapse-inner.bg-white {
        background-color: rgba(0, 0, 0, 0.12) !important;
        border-radius: 10px !important;
        padding: 6px !important;
        margin: 4px 0 8px 0 !important;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }
    
    .sidebar .collapse-item {
        color: rgba(255, 255, 255, 0.8) !important;
        padding: 8px 16px !important;
        font-size: 0.82rem !important;
        font-weight: 600 !important;
        border-radius: 8px !important;
        display: block;
        transition: all 0.2s ease !important;
    }
    
    .sidebar .collapse-item:hover {
        background-color: rgba(255, 255, 255, 0.08) !important;
        color: #ffffff !important;
    }
    
    .sidebar .collapse-item.active {
        background-color: rgba(255, 255, 255, 0.15) !important;
        color: #ffffff !important;
        font-weight: 700 !important;
    }
    
    /* Rotate transition for chevron indicator */
    .sidebar .nav-link[data-toggle="collapse"]::after {
        color: rgba(255, 255, 255, 0.7) !important;
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        transition: transform 0.25s ease !important;
    }
    
    .sidebar .nav-link[data-toggle="collapse"].collapsed::after {
        transform: rotate(0deg) !important;
    }
    
    .sidebar .nav-link[data-toggle="collapse"]:not(.collapsed)::after {
        transform: rotate(90deg) !important;
        color: #ffffff !important;
    }
    
    /* Toggled Sidebar adjustments */
    .sidebar.toggled .nav-item {
        margin: 4px 6px !important;
    }
    .sidebar.toggled .nav-item .nav-link {
        padding: 10px !important;
        justify-content: center;
    }
    .sidebar.toggled .nav-item .nav-link i {
        margin-right: 0 !important;
    }
    .sidebar.toggled .sidebar-brand {
        justify-content: center !important;
    }
</style>

<!-- Sidebar -->
<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center" href="#" style="gap: 8px; padding-left: 20px; padding-right: 20px;">
        <img src="{{ asset('assets/img/Logo-mono.png') }}" alt="Logo" style="max-height: 28px; width: auto;" />
        <div class="logo sidebar-brand-text">BLASTMU</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    @if(Auth::check())
        @php
            $role = Auth::user()->role;
        @endphp

        <!-- Superadmin Sidebar Menu -->
        @if($role === 'superadmin')
            <li class="nav-item {{ Request::routeIs('superadmin.dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('superadmin.dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item {{ Request::routeIs('superadmin.pengguna') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('superadmin.pengguna') }}">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Pengguna</span>
                </a>
            </li>
            <li class="nav-item {{ Request::routeIs('superadmin.pendapatan') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('superadmin.pendapatan') }}">
                    <i class="fas fa-fw fa-sack-dollar"></i>
                    <span>Pendapatan</span>
                </a>
            </li>

        <!-- Admin Sidebar Menu -->
        @elseif($role === 'admin')
            <li class="nav-item {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Users</span>
                </a>
            </li>
            <li class="nav-item {{ Request::routeIs('admin.komisi.kategori.*') || Request::routeIs('komisi.harga.create') ? 'active' : '' }}">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseKomisi"
                    aria-expanded="true" aria-controls="collapseKomisi">
                    <i class="fas fa-fw fa-sack-dollar"></i>
                    <span>Komisi</span>
                </a>
                <div id="collapseKomisi" class="collapse {{ Request::routeIs('admin.komisi.kategori.*') || Request::routeIs('komisi.harga.create') ? 'show' : '' }}" aria-labelledby="headingKomisi" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item {{ Request::routeIs('admin.komisi.kategori.index') ? 'active' : '' }}" href="{{ route('admin.komisi.kategori.index') }}">Kategori</a>
                        <a class="collapse-item {{ Request::routeIs('komisi.harga.create') ? 'active' : '' }}" href="{{ route('komisi.harga.create') }}">Harga</a>
                    </div>
                </div>
            </li>
            <li class="nav-item {{ Request::routeIs('kontent') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('kontent') }}">
                    <i class="fas fa-fw fa-bell"></i>
                    <span>Kontent</span>
                </a>
            </li>

        <!-- Agent Sidebar Menu -->
        @elseif($role === 'agent')
            <li class="nav-item {{ Request::routeIs('agent.dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('agent.dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item {{ Request::routeIs('agent.pesan') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('agent.pesan') }}">
                    <i class="fas fa-fw fa-message"></i>
                    <span>Pesan</span>
                </a>
            </li>
            <li class="nav-item {{ Request::routeIs('agent.form.create') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('agent.form.create') }}">
                    <i class="fas fa-fw fa-rectangle-list"></i>
                    <span>Form</span>
                </a>
            </li>
            <li class="nav-item {{ Request::routeIs('broadcast.*') ? 'active' : '' }}">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBroadcast"
                    aria-expanded="true" aria-controls="collapseBroadcast">
                    <i class="fas fa-fw fa-bullhorn"></i>
                    <span>Broadcast</span>
                </a>
                <div id="collapseBroadcast" class="collapse {{ Request::routeIs('broadcast.*') ? 'show' : '' }}" aria-labelledby="headingBroadcast" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item {{ Request::url() == route('broadcast.realtime') ? 'active' : '' }}" href="{{ route('broadcast.realtime') }}">Realtime</a>
                        <a class="collapse-item {{ Request::url() == route('broadcast.terjadwal') ? 'active' : '' }}" href="{{ route('broadcast.terjadwal') }}">Terjadwal</a>
                    </div>
                </div>
            </li>
            <li class="nav-item {{ Request::routeIs('agent.orders') || Request::routeIs('agent.topup') ? 'active' : '' }}">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTransaksi"
                    aria-expanded="true" aria-controls="collapseTransaksi">
                    <i class="fas fa-fw fa-money-bill-transfer"></i>
                    <span>Transaksi</span>
                </a>
                <div id="collapseTransaksi" class="collapse {{ Request::routeIs('agent.orders') || Request::routeIs('agent.topup') ? 'show' : '' }}" aria-labelledby="headingTransaksi" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item {{ Request::routeIs('agent.orders') ? 'active' : '' }}" href="{{ route('agent.orders') }}">Order</a>
                        <a class="collapse-item {{ Request::routeIs('agent.topup') ? 'active' : '' }}" href="{{ route('agent.topup') }}">TopUp</a>
                    </div>
                </div>
            </li>
            <li class="nav-item {{ Request::routeIs('agent.mitra.*') ? 'active' : '' }}">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseMitra"
                    aria-expanded="true" aria-controls="collapseMitra">
                    <i class="fas fa-fw fa-handshake"></i>
                    <span>Mitra</span>
                </a>
                <div id="collapseMitra" class="collapse {{ Request::routeIs('agent.mitra.*') ? 'show' : '' }}" aria-labelledby="headingMitra" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item {{ Request::routeIs('agent.mitra.index') ? 'active' : '' }}" href="{{ route('agent.mitra.index') }}">Client</a>
                        <a class="collapse-item {{ Request::routeIs('agent.mitra.order') ? 'active' : '' }}" href="{{ route('agent.mitra.order') }}">Client Order</a>
                    </div>
                </div>
            </li>

        <!-- Client Sidebar Menu -->
        @elseif($role === 'client')
            <li class="nav-item {{ Request::routeIs('client.dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('client.dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item {{ Request::routeIs('pesan') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('pesan') }}">
                    <i class="fas fa-fw fa-message"></i>
                    <span>Pesan</span>
                </a>
            </li>
            <li class="nav-item {{ Request::routeIs('form.create') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('form.create') }}">
                    <i class="fas fa-fw fa-rectangle-list"></i>
                    <span>Form</span>
                </a>
            </li>
            <li class="nav-item {{ Request::routeIs('broadcast.*') ? 'active' : '' }}">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBroadcast"
                    aria-expanded="true" aria-controls="collapseBroadcast">
                    <i class="fas fa-fw fa-bullhorn"></i>
                    <span>Broadcast</span>
                </a>
                <div id="collapseBroadcast" class="collapse {{ Request::routeIs('broadcast.*') ? 'show' : '' }}" aria-labelledby="headingBroadcast" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item {{ Request::url() == route('broadcast.realtime') ? 'active' : '' }}" href="{{ route('broadcast.realtime') }}">Realtime</a>
                        <a class="collapse-item {{ Request::url() == route('broadcast.terjadwal') ? 'active' : '' }}" href="{{ route('broadcast.terjadwal') }}">Terjadwal</a>
                    </div>
                </div>
            </li>
            <li class="nav-item {{ Request::routeIs('transaksi') || Request::routeIs('client.topup') ? 'active' : '' }}">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTransaksi"
                    aria-expanded="true" aria-controls="collapseTransaksi">
                    <i class="fas fa-fw fa-money-bill-transfer"></i>
                    <span>Transaksi</span>
                </a>
                <div id="collapseTransaksi" class="collapse {{ Request::routeIs('transaksi') || Request::routeIs('client.topup') ? 'show' : '' }}" aria-labelledby="headingTransaksi" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item {{ Request::routeIs('transaksi') ? 'active' : '' }}" href="{{ route('transaksi') }}">Order</a>
                        <a class="collapse-item {{ Request::routeIs('client.topup') ? 'active' : '' }}" href="{{ route('client.topup') }}">TopUp</a>
                    </div>
                </div>
            </li>
        @endif
    @endif

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->

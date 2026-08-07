<!-- Topbar -->
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

    <!-- Sidebar Toggle (Topbar) -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <!-- Topbar Title -->
    <h1 class="h3 mb-0 text-gray-800">@yield('page_title', 'DASHBOARD')</h1>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto">

        @if(Auth::check())
            @php
                $role = Auth::user()->role;
            @endphp

            <!-- Wallet Button (Only for Agent and Client) - Directly opens Modal -->
            @if($role === 'agent' || $role === 'client')
            <!-- Wallet -->
            <li class="nav-item mx-2 align-self-center">
                <button type="button"
                    class="btn btn-light d-flex align-items-center px-3 py-2 border-0 shadow-sm wallet-topbar-btn"
                    data-toggle="modal"
                    data-target="#topUpModal"
                    id="topbarWalletBtn"
                    style="border-radius:30px; background:rgba(78,115,223,.08); color:#4e73df; font-weight:700; font-size:.85rem;">
                    <i class="fas fa-wallet mr-2 text-primary"></i>
                    <span id="topbarWalletBalance">
                        Rp {{ number_format(Auth::user()->balance?->nominal ?? 0, 0, ',', '.') }}
                    </span>
                    <i class="fas fa-plus-circle ml-2 text-primary"></i>
                </button>
            </li>

            <!-- Tombol Saldo (Khusus Agent) -->
            @if($role === 'agent')
            <li class="nav-item mx-1 align-self-center">
                <button type="button"
                    class="btn btn-light d-flex align-items-center px-3 py-2 border-0 shadow-sm wallet-topbar-btn"
                    data-toggle="modal"
                    data-target="#withdrawModal"
                    style="border-radius:30px; background:rgba(40,167,69,.08); color:#28a745; font-weight:700; font-size:.85rem;">
                    <i class="fas fa-money-bill-wave mr-2 text-success"></i>
                    <span id="topbarKomisiBalance" class="font-weight-bold">
                        Rp {{ number_format($saldoKomisi ?? 0, 0, ',', '.') }}
                    </span>
                </button>
            </li>
            @endif

            <!-- User Information Dropdown -->
            <li class="nav-item dropdown no-arrow">
                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="mr-3 d-none d-lg-inline text-gray-600 large">{{ Auth::user()->name }}</span>
                    @if(Auth::user()->profile_image)
                        <img class="img-profile rounded-circle" src="{{ asset('images/' . Auth::user()->profile_image) }}" alt="Profile Image">
                    @else
                        <i class="fas fa-user-circle fa-2x text-gray-400 align-middle"></i>
                    @endif
                </a>
                <!-- Dropdown - User Information -->
                <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                    aria-labelledby="userDropdown">
                    @if($role === 'agent' || $role === 'client')
                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#waConnectModal">
                            <i class="fab fa-whatsapp fa-sm fa-fw mr-2 text-success"></i>
                            Connect
                        </a>
                        <div class="dropdown-divider"></div>
                    @endif
                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                        <i class="fas fa-user fa-sm fa-fw mr-2 text-black-400"></i>
                        Profile
                    </a>
                    <div class="dropdown-divider"></div>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="dropdown-item mb-0">
                        @csrf
                        <button type="submit" style="background: none; border: none; padding: 0; cursor: pointer; width: 100%; text-align: left; color: inherit;">
                            <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-black-400"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </li>
        @endif

    </ul>

</nav>
<!-- End of Topbar -->

@if(Auth::check() && (Auth::user()->role === 'agent' || Auth::user()->role === 'client'))
<!-- Modal Top Up -->
<div class="modal fade" id="topUpModal" tabindex="-1" role="dialog" aria-labelledby="topUpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-content-modern">
            <div class="modal-header modal-header-modern text-white">
                <h5 class="modal-title font-weight-bold d-flex align-items-center" id="topUpModalLabel">
                    <i class="fas fa-wallet mr-2" style="font-size: 1.25rem;"></i>
                    <span>Top Up Saldo</span>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.8; outline: none;">
                    <span aria-hidden="true" style="font-size: 1.5rem;">&times;</span>
                </button>
            </div>
            <form id="topUpForm" action="{{ route('topups.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <!-- Current Balance Status Card -->
                    <div class="p-3 mb-4 d-flex align-items-center justify-content-between" style="background: rgba(78, 115, 223, 0.05); border: 1px dashed rgba(78, 115, 223, 0.25); border-radius: 12px;">
                        <div class="d-flex align-items-center">
                            <div class="mr-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: rgba(78, 115, 223, 0.1); border-radius: 50%;">
                                <i class="fas fa-wallet text-primary" style="font-size: 1.1rem;"></i>
                            </div>
                            <div>
                                <span class="text-muted small d-block">Saldo Saat Ini</span>
                                <span id="modalWalletBalance" class="font-weight-bold text-gray-900" style="font-size: 1.15rem;">Rp {{ number_format(Auth::user()->balance?->nominal ?? 0, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <span class="badge badge-pill badge-success px-2.5 py-1.5 font-weight-bold" style="font-size: 0.75rem;">Aktif</span>
                    </div>

                    <div class="form-group mb-4">
                        <label for="modalNominal" class="font-weight-bold text-gray-700 small mb-2 d-block">Jumlah Nominal Top Up</label>
                        <div class="input-group input-modern-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text font-weight-bold text-gray-700">Rp</span>
                            </div>
                            <input type="number" min="10000" class="form-control font-weight-bold text-primary" 
                                   id="modalNominal" name="nominal" placeholder="0" required>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <small class="form-text text-muted">Minimal pengisian saldo adalah Rp 10.000</small>
                            <span class="text-danger small font-weight-bold d-none" id="nominalError">Min. Rp 10.000</span>
                        </div>
                    </div>

                    <!-- Nominal Suggestions -->
                    <div class="mb-2">
                        <span class="text-gray-700 small font-weight-bold d-block mb-3">Pilih Nominal Cepat:</span>
                        <div class="row no-gutters mx-n1">
                            <div class="col-3 p-1">
                                <button type="button" class="btn btn-block font-weight-bold py-2.5 suggestion-chip" data-value="20000">20K</button>
                            </div>
                            <div class="col-3 p-1">
                                <button type="button" class="btn btn-block font-weight-bold py-2.5 suggestion-chip" data-value="50000">50K</button>
                            </div>
                            <div class="col-3 p-1">
                                <button type="button" class="btn btn-block font-weight-bold py-2.5 suggestion-chip" data-value="100000">100K</button>
                            </div>
                            <div class="col-3 p-1">
                                <button type="button" class="btn btn-block font-weight-bold py-2.5 suggestion-chip" data-value="250000">250K</button>
                            </div>
                        </div>
                    </div>

                    <!-- Secure Payment Banner -->
                    <div class="text-center mt-4 pt-3 border-top border-light">
                        <span class="text-muted" style="font-size: 0.75rem;">
                            <i class="fas fa-lock mr-1 text-success"></i> Pembayaran Aman & Instan via 
                            <strong class="text-dark">Midtrans Snap</strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer modal-footer-modern">
                    <button type="button" class="btn btn-modern-light" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-modern-primary d-flex align-items-center shadow-sm">
                        <span>Top Up Sekarang</span>
                        <i class="fas fa-arrow-right ml-2" style="font-size: 0.85rem;"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Modal Withdraw Komisi -->
<div class="modal fade" id="withdrawModal" tabindex="-1" role="dialog" aria-labelledby="withdrawModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-content-modern">
            <div class="modal-header modal-header-modern-withdraw text-white">
                <h5 class="modal-title font-weight-bold d-flex align-items-center" id="withdrawModalLabel">
                    <i class="fas fa-money-bill-wave mr-2" style="font-size: 1.25rem;"></i>
                    <span>Withdraw Komisi</span>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.8; outline: none;">
                    <span aria-hidden="true" style="font-size: 1.5rem;">&times;</span>
                </button>
            </div>
            <form id="withdrawForm" action="{{ route('agent.withdraw') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <!-- Current Komisi Balance Card -->
                    <div class="p-3 mb-4 d-flex align-items-center justify-content-between" style="background: rgba(40, 167, 69, 0.05); border: 1px dashed rgba(40, 167, 69, 0.25); border-radius: 12px;">
                        <div class="d-flex align-items-center">
                            <div class="mr-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: rgba(40, 167, 69, 0.1); border-radius: 50%;">
                                <i class="fas fa-money-bill-wave text-success" style="font-size: 1.1rem;"></i>
                            </div>
                            <div>
                                <span class="text-muted small d-block">Saldo Komisi Saat Ini</span>
                                <span id="modalKomisiBalance" class="font-weight-bold text-gray-900" style="font-size: 1.15rem;">Rp {{ number_format($saldoKomisi ?? 0, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <span class="badge badge-pill badge-success px-2.5 py-1.5 font-weight-bold" style="font-size: 0.75rem;">Aktif</span>
                    </div>

                    <div class="form-group mb-3">
                        <label for="withdrawNominal" class="font-weight-bold text-gray-700 small mb-2 d-block">Jumlah Nominal Withdraw</label>
                        <div class="input-group input-modern-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text font-weight-bold text-gray-700">Rp</span>
                            </div>
                            <input type="number" min="10000" class="form-control font-weight-bold text-success"
                                   id="withdrawNominal" name="nominal" placeholder="0" required>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <small class="form-text text-muted">Minimal withdraw adalah Rp 10.000</small>
                            <span class="text-danger small font-weight-bold d-none" id="withdrawNominalError">Nominal tidak valid</span>
                        </div>
                    </div>
                    <!-- Bank Account Input -->
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-gray-700 small mb-2 d-block">Bank Tujuan</label>
                            <select name="bank_code" id="withdrawBankCode" class="form-control" required>
                                <option value="">-- Pilih Bank --</option>
                                <option value="bca">BCA</option>
                                <option value="bni">BNI</option>
                                <option value="bri">BRI</option>
                                <option value="mandiri">Mandiri</option>
                                <option value="permata">Permata</option>
                                <option value="cimb">CIMB Niaga</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-gray-700 small mb-2 d-block">Nomor Rekening</label>
                            <input type="text" name="bank_account" id="withdrawBankAccount"
                                class="form-control" placeholder="Contoh: 1234567890" required>
                        </div>

                        <div class="form-group mb-2">
                            <label class="font-weight-bold text-gray-700 small mb-2 d-block">Nama Pemilik Rekening</label>
                            <input type="text" name="beneficiary_name" id="withdrawBeneficiaryName"
                                class="form-control" placeholder="Sesuai nama di buku tabungan" required>
                            <small class="form-text text-muted">Pastikan nama sesuai rekening bank, bukan nama akun.</small>
                        </div>
                    <div class="text-center mt-4 pt-3 border-top border-light">
                        <span class="text-muted" style="font-size: 0.75rem;">
                            <i class="fas fa-lock mr-1 text-success"></i> Diproses aman melalui
                            <strong class="text-dark">Midtrans Payout</strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer modal-footer-modern">
                    <button type="button" class="btn btn-modern-light" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-modern-withdraw d-flex align-items-center shadow-sm">
                        <span>Withdraw Sekarang</span>
                        <i class="fas fa-arrow-right ml-2" style="font-size: 0.85rem;"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Modal WhatsApp Connect (Multi-Device) -->
<div class="modal fade" id="waConnectModal" tabindex="-1" role="dialog" aria-labelledby="waConnectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-content-modern">
            <div class="modal-header modal-header-modern-whatsapp text-white">
                <h5 class="modal-title font-weight-bold d-flex align-items-center" id="waConnectModalLabel">
                    <i class="fab fa-whatsapp mr-2" style="font-size: 1.5rem;"></i>
                    <span>Kelola Device WhatsApp (Fonnte)</span>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.8; outline: none;">
                    <span aria-hidden="true" style="font-size: 1.5rem;">&times;</span>
                </button>
            </div>
            
            <div class="modal-body p-4">
                <!-- VIEW 1: DEVICE LIST VIEW -->
                <div id="waDeviceListView">
                    <!-- Title/Header info -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-gray-700 small font-weight-bold">Daftar Device WhatsApp</span>
                        <span class="badge badge-pill badge-info px-2.5 py-1.5 font-weight-bold" id="waTotalDevicesBadge" style="font-size: 0.75rem;">0 Device</span>
                    </div>
                    
                    <!-- Device items list -->
                    <div id="waDeviceListContainer" style="max-height: 300px; overflow-y: auto; margin-right: -5px; padding-right: 5px;">
                        <!-- Rendered by JS -->
                    </div>
                    
                    <button type="button" id="addDeviceBtn" class="btn btn-modern-success btn-block mt-4 d-flex align-items-center justify-content-center shadow-sm" style="{{ auth()->user()->device ? 'display: none !important;' : '' }}" onclick="showAddDeviceForm()">
                        <i class="fas fa-plus-circle mr-2"></i>
                        <span>Tambah Device Baru</span>
                    </button>
                </div>

                <!-- VIEW 2: ADD DEVICE FORM VIEW -->
                <div id="waAddDeviceFormView" class="d-none">
                    <div class="mb-4">
                        <h6 class="font-weight-bold text-gray-800">Add Device</h6>
                        <hr class="mt-2 mb-3">
                    </div>
                    
                    <div class="p-3 mb-4" style="background: #ffffff; border-radius: 12px; border: 1px solid #eaecf4;">
                        
                        <!-- Device Name -->
                        <div class="form-group mb-3">
                            <label for="newDeviceName" class="text-gray-700 font-weight-bold mb-2 d-block" style="font-size: 0.9rem;">Device Name</label>
                            <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white border-right-0 text-gray-500" style="width: 46px; justify-content: center; border-color: #d1d3e2;">
                                        <i class="far fa-user"></i>
                                    </span>
                                </div>
                                <input type="text" class="form-control font-weight-bold text-dark border-left-0" id="newDeviceName" placeholder="Fonnte" style="border-radius: 0 8px 8px 0; border-color: #d1d3e2; padding: 1.25rem 1rem;" required>
                            </div>
                        </div>

                        <!-- Device Number -->
                        <div class="form-group mb-4">
                            <label for="newDevicePhone" class="text-gray-700 font-weight-bold mb-2 d-block" style="font-size: 0.9rem;">Device Number</label>
                            <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white border-right-0 text-gray-500" style="width: 46px; justify-content: center; border-color: #d1d3e2;">
                                        <i class="fab fa-whatsapp" style="font-size: 1.1rem;"></i>
                                    </span>
                                </div>
                                <input type="text" class="form-control font-weight-bold text-dark border-left-0" id="newDevicePhone" placeholder="6282227097005" style="border-radius: 0 8px 8px 0; border-color: #d1d3e2; padding: 1.25rem 1rem;" required>
                            </div>
                        </div>

                        <!-- Chatbot Toggle -->
                        <div class="form-group mb-3">
                            <label class="text-gray-700 font-weight-bold mb-1 d-block" style="font-size: 0.9rem;">Chatbot</label>
                            <div class="custom-control custom-switch d-flex align-items-center">
                                <input type="checkbox" class="custom-control-input" id="newDeviceChatbot" onchange="toggleSwitchLabel(this, 'chatbotStatus')">
                                <label class="custom-control-label font-weight-bold text-gray-700 ml-2" for="newDeviceChatbot" id="chatbotStatus" style="cursor: pointer; font-size: 0.9rem; user-select: none;">Off</label>
                            </div>
                            <small class="form-text text-muted mt-1" style="font-size: 0.75rem;">Set to on if you are building chatbot</small>
                        </div>

                        <!-- Personal Toggle -->
                        <div class="form-group mb-3">
                            <label class="text-gray-700 font-weight-bold mb-1 d-block" style="font-size: 0.9rem;">Personal</label>
                            <div class="custom-control custom-switch d-flex align-items-center">
                                <input type="checkbox" class="custom-control-input" id="newDevicePersonal" onchange="toggleSwitchLabel(this, 'personalStatus')">
                                <label class="custom-control-label font-weight-bold text-gray-700 ml-2" for="newDevicePersonal" id="personalStatus" style="cursor: pointer; font-size: 0.9rem; user-select: none;">Off</label>
                            </div>
                            <small class="form-text text-muted mt-1" style="font-size: 0.75rem;">Autoreply to individual</small>
                        </div>

                        <!-- Group Toggle -->
                        <div class="form-group mb-3">
                            <label class="text-gray-700 font-weight-bold mb-1 d-block" style="font-size: 0.9rem;">Group</label>
                            <div class="custom-control custom-switch d-flex align-items-center">
                                <input type="checkbox" class="custom-control-input" id="newDeviceGroup" onchange="toggleSwitchLabel(this, 'groupStatus')">
                                <label class="custom-control-label font-weight-bold text-gray-700 ml-2" for="newDeviceGroup" id="groupStatus" style="cursor: pointer; font-size: 0.9rem; user-select: none;">Off</label>
                            </div>
                            <small class="form-text text-muted mt-1" style="font-size: 0.75rem;">Autoreply to whatsapp group</small>
                        </div>
                    </div>

                    <div class="d-flex flex-column mt-4 pt-3 border-top border-light">
                        <button type="button" class="btn font-weight-bold py-2.5 mb-2 d-flex align-items-center justify-content-center" onclick="saveNewDevice()" style="border-radius: 12px; background-color: #6e7887; color: white; border: none; font-size: 0.95rem; box-shadow: 0 4px 10px rgba(110, 120, 135, 0.25); transition: all 0.2s ease;" onmouseover="this.style.backgroundColor='#5a6370'" onmouseout="this.style.backgroundColor='#6e7887'">
                            <i class="fas fa-plus mr-2" style="font-size: 0.85rem;"></i>
                            <span>Add Device</span>
                        </button>
                        <button type="button" class="btn btn-modern-light btn-block" onclick="hideAddDeviceForm()">Batal</button>
                    </div>
                </div>

                <!-- VIEW 3: SCAN QR CODE VIEW -->
                <div id="waScanQrView" class="d-none text-center">
                    <div class="mb-4">
                        <h6 class="font-weight-bold text-gray-800 d-flex align-items-center justify-content-center">
                            <i class="fas fa-qrcode mr-2 text-primary"></i>
                            <span>Tautkan Perangkat via QR Code</span>
                        </h6>
                        <hr class="mt-2 mb-3">
                    </div>
                    <!-- Simulated QR Container -->
                    <div class="position-relative d-inline-block p-3 bg-white border rounded-lg shadow-sm mb-3" style="width: 220px; height: 220px;">
                    <img id="waQrCodeImg" src="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg" alt="QR Code" style="width: 100%; height: 100%; display: block; object-fit: contain;">                        <!-- Pulsating scan line -->
                        <div class="position-absolute w-100 bg-primary scan-line" style="height: 3px; left: 0; top: 0; opacity: 0.7; box-shadow: 0 0 8px #4e73df; animation: scan 2s linear infinite;"></div>
                    </div>
                    
                    <div class="mt-2 mb-4">
                        <p class="text-muted small" style="line-height: 1.5;">
                            Buka WhatsApp di ponsel Anda, ketuk **Perangkat Tertaut** > **Tautkan Perangkat**, lalu arahkan kamera ke layar untuk memindai kode QR.
                        </p>
                        <div class="text-success small font-weight-bold" id="waScanTimer">
                            <i class="fas fa-clock mr-1"></i> QR Code kadaluarsa dalam <span id="waTimerSecs">59</span> detik
                        </div>
                    </div>
                    
                    <button type="button" class="btn btn-modern-light btn-block" onclick="hideQrScanView()">Kembali ke Daftar Device</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Modern Premium Topbar styling overrides */
    .topbar {
        background-color: #ffffff !important;
        border-bottom: 1px solid #eaecf4 !important;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02) !important;
        height: 70px !important;
    }
    
    .topbar h1 {
        font-family: 'Nunito', -apple-system, BlinkMacSystemFont, sans-serif;
        font-weight: 800 !important;
        font-size: 1.25rem !important;
        color: #1e293b !important;
        letter-spacing: -0.2px;
    }
    
    /* User profile inside topbar */
    #userDropdown {
        display: flex;
        align-items: center;
        padding: 0 10px;
    }
    
    #userDropdown span {
        font-weight: 700 !important;
        color: #475569 !important;
        font-size: 0.88rem !important;
        transition: color 0.15s ease;
    }
    
    #userDropdown:hover span {
        color: #4e73df !important;
    }
    
    .img-profile {
        width: 36px !important;
        height: 36px !important;
        border: 2px solid #eaecf4;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        transition: border-color 0.15s ease;
    }
    
    #userDropdown:hover .img-profile {
        border-color: #4e73df;
    }
    
    /* Dropdown Menu overrides */
    .topbar .dropdown-menu {
        border-radius: 12px !important;
        border: 1px solid #eaecf4 !important;
        padding: 6px !important;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08) !important;
    }
    
    .topbar .dropdown-item {
        border-radius: 8px !important;
        padding: 8px 16px !important;
        font-size: 0.82rem !important;
        font-weight: 600 !important;
        color: #475569 !important;
        transition: all 0.15s ease;
    }
    
    .topbar .dropdown-item:hover {
        background-color: #f1f5f9 !important;
        color: #4e73df !important;
    }
    
    .topbar .dropdown-item i {
        color: #94a3b8 !important;
        transition: color 0.15s ease;
    }
    
    .topbar .dropdown-item:hover i {
        color: #4e73df !important;
    }

    .wallet-topbar-btn {
        transition: all 0.3s ease;
    }
    .wallet-topbar-btn:hover {
        background: #4e73df !important;
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(78, 115, 223, 0.25) !important;
    }
    .wallet-topbar-btn:hover .text-primary {
        color: #fff !important;
    }
    .wallet-topbar-btn:active {
        transform: translateY(0);
    }

    /* Suggestion Chips Styling */
    .suggestion-chip {
        border-radius: 12px;
        font-size: 13px;
        transition: all 0.2s ease;
        border: 1px solid #e3e6f0;
        background-color: #f8f9fc;
        color: #4e73df;
        font-weight: 600;
        padding: 10px 0;
        cursor: pointer;
    }
    .suggestion-chip:hover {
        background-color: rgba(78, 115, 223, 0.08);
        border-color: #4e73df;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
    }
    .suggestion-chip.active-chip {
        background: linear-gradient(135deg, #4e73df 0%, #2e59d9 100%) !important;
        border-color: transparent !important;
        color: white !important;
        box-shadow: 0 4px 12px rgba(78, 115, 223, 0.3) !important;
    }
    .suggestion-chip:active {
        transform: translateY(0);
    }

    /* Modal Modern styling overrides */
    .modal-content-modern {
        border-radius: 20px !important;
        border: none !important;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
    }
    .modal-header-modern {
        background: linear-gradient(135deg, #4e73df 0%, #2e59d9 100%) !important;
        border: none !important;
        padding: 20px 24px !important;
    }
    .modal-footer-modern {
        border: none !important;
        padding: 0 24px 24px 24px !important;
    }
    .btn-modern-primary {
        background: linear-gradient(135deg, #4e73df 0%, #2e59d9 100%) !important;
        border: none !important;
        color: white !important;
        font-weight: 700 !important;
        border-radius: 12px !important;
        padding: 10px 24px !important;
        transition: all 0.2s ease !important;
    }
    .btn-modern-primary:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 15px rgba(78, 115, 223, 0.35) !important;
        color: white !important;
    }
    .btn-modern-primary:active {
        transform: translateY(0) !important;
    }
    .btn-modern-light {
        background: #f8f9fc !important;
        border: 1px solid #e3e6f0 !important;
        color: #858796 !important;
        font-weight: 700 !important;
        border-radius: 12px !important;
        padding: 10px 24px !important;
        transition: all 0.2s ease !important;
    }
    .btn-modern-light:hover {
        background: #eaecf4 !important;
        color: #6e707e !important;
        transform: translateY(-2px) !important;
    }
    .input-modern-group .input-group-text {
        border-top-left-radius: 12px !important;
        border-bottom-left-radius: 12px !important;
        border: 1px solid #d1d3e2 !important;
        border-right: none !important;
        background-color: #f8f9fc !important;
    }
    .input-modern-group .form-control {
        border-top-right-radius: 12px !important;
        border-bottom-right-radius: 12px !important;
        border: 1px solid #d1d3e2 !important;
        border-left: none !important;
        padding: 1.5rem 1rem !important;
        font-size: 1.25rem !important;
        transition: all 0.2s ease !important;
    }
    .input-modern-group .form-control:focus {
        box-shadow: none !important;
        border-color: #4e73df !important;
    }
    .input-modern-group:focus-within .input-group-text {
        border-color: #4e73df !important;
    }

    /* WhatsApp Connect Modal Styles */
    .modal-header-modern-whatsapp {
        background: linear-gradient(135deg, #4e73df 0%, #2e59d9 100%) !important;
        border: none !important;
        padding: 20px 24px !important;
    }
    .modal-header-modern-withdraw {
    background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%) !important;
    border: none !important;
    padding: 20px 24px !important;
    }
    .btn-modern-withdraw {
        background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%) !important;
        border: none !important;
        color: white !important;
        font-weight: 700 !important;
        border-radius: 12px !important;
        padding: 10px 24px !important;
        transition: all 0.2s ease !important;
    }
    .btn-modern-withdraw:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 15px rgba(40, 167, 69, 0.35) !important;
        color: white !important;
    }
    .btn-modern-withdraw:disabled {
        opacity: 0.6 !important;
        cursor: not-allowed !important;
        transform: none !important;
        box-shadow: none !important;
    }
    .btn-modern-success {
        background: linear-gradient(135deg, #4e73df 0%, #2e59d9 100%) !important;
        border: none !important;
        color: white !important;
        font-weight: 700 !important;
        border-radius: 12px !important;
        padding: 10px 24px !important;
        transition: all 0.2s ease !important;
    }
    .btn-modern-success:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 15px rgba(78, 115, 223, 0.35) !important;
        color: white !important;
    }
    .btn-modern-success:active {
        transform: translateY(0) !important;
    }
    .input-modern-group-whatsapp .input-group-text {
        border-top-left-radius: 12px !important;
        border-bottom-left-radius: 12px !important;
        border: 1px solid #d1d3e2 !important;
        border-right: none !important;
        background-color: #f8f9fc !important;
    }
    .input-modern-group-whatsapp .form-control {
        border-top-right-radius: 12px !important;
        border-bottom-right-radius: 12px !important;
        border: 1px solid #d1d3e2 !important;
        border-left: none !important;
        padding: 1.5rem 1rem !important;
        font-size: 1.1rem !important;
        transition: all 0.2s ease !important;
    }
    .input-modern-group-whatsapp .form-control:focus {
        box-shadow: none !important;
        border-color: #4e73df !important;
    }
    .input-modern-group-whatsapp:focus-within .input-group-text {
        border-color: #4e73df !important;
    }
    .scan-line {
        height: 3px;
        left: 0;
        top: 0;
        opacity: 0.7;
        box-shadow: 0 0 8px #4e73df;
        animation: scan 2.5s linear infinite;
    }
    @keyframes scan {
        0% { top: 15px; }
        50% { top: 205px; }
        100% { top: 15px; }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const suggestionChips = document.querySelectorAll('.suggestion-chip');
        const nominalInput = document.getElementById('modalNominal');
        const nominalError = document.getElementById('nominalError');
        const topUpForm = document.getElementById('topUpForm');

        suggestionChips.forEach(chip => {
            chip.addEventListener('click', function() {
                // Remove active-chip class from all suggestion chips
                suggestionChips.forEach(c => c.classList.remove('active-chip'));
                
                // Set active-chip class to clicked chip
                this.classList.add('active-chip');
                
                // Set input value
                nominalInput.value = this.getAttribute('data-value');
                validateNominal();
            });
        });

        // Clear active suggestion state if user is typing manually
        nominalInput.addEventListener('input', function() {
            suggestionChips.forEach(c => c.classList.remove('active-chip'));
            validateNominal();
        });

        function validateNominal() {
            const val = parseInt(nominalInput.value);
            if (val < 10000) {
                nominalError.classList.remove('d-none');
            } else {
                nominalError.classList.add('d-none');
            }
        }

        // AJAX Form Submission & Midtrans Handler
        if (topUpForm) {
            topUpForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const nominal = parseInt(nominalInput.value);
                if (isNaN(nominal) || nominal < 10000) {
                    validateNominal();
                    return;
                }

                // Show loading state on submit button
                const submitBtn = topUpForm.querySelector('button[type="submit"]');
                const originalBtnContent = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';

                // Fetch route topups.store via POST
                fetch(topUpForm.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': topUpForm.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({
                        nominal: nominal
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(err => { throw err; });
                    }
                    return response.json();
                })
                .then(data => {
                    // Reset loading state
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnContent;

                    // Close Top Up Modal
                    $('#topUpModal').modal('hide');

                    // Reset input
                    nominalInput.value = '';
                    suggestionChips.forEach(c => c.classList.remove('active-chip'));

                    if (data.success && data.snap_token) {
                        // Open Midtrans Snap Popup
                        snap.pay(data.snap_token, {
                            onSuccess: function(result) {
                                // Directly confirm to backend — atomically updates DB balance
                                fetch('{{ route("topups.confirm") }}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json',
                                        'X-Requested-With': 'XMLHttpRequest',
                                        'X-CSRF-TOKEN': topUpForm.querySelector('input[name="_token"]').value
                                    },
                                    body: JSON.stringify({ order_id: result.order_id })
                                })
                                .then(res => res.json())
                                .then(data => {
                                    if (data.success) {
                                        // Sync UI with real DB balance
                                        const topbarBal = document.getElementById('topbarWalletBalance');
                                        const modalBal  = document.getElementById('modalWalletBalance');
                                        if (topbarBal) topbarBal.textContent = 'Rp ' + data.formatted_balance;
                                        if (modalBal)  modalBal.textContent  = 'Rp ' + data.formatted_balance;
                                        showSnackbar('Top up berhasil! Saldo telah diperbarui.', 'success');
                                    } else {
                                        // Fallback: optimistic update + polling
                                        optimisticUpdateBalance(nominal);
                                        showSnackbar('Top up berhasil diproses!', 'success');
                                        setTimeout(fetchUpdatedBalance, 3000);
                                        setTimeout(fetchUpdatedBalance, 8000);
                                    }
                                })
                                .catch(() => {
                                    // Network error fallback
                                    optimisticUpdateBalance(nominal);
                                    showSnackbar('Top up berhasil diproses!', 'success');
                                    setTimeout(fetchUpdatedBalance, 3000);
                                });

                                // Reload topup list page if open
                                if (window.location.pathname.includes('/topup') || document.getElementById('dataTable')) {
                                    setTimeout(function() { window.location.reload(); }, 2000);
                                }
                            },
                            onPending: function(result) {
                                showSnackbar('Top up pending, silakan selesaikan pembayaran Anda.', 'info');
                                fetchUpdatedBalance();

                                if (window.location.pathname.includes('/topup') || document.getElementById('dataTable')) {
                                    setTimeout(function() {
                                        window.location.reload();
                                    }, 2000);
                                }
                            },
                            onError: function(result) {
                                showSnackbar('Pembayaran gagal!', 'danger');
                                fetchUpdatedBalance();
                            },
                            onClose: function() {
                                showSnackbar('Pembayaran dibatalkan.', 'warning');
                                fetchUpdatedBalance();
                            }
                        });
                    } else {
                        showSnackbar(data.message || 'Terjadi kesalahan.', 'danger');
                    }
                })
                .catch(err => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnContent;
                    const errorMsg = err.message || (err.errors && err.errors.nominal ? err.errors.nominal[0] : 'Gagal memproses top up.');
                    showSnackbar(errorMsg, 'danger');
                });
            });
        }
// AJAX Withdraw Handler
(function () {
    const withdrawForm = document.getElementById('withdrawForm');
    const withdrawNominalInput = document.getElementById('withdrawNominal');
    const withdrawNominalError = document.getElementById('withdrawNominalError');

    // saldo disimpan sebagai variabel yang bisa di-update, bukan konstanta beku
    let maxSaldo = {{ (int) ($saldoKomisi ?? 0) }};

    if (withdrawForm) {
        withdrawForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const nominal = parseInt(withdrawNominalInput.value);
            const bankCode = document.getElementById('withdrawBankCode')?.value;
            const bankAccount = document.getElementById('withdrawBankAccount')?.value.trim();
            const beneficiaryName = document.getElementById('withdrawBeneficiaryName')?.value.trim();

            if (isNaN(nominal) || nominal < 10000) {
                withdrawNominalError.textContent = 'Minimal withdraw Rp 10.000';
                withdrawNominalError.classList.remove('d-none');
                return;
            }
            if (nominal > maxSaldo) {
                withdrawNominalError.textContent = 'Saldo komisi tidak mencukupi';
                withdrawNominalError.classList.remove('d-none');
                return;
            }
            if (!bankCode || !bankAccount || !beneficiaryName) {
                showSnackbar('Lengkapi data rekening tujuan terlebih dahulu.', 'warning');
                return;
            }
            withdrawNominalError.classList.add('d-none');

            const submitBtn = withdrawForm.querySelector('button[type="submit"]');
            const originalBtnContent = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';

            fetch(withdrawForm.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': withdrawForm.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({
                    nominal: nominal,
                    bank_code: bankCode,
                    bank_account: bankAccount,
                    beneficiary_name: beneficiaryName
                })
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => { throw err; });
                }
                return response.json();
            })
            .then(data => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnContent;

                $('#withdrawModal').modal('hide');
                withdrawForm.reset();

                if (data.success) {
                    const topbarKomisi = document.getElementById('topbarKomisiBalance');
                    const modalKomisi = document.getElementById('modalKomisiBalance');
                    if (topbarKomisi) topbarKomisi.textContent = 'Rp ' + data.formatted_saldo;
                    if (modalKomisi) modalKomisi.textContent = 'Rp ' + data.formatted_saldo;

                    // saldo lokal langsung ikut ter-update, jadi validasi berikutnya selalu akurat
                    if (typeof data.saldo_raw !== 'undefined') {
                        maxSaldo = data.saldo_raw;
                    }

                    showSnackbar(data.message || 'Permintaan withdraw berhasil diajukan.', 'success');

                    if (document.getElementById('dataTable') || window.location.pathname.includes('withdraw')) {
                        setTimeout(function() { window.location.reload(); }, 1500);
                    }
                } else {
                    showSnackbar(data.message || 'Withdraw gagal diproses.', 'danger');
                }
            })
            .catch(err => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnContent;
                const errorMsg = err.message || (err.errors && err.errors.nominal ? err.errors.nominal[0] : 'Gagal memproses withdraw.');
                showSnackbar(errorMsg, 'danger');
            });
        });
    }
})();
        // Fetch updated balance and update elements on screen
        function fetchUpdatedBalance() {
            fetch('{{ route("topups.balance") }}', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const topbarBal = document.getElementById('topbarWalletBalance');
                    const modalBal = document.getElementById('modalWalletBalance');
                    if (topbarBal) topbarBal.textContent = 'Rp ' + data.formatted_balance;
                    if (modalBal) modalBal.textContent = 'Rp ' + data.formatted_balance;
                }
            })
            .catch(err => console.error('Failed to sync balance:', err));
        }

        // Optimistically increment local balance representation on screen
        function optimisticUpdateBalance(addedNominal) {
            const topbarBal = document.getElementById('topbarWalletBalance');
            const modalBal = document.getElementById('modalWalletBalance');
            
            if (topbarBal) {
                // Extract digits only
                let currentText = topbarBal.textContent.replace(/[^\d]/g, '');
                let currentVal = parseInt(currentText) || 0;
                let newVal = currentVal + addedNominal;
                
                // Format with local separator (Rupiah style)
                let formatted = 'Rp ' + newVal.toLocaleString('id-ID');
                
                topbarBal.textContent = formatted;
                if (modalBal) modalBal.textContent = formatted;
            }
        }

        // Helper function to show notifications on screen without reload (Bootstrap-style snackbar/toast)
        function showSnackbar(message, type = 'info') {
            let snackbar = document.getElementById('app-snackbar');
            if (!snackbar) {
                snackbar = document.createElement('div');
                snackbar.id = 'app-snackbar';
                snackbar.style.position = 'fixed';
                snackbar.style.bottom = '20px';
                snackbar.style.right = '20px';
                snackbar.style.zIndex = '9999';
                snackbar.style.minWidth = '250px';
                snackbar.style.transition = 'all 0.3s ease';
                document.body.appendChild(snackbar);
            }
            
            const alertClass = type === 'success' ? 'alert-success' : (type === 'danger' ? 'alert-danger' : (type === 'warning' ? 'alert-warning' : 'alert-info'));
            const iconClass = type === 'success' ? 'fa-check-circle' : (type === 'danger' ? 'fa-times-circle' : (type === 'warning' ? 'fa-exclamation-triangle' : 'fa-info-circle'));

            snackbar.innerHTML = `
                <div class="alert ${alertClass} alert-dismissible fade show shadow-lg border-0 d-flex align-items-center" role="alert" style="border-radius: 12px; padding: 12px 20px; margin-bottom: 0;">
                    <i class="fas ${iconClass} mr-2" style="font-size: 1.1rem;"></i>
                    <strong style="font-size: 0.85rem;">${message}</strong>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="padding: 10px 12px; line-height: 1;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            `;

            // Auto dismiss after 5 seconds
            setTimeout(() => {
                const alertEl = snackbar.querySelector('.alert');
                if (alertEl) {
                    $(alertEl).alert('close');
                }
            }, 5000);
        }

        // WhatsApp Gateway Simulation (Multi-Device)
        const waDeviceListView = document.getElementById('waDeviceListView');
        const waAddDeviceFormView = document.getElementById('waAddDeviceFormView');
        const waScanQrView = document.getElementById('waScanQrView');
        const waDeviceListContainer = document.getElementById('waDeviceListContainer');
        const waTotalDevicesBadge = document.getElementById('waTotalDevicesBadge');
        let localDevices = [];
        let qrTimerInterval = null;
        let qrTimeout = null;
        let activeQrDeviceId = null;

        // CSRF Token Setup for AJAX
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });

        function getDevices() {
            $.ajax({
                url: '/whatsapp-devices',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        localDevices = response.devices;
                        renderDeviceList();
                    }
                },
                error: function(err) {
                    console.error('Gagal mengambil daftar device:', err);
                }
            });
        }

        function renderDeviceList() {
            if (!waDeviceListContainer) return;

            if (waTotalDevicesBadge) {
                waTotalDevicesBadge.textContent = `${localDevices.length} Device`;
            }

            // Sembunyikan tombol tambah device jika sudah memiliki device
            const addDeviceBtn = document.getElementById('addDeviceBtn');
            if (addDeviceBtn) {
                if (localDevices.length >= 1) {
                    addDeviceBtn.style.setProperty('display', 'none', 'important');
                } else {
                    addDeviceBtn.style.setProperty('display', 'flex', 'important');
                }
            }
            
            if (localDevices.length === 0) {
                waDeviceListContainer.innerHTML = `
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="fab fa-whatsapp text-gray-300" style="font-size: 3.5rem;"></i>
                        </div>
                        <span class="text-gray-500 font-weight-bold d-block small">Belum Ada Device Terhubung</span>
                        <p class="text-muted small mt-1 px-4 mb-0">Tambahkan device Fonnte baru untuk mulai menggunakannya sebagai gateway blast.</p>
                    </div>
                `;
                return;
            }

            let html = '';
            localDevices.forEach(device => {
                const isOnline = device.status === 'connected';
                const statusColor = device.status === 'connected' ? 'success' : (device.status === 'waiting_scan' ? 'warning' : (device.status === 'failed' ? 'danger' : 'secondary'));
                const statusLabel = device.status === 'connected' ? 'Connected' : (device.status === 'waiting_scan' ? 'Waiting Scan' : (device.status === 'failed' ? 'Failed' : 'Disconnected'));
                const activeBorder = device.is_active ? 'border: 2px solid #4e73df; background: rgba(78, 115, 223, 0.03);' : 'border: 1px solid #e3e6f0;';
                const phoneText = device.phone ? device.phone : '-';

                html += `
                    <div class="p-3 mb-3 d-flex align-items-center justify-content-between shadow-sm" style="border-radius: 12px; transition: all 0.2s ease; ${activeBorder}">
                        <div class="d-flex align-items-center" style="max-width: 65%;">
                            <div class="mr-3 d-flex align-items-center justify-content-center position-relative" style="width: 42px; height: 42px; background: rgba(37, 211, 102, 0.1); border-radius: 50%; flex-shrink: 0;">
                                <i class="fab fa-whatsapp text-${statusColor}" style="font-size: 1.35rem;"></i>
                                ${device.is_active ? '<span class="position-absolute bg-primary border border-white rounded-circle" style="width: 12px; height: 12px; bottom: 0; right: 0; box-shadow: 0 0 5px #4e73df;"></span>' : ''}
                            </div>
                            <div style="overflow: hidden;">
                                <span class="font-weight-bold text-gray-900 d-block text-truncate" style="font-size: 0.85rem;">
                                    ${device.name}
                                </span>
                                <span class="text-muted d-block text-truncate" style="font-size: 0.7rem;">WA: ${phoneText}</span>
                                <span class="text-muted d-block text-truncate" style="font-size: 0.7rem;">Status: <span class="text-${statusColor} font-weight-bold">${statusLabel}</span></span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            ${!isOnline ? `
                                <button type="button" class="btn btn-sm btn-outline-success mr-2 font-weight-bold px-2.5 d-flex align-items-center" style="border-radius: 8px; font-size: 0.7rem; padding: 4px 8px;" onclick="startQrScan('${device.id}')">
                                    <i class="fas fa-qrcode mr-1"></i> Scan QR
                                </button>
                            ` : `
                                <button type="button" class="btn btn-sm btn-outline-secondary mr-2 font-weight-bold px-2.5 d-flex align-items-center" style="border-radius: 8px; font-size: 0.7rem; padding: 4px 8px;" onclick="disconnectDevice('${device.id}')">
                                    Putuskan
                                </button>
                            `}
                            
                            ${!device.is_active ? `
                                <button type="button" class="btn btn-sm btn-light mr-2 d-flex align-items-center justify-content-center" style="border-radius: 8px; width: 28px; height: 28px; padding: 0;" onclick="setActiveDevice('${device.id}')" title="Set Aktif">
                                    <i class="fas fa-check text-success" style="font-size: 0.8rem;"></i>
                                </button>
                            ` : ''}
                            
                            <button type="button" class="btn btn-sm text-danger d-flex align-items-center justify-content-center" style="border-radius: 8px; width: 28px; height: 28px; padding: 0; background: none; border: none;" onclick="deleteDevice('${device.id}')" title="Hapus Device">
                                <i class="fas fa-trash-alt" style="font-size: 0.8rem;"></i>
                            </button>
                        </div>
                    </div>
                `;
            });
            waDeviceListContainer.innerHTML = html;
        }

        window.toggleSwitchLabel = function(checkbox, labelId) {
            const label = document.getElementById(labelId);
            if (label) {
                label.textContent = checkbox.checked ? 'On' : 'Off';
            }
        };

        window.showAddDeviceForm = function() {
            if (localDevices.length >= 1) {
                showSnackbar('Anda hanya diperbolehkan menghubungkan maksimal 1 device WhatsApp.', 'warning');
                return;
            }
            if (waDeviceListView) waDeviceListView.classList.add('d-none');
            if (waAddDeviceFormView) waAddDeviceFormView.classList.remove('d-none');
        };

        window.openAddDeviceModal = function() {
            $('#waConnectModal').modal('show');
            window.showAddDeviceForm();
        };

        window.hideAddDeviceForm = function() {
            if (waAddDeviceFormView) waAddDeviceFormView.classList.add('d-none');
            if (waDeviceListView) waDeviceListView.classList.remove('d-none');
            
            // Reset fields
            document.getElementById('newDeviceName').value = '';
            document.getElementById('newDevicePhone').value = '';
            
            // Reset switches
            const chatbot = document.getElementById('newDeviceChatbot');
            const personal = document.getElementById('newDevicePersonal');
            const group = document.getElementById('newDeviceGroup');
            if (chatbot) { chatbot.checked = false; document.getElementById('chatbotStatus').textContent = 'Off'; }
            if (personal) { personal.checked = false; document.getElementById('personalStatus').textContent = 'Off'; }
            if (group) { group.checked = false; document.getElementById('groupStatus').textContent = 'Off'; }
        };

        window.saveNewDevice = function() {
            const name = document.getElementById('newDeviceName').value.trim();
            const phone = document.getElementById('newDevicePhone').value.trim();
            const chatbot = document.getElementById('newDeviceChatbot').checked;
            const personal = document.getElementById('newDevicePersonal').checked;
            const group = document.getElementById('newDeviceGroup').checked;

            if (!name || !phone) {
                showSnackbar('Please complete the form fields!', 'warning');
                return;
            }

            $.ajax({
                url: '/whatsapp-devices',
                type: 'POST',
                data: {
                    name: name,
                    phone: phone,
                    personal: personal ? 'true' : 'false',
                    group: group ? 'true' : 'false',
                    autoread: chatbot ? 'true' : 'false'
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        showSnackbar(`Device "${name}" created! Proceeding to scan...`, 'success');
                        window.hideAddDeviceForm();
                        getDevices();
                        // Auto transition to scan QR code
                        window.startQrScan(response.device.id);
                    } else {
                        showSnackbar(response.message || 'Gagal menambahkan device.', 'danger');
                    }
                },
                error: function(err) {
                    const msg = err.responseJSON && err.responseJSON.message ? err.responseJSON.message : 'Terjadi kesalahan sistem.';
                    showSnackbar(msg, 'danger');
                }
            });
        };

        window.deleteDevice = function(id) {
            if (!confirm('Apakah Anda yakin ingin menghapus device ini?')) return;

            $.ajax({
                url: `/whatsapp-devices/${id}`,
                type: 'DELETE',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        showSnackbar('Device berhasil dihapus.', 'info');
                        getDevices();
                    }
                },
                error: function(err) {
                    showSnackbar('Gagal menghapus device.', 'danger');
                }
            });
        };

        window.setActiveDevice = function(id) {
            $.ajax({
                url: `/whatsapp-devices/${id}/active`,
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        showSnackbar('Device aktif berhasil diubah.', 'success');
                        getDevices();
                    }
                },
                error: function(err) {
                    showSnackbar('Gagal mengubah device aktif.', 'danger');
                }
            });
        };

        window.disconnectDevice = function(id) {
            $.ajax({
                url: `/whatsapp-devices/${id}/disconnect`,
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        showSnackbar('Koneksi device terputus.', 'info');
                        getDevices();
                    }
                },
                error: function(err) {
                    showSnackbar('Gagal memutuskan koneksi.', 'danger');
                }
            });
        };

        window.startQrScan = function(id) {
    activeQrDeviceId = id;
    if (waDeviceListView) waDeviceListView.classList.add('d-none');
    if (waScanQrView) waScanQrView.classList.remove('d-none');

    const waQrCodeImg = document.getElementById('waQrCodeImg');
    if (waQrCodeImg) {
        waQrCodeImg.src = "data:image/svg+xml;utf8,...Loading QR Code...";

        $.ajax({
            url: `/whatsapp-devices/${id}/qr`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success && response.qr) {
                    waQrCodeImg.src = response.qr;
                } else if (response.already_connected) {
                    // Device sudah connected, tidak perlu QR
                    showSnackbar('Device sudah terhubung!', 'success');
                    window.hideQrScanView();
                    getDevices();
                } else {
                    showSnackbar(response.message || 'Gagal memuat QR Code.', 'danger');
                }
            },
            error: function(err) {
                const msg = err.responseJSON && err.responseJSON.message
                    ? err.responseJSON.message
                    : 'Gagal mengambil QR Code dari Fonnte.';
                showSnackbar(msg, 'danger');
            }
        });
    }

    // Countdown timer
    let timeLeft = 59;
    const waTimerSecs = document.getElementById('waTimerSecs');
    if (waTimerSecs) waTimerSecs.textContent = timeLeft;

    if (qrTimerInterval) clearInterval(qrTimerInterval);
    qrTimerInterval = setInterval(function() {
        timeLeft--;
        if (waTimerSecs) waTimerSecs.textContent = timeLeft;
        if (timeLeft <= 0) {
            clearInterval(qrTimerInterval);
            window.hideQrScanView();
            showSnackbar('Sesi QR Code berakhir. Silakan ulangi scan.', 'warning');
        }
    }, 1000);

    // Poll device status setiap 3 detik
    if (qrTimeout) clearInterval(qrTimeout);
    qrTimeout = setInterval(function() {
    $.ajax({
        url: `/whatsapp-devices/${id}/status`,
        type: 'GET',
        dataType: 'json',
        success: function(res) {
            if (res.success && res.status === 'connected') {
                clearInterval(qrTimeout);
                clearInterval(qrTimerInterval);
                showSnackbar('WhatsApp berhasil terhubung!', 'success');
                window.hideQrScanView();
                getDevices();
            } else if (res.already_connected) {
                clearInterval(qrTimeout);
                clearInterval(qrTimerInterval);
                showSnackbar('Device sudah terhubung.', 'info');
                window.hideQrScanView();
                getDevices();
            }
            // kalau belum connected, polling lanjut seperti biasa
        },
        error: function(xhr) {
            if (xhr.status === 404) {
                clearInterval(qrTimerInterval);
                clearInterval(qrTimeout);
                window.hideQrScanView();
            } else {
                // ✅ Tambahan: log error tapi JANGAN hentikan polling
                // supaya kalau cuma gagal sesaat (timeout ke Fonnte), masih bisa coba lagi 3 detik kemudian
                console.warn('Gagal cek status (akan dicoba lagi):', xhr.status, xhr.responseJSON);
            }
        }
    });
}, 6000);
};

window.hideQrScanView = function() {
    if (qrTimerInterval) clearInterval(qrTimerInterval);
    if (qrTimeout) clearInterval(qrTimeout);
    if (waScanQrView) waScanQrView.classList.add('d-none');
    if (waDeviceListView) waDeviceListView.classList.remove('d-none');
    activeQrDeviceId = null;
};

        // Initialize rendering
        if (waDeviceListContainer) {
            getDevices();
        }
    });
</script>
@endif
@endif
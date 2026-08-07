<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\HargaController;
use App\Http\Controllers\PesanController;
use App\Http\Controllers\TopUpController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\KontentController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DataUserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\BroadcastController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\Auth\LoginController as AuthLoginController;
use App\Http\Controllers\WhatsappDeviceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\InboxController;
use App\Http\Controllers\FonnteWebhookController;
use App\Http\Controllers\WithdrawController;

// Landing Page
Route::get('/', [HomeController::class, 'index'])->name('landingpage')->middleware('guest');

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Home Route (redirect based on user role)
Route::get('/home', [HomeController::class, 'home'])->name('home')->middleware('auth');
Route::get('/reset', [HomeController::class, 'reset'])->name('reset');
Route::post('/reset-password', [HomeController::class, 'updatePassword'])
    ->name('reset.password');
    
// Dashboard Routes (grouped by role)
Route::middleware(['web', 'auth'])->group(function () {
    Route::prefix('superadmin')->middleware('check.role:superadmin')->group(function () {
        Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('superadmin.dashboard');
        Route::get('/pengguna', [PenggunaController::class, 'pengguna'])->name('superadmin.pengguna');
        Route::get('/pendapatan', [TransaksiController::class, 'index'])
        ->name('superadmin.pendapatan');});
    Route::middleware(['auth'])->group(function () {
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    });

    Route::prefix('admin')->middleware('check.role:admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        //form komisi
        Route::get('/komisi/harga/create', [HargaController::class, 'edit'])->name('komisi.harga.create');
        Route::patch('/komisi/harga/', [HargaController::class, 'store'])->name('komisi.harga.update');
        //kategori
        Route::prefix('admin/komisi/kategori')->name('admin.komisi.kategori.')->group(function () {
            Route::get('/index', [KategoriController::class, 'index'])->name('index');
            Route::get('/create', [KategoriController::class, 'create'])->name('create');
            Route::post('/', [KategoriController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [KategoriController::class, 'edit'])->name('edit');
            Route::put('/update/{kategori}', [KategoriController::class, 'update'])->name('update');
            Route::delete('/{id}', [KategoriController::class, 'destroy'])->name('destroy');
        });
        //Data User
        Route::get('/DataUser', [DataUserController::class, 'create'])->name('DataUser');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        //kontent
        Route::get('/kontent', [KontentController::class, 'index'])->name('kontent');
        Route::post('/kontent', [KontentController::class, 'store'])->name('kontent.store');
        Route::delete('/kontent/{id}', [KontentController::class, 'destroy'])->name('kontent.destroy');
        //tabel user
        Route::get('/dashboard', [UserController::class, 'index'])->name('admin.dashboard');
        Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
        Route::get('/admin/edit/{id}', [UserController::class, 'edit'])->name('admin.edit');
        Route::delete('/admin/{user}', [UserController::class, 'destroy'])->name('admin.destroy');
        Route::put('/user/update/{id}', [AdminController::class, 'update'])->name('admin.user.update'); // Updated name
        Route::get('/user/{id}', [UserController::class, 'tampil'])->name('user.profile');
        Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
    });
    Route::prefix('agent')->middleware('check.role:agent')->group(function () {
        Route::get('/dashboard', [AgentController::class, 'showBalance'])->name('agent.dashboard');
        Route::get('/form', [AgentController::class, 'form'])->name('agent.form.create');
        Route::get('/pesan', [AgentController::class, 'pesan'])->name('agent.pesan');
        Route::get('/order', [AgentController::class, 'order'])->name('agent.orders');
        Route::get('/mitra/index', [AgentController::class, 'index'])->name('mitra.index');
        Route::get('/agent.transaksi', [AgentController::class, 'transaksi'])->name('agent.transaksi');
        Route::get('/topup', [AgentController::class, 'topups'])->name('agent.topup');
        Route::get('/komisi', [AgentController::class, 'komisi'])->name('agent.komisi');
        Route::post('/withdraw', [WithdrawController::class, 'store'])
        ->name('agent.withdraw');


        Route::prefix('agent/mitra')->name('agent.mitra.')->group(function () {
            Route::get('/index', [MitraController::class, 'index'])->name('index');
            Route::get('/create', [MitraController::class, 'create'])->name('create');
            Route::post('/agents', [MitraController::class, 'store'])->name('store');
            Route::get('/agents/edit/{id}', [MitraController::class, 'edit'])->name('agents.edit');
            Route::put('/user/{id}', [MitraController::class, 'update'])->name('user.update');
            Route::get('/order', [MitraController::class, 'order'])->name('order');
            Route::delete('/{id}', [MitraController::class, 'destroy'])
                ->name('destroy');
            });
        });
    Route::prefix('client')->middleware('check.role:client')->group(function () {
        //terkirim
        Route::get('/pesan', [ClientController::class, 'pesan'])->name('pesan');
        Route::get('/pesan', [PesanController::class, 'tampilan'])->name('pesan');
        //transaksi
        Route::get('/client.transaksi', [ClientController::class, 'transaksi'])->name('client.transaksi');
        Route::get('/topup', [ClientController::class, 'topup'])->name('client.topup');
        //message
        Route::middleware(['auth', 'role:agent,client'])->group(function () {
            Route::get('/form/create', [MessageController::class, 'create'])->name('form.create');
            Route::post('/messages', [MessageController::class, 'store'])->name('form.store');
        });
        Route::get('/messages/{user_id}', [MessageController::class, 'getMessages'])->name('messages.get');
        //qr
        Route::get('/whatsapp-qr', [ClientController::class, 'whatsapp'])->name('whatsapp-qr');
        //transaksi
        Route::get('/transaksi', [ClientController::class, 'transaksi'])->name('transaksi');
        //dashboard
        Route::get('/dashboard', [ClientController::class, 'awal'])->name('client.dashboard');
        Route::get('/dashbaord', [ClientController::class, 'back'])->name('dashboard.back');
        Route::get('/dashbaord', [ClientController::class, 'clientBalance'])->name('dashboard.clientBalance');
        Route::get('/dashbaord', [ClientController::class, 'client'])->name('dashboard.client');
    });
    //form Topup
    Route::middleware(['auth', 'role:agent,client'])->group(function () {

        Route::post('/topups/store', [TopUpController::class, 'store'])
            ->name('topups.store');

        Route::get('/topups', [TopUpController::class, 'index'])
            ->name('topups.index');

        Route::get('/topups/balance', [TopUpController::class, 'getBalance'])
            ->name('topups.balance');

        // Called from Snap onSuccess callback to atomically confirm & update balance
        Route::post('/topups/confirm-success', [TopUpController::class, 'confirmSuccess'])
            ->name('topups.confirm');
    });
    //broadcast
    Route::middleware(['auth', 'role:agent,client'])->group(function () {
        Route::get('/broadcast/realtime', [BroadcastController::class, 'realtime'])
            ->name('broadcast.realtime');

        Route::get('/broadcast/terjadwal', [BroadcastController::class, 'terjadwal'])
            ->name('broadcast.terjadwal');
    });
    //Pesan
    Route::middleware(['auth', 'role:agent,client'])->group(function () {
        Route::get('/form/create', [MessageController::class, 'create'])
            ->name('form.create');

        Route::post('/messages', [MessageController::class, 'store'])
            ->name('form.store');
    });
    Route::middleware(['auth', 'role:agent,client'])->group(function () {

        // halaman topup agent
        Route::get('/agent/topup', [TopUpController::class, 'indexAgent'])
            ->name('agent.topup');

        // halaman topup client
        Route::get('/client/topup', [TopUpController::class, 'indexClient'])
            ->name('client.topup');
    });

    Route::middleware(['auth', 'role:agent,client'])->group(function () {
        Route::post('/orders/store', [OrdersController::class, 'store'])
            ->name('orders.store');
    });

    // WhatsApp Devices (Fonnte)
    Route::middleware(['auth', 'role:agent,client'])->prefix('whatsapp-devices')->name('whatsapp-devices.')->group(function () {
        Route::get('/', [WhatsappDeviceController::class, 'index'])->name('index');
        Route::post('/', [WhatsappDeviceController::class, 'store'])->name('store');
        Route::get('/{id}/qr', [WhatsappDeviceController::class, 'getQr'])->name('qr');
        Route::get('/{id}/status', [WhatsappDeviceController::class, 'checkStatus'])->name('status');
        Route::post('/{id}/active', [WhatsappDeviceController::class, 'setActive'])->name('set-active');
        Route::post('/{id}/disconnect', [WhatsappDeviceController::class, 'disconnect'])->name('disconnect');
        Route::delete('/{id}', [WhatsappDeviceController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/simulate-connected', [WhatsappDeviceController::class, 'simulateConnected'])->name('simulate-connected');
    });

    // Contact Routes
    Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::post('/contacts', [ContactController::class, 'store'])->name('contacts.store');
    Route::put('/contacts/{contact}', [ContactController::class, 'update'])->name('contacts.update');
    Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');

    // Inbox Routes
    Route::get('/inbox', [InboxController::class, 'index'])->name('inbox.index');
    Route::get('/inbox/{conversation}', [InboxController::class, 'show'])->name('inbox.show');
    Route::post('/inbox/send', [InboxController::class, 'sendMessage'])->name('inbox.send');
});

Route::post('/midtrans/notification', [TopUpController::class, 'handleNotification'])->name('midtrans.notification');
Route::post('/webhook/midtrans/payout', [App\Http\Controllers\MidtransWebhookController::class, 'handlePayoutNotification'])
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class])
    ->name('midtrans.payout.webhook');
    

// Fonnte Incoming Message Webhook
Route::post('/webhook/fonnte', [FonnteWebhookController::class, 'handle'])->name('webhook.fonnte');

@extends('layouts.app')

@section('title', 'BLASTMU - Chat Pesan')
@section('page_title', 'WhatsApp Chat')

@section('content')
<!-- Import modern font -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
    
    /* Apply font to container */
    .chat-layout-wrapper {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
</style>

<div class="container-fluid px-0 chat-layout-wrapper">
    @if(!$hasDevice)
        <!-- WARNING STATE: NO DEVICE CONNECTED -->
        <div class="card shadow-lg border-0 mx-auto text-center p-5 mt-5" style="border-radius: 20px; max-width: 600px;">
            <div class="d-flex align-items-center justify-content-center mx-auto mb-4 bg-gradient-warning text-white rounded-circle shadow-sm" style="width: 90px; height: 90px; background: linear-gradient(135deg, #f6c23e 0%, #f4b619 100%);">
                <i class="fas fa-exclamation-triangle" style="font-size: 2.8rem;"></i>
            </div>
            <h4 class="font-weight-bold text-gray-900 mb-2">WhatsApp Belum Terhubung</h4>
            <p class="text-muted mb-4" style="font-size: 0.95rem; line-height: 1.6;">
                Anda belum menghubungkan WhatsApp. Silakan tambahkan dan hubungkan device terlebih dahulu di menu WhatsApp Devices.
            </p>
            <div class="d-flex justify-content-center">
                <button type="button" onclick="openAddDeviceModal()" class="btn btn-primary font-weight-bold px-4 py-2.5 shadow-sm" style="border-radius: 10px; background-color: #4e73df; border: none;">
                    <i class="fab fa-whatsapp mr-2" style="font-size: 1.1rem;"></i>
                    Hubungkan WhatsApp Sekarang
                </button>
            </div>
        </div>
    @else
        <!-- NORMAL CHAT LAYOUT -->
        <div class="row no-gutters chat-layout-container shadow-lg" id="chatLayoutContainer">
            
            <!-- SIDEBAR: CONTACT LIST -->
            <div class="col-lg-4 col-md-5 chat-sidebar d-flex flex-column bg-white">
                <!-- Sidebar Header -->
                <div class="sidebar-header p-3 d-flex align-items-center justify-content-between border-bottom">
                    <div class="d-flex align-items-center">
                        <div class="user-avatar-placeholder mr-3 bg-gradient-primary">
                            <i class="fas fa-user text-white"></i>
                        </div>
                        <div style="overflow: hidden; max-width: 150px;">
                            <h6 class="font-weight-bold text-gray-900 mb-0 text-truncate" style="font-size: 0.92rem; letter-spacing: -0.2px;">{{ Auth::user()->name }}</h6>
                            <span class="badge badge-pill badge-client font-weight-bold text-truncate" style="background-color: rgba(78, 115, 223, 0.08); color: #4e73df;">
                                <span class="online-indicator" style="background-color: #4e73df; box-shadow: 0 0 4px #4e73df;"></span> Client ({{ $device->name }})
                            </span>
                        </div>
                    </div>
                    <!-- Action Buttons -->
                    <div class="dropdown no-arrow">
                        <button class="btn btn-link text-gray-500 hover-btn" id="sidebarMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="outline: none; border: none; background: transparent;">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right shadow border-0 rounded-lg animated--fade-in" aria-labelledby="sidebarMenu">
                            <a class="dropdown-item py-2" href="#" onclick="showAddContactModal()"><i class="fas fa-plus-circle mr-2 text-success"></i>Tambah Kontak</a>
                        </div>
                    </div>
                </div>

                <!-- Add / Search Contact Input -->
                <div class="px-3 py-3 bg-white border-bottom">
                    <div class="search-bar-container">
                        <span class="search-bar-icon">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" id="contactSearchInput" class="search-bar-input" placeholder="Cari nomor atau nama..." onkeyup="filterContacts()">
                        <button class="btn-search-add" type="button" onclick="showAddContactModal()" title="Tambah Kontak Baru">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>

                <!-- Contact List Items -->
                <div class="contact-list flex-grow-1 px-3 py-2" id="contactListContainer">
                    @forelse($conversations as $conv)
                        @php
                            $initials = collect(explode(' ', $conv->contact->name))->map(fn($n) => $n[0] ?? '')->take(2)->join('');
                            $initials = strtoupper(substr($initials, 0, 2)) ?: 'C';
                        @endphp
                        <div class="contact-item p-3 d-flex align-items-center justify-content-between" id="conv-item-{{ $conv->id }}" onclick="selectConversation({{ $conv->id }})">
                            <div class="d-flex align-items-center" style="max-width: 80%;">
                                <div class="contact-avatar mr-3 bg-gradient-success">
                                    {{ $initials }}
                                </div>
                                <div style="overflow: hidden;">
                                    <h6 class="font-weight-bold text-gray-900 mb-1 text-truncate" style="font-size: 0.88rem; letter-spacing: -0.15px;">{{ $conv->contact->name }}</h6>
                                    <span class="text-muted d-block text-truncate small" style="font-size: 0.76rem;" id="conv-last-msg-{{ $conv->id }}">
                                        {{ $conv->last_message ?: 'Belum ada obrolan.' }}
                                    </span>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0 ml-2">
                                <span class="text-muted small d-block mb-1" style="font-size: 0.70rem;" id="conv-last-time-{{ $conv->id }}">
                                    {{ $conv->last_message_at ? $conv->last_message_at->format('H:i') : '' }}
                                </span>
                                <span class="badge badge-success badge-pill font-weight-bold {{ $conv->unread_count > 0 ? '' : 'd-none' }}" id="conv-unread-{{ $conv->id }}" style="font-size: 0.65rem; background-color: #0d9488;">
                                    {{ $conv->unread_count }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted">
                            <i class="far fa-comments fa-2x d-block mb-3 text-gray-300"></i>
                            <span class="small font-weight-bold">Belum ada obrolan aktif</span>
                            <button type="button" class="btn btn-sm btn-outline-success mt-3" onclick="showAddContactModal()" style="border-color: #00a884; color: #00a884;">Mulai Chat Baru</button>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- MAIN CHAT AREA -->
            <div class="col-lg-8 col-md-7 chat-area d-flex flex-column" id="chatAreaContainer">
                <!-- DEFAULT EMPTY STATE -->
                <div class="chat-empty-state d-flex flex-column align-items-center justify-content-center flex-grow-1 text-center p-5" id="chatEmptyState">
                    <div class="chat-logo-intro mb-4 bg-white d-flex align-items-center justify-content-center rounded-circle shadow-md">
                        <i class="fas fa-comments text-success" style="font-size: 2.5rem; color: #00a884;"></i>
                    </div>
                    <h5 class="font-weight-bold text-gray-900" style="letter-spacing: -0.3px;">Kotak Masuk Chat</h5>
                    <p class="text-muted max-width-350" style="font-size: 0.85rem; line-height: 1.5;">
                        Silakan pilih salah satu kontak di menu samping untuk memuat riwayat obrolan atau mengirimkan pesan langsung.
                    </p>
                    <div class="mt-3 text-muted-light small">
                        <i class="fas fa-shield-alt text-success mr-1"></i> Terhubung aman dengan Fonnte WhatsApp Gateway
                    </div>
                </div>

                <!-- ACTIVE CHAT VIEW -->
                <div class="chat-active-view flex-column flex-grow-1" id="chatActiveView" style="display: none;">
                    <!-- Chat Header -->
                    <div class="chat-header p-3 d-flex align-items-center justify-content-between bg-white border-bottom">
                        <div class="d-flex align-items-center">
                            <button class="btn btn-link text-gray-600 p-0 mr-3 d-md-none hover-btn" onclick="backToContactList()" title="Kembali" style="font-size: 1.1rem; width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; outline: none; border: none; background: transparent;">
                                <i class="fas fa-arrow-left"></i>
                            </button>
                            <div class="contact-avatar mr-3 d-flex align-items-center justify-content-center bg-gradient-success text-white font-weight-bold" id="chatActiveAvatar">
                                C
                            </div>
                            <div>
                                <h6 class="font-weight-bold text-gray-900 mb-0" style="font-size: 0.95rem; letter-spacing: -0.2px;" id="chatActiveName">-</h6>
                                <span class="text-muted small d-flex align-items-center" style="font-size: 0.75rem;">
                                    <span class="active-dot mr-1"></span> <span id="chatActivePhone">-</span>
                                </span>
                            </div>
                        </div>
                        <!-- Header Actions -->
                        <div class="d-flex align-items-center">
                            <span class="badge badge-pill badge-device mr-3">
                                <i class="fas fa-plug mr-1 text-success"></i> Terhubung
                            </span>
                        </div>
                    </div>

                    <!-- Chat Body (Messages Pane) -->
                    <div class="chat-body p-4 flex-grow-1" id="chatMessagesContainer">
                        <!-- Dynamic message bubbles by JS -->
                    </div>

                    <!-- Chat Footer (Input Area) -->
                    <div class="chat-footer p-3 bg-white border-top">
                        <form id="chatForm" onsubmit="handleSendMessage(event)">
                            <div class="chat-input-container">
                                <input type="text" id="chatMessageInput" class="chat-input-field" placeholder="Ketik pesan Anda di sini..." autocomplete="off">
                                <button class="btn-send" type="submit" id="chatSendBtn" title="Kirim Pesan">
                                    <i class="fas fa-paper-plane text-white"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    @endif
</div>

@if($hasDevice)
<!-- MODAL: ADD CONTACT -->
<div class="modal fade" id="addContactModal" tabindex="-1" role="dialog" aria-labelledby="addContactModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-content-modern border-0">
            <div class="modal-header bg-gradient-success text-white py-3">
                <h5 class="modal-title font-weight-bold d-flex align-items-center" id="addContactModalLabel" style="font-size: 1.05rem;">
                    <i class="fas fa-user-plus mr-2"></i>
                    <span>Tambah Kontak Baru</span>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.8; outline: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addContactForm" onsubmit="handleAddContact(event)">
                <div class="modal-body p-4">
                    <!-- Contact Name -->
                    <div class="form-group mb-3">
                        <label for="newContactName" class="text-gray-800 font-weight-bold mb-2 small">NAMA KONTAK</label>
                        <div class="input-group search-bar-container border-0 bg-light rounded-lg px-2" style="height: 42px;">
                            <div class="input-group-prepend align-self-center">
                                <span class="bg-transparent border-0 text-gray-500 px-2">
                                    <i class="far fa-user"></i>
                                </span>
                            </div>
                            <input type="text" class="form-control bg-transparent border-0 font-weight-bold text-dark" id="newContactName" placeholder="Contoh: Budi Santoso" style="font-size: 0.88rem; height: 38px; outline: none; box-shadow: none;" required>
                        </div>
                    </div>

                    <!-- Contact Phone / Target -->
                    <div class="form-group mb-3">
                        <label for="newContactPhone" class="text-gray-800 font-weight-bold mb-2 small">NOMOR TELEPON</label>
                        <div class="input-group search-bar-container border-0 bg-light rounded-lg px-2" style="height: 42px;">
                            <div class="input-group-prepend align-self-center">
                                <span class="bg-transparent border-0 text-gray-500 px-2">
                                    <i class="fas fa-phone-alt"></i>
                                </span>
                            </div>
                            <input type="text" class="form-control bg-transparent border-0 font-weight-bold text-dark" id="newContactPhone" placeholder="Contoh: 08123456789 atau 628123456789" style="font-size: 0.88rem; height: 38px; outline: none; box-shadow: none;" required>
                        </div>
                        <small class="form-text text-muted-light mt-2" style="font-size: 0.75rem;">Sistem otomatis menormalkan ke format internasional (62...).</small>
                    </div>
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4 bg-light">
                    <button type="button" class="btn btn-light py-2 px-4 font-weight-bold text-gray-700" data-dismiss="modal" style="border-radius: 10px; font-size: 0.85rem; border: 1px solid #d1d3e2;">Batal</button>
                    <button type="submit" class="btn btn-success py-2 px-4 font-weight-bold text-white shadow-sm" style="border-radius: 10px; font-size: 0.85rem; background: #00a884; border: none;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<style>
    /* Overall layout */
    .chat-layout-container {
        height: calc(100vh - 165px);
        min-height: 520px;
        background-color: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid rgba(0, 0, 0, 0.06);
    }

    /* Sidebar list */
    .chat-sidebar {
        border-right: 1px solid rgba(0, 0, 0, 0.06);
        background-color: #ffffff;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .sidebar-header {
        background-color: #ffffff;
    }
    .user-avatar-placeholder {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .bg-gradient-primary {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
    }
    .online-indicator {
        display: inline-block;
        width: 6px;
        height: 6px;
        background-color: #00a884;
        border-radius: 50%;
        margin-right: 3px;
        box-shadow: 0 0 4px #00a884;
    }
    .badge-client {
        font-size: 0.68rem;
        padding: 4px 8px;
    }
    .hover-btn {
        border-radius: 50%;
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        transition: all 0.2s ease;
    }
    .hover-btn:hover {
        background-color: #f3f4f6;
        color: #1a1f36 !important;
    }

    /* Search bar pill style */
    .search-bar-container {
        height: 38px;
        background-color: #f1f5f9;
        border-radius: 9999px;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        padding: 2px 6px;
        transition: all 0.2s ease;
    }
    .search-bar-container:focus-within {
        background-color: #ffffff;
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15);
    }
    .search-bar-icon {
        color: #64748b;
        padding-left: 10px;
        padding-right: 6px;
        font-size: 0.85rem;
    }
    .search-bar-input {
        flex-grow: 1;
        border: none;
        background: transparent;
        outline: none;
        font-size: 0.85rem;
        font-weight: 500;
        color: #1e293b;
    }
    .search-bar-input::placeholder {
        color: #94a3b8;
    }
    .btn-search-add {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background-color: #0d9488;
        color: white;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .btn-search-add:hover {
        background-color: #0f766e;
        transform: scale(1.05);
    }

    /* Floating card contacts */
    .contact-list {
        overflow-y: auto;
        background-color: #ffffff;
    }
    .contact-item {
        cursor: pointer;
        transition: all 0.2s cubic-bezier(0.2, 0.8, 0.2, 1);
        border-radius: 12px;
        margin-bottom: 6px;
        border: 1px solid transparent;
        background-color: #ffffff;
    }
    .contact-item:hover {
        background-color: #f8fafc;
        border-color: rgba(0, 0, 0, 0.02);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }
    .contact-item.active {
        background-color: rgba(13, 148, 136, 0.06);
        border-color: rgba(13, 148, 136, 0.15);
    }
    .contact-avatar {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        font-size: 0.85rem;
        flex-shrink: 0;
        color: white;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06);
    }
    .bg-gradient-success {
        background: linear-gradient(135deg, #00a884 0%, #008f70 100%);
    }

    /* Chat Area */
    .chat-area {
        background-color: #f1f5f9;
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    /* Active view layouts */
    .chat-active-view {
        position: relative;
        z-index: 2;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .chat-header {
        z-index: 10;
    }
    .active-dot {
        display: inline-block;
        width: 6px;
        height: 6px;
        background-color: #25d366;
        border-radius: 50%;
    }
    .badge-device {
        background-color: rgba(0, 168, 132, 0.08);
        color: #00a884;
        font-size: 0.72rem;
        padding: 5px 10px;
        font-weight: 700;
    }

    /* Chat Body & Modern Message Bubbles */
    .chat-body {
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 12px;
        background-color: #f8fafc;
        scroll-behavior: smooth;
    }
    @keyframes messageFadeIn {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .message-bubble {
        max-width: 65%;
        padding: 10px 14px 8px 14px;
        font-size: 0.88rem;
        line-height: 1.45;
        position: relative;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        word-wrap: break-word;
        animation: messageFadeIn 0.25s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
    }
    .message-bubble.message-sent {
        background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%);
        color: #ffffff;
        align-self: flex-end;
        border-radius: 16px 16px 4px 16px;
        box-shadow: 0 3px 6px rgba(13, 148, 136, 0.15);
    }
    .message-bubble.message-received {
        background-color: #ffffff;
        color: #1e293b;
        align-self: flex-start;
        border-radius: 16px 16px 16px 4px;
        border: 1px solid rgba(0, 0, 0, 0.04);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    }
    .message-time {
        display: block;
        text-align: right;
        font-size: 0.68rem;
        margin-top: 5px;
        opacity: 0.8;
        user-select: none;
    }
    .message-sent .message-time {
        color: rgba(255, 255, 255, 0.85);
    }
    .message-received .message-time {
        color: #64748b;
    }
    .message-status {
        font-size: 0.7rem;
        margin-left: 4px;
    }
    .message-sent .message-status {
        color: #ffffff;
    }

    /* Input Pill Bar */
    .chat-footer {
        z-index: 10;
        background-color: #ffffff;
    }
    .chat-input-container {
        display: flex;
        align-items: center;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9999px;
        padding: 6px 12px;
        width: 100%;
        gap: 8px;
        transition: all 0.2s ease;
    }
    .chat-input-container:focus-within {
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15);
        background-color: #ffffff;
    }
    .btn-attach {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: transparent;
        border: none;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        flex-shrink: 0;
        outline: none;
    }
    .btn-attach:hover {
        background-color: #e2e8f0;
        color: #1e293b;
    }
    .chat-input-field {
        flex-grow: 1;
        border: none;
        background: transparent;
        outline: none;
        padding: 6px 4px;
        font-size: 0.9rem;
        font-weight: 500;
        color: #1e293b;
    }
    .chat-input-field::placeholder {
        color: #94a3b8;
    }
    .btn-send {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: #0d9488;
        border: none;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(13, 148, 136, 0.2);
        outline: none;
    }
    .btn-send:hover {
        background-color: #0f766e;
        transform: scale(1.05);
    }
    .btn-send:active {
        transform: scale(0.95);
    }

    /* Empty state */
    .chat-empty-state {
        background-color: #f8fafc;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .chat-logo-intro {
        width: 80px;
        height: 80px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        border: 1px solid rgba(0,0,0,0.02);
    }
    .text-muted-light {
        color: #94a3b8;
    }
    .max-width-350 {
        max-width: 350px;
    }

    /* Modal styling */
    .modal-content-modern {
        border-radius: 18px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    .bg-gradient-success {
        background: linear-gradient(135deg, #00a884 0%, #008f70 100%) !important;
    }

    /* Custom thin scrollbar */
    .contact-list::-webkit-scrollbar,
    .chat-body::-webkit-scrollbar {
        width: 5px;
    }
    .contact-list::-webkit-scrollbar-track,
    .chat-body::-webkit-scrollbar-track {
        background: transparent;
    }
    .contact-list::-webkit-scrollbar-thumb,
    .chat-body::-webkit-scrollbar-thumb {
        background: rgba(0, 0, 0, 0.08);
        border-radius: 10px;
    }
    .contact-list::-webkit-scrollbar-thumb:hover,
    .chat-body::-webkit-scrollbar-thumb:hover {
        background: rgba(0, 0, 0, 0.15);
    }

    /* Responsive toggling for mobile viewports */
    @media (max-width: 767.98px) {
        .chat-layout-container {
            height: calc(100vh - 120px);
            min-height: calc(100vh - 120px);
            border-radius: 0;
            border: none;
        }
        .chat-sidebar {
            width: 100% !important;
            max-width: 100% !important;
            flex: 0 0 100% !important;
            display: flex;
            height: 100%;
        }
        .chat-area {
            width: 100% !important;
            max-width: 100% !important;
            flex: 0 0 100% !important;
            display: none;
            height: 100%;
        }
        .chat-layout-container.contact-selected .chat-sidebar {
            display: none !important;
        }
        .chat-layout-container.contact-selected .chat-area {
            display: flex !important;
        }
        .chat-header {
            border-radius: 0 !important;
        }
        .chat-footer {
            border-radius: 0 !important;
        }
    }
</style>

@if($hasDevice)
<!-- JS FOR DYNAMIC INBOX AND WEBHOOK POLLING -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let activeConversationId = null;
        let pollingInterval = null;

        const chatEmptyState = document.getElementById('chatEmptyState');
        const chatActiveView = document.getElementById('chatActiveView');
        const chatActiveName = document.getElementById('chatActiveName');
        const chatActivePhone = document.getElementById('chatActivePhone');
        const chatActiveAvatar = document.getElementById('chatActiveAvatar');
        const chatMessagesContainer = document.getElementById('chatMessagesContainer');
        const chatMessageInput = document.getElementById('chatMessageInput');

        // Setup AJAX CSRF
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });

        // Select a conversation from sidebar
        window.selectConversation = function(id) {
            activeConversationId = id;

            // Highlight in list
            document.querySelectorAll('.contact-item').forEach(item => {
                item.classList.remove('active');
            });
            const selectedItem = document.getElementById(`conv-item-${id}`);
            if (selectedItem) {
                selectedItem.classList.add('active');
            }

            // Mobile toggles
            const layoutContainer = document.getElementById('chatLayoutContainer');
            if (layoutContainer) {
                layoutContainer.classList.add('contact-selected');
            }

            // Clear unread indicator
            const unreadBadge = document.getElementById(`conv-unread-${id}`);
            if (unreadBadge) {
                unreadBadge.classList.add('d-none');
                unreadBadge.textContent = '0';
            }

            // Fetch history from DB via AJAX
            $.ajax({
                url: `/inbox/${id}`,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        chatEmptyState.style.setProperty('display', 'none', 'important');
                        chatActiveView.style.setProperty('display', 'flex', 'important');

                        const conv = response.conversation;
                        chatActiveName.textContent = conv.contact.name;
                        chatActivePhone.textContent = `WA: ${conv.contact.phone}`;
                        chatActiveAvatar.textContent = conv.contact.name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();

                        renderConversationMessages(response.messages);
                        scrollToBottom();
                    } else {
                        showSnackbar('Gagal memuat pesan.', 'danger');
                    }
                },
                error: function() {
                    showSnackbar('Gagal memuat data chat.', 'danger');
                }
            });

            // Start live updates polling
            startMessagePolling(id);
        };

        // Render message bubbles in body
        function renderConversationMessages(messages) {
            chatMessagesContainer.innerHTML = '';
            if (messages.length === 0) {
                chatMessagesContainer.innerHTML = `
                    <div class="text-center py-5 text-muted small">
                        Belum ada riwayat pesan. Mulai kirim pesan pertama Anda!
                    </div>
                `;
                return;
            }

            messages.forEach(msg => {
                const bubble = document.createElement('div');
                bubble.className = `message-bubble ${msg.direction === 'outgoing' ? 'message-sent' : 'message-received'}`;

                let checkIcon = '';
                if (msg.direction === 'outgoing') {
                    const statusColor = msg.status === 'received' ? 'text-info' : (msg.status === 'sent' ? 'text-white' : 'text-muted');
                    const iconName = msg.status === 'failed' ? 'fa-exclamation-circle text-danger' : (msg.status === 'received' ? 'fa-check-double' : (msg.status === 'sent' ? 'fa-check-double' : 'fa-check'));
                    checkIcon = `<span class="message-status"><i class="fas ${iconName}" style="font-size: 0.7rem;"></i></span>`;
                }

                const date = new Date(msg.created_at);
                const timeStr = `${String(date.getHours()).padStart(2, '0')}:${String(date.getMinutes()).padStart(2, '0')}`;

                let attachmentHtml = '';
                if (msg.attachment_url) {
                    const url = msg.attachment_url;
                    const ext = url.split('.').pop().toLowerCase();
                    const isImg = ['png', 'jpg', 'jpeg', 'gif', 'webp'].includes(ext);
                    
                    if (isImg) {
                        attachmentHtml = `<a href="${url}" target="_blank"><img src="${url}" class="img-fluid rounded mb-2" style="max-height: 180px; object-fit: cover; display: block;" alt="Attachment"></a>`;
                    } else {
                        attachmentHtml = `<div class="mb-2"><a href="${url}" target="_blank" class="btn btn-sm btn-light border text-truncate d-inline-flex align-items-center" style="max-width: 100%; border-radius: 8px; font-weight: 600; font-size: 0.78rem; text-decoration: none;"><i class="fas fa-file-download mr-1.5 text-teal" style="font-size: 0.95rem;"></i>Unduh Berkas</a></div>`;
                    }
                }

                bubble.innerHTML = `
                    ${attachmentHtml}
                    ${escapeHtml(msg.message)}
                    <span class="message-time">
                        ${timeStr}
                        ${checkIcon}
                    </span>
                `;
                chatMessagesContainer.appendChild(bubble);
            });
        }

        function scrollToBottom() {
            chatMessagesContainer.scrollTop = chatMessagesContainer.scrollHeight;
        }

        // Webhook Live Polling
        function startMessagePolling(id) {
            if (pollingInterval) clearInterval(pollingInterval);
            pollingInterval = setInterval(function() {
                if (activeConversationId !== id) return;
                $.ajax({
                    url: `/inbox/${id}`,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success && activeConversationId === id) {
                            renderConversationMessages(response.messages);
                        }
                    }
                });
            }, 3000);
        }

        // Back button on mobile
        window.backToContactList = function() {
            activeConversationId = null;
            if (pollingInterval) clearInterval(pollingInterval);

            const layoutContainer = document.getElementById('chatLayoutContainer');
            if (layoutContainer) {
                layoutContainer.classList.remove('contact-selected');
            }

            chatEmptyState.style.setProperty('display', 'flex', 'important');
            chatActiveView.style.setProperty('display', 'none', 'important');

            document.querySelectorAll('.contact-item').forEach(item => {
                item.classList.remove('active');
            });
        };

        // Outgoing message form submit
        window.handleSendMessage = function(event) {
            event.preventDefault();
            if (!activeConversationId) return;

            const text = chatMessageInput.value.trim();
            if (!text) return;

            chatMessageInput.value = '';

            $.ajax({
                url: '/inbox/send',
                type: 'POST',
                data: {
                    conversation_id: activeConversationId,
                    contact_id: getActiveContactId(),
                    message: text
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        selectConversation(activeConversationId);
                        refreshConversationSidebar(activeConversationId, text, 'Saat ini');
                    } else {
                        showSnackbar(response.message || 'Gagal mengirim pesan.', 'danger');
                    }
                },
                error: function(err) {
                    const msg = err.responseJSON && err.responseJSON.message ? err.responseJSON.message : 'Terjadi kesalahan saat mengirim.';
                    showSnackbar(msg, 'danger');
                }
            });
        };

        function getActiveContactId() {
            const activeItem = document.querySelector('.contact-item.active');
            if (!activeItem) return null;
            return activeItem.id.replace('conv-item-', '');
        }

        function refreshConversationSidebar(convId, text, timeStr) {
            const lastMsgSpan = document.getElementById(`conv-last-msg-${convId}`);
            if (lastMsgSpan) lastMsgSpan.textContent = text;

            const lastTimeSpan = document.getElementById(`conv-last-time-${convId}`);
            if (lastTimeSpan) lastTimeSpan.textContent = timeStr;

            const convItem = document.getElementById(`conv-item-${convId}`);
            const listContainer = document.getElementById('contactListContainer');
            if (convItem && listContainer) {
                listContainer.insertBefore(convItem, listContainer.firstChild);
            }
        }

        // Add contact form submit (Dynamic via /inbox/send to automatically create contact and initialize chat)
        window.handleAddContact = function(event) {
            event.preventDefault();
            const name = document.getElementById('newContactName').value.trim();
            const phone = document.getElementById('newContactPhone').value.trim();

            if (!name || !phone) return;

            $('#addContactModal').modal('hide');

            $.ajax({
                url: '/inbox/send',
                type: 'POST',
                data: {
                    name: name,
                    phone: phone,
                    message: 'Halo, memulai obrolan baru via BLASTMU Gateway.'
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        showSnackbar(`Kontak "${name}" berhasil ditambahkan!`, 'success');
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    } else {
                        showSnackbar(response.message || 'Gagal menambahkan kontak.', 'danger');
                    }
                },
                error: function(err) {
                    const msg = err.responseJSON && err.responseJSON.message ? err.responseJSON.message : 'Gagal menambahkan kontak.';
                    showSnackbar(msg, 'danger');
                }
            });
        };

        window.showAddContactModal = function() {
            $('#addContactModal').modal('show');
        };

        // Filter search list
        window.filterContacts = function() {
            const query = document.getElementById('contactSearchInput').value.toLowerCase();
            const items = document.querySelectorAll('.contact-item');

            items.forEach(item => {
                const name = item.querySelector('h6').textContent.toLowerCase();
                const text = item.querySelector('.text-muted').textContent.toLowerCase();
                if (name.includes(query) || text.includes(query)) {
                    item.style.setProperty('display', 'flex', 'important');
                } else {
                    item.style.setProperty('display', 'none', 'important');
                }
            });
        };

        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, function(m) { return map[m]; });
        }

        window.showSnackbar = function(message, type = 'info') {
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

            setTimeout(() => {
                const alertEl = snackbar.querySelector('.alert');
                if (alertEl) {
                    $(alertEl).alert('close');
                }
            }, 4000);
        }
    });
</script>
@endif
@endsection
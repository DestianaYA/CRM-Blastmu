@extends('layouts.app')

@section('title', 'BLASTMU - Inbox Chat')
@section('page_title', 'Inbox WhatsApp')

@section('content')
<!-- Import modern font -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
    
    .inbox-wrapper {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
</style>

<div class="container-fluid px-0 inbox-wrapper">
    @if(!$hasDevice)
        <!-- WARNING STATE: NO DEVICE CONNECTED -->
        <div class="card shadow-lg border-0 mx-auto text-center p-5 mt-5" style="border-radius: 20px; max-width: 600px;">
            <div class="d-flex align-items-center justify-content-center mx-auto mb-4 bg-gradient-warning text-white rounded-circle shadow-sm" style="width: 90px; height: 90px; background: linear-gradient(135deg, #f6c23e 0%, #f4b619 100%);">
                <i class="fas fa-exclamation-triangle" style="font-size: 2.8rem;"></i>
            </div>
            <h4 class="font-weight-bold text-gray-900 mb-2">WhatsApp Belum Terhubung</h4>
            <p class="text-muted mb-4" style="font-size: 0.95rem; line-height: 1.6;">
                Anda belum menghubungkan WhatsApp. Silakan tambahkan device terlebih dahulu untuk mulai mengirim dan menerima pesan.
            </p>
            <div class="d-flex justify-content-center">
                <button type="button" onclick="openAddDeviceModal()" class="btn btn-primary font-weight-bold px-4 py-2.5 shadow-sm" style="border-radius: 10px; background-color: #4e73df; border: none;">
                    <i class="fab fa-whatsapp mr-2" style="font-size: 1.1rem;"></i>
                    Hubungkan WhatsApp Sekarang
                </button>
            </div>
        </div>
    @else
        <!-- NORMAL INBOX LAYOUT -->
        <div class="row no-gutters inbox-layout-container shadow-lg" id="inboxLayoutContainer">
            
            <!-- SIDEBAR: CONVERSATION LIST -->
            <div class="col-lg-4 col-md-5 inbox-sidebar d-flex flex-column bg-white">
                <!-- Sidebar Header -->
                <div class="sidebar-header p-3 d-flex align-items-center justify-content-between border-bottom">
                    <div class="d-flex align-items-center">
                        <div class="user-avatar-placeholder mr-3 bg-gradient-primary">
                            <i class="fas fa-user text-white"></i>
                        </div>
                        <div style="overflow: hidden; max-width: 150px;">
                            <h6 class="font-weight-bold text-gray-900 mb-0 text-truncate" style="font-size: 0.92rem; letter-spacing: -0.2px;">{{ Auth::user()->name }}</h6>
                            <span class="badge badge-pill badge-device-info text-truncate">
                                <span class="device-indicator bg-{{ $device->status === 'connected' ? 'success' : 'secondary' }}"></span>
                                {{ $device->name }}
                            </span>
                        </div>
                    </div>
                    <!-- Action Buttons -->
                    <div class="d-flex">
                        <button class="action-btn mr-1 text-teal" onclick="showNewChatModal()" title="Mulai Chat Baru">
                            <i class="fas fa-plus-circle"></i>
                        </button>
                        <div class="dropdown no-arrow">
                            <button class="btn btn-link text-gray-500 hover-btn" id="inboxSidebarMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="outline: none; border: none; background: transparent;">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right shadow border-0 rounded-lg animated--fade-in" aria-labelledby="inboxSidebarMenu">
                                <a class="dropdown-item py-2" href="#" data-toggle="modal" data-target="#waConnectModal"><i class="fab fa-whatsapp mr-2 text-success"></i>Tautkan Perangkat</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Search Conversation -->
                <div class="px-3 py-3 bg-white border-bottom">
                    <div class="search-bar-container">
                        <span class="search-bar-icon">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" id="convSearchInput" class="search-bar-input" placeholder="Cari percakapan..." onkeyup="filterConversations()">
                    </div>
                </div>

                <!-- Conversation Items -->
                <div class="conversation-list flex-grow-1 px-3 py-2" id="conversationListContainer">
                    @forelse($conversations as $conv)
                        @php
                            $initials = collect(explode(' ', $conv->contact->name))->map(fn($n) => $n[0] ?? '')->take(2)->join('');
                            $initials = strtoupper(substr($initials, 0, 2)) ?: 'C';
                        @endphp
                        <div class="conversation-item p-3 d-flex align-items-center justify-content-between mb-2" id="conv-item-{{ $conv->id }}" onclick="selectConversation({{ $conv->id }})">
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
                                <span class="text-muted small d-block mb-1" style="font-size: 0.68rem;" id="conv-last-time-{{ $conv->id }}">
                                    {{ $conv->last_message_at ? $conv->last_message_at->format('H:i') : '' }}
                                </span>
                                <span class="badge badge-teal badge-pill font-weight-bold {{ $conv->unread_count > 0 ? '' : 'd-none' }}" id="conv-unread-{{ $conv->id }}" style="font-size: 0.65rem;">
                                    {{ $conv->unread_count }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted">
                            <i class="far fa-comments fa-2x d-block mb-3 text-gray-300"></i>
                            <span class="small font-weight-bold">Belum ada obrolan aktif</span>
                            <button type="button" class="btn btn-sm btn-outline-teal mt-3" onclick="showNewChatModal()">Mulai Chat Baru</button>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- MAIN CHAT AREA -->
            <div class="col-lg-8 col-md-7 chat-area d-flex flex-column" id="chatAreaContainer">
                <!-- DEFAULT EMPTY STATE -->
                <div class="chat-empty-state d-flex flex-column align-items-center justify-content-center flex-grow-1 text-center p-5" id="chatEmptyState">
                    <div class="chat-logo-intro mb-4 bg-white d-flex align-items-center justify-content-center rounded-circle shadow-md">
                        <i class="fas fa-inbox text-teal" style="font-size: 2.5rem; color: #0d9488;"></i>
                    </div>
                    <h5 class="font-weight-bold text-gray-900" style="letter-spacing: -0.3px;">WhatsApp Inbox</h5>
                    <p class="text-muted max-width-350" style="font-size: 0.85rem; line-height: 1.5;">
                        Pilih kontak dari daftar di samping untuk membuka percakapan dan bertukar pesan secara realtime.
                    </p>
                    <div class="mt-3 text-muted-light small">
                        <i class="fas fa-lock text-success mr-1"></i> Terenkripsi aman menggunakan Fonnte API Gateway
                    </div>
                </div>

                <!-- ACTIVE CHAT VIEW -->
                <div class="chat-active-view flex-column flex-grow-1" id="chatActiveView" style="display: none;">
                    <!-- Chat Header -->
                    <div class="chat-header p-3 d-flex align-items-center justify-content-between bg-white border-bottom">
                        <div class="d-flex align-items-center">
                            <button class="btn btn-link text-gray-600 p-0 mr-3 d-md-none hover-btn" onclick="backToConversationList()" title="Kembali" style="font-size: 1.1rem; width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; outline: none; border: none; background: transparent;">
                                <i class="fas fa-arrow-left"></i>
                            </button>
                            <div class="contact-avatar mr-3 d-flex align-items-center justify-content-center bg-gradient-success text-white font-weight-bold" id="chatActiveAvatar">
                                -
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
                            <span class="badge badge-pill badge-device-connected mr-3" id="activeHeaderStatus">
                                <i class="fas fa-plug mr-1 text-success"></i> Terhubung
                            </span>
                        </div>
                    </div>

                    <!-- Chat Body (Messages Pane) -->
                    <div class="chat-body p-4 flex-grow-1" id="chatMessagesContainer">
                        <!-- Dynamic message bubbles -->
                    </div>

                    <!-- Chat Footer (Input Area) -->
                    <div class="chat-footer p-3 bg-white border-top">
                        <form id="chatForm" onsubmit="handleSendInboxMessage(event)">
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

<!-- MODAL: START NEW CHAT -->
<div class="modal fade" id="newChatModal" tabindex="-1" role="dialog" aria-labelledby="newChatModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-content-modern border-0">
            <div class="modal-header bg-gradient-teal text-white py-3">
                <h5 class="modal-title font-weight-bold d-flex align-items-center" id="newChatModalLabel" style="font-size: 1.05rem;">
                    <i class="fas fa-comments mr-2"></i>
                    <span>Mulai Chat Baru</span>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.8; outline: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <div class="modal-body p-4">
                <!-- Nav tabs -->
                <ul class="nav nav-pills nav-fill mb-3" id="newChatTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active font-weight-bold small" id="select-contact-tab" data-toggle="tab" href="#selectContactTab" role="tab" aria-selected="true" style="border-radius: 8px;">Pilih Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold small" id="direct-number-tab" data-toggle="tab" href="#directNumberTab" role="tab" aria-selected="false" style="border-radius: 8px;">Nomor Baru</a>
                    </li>
                </ul>
                
                <div class="tab-content mt-3">
                    <!-- Tab 1: Select Existing Contact -->
                    <div class="tab-pane fade show active" id="selectContactTab" role="tabpanel">
                        <div class="form-group mb-3">
                            <input type="text" id="contactSearchModal" class="form-control" placeholder="Cari nama kontak..." onkeyup="filterContactsModal()" style="border-radius: 8px; font-size: 0.88rem;">
                        </div>
                        <div class="contact-modal-list" id="contactModalList" style="max-height: 250px; overflow-y: auto;">
                            @forelse($contacts as $c)
                                <div class="contact-modal-item p-2.5 d-flex align-items-center mb-1" onclick="startChatWithContact({{ json_encode($c) }})">
                                    <div class="contact-avatar-sm mr-3 bg-teal">
                                        {{ strtoupper(substr($c->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <h6 class="font-weight-bold text-gray-900 mb-0 small">{{ $c->name }}</h6>
                                        <span class="text-muted small" style="font-size: 0.72rem;">{{ $c->phone }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4 text-muted small">
                                    Belum ada kontak terdaftar.
                                    <a href="{{ route('contacts.index') }}" class="d-block mt-2 font-weight-bold text-teal">Kelola Kontak</a>
                                </div>
                            @endforelse
                        </div>
                    </div>
                    
                    <!-- Tab 2: Direct Phone Number -->
                    <div class="tab-pane fade" id="directNumberTab" role="tabpanel">
                        <form onsubmit="handleStartDirectChat(event)">
                            <div class="form-group mb-3">
                                <label class="text-gray-700 font-weight-bold mb-2 small">NAMA KONTAK (OPSIONAL)</label>
                                <input type="text" id="directName" class="form-control" placeholder="Contoh: Budi Santoso" style="border-radius: 8px;">
                            </div>
                            <div class="form-group mb-3">
                                <label class="text-gray-700 font-weight-bold mb-2 small">NOMOR WHATSAPP</label>
                                <input type="text" id="directPhone" class="form-control" placeholder="Contoh: 08123456789 atau 628123456789" required style="border-radius: 8px;">
                            </div>
                            <button type="submit" class="btn btn-teal btn-block font-weight-bold py-2.5" style="border-radius: 10px;">Mulai Chat</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styling layout inbox */
    .inbox-layout-container {
        height: calc(100vh - 165px);
        min-height: 520px;
        background-color: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid rgba(0, 0, 0, 0.06);
    }
    
    .inbox-sidebar {
        border-right: 1px solid rgba(0, 0, 0, 0.06);
        background-color: #ffffff;
        height: 100%;
        display: flex;
        flex-direction: column;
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
    .device-indicator {
        display: inline-block;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        margin-right: 4px;
    }
    .badge-device-info {
        background-color: #f1f5f9;
        color: #475569;
        font-size: 0.65rem;
        padding: 4px 8px;
        display: inline-flex;
        align-items: center;
        border: 1px solid #e2e8f0;
        max-width: 120px;
    }
    .action-btn {
        background: none;
        border: none;
        outline: none;
        font-size: 1.3rem;
        color: #94a3b8;
        cursor: pointer;
        padding: 4px;
        transition: all 0.2s ease;
    }
    .action-btn:hover {
        color: #0d9488;
        transform: scale(1.05);
    }
    .text-teal {
        color: #0d9488 !important;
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

    /* Conversation Items list */
    .conversation-list {
        overflow-y: auto;
    }
    .conversation-item {
        cursor: pointer;
        transition: all 0.2s cubic-bezier(0.2, 0.8, 0.2, 1);
        border-radius: 12px;
        border: 1px solid transparent;
        background-color: #ffffff;
    }
    .conversation-item:hover {
        background-color: #f8fafc;
        border-color: rgba(0, 0, 0, 0.02);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }
    .conversation-item.active {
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
    .badge-teal {
        background-color: #0d9488;
        color: white;
    }

    /* Chat Area */
    .chat-area {
        background-color: #f1f5f9;
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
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
    .badge-device-connected {
        background-color: rgba(0, 168, 132, 0.08);
        color: #00a884;
        font-size: 0.72rem;
        padding: 5px 10px;
        font-weight: 700;
    }

    /* Message Bubbles list */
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

    /* Input Footer Container */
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

    /* Modal List contacts */
    .contact-modal-item {
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 1px solid transparent;
    }
    .contact-modal-item:hover {
        background-color: #f1f5f9;
        border-color: #e2e8f0;
    }
    .contact-avatar-sm {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: white;
        font-size: 0.8rem;
    }
    .bg-teal {
        background-color: #0d9488;
    }
    .btn-teal {
        background-color: #0d9488;
        color: white;
        border: none;
    }
    .btn-teal:hover {
        background-color: #0f766e;
        color: white;
    }

    /* Custom thin scrollbar */
    .conversation-list::-webkit-scrollbar,
    .chat-body::-webkit-scrollbar,
    .contact-modal-list::-webkit-scrollbar {
        width: 5px;
    }
    .conversation-list::-webkit-scrollbar-track,
    .chat-body::-webkit-scrollbar-track,
    .contact-modal-list::-webkit-scrollbar-track {
        background: transparent;
    }
    .conversation-list::-webkit-scrollbar-thumb,
    .chat-body::-webkit-scrollbar-thumb,
    .contact-modal-list::-webkit-scrollbar-thumb {
        background: rgba(0, 0, 0, 0.08);
        border-radius: 10px;
    }
    .conversation-list::-webkit-scrollbar-thumb:hover,
    .chat-body::-webkit-scrollbar-thumb:hover,
    .contact-modal-list::-webkit-scrollbar-thumb:hover {
        background: rgba(0, 0, 0, 0.15);
    }

    /* Responsive toggling for mobile viewports */
    @media (max-width: 767.98px) {
        .inbox-layout-container {
            height: calc(100vh - 120px);
            min-height: calc(100vh - 120px);
            border-radius: 0;
            border: none;
        }
        .inbox-sidebar {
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
        .inbox-layout-container.contact-selected .inbox-sidebar {
            display: none !important;
        }
        .inbox-layout-container.contact-selected .chat-area {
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
<!-- Webhook notification check / refresh script (if active conversation) -->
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

        // Setup AJAX requests CSRF token
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });

        // Toggles displaying a selected conversation
        window.selectConversation = function(id) {
            activeConversationId = id;

            // Highlight conversation in sidebar list
            document.querySelectorAll('.conversation-item').forEach(item => {
                item.classList.remove('active');
            });
            const selectedItem = document.getElementById(`conv-item-${id}`);
            if (selectedItem) {
                selectedItem.classList.add('active');
            }

            // Mobile view toggle class
            const layoutContainer = document.getElementById('inboxLayoutContainer');
            if (layoutContainer) {
                layoutContainer.classList.add('contact-selected');
            }

            // Remove unread count badge in sidebar view
            const unreadBadge = document.getElementById(`conv-unread-${id}`);
            if (unreadBadge) {
                unreadBadge.classList.add('d-none');
                unreadBadge.textContent = '0';
            }

            // Fetch details & messages via AJAX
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

                        // Render messages
                        renderConversationMessages(response.messages);
                        
                        // Scroll to bottom
                        scrollToBottom();
                    } else {
                        showSnackbar('Gagal memuat percakapan.', 'danger');
                    }
                },
                error: function() {
                    showSnackbar('Terjadi kesalahan memuat data percakapan.', 'danger');
                }
            });

            // Start polling for new messages every 3 seconds
            startMessagePolling(id);
        };

        // Render message bubbles in pane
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

                // Format time hh:mm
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

        // Poll messages dynamically for real-time conversation updates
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

        // Go back to list on mobile layout
        window.backToConversationList = function() {
            activeConversationId = null;
            if (pollingInterval) clearInterval(pollingInterval);

            const layoutContainer = document.getElementById('inboxLayoutContainer');
            if (layoutContainer) {
                layoutContainer.classList.remove('contact-selected');
            }

            chatEmptyState.style.setProperty('display', 'flex', 'important');
            chatActiveView.style.setProperty('display', 'none', 'important');

            document.querySelectorAll('.conversation-item').forEach(item => {
                item.classList.remove('active');
            });
        };

        // Handle sending outgoing message
        window.handleSendInboxMessage = function(event) {
            event.preventDefault();
            if (!activeConversationId) return;

            const text = chatMessageInput.value.trim();
            if (!text) return;

            chatMessageInput.value = '';

            // Post message via AJAX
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
                        // Immediately reload and scroll messages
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
            const activeItem = document.querySelector('.conversation-item.active');
            if (!activeItem) return null;
            // Get conversation contact id indirectly or via state
            return activeItem.id.replace('conv-item-', ''); // conversation_id
        }

        // Helper to update sidebar dynamically on message send
        function refreshConversationSidebar(convId, text, timeStr) {
            const lastMsgSpan = document.getElementById(`conv-last-msg-${convId}`);
            if (lastMsgSpan) lastMsgSpan.textContent = text;
            
            const lastTimeSpan = document.getElementById(`conv-last-time-${convId}`);
            if (lastTimeSpan) lastTimeSpan.textContent = timeStr;

            // Move conversation to top of sidebar
            const convItem = document.getElementById(`conv-item-${convId}`);
            const listContainer = document.getElementById('conversationListContainer');
            if (convItem && listContainer) {
                listContainer.insertBefore(convItem, listContainer.firstChild);
            }
        }

        // Direct number modal triggers
        window.showNewChatModal = function() {
            $('#newChatModal').modal('show');
        };

        window.startChatWithContact = function(contact) {
            $('#newChatModal').modal('hide');
            
            // Initiate a dummy send request or load/create conversation
            $.ajax({
                url: '/inbox/send',
                type: 'POST',
                data: {
                    contact_id: contact.id,
                    message: 'Membuka percakapan baru...'
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Reload page to draw conversation item or reload list
                        window.location.reload();
                    } else {
                        showSnackbar(response.message || 'Gagal memulai chat.', 'danger');
                    }
                },
                error: function(err) {
                    const msg = err.responseJSON && err.responseJSON.message ? err.responseJSON.message : 'Gagal memulai chat.';
                    showSnackbar(msg, 'danger');
                }
            });
        };

        window.handleStartDirectChat = function(event) {
            event.preventDefault();
            const phone = document.getElementById('directPhone').value.trim();
            const name = document.getElementById('directName').value.trim();

            if (!phone) return;

            $('#newChatModal').modal('hide');

            $.ajax({
                url: '/inbox/send',
                type: 'POST',
                data: {
                    phone: phone,
                    name: name,
                    message: 'Halo, memulai chat baru via BLASTMU Gateway.'
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        window.location.reload();
                    } else {
                        showSnackbar(response.message || 'Gagal memulai chat.', 'danger');
                    }
                },
                error: function(err) {
                    const msg = err.responseJSON && err.responseJSON.message ? err.responseJSON.message : 'Gagal memulai chat.';
                    showSnackbar(msg, 'danger');
                }
            });
        };

        // Filter active conversations
        window.filterConversations = function() {
            const query = document.getElementById('convSearchInput').value.toLowerCase();
            const items = document.querySelectorAll('.conversation-item');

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

        // Filter modal contact list
        window.filterContactsModal = function() {
            const query = document.getElementById('contactSearchModal').value.toLowerCase();
            const items = document.querySelectorAll('.contact-modal-item');

            items.forEach(item => {
                const name = item.querySelector('h6').textContent.toLowerCase();
                const phone = item.querySelector('span').textContent.toLowerCase();
                if (name.includes(query) || phone.includes(query)) {
                    item.style.setProperty('display', 'flex', 'important');
                } else {
                    item.style.setProperty('display', 'none', 'important');
                }
            });
        };

        // Escape HTML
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

        // Global Toast Notification Helper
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

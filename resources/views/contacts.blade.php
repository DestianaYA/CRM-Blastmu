@extends('layouts.app')

@section('title', 'BLASTMU - Manajemen Kontak')
@section('page_title', 'Manajemen Kontak')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
    
    .contacts-wrapper {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    .contacts-card {
        border-radius: 20px;
        border: 1px solid rgba(0, 0, 0, 0.05);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        background: #ffffff;
    }
    .contacts-table th {
        font-weight: 700;
        color: #475569;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
        padding: 16px;
    }
    .contacts-table td {
        padding: 16px;
        vertical-align: middle;
        font-size: 0.9rem;
        color: #1e293b;
        border-bottom: 1px solid #f1f5f9;
        font-weight: 500;
    }
    .contacts-table tr:last-child td {
        border-bottom: none;
    }
    .contact-badge {
        font-size: 0.75rem;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 20px;
        background-color: #f1f5f9;
        color: #475569;
        display: inline-block;
    }
    .bg-teal-light {
        background-color: rgba(13, 148, 136, 0.08);
        color: #0d9488;
    }
    .btn-teal {
        background-color: #0d9488;
        color: white;
        border: none;
        font-weight: 700;
        border-radius: 10px;
        transition: all 0.2s ease;
        padding: 10px 20px;
        font-size: 0.88rem;
    }
    .btn-teal:hover {
        background-color: #0f766e;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(13, 148, 136, 0.2);
    }
    .btn-teal:active {
        transform: translateY(0);
    }
    .contacts-search {
        height: 42px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        font-size: 0.9rem;
        padding-left: 40px;
        background-color: #f8fafc;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .contacts-search:focus {
        background-color: #ffffff;
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.12);
        outline: none;
    }
    .search-icon-wrapper {
        position: absolute;
        left: 15px;
        top: 13px;
        color: #94a3b8;
        font-size: 0.9rem;
        pointer-events: none;
    }
    .action-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        border: none;
    }
    .btn-edit {
        background-color: #eff6ff;
        color: #3b82f6;
    }
    .btn-edit:hover {
        background-color: #3b82f6;
        color: white;
    }
    .btn-delete {
        background-color: #fef2f2;
        color: #ef4444;
    }
    .btn-delete:hover {
        background-color: #ef4444;
        color: white;
    }
    .modal-content-modern {
        border-radius: 18px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        overflow: hidden;
        border: none;
    }
    .bg-gradient-teal {
        background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%) !important;
    }
</style>

<div class="container-fluid px-0 contacts-wrapper">
    <!-- Messages Notifications -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px; padding: 15px 20px;">
            <i class="fas fa-check-circle mr-2" style="font-size: 1.1rem;"></i>
            <strong>{{ session('success') }}</strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px; padding: 15px 20px;">
            <i class="fas fa-exclamation-triangle mr-2" style="font-size: 1.1rem;"></i>
            <strong>{{ session('error') }}</strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Controls Row -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-6 col-sm-12 mb-3 mb-md-0">
            <div class="position-relative">
                <span class="search-icon-wrapper">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" id="contactSearchTable" class="form-control contacts-search w-100" placeholder="Cari nama, nomor, atau label..." onkeyup="searchContactsTable()">
            </div>
        </div>
        <div class="col-md-6 col-sm-12 text-md-right text-left">
            <button type="button" class="btn btn-teal shadow-sm d-inline-flex align-items-center" data-toggle="modal" data-target="#addContactModal">
                <i class="fas fa-plus-circle mr-2" style="font-size: 1rem;"></i>
                <span>Tambah Kontak Baru</span>
            </button>
        </div>
    </div>

    <!-- Main Card -->
    <div class="card contacts-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table contacts-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 80px;">No</th>
                            <th>Nama</th>
                            <th>Nomor WhatsApp</th>
                            <th>Label</th>
                            <th class="text-right" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="contactTableBody">
                        @forelse($contacts as $index => $contact)
                            <tr class="contact-row">
                                <td>{{ $index + 1 }}</td>
                                <td class="font-weight-bold contact-name-cell">{{ $contact->name }}</td>
                                <td class="contact-phone-cell">{{ $contact->phone }}</td>
                                <td>
                                    <span class="contact-badge bg-teal-light contact-label-cell">
                                        {{ $contact->label ?: 'No Label' }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <button class="action-btn btn-edit mr-1" title="Edit Kontak" onclick="openEditModal({{ json_encode($contact) }})">
                                        <i class="fas fa-pen" style="font-size: 0.78rem;"></i>
                                    </button>
                                    <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kontak ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn btn-delete" title="Hapus Kontak">
                                            <i class="fas fa-trash-alt" style="font-size: 0.78rem;"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted font-weight-bold">
                                    <i class="far fa-address-book fa-3x d-block mb-3 text-gray-300"></i>
                                    Belum ada kontak terdaftar. Klik "Tambah Kontak Baru" untuk memulai!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: ADD CONTACT -->
<div class="modal fade" id="addContactModal" tabindex="-1" role="dialog" aria-labelledby="addContactModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-content-modern">
            <div class="modal-header bg-gradient-teal text-white py-3">
                <h5 class="modal-title font-weight-bold d-flex align-items-center" id="addContactModalLabel">
                    <i class="fas fa-user-plus mr-2"></i>
                    <span>Tambah Kontak Baru</span>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.8; outline: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('contacts.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4 bg-white">
                    <div class="form-group mb-3">
                        <label class="text-gray-700 font-weight-bold mb-2 small">NAMA LENGKAP</label>
                        <input type="text" name="name" class="form-control font-weight-bold text-dark" style="border-radius: 8px; padding: 1.2rem 1rem; border-color: #cbd5e1;" placeholder="Budi Santoso" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="text-gray-700 font-weight-bold mb-2 small">NOMOR WHATSAPP</label>
                        <input type="text" name="phone" class="form-control font-weight-bold text-dark" style="border-radius: 8px; padding: 1.2rem 1rem; border-color: #cbd5e1;" placeholder="Contoh: 08123456789 atau 628123456789" required>
                        <small class="form-text text-muted mt-2">Sistem otomatis menormalkan ke format internasional (62...).</small>
                    </div>
                    <div class="form-group mb-0">
                        <label class="text-gray-700 font-weight-bold mb-2 small">LABEL (OPSIONAL)</label>
                        <input type="text" name="label" class="form-control font-weight-bold text-dark" style="border-radius: 8px; padding: 1.2rem 1rem; border-color: #cbd5e1;" placeholder="Reseller, Agent, VIP, dll.">
                    </div>
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4 bg-light">
                    <button type="button" class="btn btn-light py-2 px-4 font-weight-bold text-gray-700" data-dismiss="modal" style="border-radius: 10px; font-size: 0.85rem; border: 1px solid #cbd5e1;">Batal</button>
                    <button type="submit" class="btn py-2 px-4 font-weight-bold text-white shadow-sm" style="border-radius: 10px; font-size: 0.85rem; background: #0d9488; border: none;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL: EDIT CONTACT -->
<div class="modal fade" id="editContactModal" tabindex="-1" role="dialog" aria-labelledby="editContactModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-content-modern">
            <div class="modal-header bg-gradient-teal text-white py-3">
                <h5 class="modal-title font-weight-bold d-flex align-items-center" id="editContactModalLabel">
                    <i class="fas fa-edit mr-2"></i>
                    <span>Edit Kontak</span>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.8; outline: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editContactForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4 bg-white">
                    <div class="form-group mb-3">
                        <label class="text-gray-700 font-weight-bold mb-2 small">NAMA LENGKAP</label>
                        <input type="text" name="name" id="editContactName" class="form-control font-weight-bold text-dark" style="border-radius: 8px; padding: 1.2rem 1rem; border-color: #cbd5e1;" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="text-gray-700 font-weight-bold mb-2 small">NOMOR WHATSAPP</label>
                        <input type="text" name="phone" id="editContactPhone" class="form-control font-weight-bold text-dark" style="border-radius: 8px; padding: 1.2rem 1rem; border-color: #cbd5e1;" required>
                        <small class="form-text text-muted mt-2">Sistem otomatis menormalkan ke format internasional (62...).</small>
                    </div>
                    <div class="form-group mb-0">
                        <label class="text-gray-700 font-weight-bold mb-2 small">LABEL (OPSIONAL)</label>
                        <input type="text" name="label" id="editContactLabel" class="form-control font-weight-bold text-dark" style="border-radius: 8px; padding: 1.2rem 1rem; border-color: #cbd5e1;">
                    </div>
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4 bg-light">
                    <button type="button" class="btn btn-light py-2 px-4 font-weight-bold text-gray-700" data-dismiss="modal" style="border-radius: 10px; font-size: 0.85rem; border: 1px solid #cbd5e1;">Batal</button>
                    <button type="submit" class="btn py-2 px-4 font-weight-bold text-white shadow-sm" style="border-radius: 10px; font-size: 0.85rem; background: #0d9488; border: none;">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function searchContactsTable() {
        const query = document.getElementById('contactSearchTable').value.toLowerCase();
        const rows = document.querySelectorAll('.contact-row');

        rows.forEach(row => {
            const name = row.querySelector('.contact-name-cell').textContent.toLowerCase();
            const phone = row.querySelector('.contact-phone-cell').textContent.toLowerCase();
            const label = row.querySelector('.contact-label-cell').textContent.toLowerCase();

            if (name.includes(query) || phone.includes(query) || label.includes(query)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function openEditModal(contact) {
        const form = document.getElementById('editContactForm');
        form.action = `/contacts/${contact.id}`;

        document.getElementById('editContactName').value = contact.name;
        document.getElementById('editContactPhone').value = contact.phone;
        document.getElementById('editContactLabel').value = contact.label || '';

        $('#editContactModal').modal('show');
    }
</script>
@endsection

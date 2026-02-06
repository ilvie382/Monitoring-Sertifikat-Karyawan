@extends('layouts.app')

@section('title', 'Master Bidang Pelatihan')
@section('content')
<div class="bidang-pelatihan-container">
    <!-- Main Title -->
    <h1 class="page-title">Master Bidang Pelatihan</h1>

    <!-- Success Message -->
    @if(session('success'))
    <div class="alert" role="alert">
        {{ session('success') }}
    </div>
    @endif

    <!-- Button Tambah -->
    <button class="btn-add" onclick="toggleForm()">
    <i class="fas fa-plus-circle"></i> Tambah Bidang Pelatihan</button>

    <!-- Form Input Penerbit Pelatihan -->
    <div id="formWrapper" class="form-wrapper hidden">
    <div class="content-card">
        <h2 class="content-title">Input Data Bidang Pelatihan</h2>
        <form action="{{ route('master.bidang_pelatihan.store') }}" method="POST" class="form-bidang1">
            @csrf
            <div class="form-bidang1-group">
                <label for="bidang" class="form-bidang1-label">Bidang Pelatihan</label>
                <input 
                    type="text" 
                    name="bidang_pelatihan" 
                    id="bidang_pelatihan"
                    class="form-bidang1-input" 
                    placeholder="Masukkan Bidang Pelatihan" 
                    required>
            </div>
            <div class="modal-actions">
            <button type="submit" class="btn1-primary-1">Simpan</button>
            </div>
        </form>
    </div>
    </div>

    <!-- Daftar Penerbit Pelatihan -->
    <div class="card shadow mb-4">
    <div class="content-card">
        <h2 class="content-title">Daftar Bidang Pelatihan</h2>
        <table class="table">
            <thead>
                <tr class="text-center">
                    <th>No</th>
                    <th>Bidang Pelatihan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bidang_pelatihans as $key => $bidang_pelatihan)
                <tr class="text-center">
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $bidang_pelatihan->bidang_pelatihan}}</td>
                    <td>
                        <button 
                            type="button"
                            class="btn-edit"
                            data-id="{{ $bidang_pelatihan->id }}"
                            data-bidang_pelatihan="{{ $bidang_pelatihan->bidang_pelatihan }}"
                            onclick="openEditModal(this)">
                            Edit
                        </button>

                        <form action="{{ route('master.bidang_pelatihan.destroy', $bidang_pelatihan->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-hapus" 
                            onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                            Hapus
                        </button>
                    </form> 
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">
                        Tidak ada data bidang pelatihan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Edit -->
<div id="editModal" class="modal" role="dialog" aria-hidden="true">
    <div class="modal-content">
        <h2 class="modal-title">Edit Data Bidang Pelatihan</h2>
        <form id="editForm" method="POST" class="form-bidang1">
            @csrf
            @method('PUT')
            <div class="form-bidang1-group">
                <label for="edit_bidang_pelatihan" class="form-bidang1-label">bidang pelatihan</label>
                <input 
                    type="text" 
                    id="edit_bidang_pelatihan" 
                    name="bidang_pelatihan"
                    class="form-bidang1-input" 
                    required>
            </div>
            <div class="modal-actions">
                <button type="submit" class="btn1-primary-1">Simpan</button>
                <button 
                    type="button" 
                    class="btn-cancel"
                    onclick="closeEditModal()">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.shadow{
    box-shadow:0 0.15rem 1.75rem 0 rgba(58,59,69,0.15) !important;
}

 .hidden {
    display: none;
}

/* Base Container */
.bidang-pelatihan-container {
    width: 90%;
    max-width: 1200px;
    margin: 2rem auto;
    padding: 0 1rem;
}

/* Headings */
.page-title {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 1.5rem;
    color: #2d3748;
}

.content-title {
    font-size: 1.25rem;
    font-weight: bold;
    margin-bottom: 1rem;
    color: #4a5568;
}

/* Alert */
.alert {
    background-color: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
    padding: 0.75rem 1.25rem;
    border-radius: 0.25rem;
    margin-bottom: 1rem;
}

/* Cards */
.content-card {
    background-color: white;
    border-radius: 0.5rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    padding: 1.5rem;
    margin-bottom: 1.5rem;
}

/* Forms */
.form-bidang1 {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.form-bidang1-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-bidang1-label {
    font-size: 0.875rem;
    color: #4a5568;
}

.form-bidang1-input {
    padding: 0.5rem;
    border: 1px solid #e2e8f0;
    border-radius: 0.25rem;
    width: 100%;
    font-size: 0.875rem;
}

/* Tombol Simpan */
.btn1-primary-1{
    background-color: #007bff;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    width: auto; 
    display: inline-block; 
}

.btn1-primary-1:hover {
    background-color: #0056b3;
}
.btn-add {
    background-color: #007bff;
    color: white;
    padding: 10px 20px;
    font-size: 1rem;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    margin-bottom: 1rem;
}

.btn-add:hover {
    background-color: #0056b3;
}

.btn-edit {
    background-color: #f6e05e;
    color: #744210;
    padding: 0.375rem 0.75rem;
    border: none;
    border-radius: 0.25rem;
    cursor: pointer;
}

.btn-edit:hover {
    background-color: #f6ad55;
}

.btn-hapus {
    background-color: #e53e3e;
    color: white;
    padding: 0.375rem 0.75rem;
    border: none;
    margin-top: 15px;
    border-radius: 0.25rem;
    cursor: pointer;
}

.btn-hapus:hover {
    background-color: #c53030;
}

.btn-cancel {
    background-color: #e53e3e;
    color: white;
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 0.25rem;
    cursor: pointer;
}

.btn-cancel:hover {
    background-color: #c53030;
}

/* Table */
.table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.875rem;
    margin-top: 1rem;
}

.table th, .table td {
    padding: 0.75rem;
    border: 2px solid #cbd5e0;
    text-align: center;
}

.table th {
    background-color: #d3e3ed;
    font-weight: bold;
}

.table tr:nth-child(even) {
    background-color:rgb(255, 255, 255);
}

.text-center {
    text-align: center;
}

.text-muted {
    color: #718096;
}

/* Modal */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 50;
    padding: 1rem;
    align-items: center;
    justify-content: center;
}

.modal.show {
    display: flex;
}

.modal-content {
    background-color: white;
    border-radius: 0.5rem;
    padding: 1.5rem;
    width: 100%;
    max-width: 32rem;
}

.modal-title {
    font-size: 1.25rem;
    font-weight: 500;
    margin-bottom: 1rem;
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 0.75rem;
    margin-top: 1.5rem;
}
</style>

<script>
function toggleForm() {
    const formWrapper = document.getElementById('formWrapper');
    if (formWrapper) {
        formWrapper.classList.toggle('hidden');
    }
}

function openEditModal(button) {
    const modal = document.getElementById('editModal');
    const form = document.getElementById('editForm');
    const input = document.getElementById('edit_bidang_pelatihan');
    
    const id = button.dataset.id;
    const bidang_pelatihan = button.dataset.bidang_pelatihan;
    
    form.action = `/bidang_pelatihan/${id}`;
    input.value = bidang_pelatihan;
    
    modal.classList.add('show');
}

function closeEditModal() {
    const modal = document.getElementById('editModal');
    modal.classList.remove('show');
}

// Hide alert after 3 seconds
document.addEventListener('DOMContentLoaded', () => {
    const alert = document.querySelector('.alert');
    if (alert) {
        setTimeout(() => {
            alert.style.display = 'none';
        }, 3000);
    }
});
</script>
</div>
@endsection
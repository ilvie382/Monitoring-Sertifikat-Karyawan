@extends('layouts.app') 

@section('title', 'Master Karyawan')
@section('content')
<div class="karyawan-container">
    
    <!-- Main Title -->
    @if(auth()->user()->role == 'admin')
        <h1 class="page-title">Master Karyawan</h1>
    @else
        <h1 class="page-title">Profil Saya</h1>
    @endif


    <!-- Success Message -->
    @if(session('success'))
    <div class="alert" role="alert">
        {{ session('success') }}
    </div>
    @endif

    <!-- Button Tambah -->
    @if(auth()->user()->role == 'admin' || $karyawans->isEmpty())
        <button class="btn-add" onclick="toggleForm()">
        <i class="fas fa-plus-circle"></i>Tambah Karyawan</button>
    @endif

    <!-- Form Input Karyawan -->
    <div id="formWrapper" class="form-wrapper hidden">
    <div class="content-card">
        <h2 class="content-title">Input Data Karyawan</h2>
        <form action="{{ route('master.karyawan.store') }}" method="POST" class="form-karyawan">
            @csrf
            <div class="form-group">
                <label for="nip" class="form-label">NPP</label>
                <input 
                    type="text" 
                    name="nip" 
                    id="nip"
                    class="form-input" 
                    placeholder="jika tidak ada (-)" 
                    required>
            </div>
            <div class="form-group">
                <label for="nama" class="form-label">Nama Karyawan</label>
                <input 
                    type="text" 
                    name="nama" 
                    id="nama"
                    class="form-input" 
                    placeholder="Masukkan Nama Karyawan" 
                    required>
            </div>
            <div class="form-group">
                <label for="bidang" class="form-label">Bidang </label>
                <select name="bidang" id="bidang" class="form-input" required>
                <option value="" disabled selected > Pilih Bidang </option>
                    @foreach($bidangs as $bidang)
                        <option value="{{ $bidang->id }}">{{ $bidang->nama_bidang }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="jabatan" class="form-label">Jabatan</label>
                <select name="jabatan" id="jabatan" class="form-input" required>
                <option value="" disabled selected> Pilih Jabatan </option>
                    @foreach($jabatans as $jabatan)
                        <option value="{{ $jabatan->id }}">{{ $jabatan->nama_jabatan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="pangkat" class="form-label">Portofolio</label>
                <select name="pangkat" id="pangkat" class="form-input" required>
                <option value="" disabled selected> Pilih Portofolio </option>
                    @foreach($pangkats as $pangkat)
                        <option value="{{ $pangkat->id }}">{{ $pangkat->nama_pangkat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="modal-actions">
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
    </div>

    <!-- Daftar Karyawan -->
    <div class="card shadow mb-4">
    <div class="content-card">
        <h2 class="content-title">Daftar Karyawan</h2>
        @if(Auth::user()->role == 'admin')
    <!-- Tampilan untuk Admin: Tabel -->
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr class="text-center">
                    <th>No</th>
                    <th>NPP</th>
                    <th>Nama</th>
                    <th>Bidang</th>
                    <th>Jabatan</th>
                    <th>Portofolio</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($karyawans as $key => $karyawan)
                    <tr class="text-center">
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $karyawan->nip }}</td>
                        <td>{{ $karyawan->nama }}</td>
                        <td>{{ $karyawan->bidang->nama_bidang }}</td>
                        <td>{{ $karyawan->jabatan->nama_jabatan }}</td>
                        <td>{{ $karyawan->pangkat->nama_pangkat }}</td>
                        <td>
                        <button 
                            class="btn-edit"
                            onclick="openEditModal(this)"
                            data-id="{{ $karyawan->id }}"
                            data-nip="{{ $karyawan->nip }}"
                            data-nama="{{ $karyawan->nama }}"
                            data-bidang="{{ $karyawan->bidang_id }}"
                            data-jabatan="{{ $karyawan->jabatan_id }}"
                            data-pangkat="{{ $karyawan->pangkat_id }}">
                            Edit
                        </button>

                            <form action="{{ route('master.karyawan.destroy', $karyawan->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-hapus">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center">Tidak ada data karyawan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @else
    <!-- Tampilan untuk User: Kartu -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 p-4">
        @forelse($karyawans as $karyawan)
            <div class="bg-white shadow-lg rounded-xl p-6 border border-gray-200 transition duration-300 transform hover:scale-105">
                <div class="text-center">
                    <h3 class="text-lg font-semibold text-gray-800">{{ $karyawan->nama }}</h3>
                    
                </div>
                <div class="mt-4 space-y-2">
                    <p><span class="font-semibold text-gray-700">Portofolio:</span>{{ $karyawan->jabatan->nama_jabatan }}</p>
                    <p><span class="font-semibold text-gray-700">NPP:</span> {{ $karyawan->nip }}</p>
                    <p><span class="font-semibold text-gray-700">Bidang:</span> {{ $karyawan->bidang->nama_bidang }}</p>
                    <p><span class="font-semibold text-gray-700">Pangkat:</span> {{ $karyawan->pangkat->nama_pangkat }}</p>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center text-gray-500">
                Tidak ada data karyawan.
            </div>
        @endforelse
        
    </div>
    @endif

    </div>
</div>

<!-- Modal Edit -->
<div id="editModal" class="modal" role="dialog" aria-hidden="true">
    <div class="modal-content">
        <h2 class="modal-title">Edit Data Karyawan</h2>
        <form id="editForm" method="POST" class="form">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="edit_nip" class="form-label">NPP</label>
                <input 
                    type="text" 
                    name="nip" 
                    id="edit_nip"
                    class="form-input" 
                    >
            </div>

            <div class="form-group">
                <label for="edit_nama" class="form-label">Nama Karyawan</label>
                <input 
                    type="text" 
                    id="edit_nama" 
                    name="nama"
                    class="form-input" 
                    >
            </div>

            <div class="form-group">
                <label for="edit_bidang" class="form-label">Bidang</label>
                <select name="bidang" id="edit_bidang" class="form-input" >
                    <option value="" disabled>Pilih Bidang</option>
                    @foreach($bidangs as $bidang)
                        <option value="{{ $bidang->id }}">{{ $bidang->nama_bidang }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="edit_jabatan" class="form-label">Jabatan</label>
                <select name="jabatan" id="edit_jabatan" class="form-input" >
                    <option value="" disabled>Pilih Jabatan</option>
                    @foreach($jabatans as $jabatan)
                        <option value="{{ $jabatan->id }}">{{ $jabatan->nama_jabatan }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="edit_pangkat" class="form-label">Portofolio</label>
                <select name="pangkat" id="edit_pangkat" class="form-input" >
                    <option value="" disabled>Pilih Portofolio</option>
                    @foreach($pangkats as $pangkat)
                        <option value="{{ $pangkat->id }}">{{ $pangkat->nama_pangkat }}</option>
                    @endforeach
                </select>
            </div>


            <div class="modal-actions">
                <button type="submit" class="btn-primary">Simpan</button>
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

.karyawan-container {
    width: 90%;
    max-width: 1200px;
    margin: 2rem auto;
}

.alert {
    background-color: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
    padding: 0.75rem 1.25rem;
    border-radius: 0.25rem;
    margin-bottom: 1rem;
}

.page-title {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 2rem;
}
.content-title {
    font-size: 1.25rem;
    font-weight: bold;
    margin-bottom: 1rem;
    color: #4a5568;
}
.content-card {
    background-color: white;
    padding: 1.5rem;
    border-radius: 0.5rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    margin-bottom: 1.5rem;
}
.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
.form-label {
    font-size: 0.875rem;
    color: #4a5568;
}
.form-input {
    padding: 0.5rem;
    border: 1px solid #e2e8f0;
    border-radius: 0.25rem;
    width: 100%;
    font-size: 0.875rem;
}
.btn-primary {
    background-color: #007bff;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    width: auto; 
    display: inline-block; 
}

.btn-primary:hover {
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


.table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.875rem;
    margin-top: 1rem;
}

.table-responsive {
        overflow-x: auto;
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
    const inputNip = document.getElementById('edit_nip');
    const inputNama = document.getElementById('edit_nama');
    const inputBidang = document.getElementById('edit_bidang');
    const inputJabatan = document.getElementById('edit_jabatan');
    const inputPangkat = document.getElementById('edit_pangkat');

    // Ambil data dari button
    const id = button.dataset.id;
    const nip = button.dataset.nip;
    const nama = button.dataset.nama;
    const bidang = button.dataset.bidang;
    const jabatan = button.dataset.jabatan;
    const pangkat = button.dataset.pangkat;

    // Set value input
    form.action = `/karyawan/${id}`;
    inputNip.value = nip;
    inputNama.value = nama;
    
    // Set value dropdown
    inputBidang.value = bidang;
    inputJabatan.value = jabatan;
    inputPangkat.value = pangkat;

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

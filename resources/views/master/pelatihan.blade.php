@extends('layouts.app') 

@section('title', 'Master Pelatihan')
@section('content')
<div class="pelatihan-container">
    <!-- Main Title -->
    <h1 class="page-title">Master Pelatihan</h1>

    <!-- Success Message -->
    @if(session('success'))
    <div class="alert" role="alert">
        {{ session('success') }}
    </div>
    @endif

    <!-- Button Tambah -->
    <button class="btn-add" onclick="toggleForm()">
    <i class="fas fa-plus-circle"></i> Tambah Pelatihan</button>

    <!-- Form Input Pelatihan -->
    <div id="formWrapper" class="form-wrapper hidden">
    <div class="content-card">
        <h2 class="content-title">Input Data Pelatihan</h2>
        <form action="{{ route('master.pelatihan.store') }}" method="POST" class="form-pelatihan">
            @csrf
            <div class="form-group">
                <label for="judul" class="form-label">Judul Pelatihan</label>
                <input 
                    type="text" 
                    name="judul" 
                    id="judul"
                    class="form-input" 
                    placeholder="Judul Pelatihan" 
                    required>
            </div>

            <div class="form-group">
                <label for="bidang_pelatihan" class="form-label">Bidang Pelatihan</label>
                <select name="bidang_pelatihan" id="bidang_pelatihan" class="form-input" required>
                <option value="" disabled selected > Pilih Bidang Pelatihan </option> 
                    @foreach($bidang_pelatihans as $bidang_pelatihan)
                        <option value="{{ $bidang_pelatihan->id }}">{{ $bidang_pelatihan->bidang_pelatihan }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="penerbit" class="form-label">Penerbit Pelatihan</label>
                <select name="penerbit_pelatihan" id="penerbit" class="form-input" required>
                <option value="" disabled selected > Pilih Penerbit Pelatihan </option> 
                    @foreach($penerbit_pelatihans as $penerbit)
                         <option value="{{ $penerbit->id }}">{{ $penerbit->penerbit }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="jenis_Pelatihan" class="form-label">Kompetensi</label>
                <select name="jenis_pelatihan" id="jenis_pelatihan" class="form-input" required>
                <option value="" disabled selected > Pilih Kompetensi </option> 
                        <option value="brevet">Brevet</option>
                        <option value="non brevet">Non Brevet</option>
                </select>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
    </div>

    <!-- Daftar Pelatihan -->
    <div class="card shadow mb-4">
    <div class="content-card">
        <h2 class="content-title">Daftar Pelatihan</h2>
        <div class="table-responsive">
        <table class="table">
            <thead>
                <tr class="text-center">
                    <th>No</th>
                    <th>Judul Pelatihan</th>
                    <th>Bidang Pelatihan</th>
                    <th>Penerbit Pelatihan</th>
                    <th>Kompetensi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelatihans as $key => $pelatihan)
                <tr class="text-center">
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $pelatihan->judul }}</td>
                    <td>{{ $pelatihan->bidangPelatihan ? $pelatihan->bidangPelatihan->bidang_pelatihan : 'Data tidak tersedia' }}</td>
                    <td>{{ $pelatihan->penerbit ? $pelatihan->penerbit->penerbit : 'Data tidak tersedia' }}</td>
                    <td>{{ $pelatihan->jenis_pelatihan }}</td>
                    <td>
                    <button 
                        type="button"
                        class="btn-edit"
                        data-id="{{ $pelatihan->id }}"
                        data-judul="{{ $pelatihan->judul }}"
                        data-bidang_pelatihan="{{ $pelatihan->bidangPelatihan->id ?? '' }}"
                        data-penerbit="{{ $pelatihan->penerbit->id ?? '' }}"
                        data-jenis_pelatihan="{{ $pelatihan->jenis_pelatihan }}"
                        onclick="openEditModal(this)">
                        Edit
                    </button>

                    <form action="{{ route('master.pelatihan.destroy', $pelatihan->id) }}" method="POST" style="display:inline;">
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
                    <td colspan="6" class="text-center text-muted">
                        Tidak ada data pelatihan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div id="editModal" class="modal" role="dialog" aria-hidden="true">
    <div class="modal-content">
        <h2 class="modal-title">Edit Data Pelatihan</h2>
        <form id="editForm" method="POST" class="form">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="edit_judul" class="form-label">Judul Pelatihan</label>
                <input 
                    type="text" 
                    id="edit_judul" 
                    name="judul"
                    class="form-input" 
                    required>
            </div>

            <div class="form-group">
                <label for="edit_bidang_pelatihan" class="form-label">Bidang Pelatihan</label>
                <select name="bidang_pelatihan" id="edit_bidang_pelatihan" class="form-input" >
                <option value="" disabled selected > Pilih Bidang Pelatihan </option> 
                    @foreach($bidang_pelatihans as $bidang_pelatihan)
                        <option value="{{ $bidang_pelatihan->id }}">{{ $bidang_pelatihan->bidang_pelatihan }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="edit_penerbit" class="form-label">Penerbit Pelatihan</label>
                <select name="penerbit" id="edit_penerbit" class="form-input" >
                <option value="" disabled selected > Pilih Penerbit Pelatihan </option> 
                    @foreach($penerbit_pelatihans as $penerbit)
                         <option value="{{ $penerbit->id }}">{{ $penerbit->penerbit }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="edit_jenis_Pelatihan" class="form-label">Kompetensi</label>
                <select name="jenis_pelatihan" id="edit_jenis_pelatihan" class="form-input">
                <option value="" disabled selected>Pilih Kompetensi</option> 
                        <option value="brevet">Brevet</option>
                        <option value="non brevet">Non Brevet</option>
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

.pelatihan-container {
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

.form-wrapper.hidden {
    display: none;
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
    const inputjudul = document.getElementById('edit_judul');
    const inputbidang = document.getElementById('edit_bidang_pelatihan');
    const inputpenerbit = document.getElementById('edit_penerbit');
    const inputjenis = document.getElementById('edit_jenis_pelatihan');

    const id = button.dataset.id;
    const judul = button.dataset.judul;
    const bidang = button.dataset.bidang_pelatihan; 
    const penerbit = button.dataset.penerbit; 
    const jenis = button.dataset.jenis_pelatihan;
    
    // Tambahkan console.log di sini untuk debugging
    console.log("Nilai jenis_pelatihan dari database:", jenis);
    
    form.action = `/pelatihan/${id}`;
    inputjudul.value = judul;
    inputbidang.value = bidang;
    inputpenerbit.value = penerbit;
    
    // Ubah jenis ke lowercase untuk perbandingan yang lebih konsisten
    const jenisLowercase = jenis.toLowerCase();
    console.log("Nilai jenis_pelatihan setelah toLowercase:", jenisLowercase);
    
    // Set nilai dropdown
    inputjenis.value = jenisLowercase;
    
    // Log untuk memastikan nilai sudah ditetapkan
    console.log("Nilai dropdown setelah ditetapkan:", inputjenis.value);
    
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

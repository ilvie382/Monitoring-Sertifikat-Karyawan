@extends('layouts.app')

@section('title', 'Sertifikat Karyawan')
@section('content')
<div class="pelatihan-container">
    <!-- Main Title -->
    <h1 class="page-title">Sertifikat Karyawan</h1>

    <!-- Success Message -->
    @if(session('success'))
    <div class="alert" role="alert">
        {{ session('success') }}
    </div>
    @endif

     <!-- Button Tambah -->
    <button class="btn-add" onclick="toggleForm()">
    <i class="fas fa-plus-circle"></i> Tambah Sertifikat Karyawan</button>

    <!-- Form Input Sertifikat (Hidden by Default) -->
    <div class="content-card" id="formContainer" style="display: none;">
        <h2 class="content-title">Input Data Sertifikat Karyawan</h2>
        <form action="{{ route('sertifikat.store') }}" method="POST" enctype="multipart/form-data" class="form-pelatihan">
            @csrf
            <div class="form-group">
                    <label for="karyawan" class="form-label">Nama Karyawan</label>
                    <select name="karyawan" id="karyawan" class="form-input" required>
                        <option value="" disabled selected>Pilih Nama Karyawan</option>
                        @foreach($karyawans as $karyawan)
                        <option value="{{ $karyawan->id }}">{{ $karyawan->nama }}</option>
                        @endforeach
                    </select>
                </div>

            <div class="form-group">
                <label for="nama_sertif" class="form-label">Nama Sertifikat</label>
                <input type="text" name="nama_sertif" id="nama_sertif" class="form-input" placeholder="Masukkan Nama Sertifikat" value="{{ old('nama_sertif') }}" required>
            </div>

            <div class="form-group">
                <label for="unit_kerja" class="form-label">Unit Kerja</label>
                <input type="text" name="unit_kerja" id="unit_kerja" class="form-input" placeholder="Masukkan Unit Kerja" value="{{ old('unit_kerja') }}" required>
            </div>

            <div class="form-group">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-input" required>
                    <option value="" disabled selected>Pilih Status</option>
                    <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="tidak_aktif" {{ old('status') == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    <option value="brevet" {{ old('status') == 'brevet' ? 'selected' : '' }}>Brevet</option>
                </select>
            </div>

            <div class="form-group">
                <label for="file_path" class="form-label">Upload Sertifikat</label>
                <input type="file" name="file_path" id="file_path" class="form-input" accept=".pdf,.jpg,.jpeg,.png" >
            </div>

            <div class="form-group">
                <label for="tanggal_sertifikat_berakhir" class="form-label">Tanggal Berlaku s/d</label>
                <input type="date" name="tanggal_sertifikat_berakhir" id="tanggal_sertifikat_berakhir" class="form-input" value="{{ old('tanggal_sertifikat_berakhir') }}" >
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>


   <!-- Daftar Sertifikat Karyawan -->
<div class="card shadow mb-4">
<div class="content-card">
    <h2 class="content-title">Daftar Sertifikat Karyawan</h2>
    <input type="text" id="searchInput" class="form-input" placeholder="Cari Sertifikat..." onkeyup="searchTable()">
    <div class="table-responsive">
    <table class="table">
        <thead>
            <tr class="text-center">
                <th>No</th>
                <th>Nama Karyawan</th>
                <th>Nama Sertifikat</th>
                <th>Unit Kerja</th>
                <th>Status</th>
                <th>Sertifikat</th>
                <th>Tanggal Berlaku s/d</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sertifikats as $key => $sertifikat)
            <tr class="text-left">
                <!-- Penomoran dengan pagination -->
                <td>{{ $loop->iteration + ($sertifikats->currentPage() - 1) * $sertifikats->perPage() }}</td>

                <!-- Menampilkan Nama Karyawan -->
                <td>{{ $sertifikat->karyawan->nama }}</td> 

                <!-- Nama Sertifikat -->
                <td>{{ $sertifikat->nama_sertif }}</td>

                <!-- Unit Kerja -->
                <td>{{ $sertifikat->unit_kerja }}</td>

                <!-- Status Sertifikat -->
                <td>{{ $sertifikat->status_formatted }}</td>

                <!-- Tombol Lihat Sertifikat -->
                <td class="icon-center" title="View Sertifikat">
                    @if($sertifikat->file_path)
                        <a href="{{ asset('storage/' . $sertifikat->file_path) }}" 
                           target="_blank" 
                           class="btn-view d-flex align-items-center justify-content-center" 
                           style="width:49px; height:32px;">
                            <i class="far fa-eye" style="font-size: 23px; color: white;"></i>
                        </a>
                    @else
                        <div>
                            <span> Sertifikat belum lahir  </span>
                        </div>
                    @endif
                </td>

                <!-- Tanggal Berlaku -->
                <td>
                    @if($sertifikat->tanggal_sertifikat_berakhir)
                        {{ $sertifikat->tanggal_sertifikat_berakhir->format('Y-m-d') }}
                    @else
                        Tidak ada tanggal
                    @endif
                </td>


                <!-- Kolom Aksi -->
                <td>
                    <div style="display:flex;gap:5px">
                    <!-- Tombol Edit -->
                    <button type="button" class="btn-edit" 
                        data-id="{{ $sertifikat->id }}" 
                        data-nama="{{ $sertifikat->nama_sertif }}" 
                        data-unit="{{ $sertifikat->unit_kerja }}" 
                        data-status="{{ $sertifikat->status}}" 
                        data-file="{{ $sertifikat->file_path ?? '' }}" 
                        data-tanggal="{{ $sertifikat->tanggal_sertifikat_berakhir ? $sertifikat->tanggal_sertifikat_berakhir->format('Y-m-d') : '' }}"
                        onclick="openEditModal(this)">
                        Edit
                    </button>

                    <!-- Tombol Hapus -->
                    <form action="{{ route('sertifikat.destroy', $sertifikat->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-hapus" 
                            onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                            Hapus
                        </button>
                    </form>
                    </div>
                </td>
            </tr>
            @empty
            <!-- Jika tidak ada data sertifikat -->
            <tr>
                <td colspan="8" class="text-center text-muted">Tidak ada data sertifikat.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>


<!-- Modal Edit -->
<div id="editModal" class="modal" role="dialog" aria-hidden="true">
    <div class="modal-content">
        <h2 class="modal-title">Edit Data Sertifikat Karyawan</h2>
        <form id="editForm" method="POST" class="form" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="edit_nama_sertif" class="form-label">Nama Sertifikat</label>
                <input type="text" id="edit_nama_sertif" name="nama_sertif" class="form-input">
            </div>

            <div class="form-group">
                <label for="edit_unit_kerja" class="form-label">Unit Kerja</label>
                <input type="text" id="edit_unit_kerja" name="unit_kerja" class="form-input">
            </div>

            <div class="form-group">
                <label for="edit_status" class="form-label">Status</label>
                <select name="status" id="edit_status" class="form-input" >
                    <option value="" disabled selected>Pilih Status</option>
                    <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="tidak_aktif" {{ old('status') == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    <option value="brevet" {{ old('status') == 'brevet' ? 'selected' : '' }}>Brevet</option>
                </select>
            </div>

            <div class="form-group">
                <label for="edit_file_path" class="form-label">Upload Sertifikat</label>
                <input type="file" name="edit_file_path" id="edit_file_path" class="form-input" accept=".pdf,.jpg,.png">
            </div>

            @isset($sertifikat)
                <div class="form-group">
                    <label for="edit_tanggal_sertifikat_berakhir" class="form-label">Tanggal Berlaku s/d</label>
                    <input type="date" id="edit_tanggal_sertifikat_berakhir" name="tanggal_sertifikat_berakhir" class="form-input"
                        value="{{ optional($sertifikat->tanggal_sertifikat_berakhir)->format('Y-m-d') }}">
                </div>
            @else
                <p>Sertifikat tidak ditemukan.</p>
            @endisset

            <div class="modal-actions">
                <button type="submit" class="btn-primary">Simpan</button>
                <button type="button" class="btn-cancel" onclick="closeEditModal()">Batal</button>
            </div>
        </form>
    </div>
</div>

            
<!-- Pagination -->
<div class="pagination-wrapper">
    {{ $sertifikats->links('pagination::bootstrap-4') }}
</div>

<style>
    /* Add custom CSS for your layout here */
</style>

<script>
    function toggleForm() {
        const formContainer = document.getElementById('formContainer');
        formContainer.style.display = formContainer.style.display === 'none' ? 'block' : 'none';
    }

    function openEditModal(button) {
        const modal = document.getElementById('editModal');
        const form = document.getElementById('editForm');
        const inputnama = document.getElementById('edit_nama_sertif');
        const inputunit = document.getElementById('edit_unit_kerja');
        const inputstatus = document.getElementById('edit_status');
        const inputfile = document.getElementById('edit_file_path');
        const inputtanggal = document.getElementById('edit_tanggal_sertifikat_berakhir');

        const id = button.dataset.id;
        const nama = button.dataset.nama;
        const unit = button.dataset.unit;
        const status = button.dataset.status;
        const file = button.dataset.file;
        const tanggal = button.dataset.tanggal;

        form.action = "{{ route('sertifikat.update', ':id') }}".replace(':id', id);
        inputnama.value = nama;
        inputunit.value = unit;
        inputstatus.value = status;
        inputfile.value = ''; 
        inputtanggal.value = tanggal;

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

    function searchTable() {
    let input, filter, table, tr, td, i, txtValue;
    input = document.getElementById("searchInput");
    filter = input.value.toLowerCase();
    table = document.querySelector(".table");
    tr = table.getElementsByTagName("tr");

    for (i = 1; i < tr.length; i++) { 
        let found = false;
        td = tr[i].getElementsByTagName("td");
        
        for (let j = 0; j < td.length; j++) { 
            if (td[j]) {
                txtValue = td[j].textContent || td[j].innerText;
                if (txtValue.toLowerCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }
        }
        tr[i].style.display = found ? "" : "none";
    }
}

</script>

</div>
@endsection


<style>
#searchInput {
    margin-bottom: 10px;
    padding: 8px;
    width: 50%;
    border: 1px solid #ccc;
    border-radius: 10px;
}

.shadow{
    box-shadow:0 0.15rem 1.75rem 0 rgba(58,59,69,0.15) !important;
}

.hidden {
    display: none;
}

.pelatihan-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}


.page-title {
    font-size: 1.5rem;
    color: #333;
    margin-bottom: 20px;
}

.content-title {
    font-size: 1.25rem;
    font-weight: bold;
    margin-bottom: 1rem;
    color: #4a5568;
}

.content-card {
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 15px;
}

.form-label {
    font-size: 1rem;
    color: #333;
}

.form-input {
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 1rem;
    width: 100%;
}

.btn-primary {
    background-color: #007bff;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    font-size: 1rem;
    cursor: pointer;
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
    background-color:rgb(39, 144, 230);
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

.btn-view {
    background-color: #007bff;
    padding: 0.375rem 0.75rem;
    border: none;
    border-radius: 0.25rem;
    cursor: pointer;
}

.btn-view:hover {
    background-color: #0056b3;
}

/* Table Styles */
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

/* .table tr:nth-child(even) {
    background-color:rgb(255, 255, 255);
} */

.text-center {
    text-align: center;
    
}

.text-muted {
    color:rgb(255, 255, 255);
}

/* Form Wrapper */
.form-wrapper.hidden {
    display: none;
}

/* Modal Styles */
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

/* Pagination */
.pagination {
    display: flex;
    justify-content: center; 
    margin-top: 20px;
    list-style: none;
    padding: 0;
}

.pagination li {
    margin: 0 2px; 
}

.pagination li a, .pagination li span {
    display: inline-block;
    padding: 5px 10px; 
    text-decoration: none; 
    color: #333; 
    background-color: #f5f5f5; 
    border: 1px solid #ddd; 
    border-radius: 4px; 
    transition: background-color 0.3s ease, color 0.3s ease;
}

.pagination li a:hover {
    background-color: #007bff; 
    color: #fff; 
}

.pagination li.active span {
    background-color: #007bff; 
    color: #fff; 
    border-color: #007bff;
}
</style>
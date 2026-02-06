@extends('layouts.app')

@section('title', 'Pelatihan Karyawan')
@section('content')
<div class="pelatihan-container">
    <!-- Main Title -->
    <h1 class="page-title">Pelatihan Karyawan</h1>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <!-- Button Tambah -->
    <button class="btn-add" onclick="toggleForm()">
        <i class="fas fa-plus-circle"></i> Tambah Pelatihan Karyawan
    </button>

    <!-- Form Input Pelatihan -->
    <div id="formWrapper" class="form-wrapper hidden">
        <div class="content-card">
            <h2 class="content-title">Input Data Pelatihan Karyawan</h2>
            <form action="{{ route('pelatihan_karyawan.store') }}" method="POST" class="form-pelatihan">
                @csrf

                <!-- Karyawan -->
                <div class="form-group">
                    <label for="karyawan" class="form-label">Nama Karyawan</label>
                    <select name="karyawan" id="karyawan" class="form-input" required>
                        <option value="" disabled selected>Pilih Nama Karyawan</option>
                        @foreach($karyawans as $karyawan)
                            <option value="{{ $karyawan->id }}">{{ $karyawan->nama }} ({{ $karyawan->nip }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Pelatihan -->
                <div class="form-group">
                    <label for="pelatihan" class="form-label">Pelatihan</label>
                    @if(auth()->user()->role == 'admin')
                        <select name="pelatihan" id="pelatihan" class="form-input" required>
                            <option value="" disabled selected>Pilih Pelatihan</option>
                            @foreach($pelatihans as $pelatihan)
                                <option value="{{ $pelatihan->id }}" data-jenis="{{ $pelatihan->jenis_pelatihan }}" data-bidang_pelatihan="{{ $pelatihan->bidangPelatihan->bidang_pelatihan }}" data-penerbit="{{ $pelatihan->penerbit->penerbit }}">
                                    {{ $pelatihan->judul }}
                                </option>
                            @endforeach
                        </select>
                    @else
                    <div class="form-group">
                        <label for="pelatihan" class="form-label">Pelatihan</label>
                        <input type="text" name="pelatihan" id="pelatihan" class="form-input" required />
                    </div>
                    @endif
                </div>

                <!-- Kompetensi -->
                <div class="form-group">
                    <label for="jenis_pelatihan" class="form-label">Kompetensi</label>
                    <select name="jenis_pelatihan" id="jenis_pelatihan" class="form-input" required>
                        <option value="" disabled selected>Pilih Kompetensi</option>
                        <option value="brevet">Brevet</option>
                        <option value="non brevet">Non Brevet</option>
                    </select>
                </div>

                <!-- Bidang Pelatihan -->
                <div class="form-group">
                    <label for="bidang_pelatihan" class="form-label">Bidang Pelatihan</label>
                    <select name="bidang_pelatihan" id="bidang_pelatihan" class="form-input" required>
                        <option value="" disabled selected>Pilih Bidang Pelatihan</option>
                        @foreach($bidang_pelatihans as $bidang_pelatihan)
                            <option value="{{ $bidang_pelatihan->id }}">{{ $bidang_pelatihan->bidang_pelatihan }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Penerbit -->
                <div class="form-group">
                    <label for="penerbit" class="form-label">Penerbit</label>
                    <select name="penerbit_pelatihan" id="penerbit" class="form-input" required>
                        <option value="" disabled selected>Pilih Penerbit</option>
                        @foreach($penerbit_pelatihans as $penerbit)
                            <option value="{{ $penerbit->id }}">{{ $penerbit->penerbit }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Tanggal Pelatihan -->
                <div class="form-group">
                    <label for="tanggal_pelatihan" class="form-label">Tanggal Pelatihan</label>
                    <input type="date" name="tanggal_pelatihan" id="tanggal_pelatihan" class="form-input" required>
                </div>

                <!-- Submit Button -->
                <div class="modal-actions">
                    <button type="submit" class="btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Pelatihan Karyawan -->
    <div class="card shadow mb-4">
        <div class="content-card">
            <h2 class="content-title">Daftar Pelatihan Karyawan</h2>
            <input type="text" id="searchInput" class="form-input" placeholder="Cari Pelatihan..." onkeyup="searchTable()">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama Karyawan</th>
                            <th>NPP</th>
                            <th>Jabatan</th>
                            <th>Nama Pelatihan</th>
                            <th>Kompetensi</th>
                            <th>Bidang Pelatihan</th>
                            <th>Lembaga Penerbit</th>
                            <th>Tanggal Pelatihan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelatihan_karyawans as $key => $pelatihan_karyawan)
                            <tr class="text-left">
                                <td>{{ $loop->iteration + ($pelatihan_karyawans->currentPage() - 1) * $pelatihan_karyawans->perPage() }}</td>
                                <td>{{ $pelatihan_karyawan->karyawan->nama }}</td>
                                <td>{{ $pelatihan_karyawan->karyawan->nip }}</td>
                                <td>{{ $pelatihan_karyawan->jabatan->nama_jabatan }}</td>
                                <td>{{ $pelatihan_karyawan->pelatihan->judul }}</td>
                                <td>{{ $pelatihan_karyawan->pelatihan->jenis_pelatihan }}</td>
                                <td>{{ $pelatihan_karyawan->bidangPelatihan->bidang_pelatihan ?? '-' }}</td>
                                <td>{{ $pelatihan_karyawan->penerbit->penerbit }}</td>
                                <td>{{ $pelatihan_karyawan->tanggal_pelatihan }}</td>
                                <td>
                                    <button type="button" class="btn-edit" data-id="{{ $pelatihan_karyawan->id }}" data-karyawan-id="{{ $pelatihan_karyawan->karyawan_id }}" data-pelatihan-id="{{ $pelatihan_karyawan->pelatihan_id }}" data-pelatihan-judul="{{ $pelatihan_karyawan->pelatihan->judul }}"
                                    data-jenis-pelatihan="{{ $pelatihan_karyawan->pelatihan->jenis_pelatihan }}" data-bidang_pelatihan-id="{{ $pelatihan_karyawan->bidang_pelatihan_id }}" data-penerbit-id="{{ $pelatihan_karyawan->penerbit_pelatihan_id }}" data-tanggal1="{{ $pelatihan_karyawan->tanggal_pelatihan }}" onclick="openEditModal(this)">
                                        Edit
                                    </button>

                                    <form action="{{ route('pelatihan_karyawan.destroy', $pelatihan_karyawan->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted">Tidak ada data pelatihan karyawan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination-wrapper">
                {{ $pelatihan_karyawans->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div id="editModal" class="modal" role="dialog" aria-hidden="true">
        <div class="modal-content">
            <h2 class="modal-title">Edit Data Pelatihan</h2>
            <form id="editForm" method="POST" class="form"enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Edit Karyawan -->
                <div class="form-group">
                    <label for="edit_karyawan" class="form-label">Nama Karyawan</label>
                    <select name="karyawan" id="edit_karyawan" class="form-input" required>
                        @foreach($karyawans as $karyawan)
                            <option value="{{ $karyawan->id }}">{{ $karyawan->nama }} ({{ $karyawan->nip }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Edit Pelatihan -->
                <div class="form-group">
                    <label for="edit_pelatihan" class="form-label">Pelatihan</label>
                    <select name="pelatihan" id="edit_pelatihan" class="form-input" >
                        <option value="" disabled>Pilih Pelatihan</option>
                        @foreach($pelatihans as $pelatihan)
                            <option value="{{ $pelatihan->id }}">
                                {{ $pelatihan->judul }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Edit Kompetensi -->
                <div class="form-group">
                    <label for="edit_jenis_pelatihan" class="form-label">Kompetensi</label>
                    <select name="jenis_pelatihan" id="edit_jenis_pelatihan" class="form-input" >
                        <option value="" disabled>Pilih Kompetensi</option>
                        <option value="brevet">Brevet</option>
                        <option value="non brevet">Non Brevet</option>
                    </select>
                </div>

                <!-- Edit Bidang Pelatihan -->
                <div class="form-group">
                    <label for="edit_bidang_pelatihan" class="form-label">Bidang Pelatihan</label>
                    <select name="bidang_pelatihan" id="edit_bidang_pelatihan" class="form-input">
                        @foreach($bidang_pelatihans as $bidang_pelatihan)
                            <option value="{{ $bidang_pelatihan->id }}">{{ $bidang_pelatihan->bidang_pelatihan }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Edit Penerbit -->
                <div class="form-group">
                    <label for="edit_penerbit" class="form-label">Penerbit</label>
                    <select name="penerbit_pelatihan" id="edit_penerbit" class="form-input">
                        @foreach($penerbit_pelatihans as $penerbit)
                            <option value="{{ $penerbit->id }}">{{ $penerbit->penerbit }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Edit Tanggal Pelatihan -->
                <div class="form-group">
                    <label for="edit_tanggal_pelatihan" class="form-label">Tanggal Pelatihan</label>
                    <input type="date" name="tanggal_pelatihan" id="edit_tanggal_pelatihan" class="form-input" required />
                </div>

                <!-- Submit Button -->
                <div class="modal-actions">
                    <button type="submit" class="btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Toggle form visibility
    function toggleForm() {
        document.getElementById('formWrapper').classList.toggle('hidden');
    }

    // Open edit modal with pre-filled data
    function openEditModal(button) {
        const pelatihanKaryawanId = button.getAttribute('data-id');
        const karyawanId = button.getAttribute('data-karyawan-id');
        const pelatihanId = button.getAttribute('data-pelatihan-id');
        const pelatihanJudul = button.getAttribute('data-pelatihan-judul'); 
        const jenisPelatihan = button.getAttribute('data-jenis-pelatihan');
        const bidangPelatihanId = button.getAttribute('data-bidang_pelatihan-id');
        const penerbitId = button.getAttribute('data-penerbit-id');
        const tanggalPelatihan = button.getAttribute('data-tanggal1');

        // Set the values in the form
        document.getElementById('edit_karyawan').value = karyawanId;
        document.getElementById('edit_pelatihan').value = pelatihanId;
        document.getElementById('edit_pelatihan').value = pelatihanJudul;
        document.getElementById('edit_jenis_pelatihan').value = jenisPelatihan;
        document.getElementById('edit_bidang_pelatihan').value = bidangPelatihanId;
        document.getElementById('edit_penerbit').value = penerbitId;
        document.getElementById('edit_tanggal_pelatihan').value = tanggalPelatihan;

        // Show the modal
        document.getElementById('editModal').classList.add('show');

        // Set the form action URL
        document.getElementById('editForm').action = `/pelatihan_karyawan/${pelatihanKaryawanId}`;
    }

    // Close the modal when clicking outside of it
    window.onclick = function(event) {
        if (event.target == document.getElementById('editModal')) {
            document.getElementById('editModal').classList.remove('show');
        }
    }

    // Search function
    function searchTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toLowerCase();
        const table = document.querySelector('.table');
        const rows = table.querySelectorAll('tr');

        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length > 0) {
                const rowText = Array.from(cells).map(cell => cell.textContent.toLowerCase()).join(' ');
                if (rowText.includes(filter)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    }
</script>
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


/* Alert Styles */
.alert {
    background-color: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
    padding: 0.75rem 1.25rem;
    border-radius: 0.25rem;
    margin-bottom: 1rem;
}

/* Titles */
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

/* Content Card */
.content-card {
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
}

/* Form Styles */
.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    margin-bottom: 1rem;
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

/* Buttons */
.btn-primary {
    background-color: #007bff;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 1rem;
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

/* Table Styles */
.table {
    width: 100%;
    min-width: 1050px;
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
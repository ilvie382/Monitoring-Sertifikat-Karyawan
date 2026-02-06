@extends('layouts.app')

@section('title', 'Laporan Sertifikat Karyawan')

@section('content')

<div class="pelatihan-container">
    <h2 class="page-title">Laporan Pelatihan Karyawan</h2>

    <!-- Filter Rentang Tanggal & Pencarian -->
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3 filter-container">
        <form method="GET" action="{{ url()->current() }}" class="d-flex flex-wrap align-items-center gap-2">
            <label for="start_date">Dari:</label>
            <input type="date" id="start_date" name="start_date" class="form-control date-input"
                value="{{ request('start_date') }}">

            <label for="end_date">Sampai:</label>
            <input type="date" id="end_date" name="end_date" class="form-control date-input"
                value="{{ request('end_date') }}">

            <input type="text" name="search" id="searchInput" class="form-control w-50" 
                placeholder="Cari Laporan...." 
                value="{{ request('search') }}">

            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            <a href="{{ url()->current() }}" class="btn btn-secondary btn-sm">Reset</a>
        </form>
    </div>

    <!-- Tombol Cetak PDF -->
    <div class="d-flex justify-content-end mb-3 pdf-button-container">
        <a href="{{ route('laporan_pelatihan.pdf', ['search' => request('search'), 'start_date' => request('start_date'), 'end_date' => request('end_date')]) }}" 
           class="btn btn-success btn-sm d-flex align-items-center">
            <i class="fas fa-print me-2"></i> Cetak PDF
        </a>
    </div>

    <!-- Tabel Laporan Pelatihan -->
    <div class="content-card">
        <div class="table-responsive">
            <table class="table table-striped table-bordered text-center" id="pelatihanTable">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Karyawan</th>
                        <th>Jabatan</th>
                        <th>Pelatihan</th>
                        <th>Bidang</th>
                        <th>Penerbit</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pelatihan_karyawans as $data)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->karyawan->nama ?? '-' }}</td>
                        <td>{{ $data->jabatan->nama_jabatan ?? '-' }}</td>
                        <td>{{ $data->pelatihan->judul ?? '-' }}</td>
                        <td>{{ $data->bidangPelatihan->bidang_pelatihan ?? '-' }}</td>
                        <td>{{ $data->penerbit->penerbit ?? '-' }}</td>
                        <td>{{ $data->tanggal_pelatihan ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Data tidak ditemukan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-3 ">
            {{ $pelatihan_karyawans->appends(request()->query())->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>

@section('scripts')
<script>
    document.getElementById('searchInput').addEventListener('keyup', function () {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll("#pelatihanTable tbody tr");

        rows.forEach(row => {
            let nama = row.cells[1].textContent.toLowerCase();
            let jabatan = row.cells[2].textContent.toLowerCase();
            let pelatihan = row.cells[3].textContent.toLowerCase();
            let bidang = row.cells[4].textContent.toLowerCase();
            let penerbit = row.cells[5].textContent.toLowerCase();
            let tanggal = row.cells[6].textContent.toLowerCase();

            row.style.display = nama.includes(filter) || jabatan.includes(filter) || pelatihan.includes(filter) || bidang.includes(filter) || penerbit.includes(filter) || tanggal.includes(filter) ? "" : "none";
        });
    });
</script>
@endsection

@endsection


<style>
    
.pelatihan-container {
    width: 90%;
    max-width: 1200px;
    margin: 2rem auto;
}


.filter-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.filter-container form {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    width: 100%;
}

.date-input {
    max-width: 160px;
    flex: 1;
}

.pdf-button-container {
    display: flex;
    justify-content: flex-end;
    margin-top: 15px;
}

/* Posisi tombol Cetak PDF di sebelah kanan untuk desktop */
@media (min-width: 768px) {
    .pdf-button-container {
        margin-top: 0;
        justify-content: flex-end;
        width: 100%;
    }
}

/* Tampilan pada mobile */
@media (max-width: 768px) {
    .filter-container {
        flex-direction: column;
        align-items: flex-start;
    }

    .filter-container form {
        flex-direction: column;
        align-items: stretch;
    }

    .date-input {
        max-width: 100%;
    }

    .pdf-button-container {
        width: 100%;
        margin-top: 10px;
    }

    .btn, .pdf-button {
        width: 100%;
        text-align: center;
        padding: 10px; /* Sesuaikan ukuran tombol agar lebih besar di mobile */
    }

    #searchInput {
        margin-top:20px;
        padding: 8px;
        width:100%;
        border-radius: 5px;
        border: 1px solid #ddd;
    }

    .btn-primary {
        padding: 8px 16px; /* Menyesuaikan padding pada tombol filter */
        font-size: 14px; /* Ukuran font lebih kecil di layar kecil */
    }

    .btn-primary.ms-2 {
        padding: 8px 16px; /* Menyesuaikan padding pada tombol cari */
        font-size: 14px;
    }
}

.pdf-button {
    padding: 8px 15px;
    border-radius: 5px;
    background-color: rgb(86, 193, 111) !important;
    text-decoration: none;
    font-weight: bold;
}

.search-container {
    display: flex;
    justify-content: center;
}

.page-title {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 2rem;
}

.table-responsive {
    overflow-x: auto;
}

.content-card {
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
}

.table {
    width: 100%;
    min-width: 1050px;
    border-collapse: collapse;
    font-size: 0.875rem;
    margin-top: 1rem;
}

.table th, .table td {
    padding: 0.75rem;
    min-width: 5px;
    border: 2px solid #ddd;
    text-align: center;
}

.table thead {
    background-color: #343a40 ;
    color: black;
}

.table-striped tbody tr:nth-of-type(odd) {
    background-color: #f8f9fa;
}

.table-hover tbody tr:hover {
    background-color: #e9ecef;
}

.btn-success {
    padding: 8px 15px;
    border-radius: 5px;
    font-weight: bold;
    background-color:rgb(86, 193, 111) !important; 
    border: 1px solid #28a745; 
    position: relative; 
    z-index: 10; 
    text-decoration: none;
}

#searchInput {
    margin-top:20px;
    padding: 8px;
    border-radius: 5px;
    border: 1px solid #ddd;
}

#perPage {
    margin-top:20px;
}

.btn-success i {
    font-size: 18px;
}

.me-2 {
    margin-right: 8px;
}
</style>
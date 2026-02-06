@extends('layouts.app')

@section('title', 'Laporan Sertifikat Karyawan')

@section('content')
    <div class="pelatihan-container">
        <h2 class="page-title">Laporan Sertifikat Karyawan</h2>

        
        <!-- Form Filter -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3 filter-container">
            <form method="GET" action="{{ route('laporan_sertifikat.index') }}" class="d-flex justify-content-between">
                <div>
                    <input type="text" name="search" class="form-control w-100" placeholder="Cari Laporan Sertifikat..." value="{{ request('search') }}">
                </div>

                <div>
                    <span>dari</span><input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                    <span>sampai</span><input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>

                <div>
                    <button type="submit" class="btn btn-filter mb-3 text-white">Filter</button>
                    <a href="{{ route('laporan_sertifikat.index') }}" class="btn btn-secondary btn-sm">Reset</a>
                </div>
            </form>

            <!-- Button Cetak PDF (desktop: kanan, mobile: bawah filter) -->
            <div class="d-flex justify-content-end mb-3 pdf-button-container">
                <a href="{{ route('laporan_sertifikat.pdf', request()->query()) }}" class="btn btn-success d-flex align-items-center">
                    <i class="fas fa-print me-2"></i> Cetak PDF
                </a>
            </div>
        </div>

        <!-- Tabel Laporan Sertifikat -->
        <div class="content-card">
            <div class="table-responsive">
                <table class="table table-striped table-bordered text-center" id="pelatihanTable">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Karyawan</th>
                            <th>Nama Sertifikat</th>
                            <th>Unit Kerja</th>
                            <th>Status</th>
                            <th>Sertifikat</th>
                            <th>Tanggal Berlaku s/d</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sertifikats as $key => $data)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $data->karyawan->nama ?? '-' }}</td>
                            <td>{{ $data->nama_sertif ?? '-' }}</td>
                            <td>{{ $data->unit_kerja?? '-' }}</td>
                            <td>{{ $data->status_formatted?? '-' }}</td>
                            <td><img src="{{('storage/'.$data->file_path)}}"  alt="Gambar" width="1"></td>
                            <td>{{ $data->tanggal_sertifikat_berakhir?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                {{ $sertifikats->links('pagination::bootstrap-4') }}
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
            let sertifikat = row.cells[2].textContent.toLowerCase();
            let unit = row.cells[3].textContent.toLowerCase();
            let status = row.cells[4].textContent.toLowerCase();
            let file = row.cells[5].textContent.toLowerCase();
            let tanggal = row.cells[6].textContent.toLowerCase();

            // Filter berdasarkan semua kolom
            row.style.display = nama.includes(filter) || sertifikat.includes(filter) || unit.includes(filter) || status.includes(filter) || file.includes(filter) || tanggal.includes(filter) ? "" : "none";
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
    width: 100%;
}

.filter-container form {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    width: 100%;
}

/* Memberi jarak antar input tanggal */
.filter-container input[type="date"] {
    margin-right: 10px; /* Tambahkan jarak antar input tanggal */
}

/* Tombol Cetak PDF agar ke kanan di desktop */
.pdf-button-container {
    display: flex;
    justify-content: flex-end; 
    width: 100%;
}


.filter-container .form-control {
    margin-bottom: 10px;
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

td img {
    width: 100px;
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

/* Styling for buttons */
.btn-success {
    padding: 8px 15px;
    border-radius: 5px;
    font-weight: bold;
    background-color: rgb(86, 193, 111) !important;
    border: 1px solid #28a745;
    position: relative;
    z-index: 10;
    text-decoration: none;
}


.btn-filter {
    padding: 4px 7px;
    border-radius: 5px;
    font-weight: bold;
    color: black;
    background-color: #007bff !important;
    border: 1px solid #007bff;
    position: relative;
    z-index: 10;
    margin-top:12px;
    text-decoration: none;
}

#searchInput {
    margin-top: 20px;
    padding: 8px;
    border-radius: 5px;
    border: 1px solid #ddd;
}

#perPage {
    margin-top: 20px;
}

.btn-success i {
    font-size: 18px;
}

.me-2 {
    margin-right: 8px;
}

/* Responsive Styles */

/* Mobile: Filter and button under search */
@media (max-width: 768px) {
    .filter-container {
        flex-direction: column;
        align-items: stretch;
    }

    .filter-container form {
        flex-direction: column;
        align-items: stretch;
    }

    .filter-container .form-control {
        width: 100%;
    }

    .filter-container input[type="date"] {
        width: 100%;
        margin-right: 0;
    }

    .pdf-button-container {
        width: 100%;
        justify-content: center;
        margin-top: 15px;
    }

    .btn{
        width: 100%;
        text-align: center;
    }

    /* Supaya tombol Reset dan Filter sama panjang */
    .btn-filter, .btn-secondary {
        width: 100%;
    }
}

/* Desktop: Pastikan Cetak PDF di sebelah kanan */
@media (min-width: 768px) {
    .filter-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .pdf-button-container {
        display: flex;
        justify-content: flex-end;
        width: auto; 
    }
}

</style>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pelatihan Karyawan</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h2, p { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        .filter-info { margin-bottom: 10px; font-size: 14px; }
    </style>
</head>
<body>

    <h2>Laporan Pelatihan Karyawan</h2>

    <!-- Menampilkan Filter yang Digunakan -->
    <p class="filter-info">
        @if(request('start_date') && request('end_date'))
            <strong>Periode:</strong> {{ request('start_date') }} - {{ request('end_date') }} <br>
        @endif
        @if(request('search'))
            <strong>Pencarian:</strong> "{{ request('search') }}"
        @endif
    </p>

    <!-- Tabel Data -->
    <table>
        <thead>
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
                <td colspan="7" class="text-center">Data tidak ditemukan</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Sertifikat Karyawan</title>
    <style>
        body { 
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        table { 
            width: 100%;
            border-collapse: collapse; 
            margin-top: 10px;
        }
        th, td { 
            border: 1px solid black;
            padding: 6px; 
            text-align: left;
            font-size: 10px;
        }
        th { 
            background-color: #f2f2f2; 
            text-align: center;
        }
        .text-center { text-align: center; }
    </style>
</head>

<body>
    <h2 class="text-center">Laporan Sertifikat Karyawan</h2>
    <p class="text-center">
        @if(request('start_date') && request('end_date'))
            Periode: {{ request('start_date') }} s/d {{ request('end_date') }}
        @elseif(request('search'))
            Pencarian Berdasarkan: 
            @if(request()->has('nama_karyawan'))
                Nama Karyawan: {{ request('search') }}
            @elseif(request()->has('nama_sertif'))
                Nama Sertifikat: {{ request('search') }}
            @elseif(request()->has('unit_kerja'))
                Unit Kerja: {{ request('search') }}
            @elseif(request()->has('status'))
                Status: {{ request('search') }}
            @endif
        @else
            Semua Data
        @endif
    </p>

    <table>
        <thead>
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
                <td>{{ $data->unit_kerja ?? '-' }}</td>
                <td>{{ $data->status_formatted ?? '-' }}</td>
                <td><img src="{{ public_path('storage/'.$data->file_path) }}" alt="Gambar" width="80"></td>
                <td>{{ $data->tanggal_sertifikat_berakhir ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

@extends('layouts.app')

@section ('title','laporan sertifikat kadaluwarsa')

@section('content')
<div class="pelatihan-container">
    <h2 class="page-title">Sertifikat Kedaluwarsa</h2>

    <!-- Carousel -->
    <div id="sertifikatCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <!-- Slide 1: Kedaluwarsa dalam 30 Hari -->
            <div class="carousel-item active">
                <div class="card border-danger">
                    <div class="card-header bg-danger text-white">Kedaluwarsa dalam 30 Hari</div>
                    <div class="card-body">
                        <ul class="list-group">
                            @foreach ($expiring30 as $sertifikat)
                                <li class="list-group-item d-flex justify-content-between">
                                    {{ $sertifikat->nama_sertif }}
                                    <span class="badge bg-danger">{{ $sertifikat->tanggal_sertifikat_berakhir->format('d-m-Y') }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Slide 2: Kedaluwarsa dalam 60 Hari -->
            <div class="carousel-item">
                <div class="card border-warning">
                    <div class="card-header bg-warning text-dark">Kedaluwarsa dalam 60 Hari</div>
                    <div class="card-body">
                        <ul class="list-group">
                            @foreach ($expiring60 as $sertifikat)
                                <li class="list-group-item d-flex justify-content-between">
                                    {{ $sertifikat->nama_sertif }}
                                    <span class="badge bg-warning">{{ $sertifikat->tanggal_sertifikat_berakhir->format('d-m-Y') }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Slide 3: Kedaluwarsa dalam 90 Hari -->
            <div class="carousel-item">
                <div class="card border-success">
                    <div class="card-header bg-success text-white">Kedaluwarsa dalam 90 Hari</div>
                    <div class="card-body">
                        <ul class="list-group">
                            @foreach ($expiring90 as $sertifikat)
                                <li class="list-group-item d-flex justify-content-between">
                                    {{ $sertifikat->nama_sertif }}
                                    <span class="badge bg-success">{{ $sertifikat->tanggal_sertifikat_berakhir->format('d-m-Y') }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carousel controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#sertifikatCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#sertifikatCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'admin dashboard')

@section('content')

    <div class="pelatihan-container">
        <div class="row">
        <h1 class="page-title">Dashboard</h1>

                    <div class="row g-3">
                        <!-- Card Total Sertifikat -->
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="card progress-card text-white bg-primary p-2 text-center rounded-4 shadow-lg">
                                <div class="d-flex align-items-center ma-1">
                                    <i class="fas fa-file-alt fa-lg icon me-2"></i>
                                    <h6 class="fw-bold">Total Sertifikat</h6>
                                </div>
                                <h3 class="fw-bold">{{ $totalSertifikat }}</h3>
                            </div>
                        </div>

                        <!-- Card Aktif -->
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="card progress-card text-white bg-success p-3 rounded-4 shadow-lg">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle fa-lg icon me-2"></i>
                                    <h6 class="fw-bold">Aktif</h6>
                                </div>
                                <div class="progress mt-2 bg-light">
                                    <div class="progress-bar bg-dark" style="width: {{ $persentaseAktif }}%;">
                                        {{ round($persentaseAktif, 2) }}%
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Segera Kadaluarsa -->
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="card progress-card text-dark bg-warning p-3 rounded-4 shadow-lg">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-exclamation-triangle fa-lg icon me-2"></i>
                                    <h6 class="fw-bold">Segera Kadaluarsa</h6>
                                </div>
                                <div class="progress mt-2 bg-light">
                                    <div class="progress-bar bg-dark" style="width: {{ $persentaseSegeraKadaluarsa }}%;">
                                        {{ round($persentaseSegeraKadaluarsa, 2) }}%
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Kadaluarsa -->
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="card progress-card text-white bg-danger p-3 rounded-4 shadow-lg">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-times-circle fa-lg icon me-2"></i>
                                    <h6 class="fw-bold">Kadaluarsa</h6>
                                </div>
                                <div class="progress mt-2 bg-light">
                                    <div class="progress-bar bg-dark" style="width: {{ $persentaseKadaluarsa }}%;">
                                        {{ round($persentaseKadaluarsa, 2) }}%
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                
        </div>
    </div>
@endsection

<style>
/* Agar card responsif dan lebih menarik */
.progress-card {
    width: 100%;
    text-align: center;
    border: none;
}

/* Pastikan container tidak menyebabkan overflow */
.container-fluid {
    max-width: 100%;
    overflow-x: hidden;
}

/* Styling tambahan */
.page-title {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 1.5rem;
    color: #2d3748;
}

/* Progress bar */
.progress {
    height: 18px;
    border-radius: 10px;
    overflow: hidden;
    margin-top: 5px;
}

.progress-bar {
    font-size: 12px;
    font-weight: bold;
    text-align: center;
    line-height: 18px;
    border-radius: 10px;
}
</style>

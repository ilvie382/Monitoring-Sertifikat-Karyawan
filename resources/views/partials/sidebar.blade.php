<!-- Bootstrap Sidebar -->
<nav id="sidebar" class="sidebar bg-dark text-white">
    <div class="sidebar-header py-3 d-flex justify-content-between align-items-center">
        <button class="btn btn-menu">☰</button> 
        <h4 class="text-uppercase mx-auto mb-0">MENU</h4> 
        <button class="btn-close btn-close-white" onclick="toggleSidebar()"></button> 
    </div>

    <ul class="list-unstyled">
        <li>
            <a href="
                @if(auth()->check() && auth()->user()->role === 'admin')
                    {{ route('welcome') }}
                @else
                    {{ route('user.dashboard') }}
                @endif
            " class="nav-link sidebar-item">
                <div class="sidebar-box d-flex align-items-center justify-content-between">
                    <i class="fas fa-chart-bar"></i> DASHBOARD
                </div>
            </a>
        </li>


        <!-- MASTER -->
        @if(auth()->user()->role === 'admin')
            <li class="nav-item">
                <a class="nav-link sidebar-item" data-bs-toggle="collapse" href="#masterMenu">
                    <div class="sidebar-box d-flex align-items-center justify-content-between">
                        <i class="fas fa-server"></i> MASTER
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </a>
                
                    <ul id="masterMenu" class="collapse list-unstyled">
                        <li><a href="{{ route('master.bidang') }}" class="nav-link sidebar-subitem">Master Bidang</a></li>
                        <li><a href="{{ route('master.jabatan') }}" class="nav-link sidebar-subitem">Master Jabatan</a></li>
                        <li><a href="{{ route('master.pangkat') }}" class="nav-link sidebar-subitem">Master Portofolio</a></li>
                        <li><a href="{{ route('master.karyawan') }}" class="nav-link sidebar-subitem">Master Karyawan</a></li>
                        <li><a href="{{ route('master.penerbit') }}" class="nav-link sidebar-subitem">Master Penerbit</a></li>
                        <li><a href="{{ route('master.bidang_pelatihan') }}" class="nav-link sidebar-subitem">Master Bidang Pelatihan</a></li>
                        <li><a href="{{ route('master.pelatihan') }}" class="nav-link sidebar-subitem">Master Pelatihan</a></li>
                    </ul>
                
            </li>

            @elseif(auth()->check() && auth()->user()->role === 'user')
                <li>
                    <a href="{{ route('master.karyawan') }}" class="nav-link sidebar-item">
                        <div class="sidebar-box d-flex align-items-center justify-content-between">
                           <i class="fas fa-user"></i>PROFIL SAYA
                        </div>
                    </a>
                </li>
            @endif
            
        <li>
            <a href="{{ route('pelatihan_karyawan') }}" class="nav-link sidebar-item">
                <div class="sidebar-box d-flex align-items-center justify-content-between">
                    <i class="fas fa-chalkboard-teacher"></i> PELATIHAN KARYAWAN
                </div>
            </a>
        </li>

        <li>
            <a href="{{ route('sertifikat') }}" class="nav-link sidebar-item">
                <div class="sidebar-box d-flex align-items-center justify-content-between">
                    <i class="fas fa-scroll"></i> SERTIFIKAT KARYAWAN
                </div>
            </a>
        </li>

        <!-- LAPORAN -->
        @if(auth()->user()->role == 'admin')
        <li class="nav-item">
            <a class="nav-link sidebar-item" data-bs-toggle="collapse" href="#laporanMenu">
                <div class="sidebar-box d-flex align-items-center justify-content-between">
                    <i class="fas fa-file-invoice"></i> LAPORAN
                    <i class="fas fa-chevron-down"></i>
                </div>
            </a>
            <ul id="laporanMenu" class="collapse list-unstyled">
                <li><a href="{{ route('laporan_pelatihan.index') }}" class="nav-link sidebar-subitem">Laporan Pelatihan</a></li>
                <li><a href="{{ route('laporan_sertifikat.index') }}" class="nav-link sidebar-subitem">Laporan Sertifikat</a></li>
                <li><a href="{{ route('laporan.expiring') }}" class="nav-link sidebar-subitem">Sertifikat Kadaluarsa</a></li>
            </ul>
        </li>
        @endif
    </ul>
</nav>

<!-- Overlay -->
<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<!-- Toggle Button -->
<button class="hamburger btn  position-fixed top-0 start-0 m-3" onclick="toggleSidebar()">&#9776;</button>

<!-- JavaScript -->
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
    document.getElementById('overlay').classList.toggle('active');
}
</script>

<!-- CSS -->
<style>
/* Sidebar */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 280px;
    height: 100vh;
    background-color:rgb(69, 119, 170);
    color: white;
    padding: 1rem;
    box-shadow: 2px 0 5px rgba(14, 65, 141, 0.1);
    z-index: 999;
    transform: translateX(-100%);
    transition: transform 0.3s ease-in-out;
}

.sidebar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.sidebar-header h4 {
    margin: 0;
    flex-grow: 1; 
    text-align: center;
}

.sidebar.active {
    transform: translateX(0);
}

/* Sidebar Items */
.sidebar-item {
    text-decoration: none;
    
}

.sidebar-box {
    background-color: #495057;
    padding: 12px;
    border-radius: 8px;
    transition: all 0.3s ease;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px; /* Memberikan jarak antar menu */
    cursor: pointer;
}

.sidebar-box:hover {
    background-color: #b91c1c;
}

/* Submenu Items */
.sidebar-subitem {
    display: block;
    padding: 8px 12px;
    background: #6c757d;
    border-radius: 5px;
    color: white;
    text-decoration: none;
    transition: background 0.3s ease;
    width: 95%;
    margin: 5px auto; /* Membuat submenu rapi dengan margin */
}

.sidebar-subitem:hover {
    background: #b91c1c;
}

/* Overlay */
.overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 998;
    transition: opacity 0.3s ease-in-out;
}

.overlay.active {
    display: block;
}

/* Hamburger Button */
.hamburger {
    z-index: 1000;
}

@media (max-width: 768px) {
    .hamburger {
        margin: 0.5rem;  /* Mengurangi margin pada layar kecil */
    }
}

</style>

<nav class="navbar">
    <div class="navbar-left">
        @include('partials.sidebar')
        
        <a href="{{ Auth::check() ? (Auth::user()->role == 'admin' ? url('welcome') : (Auth::user()->role == 'user' ? url('/user/dashboard') : '#')) : '#' }}">
            <img src="{{ asset('images/sucofindo.png') }}" alt="Logo" class="logo" />
        </a>
        
        <p class="company-name">PT SUCOFINDO CABANG PADANG</p>
    </div>

    <div class="navbar-right">
    <!-- Di navbar.blade.php -->
@if(Auth::check())
    <!-- Debug info (akan muncul dalam HTML source) -->
    <!-- Debug: {{ isset($soonExpiring) ? (is_callable($soonExpiring) ? 'Is callable' : 'Collection with ' . $soonExpiring->count() . ' items') : 'Not set' }} -->
    
    @php
        // Jika $soonExpiring adalah callable function, panggil untuk mendapatkan datanya
        $notifData = isset($soonExpiring) && is_callable($soonExpiring) ? $soonExpiring() : (isset($soonExpiring) ? $soonExpiring : collect());
    @endphp
    
    @if($notifData->isNotEmpty())
        <div class="notification-logo" id="notification">
            <i class="fa fa-bell" id="notificationIcon"></i>
            <span class="notification-count" id="notificationBadge">{{ $notifData->count() }}</span>
            <div class="notification-popup" id="notificationDropdown">
                <ul>
                    @foreach ($notifData as $index => $sertifikat)
                        <li>
                            {{ $index + 1 }}. 
                            {{ $sertifikat->karyawan->nama ?? 'Nama Karyawan Tidak Tersedia' }} - 
                            {{ $sertifikat->nama_sertif }} - 
                            Berakhir pada {{ \Carbon\Carbon::parse($sertifikat->tanggal_sertifikat_berakhir)->format('d F Y') }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
@endif



        <div class="dropdown">
        <div class="profile-info">
        <img src="{{ asset('images/login.png') }}" alt="Login Icon" class="login-icon">
        @if(Auth::check())
            <span>{{ Auth::user()->role == 'admin' ? 'Admin' : 'User' }}</span>
        @else
            <span>Guest</span>
        @endif
    </div>
            <div class="dropdown-content">
                @if (Auth::check())
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Log Out</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                    <!-- <a href="{{ route('account.edit') }}">Manage Account</a> -->
                @else
                    <a href="{{ route('login') }}">Masuk</a>
                @endif
            </div>
        </div>
    </div>
</nav>

<style>
    /* ===== NAVBAR ===== */
    .navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        padding: 15px 20px;
        background: linear-gradient(to right, #003366, #66B2FF);
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1001;
        height: 80px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        flex-wrap: nowrap; /* Prevent wrapping of elements */
    }

    /* Navbar Left */
    .navbar-left {
        display: flex;
        align-items: center;
        gap: 10px;
        position: relative;
    }

    /* Hamburger Button */
    .hamburger {
        position: fixed;
        top: 10px;
        left: 10px;
        background: none;
        border: none;
        color: white;
        font-size: 30px;
        cursor: pointer;
        z-index: 1000;
    }

    /* Logo */
    .logo {
        width: 80px;
        margin-left: 50px;
        transition: width 0.3s ease;
    }

    /* Company Name */
    .company-name {
        color: white;
        font-size: 1.2rem;
        font-weight: bold;
        white-space: nowrap;
        margin-left: 10px;
    }

    /* Navbar Right */
    .navbar-right {
        display: flex;
        align-items: center;
        gap: 15px;
        justify-content: flex-end;
    }

    /* Notification Icon */
    .notification-logo {
        position: relative;
        cursor: pointer;
        font-size: 2rem;
        color: white;
        transition: color 0.3s ease;
    }

    .notification-logo:hover {
        color: #ffcc00;
    }

    /* Notification Count */
    .notification-count {
        position: absolute;
        top: -5px;
        right: -5px;
        background-color: red;
        color: white;
        padding: 4px 8px;
        border-radius: 50%;
        font-size: 0.75rem;
    }

    /* Notification Popup */
    .notification-popup {
        display: none;
        position: absolute;
        top: 100%;
        right: 0;
        width: 200px;
        background-color: rgb(255, 255, 255);
        border:2px solid #2289de;
        color: black;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        padding: 10px;
        font-size: 0.75rem;
        z-index: 100;
        border-radius: 5px;
    }

    .notification-popup.active {
        display: block;
    }

    .notification-popup ul {
        list-style-type: none;
        padding: 0;
    }

    .notification-popup li {
        margin-bottom: 8px;
    }

    .notification-popup li:last-child {
        margin-bottom: 0;
    }

    /* Profile Info */
    .profile-info {
        display: flex;
        align-items: center;
        gap: 8px;
        color: white;
    }

    /* Login Icon */
    .login-icon {
        width: 35px;
        height: 35px;
    }

    /* Dropdown */
    .dropdown {
    position: relative;
    display: inline-block;
    }

    .dropdown-content {
        display: none;
        position: absolute;
        background-color: white;
        min-width: 160px; 
        z-index: 1100;
        border-radius: 5px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        padding: 10px;
        transition: opacity 0.3s ease, visibility 0.3s ease;
        opacity: 0;
        visibility: hidden;
    }

    .dropdown-content a {
        display: block;
        padding: 8px 18px;
        text-decoration: none;
        color: black;
        border-radius: 3px;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    /* Efek hover untuk setiap item dropdown */
    .dropdown-content a:hover {
        background-color: #007bff; /* Warna biru */
        color: white;
    }

    /* Menampilkan dropdown saat hover */
    .dropdown:hover .dropdown-content,
    .dropdown-content:hover {
        display: block;
        opacity: 1;
        visibility: visible;
    }


    /* Responsive Design */
    @media (max-width: 992px) {
        .logo {
            width: 100px;
        }

        .company-name {
            font-size: 1rem;
        }

        .navbar {
            height: 70px;
        }

        .login-icon {
            width: 30px;
            height: 30px;
        }

        .notification-logo {
            font-size: 1.5rem;
        }

        .notification-count {
            font-size: 0.7rem;
        }

        .notification-popup{
            width:45px;
        }

        .hamburger {
            font-size: 25px;
        }
    }

    @media (max-width: 768px) {
        .logo {
            width: 80px;
        }

        .company-name {
            font-size: 0.9rem;
        }

        .navbar {
            height: 60px;
        }

        .login-icon {
            width: 25px;
            height: 25px;
        }

        .notification-logo {
            font-size: 1.3rem;
        }

        .notification-count {
            font-size: 0.6rem;
        }

        .notification-popup{
            width:90px;
        }


        .hamburger {
            font-size: 25px;
        }
    }

    @media (max-width: 576px) {
        .logo {
            width: 30px;
        }

        .company-name {
            font-size: 0.45rem;
        }

        .navbar {
            height: 55px;
            padding: 10px;
        }

        .login-icon {
            width: 11px;
            height: 11px;
        }

        .notification-logo {
            font-size: 1rem;
        }

        .notification-count {
            font-size: 0.5rem;
        }

        .notification-popup{
            width:45px;
        }


        p {
            margin-top: 0;
            margin-bottom:0.1rem;
        }

        .hamburger {
            font-size: 15px;
        }

        /* Navbar Right tetap pada satu baris */
        .navbar-right {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: nowrap; /* Prevent wrapping on small screens */
        }
    }
</style>


<script>
    // Menangani klik pada ikon notifikasi
    document.getElementById('notificationIcon').addEventListener('click', function() {
        var notificationPopup = document.getElementById('notificationDropdown');
        notificationPopup.classList.toggle('active');  // Menambahkan/menghapus kelas 'active' untuk menampilkan/menghilangkan popup
    });

    // Menutup notifikasi saat mengklik di luar elemen pop-up
    window.addEventListener('click', function(event) {
        var notificationPopup = document.getElementById('notificationDropdown');
        var notificationIcon = document.getElementById('notificationIcon');
        if (!notificationPopup.contains(event.target) && event.target !== notificationIcon) {
            notificationPopup.classList.remove('active');
        }
    });
</script>

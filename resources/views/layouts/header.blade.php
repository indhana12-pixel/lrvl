<header> <!-- tag header untuk bagian atas halaman -->
    <div class="header-box"> <!-- kotak pembungkus header (styling ada di CSS bawah) -->
        <h1>My Personal Website</h1> <!-- judul website -->

        <nav> <!-- tag navigasi -->
            <ul> <!-- daftar menu navigasi -->
                <li class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
                    <a href="{{ route('beranda') }}">Beranda</a> <!-- link ke route 'beranda', otomatis active jika sedang di halaman beranda -->
                </li>
                <li class="{{ request()->routeIs('datadiri') ? 'active' : '' }}">
                    <a href="{{ route('datadiri') }}">Data Diri</a> <!-- link ke route 'datadiri' -->
                </li>
                <li class="{{ request()->routeIs('aktivitas') ? 'active' : '' }}">
                    <a href="{{ route('aktivitas') }}">Aktivitas</a> <!-- link ke route 'aktivitas' -->
                </li>
                <li class="{{ request()->routeIs('kontak') ? 'active' : '' }}">
                    <a href="{{ route('kontak') }}">Kontak</a> <!-- link ke route 'kontak' -->
                </li>
            </ul>
        </nav>
    </div>

    <style>
        /* ===== Header Box ===== */
        .header-box { /* styling untuk kotak header */
            max-width: 850px; /* lebar maksimal */
            margin: 50px auto 40px auto; /* posisi tengah + spasi atas & bawah */
            padding: 30px 25px; /* ruang dalam */
            background: rgba(255, 255, 255, 0.92); /* background putih transparan */
            border-radius: 18px; /* sudut membulat */
            box-shadow: 0 6px 22px rgba(0,0,0,0.12); /* bayangan */
            text-align: center; /* isi rata tengah */
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out; /* animasi hover */
        }

        .header-box:hover { /* efek saat header di-hover */
            transform: scale(1.01); /* sedikit membesar */
            box-shadow: 0 10px 28px rgba(0,0,0,0.15); /* bayangan lebih besar */
        }

        /* ===== Heading ===== */
        .header-box h1 {
            font-family: 'Poppins', sans-serif; /* font modern */
            font-size: 2rem; /* ukuran besar */
            font-weight: 700; /* tebal */
            color: #a68dff; /* warna ungu pastel */
            margin-bottom: 20px; /* spasi bawah judul */
        }

        /* ===== Navbar ===== */
        nav ul { /* list menu */
            list-style: none; /* hilangkan bullet */
            padding: 0; margin: 0 auto; /* reset padding/margin */
            display: flex; /* menu sejajar */
            justify-content: center; /* rata tengah */
            gap: 30px; /* jarak antar menu */
        }

        nav ul li a { /* styling link menu */
            text-decoration: none; /* hilangkan garis bawah */
            color: #444; /* warna abu gelap */
            font-weight: 500;
            padding: 5px 10px; /* ruang dalam */
            border-radius: 6px; /* sudut membulat */
            transition: color 0.3s ease, background 0.3s ease; /* animasi hover */
        }

        nav ul li a:hover { /* efek saat link di-hover */
            color: #a68dff; /* berubah warna ungu pastel */
            background: rgba(166, 141, 255, 0.1); /* background transparan ungu */
        }

        nav ul li.active a { /* menu yang sedang aktif */
            font-weight: 700; /* lebih tebal */
            color: #6c63ff; /* warna ungu lebih pekat */
        }

        /* ===== Responsive ===== */
        @media (max-width: 600px) { /* untuk layar kecil (hp) */
            nav ul {
                flex-direction: column; /* menu ditumpuk ke bawah */
                gap: 15px; /* jarak lebih kecil */
            }
            .header-box {
                padding: 20px 15px; /* padding lebih kecil */
            }
        }
    </style>
</header> <!-- penutup header -->

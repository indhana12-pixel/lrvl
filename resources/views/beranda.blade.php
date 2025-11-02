<body> <!-- tag body, isi utama halaman web -->

    @include('layouts.header')  
    <!-- menyertakan file header.blade.php dari folder layouts -->
    <!-- fungsinya: menampilkan bagian header (judul + navbar) -->

    <div class="container mt-5"> <!-- kontainer utama dengan margin-top 5 -->
        <h1 class="mb-4">Selamat Datang di Halaman Beranda</h1> 
        <!-- judul besar di halaman beranda -->
        
        <p>Ini adalah Halaman Beranda dari Personal Website Saya.</p> 
        <!-- paragraf deskripsi halaman -->
    </div>

    @include('layouts.footer')  
    <!-- menyertakan file footer.blade.php dari folder layouts -->
    <!-- fungsinya: menampilkan bagian footer (hak cipta, informasi tambahan) -->

    <style>
        /* ===== Global Styles ===== */
        body {
            font-family: 'Poppins', sans-serif; /* font modern */
            background: linear-gradient(135deg, #ffe6e6, #e6ccff, #cce6ff); /* gradasi background */
            margin: 0; padding: 0; /* reset margin dan padding */
        }

        .container {
            max-width: 850px; /* lebar maksimal */
            margin: 50px auto; /* posisi tengah + spasi atas bawah */
            background: rgba(255, 255, 255, 0.92); /* background putih transparan */
            padding: 40px; /* ruang dalam */
            border-radius: 18px; /* sudut membulat */
            box-shadow: 0 6px 22px rgba(0,0,0,0.12); /* efek bayangan */
            text-align: center; /* isi rata tengah */
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out; 
            /* animasi halus saat hover */
        }

        .container:hover {
            transform: scale(1.01); /* efek membesar sedikit saat hover */
            box-shadow: 0 10px 28px rgba(0,0,0,0.15); /* bayangan lebih tegas */
        }

        h1 {
            color: #a68dff; /* warna ungu pastel */
            font-size: 2.6rem; /* ukuran besar */
            font-weight: 700; /* tebal */
            margin-bottom: 20px; /* spasi bawah judul */
        }

        p {
            color: #444; /* abu gelap */
            font-size: 1.2rem; /* ukuran teks agak besar */
            line-height: 1.6; /* spasi antar baris */
        }

        footer {
            text-align: center; /* teks rata tengah */
            padding: 15px; /* ruang dalam */
            font-size: 0.95rem; /* ukuran teks agak kecil */
            color: #6c757d; /* abu-abu soft */
            margin-top: 60px; /* jarak atas footer */
        }
    </style>
</body> <!-- penutup body -->

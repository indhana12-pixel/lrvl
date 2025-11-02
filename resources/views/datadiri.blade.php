<body>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #ffe6e6, #e6ccff, #cce6ff);
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: rgba(255, 255, 255, 0.92);
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 6px 22px rgba(0,0,0,0.12);
            text-align: center;
        }

        h1 {
            color: #a68dff; /* pastel purple soft */
            font-size: 2.6rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        p {
            color: #444;
            font-size: 1.2rem;
            line-height: 1.6;
        }

        .container:hover {
            transform: scale(1.01);
            transition: 0.3s ease-in-out;
            box-shadow: 0 10px 28px rgba(0,0,0,0.15);
        }

        .data-diri {
            display: flex;
            align-items: center;
            gap: 25px;
            justify-content: center;
            margin-top: 20px;
            
        }

        .data-diri img {
            width: 175px;
            height: 180px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            
        }

        .biodata p {
            margin: 8px 0;
            text-align: left;
            
        }

        footer {
            text-align: center;
            padding: 15px;
            font-size: 0.95rem;
            color: #6c757d;
            margin-top: 60px; 
        }
    </style>

    @include('layouts.header')

    <div class="container">
        <h1>Halaman Data Diri</h1>

        <div class="data-diri">
            <img src="{{ asset('images/foto-profil.jpg') }}" alt="Foto Profil">

            <div class="biodata">
                <p>Nama        : Indhana Zulfa Mu'azzizah</p>
                <p>NIM         : 2023150100</p>
                <p>Alamat      : Dempel Kalibawang</p>
                <p>Jurusan     : Teknik Informatika</p>
                <p>Universitas :Universitas Sains Al-Qur'an</p>
            </div>
        </div>
    </div>

    @include('layouts.footer')
</body>

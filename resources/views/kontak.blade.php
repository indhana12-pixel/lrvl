<body>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #ffe6e6, #e6ccff, #cce6ff);
            margin: 0;
            padding: 0;
        }  

        .container {
            max - width: 850px;
            margin: 50px auto;
            background: rgba(255, 255, 255, 0.92);
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 6px 22px rgba(0,0,0,0.12);
            text-align: center;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }

        .container:hover {
            transform: scale(1.01);
            box-shadow: 0 10px 28px rgba(0,0,0,0.15);
        }

        h2 {
            color: #a68dff;
            font-size: 2.3rem;
            font-weight: 700;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: 600;
            color: #333;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #ccc;
            padding: 10px;
        }

        .btn-primary {
            background-color: #a68dff;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            color: white;
            font-weight: 600;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: #8b6bff;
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

    <div class="container mt-5 mb-5">
        <h2>Form Kontak</h2>
        <form action="{{ route('kontak.kirim') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" id="nama" name="nama" class="form-control" required>
            </div>

            <div onClick="desc" class="mb-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>

            <div class="mb-6">
                <label for="no_hp" class="form-label">No. HP</label>
                <input type="text" id="no_hp" name="no_hp" class="form-control" required>
            </div>

            <div class="mb-6">
                <label for="pesan" class="form-label">Pesan</label>
                <textarea id="pesan" name="pesan" class="form-control" rows="4" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Kirim</button>
        </form>
    </div>

    @include('layouts.footer')
</body>

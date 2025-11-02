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
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #a68dff;
            color: white;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        tr:hover {
            background: #f1e8ff;
        }

        footer {
            text-align: center;
            padding: 15px;
            font-size: 0.95rem;
            color: #6c757d;
            margin-top: 60px; 
        }

        @media (max-width: 600px) {
            table {
                font-size: 0.9rem;
            }
        }
    </style>

    @include('layouts.header')

    <div class="container">
        <h2>Daftar Aktivitas</h2>
            <a href='{{  route('aktivitas.create') }}' class="btn btn-primary mb-3">
        + Tambah Aktivitas
            </a>
        <table class="table table-bordered mt-10" border-1>
            <thead>
                <tr>
                    <th>Nama Aktivitas</th>
                    <th>Deskripsi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $item)
                <tr>
                    <td>{{ $item->nama_aktivitas }}</td>
                    <td>{{ $item->deskripsi }}</td>
                    <td>{{ date('d-m-Y',strtotime($item->tanggal)) }}</td>
                    <td>{{ $item->status ? 'Selesai' : 'Belum Selesai' }}</td>
                    <td>
                        <a href="{{ route('aktivitas.show', $item->id) }}" class="btn btn-info btn-sm">Show</a>
                        <a href="{{ route('aktivitas.edit', $item->id) }}" class="btn btn-primary btn-sm">Edit</a>
                        <form action="{{ route('aktivitas.destroy', $item->id) }}" method="POST" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @include('layouts.footer')
</body>

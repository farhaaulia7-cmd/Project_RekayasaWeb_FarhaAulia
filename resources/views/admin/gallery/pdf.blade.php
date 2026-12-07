<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Gallery Skincare Korea</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            background-color: #ffffff;
            color: #2563eb;
            font-size: 12px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 25px;
            margin: 0;
        }

        .header h2 {
            font-size: 18px;
            margin: 10px 0 0;
        }

        .tanggal {
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #2563eb;
            padding: 10px;
            text-align: center;
            vertical-align: middle;
        }

        th {
            background-color: #2563eb;
            color: #ffffff;
        }

        td {
            background-color: #ffffff;
            color: #2563eb;
        }

        .gambar-produk {
            width: 65px;
            height: auto;
        }

        .deskripsi {
            text-align: left;
            line-height: 1.5;
        }

        .total {
            margin-top: 20px;
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #2563eb;
            text-align: center;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SKINCARE KOREA</h1>
        <h2>LAPORAN DATA GALLERY PRODUK</h2>
    </div>

    <div class="tanggal">
        Tanggal Cetak: {{ now()->format('d-m-Y') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Deskripsi</th>
                <th>Harga</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($produk as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if (is_file(public_path('images/' . $item->gambar)))
                            <img src="{{ public_path('images/' . $item->gambar) }}" class="gambar-produk">
                        @else
                            Tidak ada gambar
                        @endif
                    </td>
                    <td>{{ $item->nama }}</td>
                    <td class="deskripsi">{{ $item->deskripsi }}</td>
                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada data Gallery.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">
        Total Produk: {{ $produk->count() }}
    </div>

    <div class="footer">
        &copy; {{ now()->format('Y') }} Skincare Korea. All Rights Reserved.
    </div>
</body>
</html>
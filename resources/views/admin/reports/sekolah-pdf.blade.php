<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 10px;
        }
        h1 {
            text-align: center;
            font-size: 16px;
            margin-bottom: 5px;
        }
        .meta-info {
            text-align: center;
            font-size: 10px;
            margin-bottom: 20px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table th {
            background-color: #3b82f6;
            color: white;
            padding: 8px;
            text-align: left;
            font-weight: bold;
        }
        table td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        table tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .footer {
            text-align: right;
            margin-top: 30px;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <h1>LAPORAN DATA SEKOLAH</h1>
    <div class="meta-info">
        <p>Diunduh pada: {{ date('d-m-Y H:i:s') }}</p>
        <p>Total Data: {{ count($sekolahs) }} Sekolah</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Sekolah</th>
                <th>NPSN</th>
                <th>Jenjang</th>
                <th>Status</th>
                <th>Alamat</th>
                <th>Kecamatan</th>
                <th>Telepon</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sekolahs as $index => $sekolah)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $sekolah->nama }}</td>
                <td>{{ $sekolah->npsn ?? '-' }}</td>
                <td>{{ $sekolah->jenjang ?? '-' }}</td>
                <td>{{ $sekolah->status ?? '-' }}</td>
                <td>{{ substr($sekolah->alamat ?? '-', 0, 40) }}</td>
                <td>{{ $sekolah->desa?->kecamatan?->kecamatan ?? '-' }}</td>
                <td>{{ $sekolah->no_telp ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>© {{ date('Y') }} Sistem Database Sekolah - Kota Semarang</p>
    </div>
</body>
</html>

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
    <h1>LAPORAN DATA GURU</h1>
    <div class="meta-info">
        <p>Diunduh pada: {{ date('d-m-Y H:i:s') }}</p>
        <p>Total Data: {{ count($gurus) }} Guru</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Guru</th>
                <th>NIP</th>
                <th>NUPTK</th>
                <th>Jenis Kelamin</th>
                <th>Tanggal Lahir</th>
                <th>Bidang Studi</th>
                <th>Jabatan</th>
                <th>Sekolah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($gurus as $index => $guru)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $guru->nama }}</td>
                <td>{{ $guru->nip ?? '-' }}</td>
                <td>{{ $guru->nuptk ?? '-' }}</td>
                <td>{{ $guru->jenis_kelamin ?? '-' }}</td>
                <td>{{ $guru->tanggal_lahir ?? '-' }}</td>
                <td>{{ $guru->bidang_studi ?? '-' }}</td>
                <td>{{ $guru->jabatan ?? '-' }}</td>
                <td>{{ $guru->sekolah?->nama ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>© {{ date('Y') }} Sistem Database Sekolah - Kota Semarang</p>
    </div>
</body>
</html>

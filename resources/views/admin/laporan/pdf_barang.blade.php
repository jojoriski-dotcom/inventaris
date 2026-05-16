<!DOCTYPE html>
<html>
<head>
    <title>Laporan Barang</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: center;
        }
        h2 {
            text-align: left;
        }
    </style>
</head>
<body>
    <h2>laporan barang</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach($data as $d)
            <tr>
                <td>{{ $no++ }}</td>
                <td>{{ $d->kode }}</td>
                <td>{{ $d->nama }}</td>
                <td>{{ $d->stok }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
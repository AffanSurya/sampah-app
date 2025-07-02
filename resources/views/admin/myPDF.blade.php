<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        color: #333;
    }

    header {
        background-color: #4CAF50;
        color: white;
        padding: 10px 20px;
        text-align: center;
        border-bottom: 3px solid #3A8E46;
    }

    footer {
        background-color: #f1f1f1;
        text-align: center;
        padding: 10px;
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        border-top: 1px solid #ddd;
        font-size: 12px;
    }

    h1 {
        margin: 20px 0;
        text-align: center;
        color: #FFFFFF;
    }

    p {
        text-align: center;
        margin: 0;
        font-size: 14px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
    }

    table thead {
        background-color: #4CAF50;
        color: white;
    }

    table th,
    table td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: center;
        font-size: 14px;
    }

    table tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    table tbody tr:hover {
        background-color: #f1f1f1;
    }

    .summary {
        margin: 20px 0;
        font-size: 14px;
        text-align: center;
    }

    .summary strong {
        color: #4CAF50;
    }
    </style>
</head>

<body>
    <header>
        <h1>{{ $title }}</h1>
        <p>Dicetak Pada: {{ $date }}</p>
    </header>

    <main>
        <div class="summary">
            <p>Berikut adalah hasil laporan sampah pada <strong> {{ $filterInfo }} </strong></p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Lokasi</th>
                    <th>Petugas</th>
                    <th>Organik</th>
                    <th>Anorganik</th>
                    <th>Belum Terpilah</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->tanggal }}</td>
                    <td>{{ $product->lokasi }}</td>
                    <td>{{ $product->petugas }}</td>
                    <td>{{ $product->organik }} kg</td>
                    <td>{{ $product->anorganik }} kg</td>
                    <td>{{ $product->mix }} kg</td>
                    <td>{{ $product->organik + $product->anorganik + $product->mix }} kg</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">No products found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} Pemdes Sidorejo. All rights reserved.</p>
    </footer>
</body>

</html>
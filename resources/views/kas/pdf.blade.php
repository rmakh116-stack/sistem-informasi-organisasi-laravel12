<!DOCTYPE html>
<html>

<head>
    <title>Laporan Kas</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #f2f2f2;
        }

        .text-right {
            text-align: right;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .income {
            color: green;
        }

        .expense {
            color: red;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>Laporan Arus Kas</h2>
        <p>Dicetak pada: {{ now()->format('d M Y H:i') }}</p>
    </div>

    <table>
        <tbody>
            <tr>
                <td><strong>Total Pemasukan</strong></td>
                <td class="text-right">Rp {{ number_format($incomeTotal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Total Pengeluaran</strong></td>
                <td class="text-right">Rp {{ number_format($expenseTotal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Saldo Akhir</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($saldo, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Tipe</th>
                <th>Keterangan</th>
                <th>Anggota</th>
                <th class="text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $trx)
                <tr>
                    <td>{{ $trx->tanggal ? $trx->tanggal->format('d/m/Y') : '-' }}</td>
                    <td>{{ ucwords(strtolower(trim(preg_replace('/\b20\d{2}\b/', '', $trx->kategoriKas->nama_kategori ?? '-')))) }}</td>
                    <td>{{ $trx->tipeKas->nama_tipe ?? '-' }}</td>
                    <td>{{ $trx->keterangan }}</td>
                    <td>{{ $trx->member->nama ?? '-' }}</td>
                    <td class="text-right {{ ($trx->tipeKas->nama_tipe ?? '') == 'Masuk' ? 'income' : 'expense' }}">
                        Rp {{ number_format($trx->jumlah, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="text-right"><strong>Total Saldo</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($saldo, 0, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
    </table>
</body>

</html>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Pengurus</title>
    <style>
        body { font-family: sans-serif; font-size: 10px; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f0f0f0; font-weight: bold; text-transform: uppercase; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #444; padding-bottom: 10px; }
        .meta { margin-bottom: 10px; }
        .meta span { font-weight: bold; }
        .footer { margin-top: 20px; text-align: right; font-size: 8px; color: #777; }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin:0; font-size: 18px;">LAPORAN DATA PENGURUS</h1>
        <p style="margin:5px 0 0 0;">Dicetak pada: {{ now()->format('d M Y H:i') }}</p>
    </div>

    <div class="meta">
        <p>Filter Jabatan: <span>{{ $jabatan ?? 'Semua Jabatan' }}</span></p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th>Nama Pengurus</th>
                <th>No Induk</th>
                <th>Jabatan</th>
                <th>Sub Ranting</th>
                <th>Tingkat</th>
                <th>Gender</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pengurus as $index => $mg)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td><strong>{{ optional($mg->member)->nama ?? '-' }}</strong></td>
                <td>{{ optional($mg->member)->no_induk ?? '-' }}</td>
                <td>{{ $mg->jabatan }}</td>
                <td>{{ optional($mg->member->subRanting)->nama_sub_ranting ?? '-' }}</td>
                <td style="text-align: center;">{{ optional($mg->member->tingkat)->nama_tingkat ?? '-' }}</td>
                <td>{{ optional($mg->member->jenisKelamin)->nama ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Total Pengurus: {{ $pengurus->count() }}
    </div>
</body>
</html>

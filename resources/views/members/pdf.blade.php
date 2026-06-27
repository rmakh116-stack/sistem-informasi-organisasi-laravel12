<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Anggota</title>
    <style>
        body { font-family: sans-serif; font-size: 10px; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 6px; text-align: left; }
        th { background: #f0f0f0; font-weight: bold; text-transform: uppercase; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #444; padding-bottom: 10px; }
        .footer { margin-top: 20px; text-align: right; font-size: 8px; color: #777; }
        .meta { margin-bottom: 10px; }
        .meta span { font-weight: bold; }
        .ni { color: #666; font-size: 9px; }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin:0; font-size: 18px;">LAPORAN DATA ANGGOTA</h1>
        <p style="margin:5px 0 0 0;">Dicetak pada: {{ now()->format('d M Y H:i') }}</p>
    </div>

    <div class="meta">
        <p>
            Periode: <span>{{ $tahun ?? 'Semua Tahun' }}</span> | 
            Desa: <span>{{ $desa ?? 'Semua Desa' }}</span> | 
            Tingkat: <span>{{ $tingkat ? 'Tingkat '.$tingkat : 'Semua Tingkat' }}</span> |
            Gender: <span>{{ $jk ?? 'Semua Gender' }}</span>
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th>Nama / NI</th>
                <th>Sub Ranting (Desa)</th>
                <th>Jabatan</th>
                <th>Tingkat</th>
                <th>Angkatan</th>
                <th>Tahun</th>
                <th>Gender</th>
            </tr>
        </thead>
        <tbody>
            @foreach($members as $index => $m)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>
                    <strong>{{ $m->nama }}</strong><br>
                    <span class="ni">NI: {{ $m->no_induk ?? '-' }}</span>
                </td>
                <td>{{ $m->sub_ranting_name ?? '-' }}</td>
                <td>{{ $m->jabatan_name ?? 'Warga (Biasa)' }}</td>
                <td>{{ $m->tingkat_name ?? '-' }}</td>
                <td style="text-align: center;">A-{{ $m->angkatan ?? '-' }}</td>
                <td style="text-align: center;">{{ $m->tahun_pengesahan ?? '-' }}</td>
                <td>{{ $m->gender_name ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Halaman 1 dari 1 | Total Anggota: {{ $members->count() }}
    </div>
</body>
</html>

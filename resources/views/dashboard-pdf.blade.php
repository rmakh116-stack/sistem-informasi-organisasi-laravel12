<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <title>Laporan Lengkap Dashboard</title>
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: DejaVu Sans, Arial, sans-serif;
      font-size: 10.5px;
      color: #0f172a;
      margin: 0;
      padding: 0;
    }

    @page {
      margin: 20px 18px 24px 18px;
    }

    .doc-header {
      margin-top: 10px;
      margin-bottom: 12px;
      padding: 10px 12px;
      border: 1px solid #dbe4ff;
      border-radius: 10px;
      background: #f7f9ff;
    }

    .doc-title {
      margin: 0;
      font-size: 17px;
      letter-spacing: 0.2px;
      color: #1e3a8a;
    }

    .doc-meta {
      margin-top: 4px;
      color: #475569;
      font-size: 10px;
    }

    .section {
      margin-top: 14px;
    }

    .section-title {
      margin: 0 0 8px 0;
      font-size: 12px;
      font-weight: 700;
      color: #1e293b;
      padding-bottom: 5px;
      border-bottom: 2px solid #e2e8f0;
    }

    .kpi-grid {
      width: 100%;
      border-collapse: separate;
      border-spacing: 8px;
      margin: -8px;
    }

    .kpi-card {
      border: 1px solid #dbe4ff;
      border-radius: 10px;
      background: #ffffff;
      padding: 8px 10px;
      vertical-align: top;
    }

    .kpi-label {
      color: #64748b;
      font-size: 9.5px;
      margin-bottom: 3px;
    }

    .kpi-value {
      color: #0f172a;
      font-weight: 700;
      font-size: 12px;
      margin: 0;
    }

    .kpi-note {
      font-size: 9px;
      color: #64748b;
      margin-top: 2px;
    }

    .pill {
      display: inline-block;
      font-size: 9px;
      font-weight: 700;
      color: #1d4ed8;
      border: 1px solid #bfdbfe;
      background: #eff6ff;
      border-radius: 999px;
      padding: 2px 8px;
      margin-bottom: 6px;
    }

    table.data {
      width: 100%;
      border-collapse: collapse;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      overflow: hidden;
    }

    table.data th {
      background: #f1f5f9;
      color: #334155;
      font-size: 9.5px;
      text-transform: uppercase;
      letter-spacing: 0.25px;
      border-bottom: 1px solid #e2e8f0;
      padding: 6px 7px;
      text-align: left;
    }

    table.data td {
      border-top: 1px solid #edf2f7;
      padding: 5px 7px;
      vertical-align: top;
    }

    table.data tbody tr:nth-child(even) {
      background: #fafcff;
    }

    .right { text-align: right; }
    .center { text-align: center; }
    .muted { color: #64748b; }
    .page-break { page-break-before: always; }

    .footer {
      position: fixed;
      bottom: -14px;
      left: 0;
      right: 0;
      font-size: 9px;
      color: #64748b;
      border-top: 1px solid #e2e8f0;
      padding-top: 6px;
    }
  </style>
</head>

<body>
  @php
    $fmt = fn($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
  @endphp

  @include('components.kop-pdf')

  <div class="doc-header">
    <h1 class="doc-title">Laporan Lengkap Sistem Informasi Organisasi</h1>
    <div class="doc-meta">
      Periode Data: Keseluruhan |
      Dicetak: {{ $printedAt->format('d M Y H:i:s') }} |
      Total Baris Data:
      {{ $allUsers->count() + $allMembers->count() + $allTransactions->count() + $managements->count() }}
    </div>
  </div>

  <div class="section">
    <h2 class="section-title">Ringkasan Utama</h2>
    <table class="kpi-grid">
      <tr>
        <td class="kpi-card">
          <div class="kpi-label">Total Pengguna</div>
          <p class="kpi-value">{{ $totalUsers }}</p>
        </td>
        <td class="kpi-card">
          <div class="kpi-label">Total Anggota</div>
          <p class="kpi-value">{{ $totalMembers }}</p>
        </td>
        <td class="kpi-card">
          <div class="kpi-label">Total Transaksi</div>
          <p class="kpi-value">{{ $totalTransaksi }}</p>
        </td>
        <td class="kpi-card">
          <div class="kpi-label">Saldo Organisasi</div>
          <p class="kpi-value">{{ $fmt($totalSaldo) }}</p>
        </td>
      </tr>
      <tr>
        <td class="kpi-card">
          <div class="kpi-label">Kas Masuk (Bulan Ini)</div>
          <p class="kpi-value">{{ $fmt($totalIncome) }}</p>
          <div class="kpi-note">Akumulasi pemasukan bulan berjalan</div>
        </td>
        <td class="kpi-card">
          <div class="kpi-label">Kas Keluar (Bulan Ini)</div>
          <p class="kpi-value">{{ $fmt($totalExpense) }}</p>
          <div class="kpi-note">Akumulasi pengeluaran bulan berjalan</div>
        </td>
        <td class="kpi-card">
          <div class="kpi-label">Komposisi Gender</div>
          <p class="kpi-value">{{ $memberMale }} L / {{ $memberFemale }} P</p>
        </td>
        <td class="kpi-card">
          <div class="kpi-label">Distribusi Tingkat</div>
          <p class="kpi-value">{{ $memberT1 }} / {{ $memberT2 }} / {{ $memberT3 }}</p>
          <div class="kpi-note">Tingkat 1 / 2 / 3</div>
        </td>
      </tr>
    </table>
  </div>

  <div class="section">
    <span class="pill">Sub Ranting</span>
    <h2 class="section-title">Distribusi Anggota per Sub Ranting</h2>
    <table class="data">
      <thead>
        <tr>
          <th style="width: 42px;">No</th>
          <th>Sub Ranting</th>
          <th class="right" style="width: 110px;">Jumlah Anggota</th>
        </tr>
      </thead>
      <tbody>
        @forelse($membersByRayon as $row)
          <tr>
            <td class="center">{{ $loop->iteration }}</td>
            <td>{{ $row->sub_ranting }}</td>
            <td class="right">{{ number_format($row->total) }}</td>
          </tr>
        @empty
          <tr><td colspan="3" class="center muted">Tidak ada data sub ranting.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="page-break"></div>
  <div class="section">
    <span class="pill">Pengguna</span>
    <h2 class="section-title">Data Pengguna</h2>
    <table class="data">
      <thead>
        <tr>
          <th style="width: 42px;">No</th>
          <th>Nama</th>
          <th>Email</th>
          <th style="width: 180px;">Role</th>
        </tr>
      </thead>
      <tbody>
        @forelse($allUsers as $u)
          <tr>
            <td class="center">{{ $loop->iteration }}</td>
            <td>{{ $u->nama ?? $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td>{{ method_exists($u, 'getRoleNames') ? ($u->getRoleNames()->implode(', ') ?: '-') : '-' }}</td>
          </tr>
        @empty
          <tr><td colspan="4" class="center muted">Tidak ada data pengguna.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="page-break"></div>
  <div class="section">
    <span class="pill">Keanggotaan</span>
    <h2 class="section-title">Data Anggota</h2>
    <table class="data">
      <thead>
        <tr>
          <th style="width: 42px;">No</th>
          <th>Nama</th>
          <th>Sub Ranting</th>
          <th>Jabatan</th>
          <th style="width: 60px;">Tingkat</th>
          <th style="width: 85px;">Gender</th>
          <th class="right" style="width: 55px;">Umur</th>
        </tr>
      </thead>
      <tbody>
        @forelse($allMembers as $m)
          <tr>
            <td class="center">{{ $loop->iteration }}</td>
            <td>
              <div>{{ $m->nama }}</div>
              @if($m->no_induk)
                <div style="font-size: 8px; color: #64748b;">NI: {{ $m->no_induk }}</div>
              @endif
            </td>
            <td>{{ $m->subRanting->nama_sub_ranting ?? '-' }}</td>
            <td>{{ $m->jabatan->nama_jabatan ?? '-' }}</td>
            <td class="center">{{ $m->tingkat->nama_tingkat ?? '-' }}</td>
            <td>{{ $m->jenisKelamin->nama ?? '-' }}</td>
            <td class="right">{{ $m->umur }}</td>
          </tr>
        @empty
          <tr><td colspan="7" class="center muted">Tidak ada data anggota.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="page-break"></div>
  <div class="section">
    <span class="pill">Keuangan</span>
    <h2 class="section-title">Data Transaksi Kas</h2>
    <table class="data">
      <thead>
        <tr>
          <th style="width: 42px;">No</th>
          <th style="width: 72px;">Tanggal</th>
          <th style="width: 95px;">Kategori</th>
          <th style="width: 55px;">Tipe</th>
          <th style="width: 120px;">Anggota</th>
          <th class="right" style="width: 92px;">Jumlah</th>
          <th>Keterangan</th>
        </tr>
      </thead>
      <tbody>
        @forelse($allTransactions as $t)
          <tr>
            <td class="center">{{ $loop->iteration }}</td>
            <td>{{ \Carbon\Carbon::parse($t->tanggal)->format('d-m-Y') }}</td>
            <td>{{ $t->kategoriKas->nama_kategori ?? '-' }}</td>
            <td>{{ $t->tipeKas->nama_tipe ?? '-' }}</td>
            <td>{{ $t->member->nama ?? '-' }}</td>
            <td class="right">{{ $fmt($t->jumlah) }}</td>
            <td>{{ $t->keterangan ?: '-' }}</td>
          </tr>
        @empty
          <tr><td colspan="7" class="center muted">Tidak ada data transaksi.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="page-break"></div>
  <div class="section">
    <span class="pill">Kepengurusan</span>
    <h2 class="section-title">Data Kepengurusan</h2>
    <table class="data">
      <thead>
        <tr>
          <th style="width: 42px;">No</th>
          <th style="width: 170px;">Jabatan</th>
          <th>Nama Pengurus</th>
          <th style="width: 170px;">Sub Ranting</th>
        </tr>
      </thead>
      <tbody>
        @forelse($managements as $mg)
          <tr>
            <td class="center">{{ $loop->iteration }}</td>
            <td>{{ $mg->jabatan }}</td>
            <td>{{ $mg->member->nama ?? '-' }}</td>
            <td>{{ $mg->member->subRanting->nama_sub_ranting ?? '-' }}</td>
          </tr>
        @empty
          <tr><td colspan="4" class="center muted">Tidak ada data kepengurusan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="footer">
    Dokumen ini dihasilkan otomatis oleh Sistem Informasi Organisasi.
  </div>
</body>

</html>

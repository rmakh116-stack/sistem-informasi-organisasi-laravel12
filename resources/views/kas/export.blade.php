<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Arus Kas</title>
    <style>
        @page { margin: 28px 28px; }
        body { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; font-size: 12px; color:#0f172a; }
        .muted { color:#64748b; }
        .title { font-weight:700; font-size:18px; text-align:center; margin:6px 0 2px; }
        .subtitle { text-align:center; color:#64748b; margin-bottom:12px; }

        .banner { margin-top:10px; border-radius:8px; overflow:hidden; }
        .banner-top { background:#1e3a8a; color:#fff; padding:8px 12px; font-weight:700; font-size:14px; }
        .banner-mid { background:#f59e0b; color:#fff; padding:10px 12px; font-weight:700; text-align:center; font-size:16px; }

        .section { margin-top:14px; }
        .section-title { color:#dc2626; font-weight:800; margin-bottom:6px; }
        .table { width:100%; border-collapse:collapse; }
        .table th, .table td { padding:6px 8px; }
        .table .rp { width: 18px; text-align:right; color:#334155; }
        .table .amount { width: 160px; text-align:right; font-variant-numeric: tabular-nums; }
        .table .code { width: 70px; color:#475569; }
        .row { border-bottom:1px dotted #cbd5e1; }
        .row:last-child { border-bottom:0; }
        .total { font-weight:700; }
        .total .amount { border-top:2px solid #0f172a; }
        .grand { font-weight:800; }

        .footer-summary { margin-top:14px; text-align:right; font-weight:700; }
    </style>
    @php
      $periodText = $period ?? now()->translatedFormat('j F Y');
    @endphp
  </head>
  <body>
    @include('components.kop-pdf')

    <div class="banner">
      <div class="banner-top">Laporan Keuangan</div>
      <div class="banner-mid">Arus Kas</div>
    </div>
    <div class="subtitle">Periode: {{ $periodText }}</div>

    <div class="section">
      <div class="section-title">Aktivitas Operasi</div>
      <table class="table">
        <tbody>
          <tr><td colspan="4" class="muted" style="padding-top:8px; padding-bottom:4px;">Arus kas masuk:</td></tr>
          @forelse(($incomesByCategory ?? collect()) as $row)
            <tr class="row">
              <td class="code">&nbsp;</td>
              <td>{{ $row->category }}</td>
              <td class="rp">Rp</td>
              <td class="amount">@rupiah($row->total)</td>
            </tr>
          @empty
            <tr><td colspan="4" class="muted">Tidak ada pemasukan.</td></tr>
          @endforelse
          <tr class="total">
            <td colspan="2">Total arus kas masuk</td>
            <td class="rp">Rp</td>
            <td class="amount">@rupiah($totalIncome ?? 0)</td>
          </tr>

          <tr><td colspan="4" class="muted" style="padding-top:14px; padding-bottom:4px;">Arus kas keluar:</td></tr>
          @forelse(($expensesByCategory ?? collect()) as $row)
            <tr class="row">
              <td class="code">&nbsp;</td>
              <td>{{ $row->category }}</td>
              <td class="rp">Rp</td>
              <td class="amount">@rupiah($row->total)</td>
            </tr>
          @empty
            <tr><td colspan="4" class="muted">Tidak ada pengeluaran.</td></tr>
          @endforelse
          <tr class="total">
            <td colspan="2">Total arus kas keluar</td>
            <td class="rp">Rp</td>
            <td class="amount">@rupiah($totalExpense ?? 0)</td>
          </tr>

          <tr class="grand">
            <td colspan="2">Arus kas aktivitas operasi</td>
            <td class="rp">Rp</td>
            <td class="amount">@rupiah(($netOperating ?? 0))</td>
          </tr>
        </tbody>
      </table>
    </div>

    @if(($accounts ?? collect())->count() > 1)
      <div class="footer-summary">Saldo Akhir Semua Akun: @rupiah($grandBalance ?? 0)</div>
    @endif
  </body>
</html>

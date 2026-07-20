<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Slip Gaji - {{ $karyawan->nama }}</title>
<style>
  @page { size: A5 portrait; margin: 15mm; }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: sans-serif; font-size: 11px; color: #222; }
  .header { text-align: center; margin-bottom: 16px; border-bottom: 2px solid #222; padding-bottom: 10px; }
  .header h1 { font-size: 16px; margin-bottom: 2px; }
  .header p { font-size: 10px; color: #666; }
  .info { display: flex; justify-content: space-between; margin-bottom: 14px; font-size: 10px; }
  table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
  th, td { padding: 5px 8px; text-align: left; border-bottom: 1px solid #ccc; font-size: 10px; }
  th { background: #f0f0f0; text-transform: uppercase; font-size: 9px; letter-spacing: 0.5px; }
  td.num { text-align: right; font-family: monospace; }
  th.num { text-align: right; }
  .total-row { border-top: 2px solid #222; font-weight: bold; }
  .total-row td { border-bottom: none; padding-top: 8px; }
  .stamp { text-align: center; margin-top: 20px; }
  .stamp-box { display: inline-block; border: 2px solid #a6362a; border-radius: 50%; width: 80px; height: 80px; line-height: 80px; color: #a6362a; font-weight: bold; font-size: 14px; transform: rotate(-10deg); opacity: 0.7; }
  .footer { margin-top: 20px; font-size: 9px; color: #888; text-align: center; border-top: 1px solid #ddd; padding-top: 8px; }
</style>
</head>
<body>
<div class="header">
  <h1>C389 Cafe</h1>
  <p>Jl. Contoh No. 123, Jakarta &mdash; Slip Gaji Karyawan</p>
</div>
<div class="info">
  <div>
    <strong>NIP:</strong> {{ $karyawan->nip }}<br>
    <strong>Nama:</strong> {{ $karyawan->nama }}<br>
    <strong>Jabatan:</strong> {{ $karyawan->jabatan }}
  </div>
  <div style="text-align:right;">
    <strong>Periode:</strong> {{ \Carbon\Carbon::parse($periode ?? $slip->periode)->translatedFormat('F Y') }}<br>
    <strong>Tanggal Cetak:</strong> {{ now()->translatedFormat('d F Y') }}
  </div>
</div>
<table>
  <thead><tr><th>Deskripsi</th><th class="num">Jumlah</th></tr></thead>
  <tbody>
    <tr><td>Gaji Pokok</td><td class="num">Rp {{ number_format($karyawan->gaji_pokok, 0, ',', '.') }}</td></tr>
    <tr><td>Tunjangan</td><td class="num">Rp {{ number_format($karyawan->tunjangan, 0, ',', '.') }}</td></tr>
    <tr><td>Upah Lembur ({{ $karyawan->jam_lembur }} jam x Rp {{ number_format($karyawan->tarif_lembur_per_jam, 0, ',', '.') }})</td><td class="num">Rp {{ number_format($upah_lembur, 0, ',', '.') }}</td></tr>
    <tr class="total-row"><td>Gaji Bruto</td><td class="num">Rp {{ number_format($slip->gaji_bruto, 0, ',', '.') }}</td></tr>
  </tbody>
</table>
<table>
  <thead><tr><th>Potongan</th><th class="num">Jumlah</th></tr></thead>
  <tbody>
    <tr><td>BPJS Kesehatan (1%)</td><td class="num">- Rp {{ number_format($slip->potongan_bpjs, 0, ',', '.') }}</td></tr>
    <tr><td>PPh21 (5% di atas 5jt)</td><td class="num">- Rp {{ number_format($slip->potongan_pph21, 0, ',', '.') }}</td></tr>
    <tr class="total-row"><td>Total Potongan</td><td class="num">- Rp {{ number_format($slip->potongan_bpjs + $slip->potongan_pph21, 0, ',', '.') }}</td></tr>
  </tbody>
</table>
<table>
  <tbody>
    <tr class="total-row" style="font-size:12px;"><td>GAJI BERSIH DITERIMA</td><td class="num" style="font-size:12px;">Rp {{ number_format($slip->gaji_bersih, 0, ',', '.') }}</td></tr>
  </tbody>
</table>
<div class="stamp"><div class="stamp-box">LUNAS</div></div>
<div class="footer">Dicetak otomatis oleh MyCafe &mdash; {{ now()->format('d/m/Y H:i') }}</div>
</body>
</html>

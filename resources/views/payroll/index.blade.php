@extends('layouts.app')
@section('title', 'Dashboard Gaji')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Dashboard Gaji</h1>
    <p class="text-gray-600">Ringkasan data karyawan dan estimasi beban gaji untuk periode berjalan.</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="text-sm text-gray-500 uppercase tracking-wide">Jumlah Karyawan</div>
        <div class="text-3xl font-bold text-amber-600 mt-2" id="stat-jumlah">&mdash;</div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="text-sm text-gray-500 uppercase tracking-wide">Total Gaji Kotor / Bulan</div>
        <div class="text-3xl font-bold text-amber-600 mt-2" id="stat-total">&mdash;</div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="text-sm text-gray-500 uppercase tracking-wide">Rata-rata per Karyawan</div>
        <div class="text-3xl font-bold text-amber-600 mt-2" id="stat-rata">&mdash;</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
        <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Total Gaji Kotor per Jabatan</div>
        <canvas id="chart-gaji" height="200"></canvas>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
        <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Komposisi Karyawan per Jabatan</div>
        <canvas id="chart-karyawan" height="200"></canvas>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100">
    <div class="px-5 py-4 border-b border-gray-100">
        <h2 class="font-semibold text-gray-800">Data Karyawan</h2>
    </div>
    <div class="p-5 overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-gray-500 border-b border-gray-100">
                    <th class="text-left py-2">NIP</th>
                    <th class="text-left py-2">Nama</th>
                    <th class="text-left py-2">Jabatan</th>
                    <th class="text-right py-2">Gaji Pokok</th>
                    <th class="text-right py-2">Tunjangan</th>
                </tr>
            </thead>
            <tbody id="dashboard-rows"></tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0/dist/chartjs-plugin-datalabels.min.js" defer></script>
<script>
window.addEventListener('DOMContentLoaded', () => Chart.register(ChartDataLabels));
const API_BASE = '{{ url("/payroll-api") }}';
const rupiah = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

(async function(){
    try {
        const [dashRes, rekapRes] = await Promise.all([
            fetch(`${API_BASE}/dashboard`),
            fetch(`${API_BASE}/rekap`)
        ]);
        const data = await dashRes.json();
        document.getElementById('stat-jumlah').textContent = data.jumlah_karyawan;
        document.getElementById('stat-total').textContent = rupiah(data.total_gaji_kotor);
        document.getElementById('stat-rata').textContent = rupiah(data.rata_rata);
        document.getElementById('dashboard-rows').innerHTML = data.karyawan.map(k => `
            <tr class="border-b border-gray-50">
                <td class="py-2">${k.nip}</td>
                <td class="py-2 font-medium">${k.nama}</td>
                <td class="py-2"><span class="px-2 py-0.5 bg-gray-100 text-gray-600 rounded text-xs">${k.jabatan}</span></td>
                <td class="py-2 text-right">${rupiah(k.gaji_pokok)}</td>
                <td class="py-2 text-right">${rupiah(k.tunjangan)}</td>
            </tr>`).join('');

        const rekap = await rekapRes.json();
        const labels = rekap.map(r => r.jabatan);
        const gajiData = rekap.map(r => parseFloat(r.total_gaji_kotor));
        const jumlahData = rekap.map(r => r.jumlah_karyawan);
        const colors = ['#d97706','#dc2626','#2563eb','#059669','#7c3aed','#ea580c','#0891b2'];

        new Chart(document.getElementById('chart-gaji'), {
            type: 'bar',
            data: { labels, datasets: [{ label: 'Total Gaji Kotor', data: gajiData, backgroundColor: colors }] },
            options: {
                responsive: true,
                plugins: { legend: { display: false }, datalabels: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + (v/1000000).toFixed(0) + 'jt' } } }
            }
        });

        new Chart(document.getElementById('chart-karyawan'), {
            type: 'doughnut',
            data: { labels, datasets: [{ data: jumlahData, backgroundColor: colors }] },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' },
                    datalabels: {
                        color: '#fff',
                        font: { weight: 'bold', size: 12 },
                        formatter: (value, ctx) => {
                            let sum = ctx.dataset.data.reduce((a, b) => a + b, 0);
                            return ((value / sum) * 100).toFixed(0) + '%';
                        }
                    }
                }
            }
        });
    } catch(e) {
        console.error('Dashboard error:', e);
    }
})();
</script>
@endpush

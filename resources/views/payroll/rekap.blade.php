@extends('layouts.app')
@section('title', 'Rekap Jabatan')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Rekap per Jabatan</h1>
    <p class="text-gray-600">Rekapitulasi gaji berdasarkan jabatan.</p>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6">
    <div class="p-5 overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-gray-500 border-b border-gray-100">
                    <th class="text-left py-2">No</th>
                    <th class="text-left py-2">Jabatan</th>
                    <th class="text-right py-2">Jumlah Karyawan</th>
                    <th class="text-right py-2">Total Gaji Pokok</th>
                    <th class="text-right py-2">Total Tunjangan</th>
                    <th class="text-right py-2">Total Gaji Kotor</th>
                </tr>
            </thead>
            <tbody id="rekap-rows">
                <tr><td colspan="6" class="text-center py-6 text-gray-500">Memuat data...</td></tr>
            </tbody>
            <tfoot id="rekap-foot" class="hidden">
                <tr class="font-semibold border-t-2 border-gray-300">
                    <td colspan="2" class="text-right py-2 text-xs text-gray-500 uppercase">Total</td>
                    <td class="text-right py-2" id="foot-jumlah">0</td>
                    <td class="text-right py-2" id="foot-pokok">Rp 0</td>
                    <td class="text-right py-2" id="foot-tunjangan">Rp 0</td>
                    <td class="text-right py-2" id="foot-kotor">Rp 0</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
        <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Total Gaji Kotor per Jabatan</div>
        <canvas id="chart-gaji" height="200"></canvas>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
        <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Komposisi Karyawan per Jabatan</div>
        <canvas id="chart-karyawan" height="200"></canvas>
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
        const res = await fetch(`${API_BASE}/rekap`);
        const data = await res.json();
        if(!data.length){
            document.getElementById('rekap-rows').innerHTML = '<tr><td colspan="6" class="text-center py-6 text-gray-500">Belum ada data rekap.</td></tr>';
            return;
        }
        const colors = ['#d97706','#dc2626','#2563eb','#059669','#7c3aed','#ea580c','#0891b2'];
        let totalJumlah = 0, totalPokok = 0, totalTunjangan = 0, totalKotor = 0;
        document.getElementById('rekap-rows').innerHTML = data.map((r, i) => {
            totalJumlah += r.jumlah_karyawan;
            totalPokok += parseFloat(r.total_gaji_pokok || 0);
            totalTunjangan += parseFloat(r.total_tunjangan || 0);
            totalKotor += parseFloat(r.total_gaji_kotor);
            return `<tr class="border-b border-gray-50">
                <td class="py-2">${i + 1}</td>
                <td class="py-2"><span class="px-2 py-0.5 bg-gray-100 text-gray-600 rounded text-xs">${r.jabatan}</span></td>
                <td class="py-2 text-right">${r.jumlah_karyawan}</td>
                <td class="py-2 text-right">${rupiah(parseFloat(r.total_gaji_pokok || 0))}</td>
                <td class="py-2 text-right">${rupiah(parseFloat(r.total_tunjangan || 0))}</td>
                <td class="py-2 text-right">${rupiah(parseFloat(r.total_gaji_kotor))}</td>
            </tr>`;
        }).join('');
        document.getElementById('foot-jumlah').textContent = totalJumlah;
        document.getElementById('foot-pokok').textContent = rupiah(totalPokok);
        document.getElementById('foot-tunjangan').textContent = rupiah(totalTunjangan);
        document.getElementById('foot-kotor').textContent = rupiah(totalKotor);
        document.getElementById('rekap-foot').classList.remove('hidden');

        const labels = data.map(r => r.jabatan);
        const gajiData = data.map(r => parseFloat(r.total_gaji_kotor));
        const jumlahData = data.map(r => r.jumlah_karyawan);
        new Chart(document.getElementById('chart-gaji'), {
            type: 'bar',
            data: { labels, datasets: [{ label: 'Total Gaji Kotor', data: gajiData, backgroundColor: colors }] },
            options: { responsive: true, plugins: { legend: { display: false }, datalabels: { display: false } }, scales: { y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + (v/1000000).toFixed(0) + 'jt' } } } }
        });
        new Chart(document.getElementById('chart-karyawan'), {
            type: 'doughnut',
            data: { labels, datasets: [{ data: jumlahData, backgroundColor: colors }] },
            options: { responsive: true, plugins: { legend: { position: 'bottom' }, datalabels: { color: '#fff', font: { weight: 'bold', size: 12 }, formatter: (value, ctx) => { let sum = ctx.dataset.data.reduce((a, b) => a + b, 0); return ((value / sum) * 100).toFixed(0) + '%'; } } } }
        });
    } catch(e) {
        console.error('Rekap error:', e);
        document.getElementById('rekap-rows').innerHTML = '<tr><td colspan="6" class="text-center py-6 text-red-500">Gagal memuat data.</td></tr>';
    }
})();
</script>
@endpush

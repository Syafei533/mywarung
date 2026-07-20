@extends('layouts.app')
@section('title', 'Proses Gaji')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Proses Gaji</h1>
    <p class="text-gray-600">Pilih karyawan dan periode, lalu hitung slip gaji.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Karyawan</label>
                <select id="sel-karyawan" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    <option value="">Memuat data...</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Periode</label>
                <input type="month" id="inp-periode" value="{{ date('Y-m') }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
            </div>
            <button id="btn-hitung" class="px-6 py-2.5 bg-amber-600 hover:bg-amber-700 text-white font-medium rounded-lg transition text-sm">Hitung &amp; Cetak Slip</button>
            <button id="btn-batch" class="px-6 py-2.5 bg-amber-800 hover:bg-amber-900 text-white font-medium rounded-lg transition text-sm ml-2">Proses Batch (Semua)</button>
            <a id="btn-pdf" href="#" target="_blank" class="px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition text-sm hidden inline-block mt-2">Cetak Slip PDF</a>
            <p class="mt-4 text-xs text-gray-500 border-l-2 border-amber-400 pl-3">BPJS: 1% dari (gaji pokok + tunjangan). PPh21: 5% dari bagian gaji bruto di atas Rp 5.000.000.</p>
        </div>
    </div>

    <div>
        <div id="slip" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hidden">
            <div class="text-center mb-4">
                <h3 class="text-lg font-bold text-gray-800" id="slip-nama">&mdash;</h3>
                <p class="text-sm text-gray-500" id="slip-meta">&mdash;</p>
            </div>
            <div class="space-y-2 border-t border-gray-200 pt-4">
                <div class="flex justify-between text-sm"><span>Gaji pokok + tunjangan</span><span class="font-mono" id="slip-pokok">Rp 0</span></div>
                <div class="flex justify-between text-sm"><span>Upah lembur</span><span class="font-mono" id="slip-lembur">Rp 0</span></div>
                <div class="flex justify-between text-sm font-semibold border-t border-gray-200 pt-2"><span>Gaji bruto</span><span class="font-mono" id="slip-bruto">Rp 0</span></div>
                <div class="flex justify-between text-sm text-red-600"><span>Potongan BPJS (1%)</span><span class="font-mono" id="slip-bpjs">- Rp 0</span></div>
                <div class="flex justify-between text-sm text-red-600"><span>Potongan PPh21 (5% di atas 5jt)</span><span class="font-mono" id="slip-pph21">- Rp 0</span></div>
                <div class="flex justify-between text-sm font-bold text-lg border-t-2 border-gray-800 pt-2 mt-2"><span>Gaji bersih</span><span class="font-mono" id="slip-bersih">Rp 0</span></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const API_BASE = '{{ url("/payroll-api") }}';
const rupiah = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');
let karyawanList = [];
let currentKaryawanId = null;

(async function(){
    try {
        const res = await fetch(`${API_BASE}/karyawan`);
        karyawanList = await res.json();
        const sel = document.getElementById('sel-karyawan');
        sel.innerHTML = karyawanList.map(k => `<option value="${k.id}">${k.nip} — ${k.nama}</option>`).join('');
    } catch(e) {
        console.error(e);
        document.getElementById('sel-karyawan').innerHTML = '<option value="">Gagal memuat data</option>';
    }
})();

document.getElementById('btn-hitung').addEventListener('click', async function(){
    const karyawanId = document.getElementById('sel-karyawan').value;
    const periode = document.getElementById('inp-periode').value || '{{ date("Y-m") }}';
    if(!karyawanId){ alert('Pilih karyawan terlebih dahulu'); return; }
    currentKaryawanId = karyawanId;
    this.disabled = true; this.textContent = 'Menghitung...';
    try {
        const res = await fetch(`${API_BASE}/karyawan/${karyawanId}/proses`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: JSON.stringify({ periode })
        });
        if(!res.ok) throw new Error('Gagal');
        const slip = await res.json();
        const k = karyawanList.find(k => k.id == karyawanId);
        document.getElementById('slip').classList.remove('hidden');
        document.getElementById('slip-nama').textContent = k ? k.nama : '—';
        document.getElementById('slip-meta').textContent = `${k ? k.nip : ''} · ${k ? k.jabatan : ''} · Periode ${periode}`;
        document.getElementById('slip-pokok').textContent = rupiah(parseFloat(k ? k.gaji_pokok : 0) + parseFloat(k ? k.tunjangan : 0));
        document.getElementById('slip-lembur').textContent = rupiah(parseFloat(k ? k.jam_lembur : 0) * parseFloat(k ? k.tarif_lembur_per_jam : 0));
        document.getElementById('slip-bruto').textContent = rupiah(parseFloat(slip.gaji_bruto));
        document.getElementById('slip-bpjs').textContent = '- ' + rupiah(parseFloat(slip.potongan_bpjs));
        document.getElementById('slip-pph21').textContent = '- ' + rupiah(parseFloat(slip.potongan_pph21));
        document.getElementById('slip-bersih').textContent = rupiah(parseFloat(slip.gaji_bersih));
        const pdfBtn = document.getElementById('btn-pdf');
        pdfBtn.href = `/slip/${karyawanId}/${periode}/pdf`;
        pdfBtn.classList.remove('hidden');
    } catch(e) {
        console.error(e);
        alert('Gagal memproses gaji');
    } finally {
        this.disabled = false; this.textContent = 'Hitung & Cetak Slip';
    }
});

document.getElementById('btn-batch').addEventListener('click', async function(){
    const periode = document.getElementById('inp-periode').value || '{{ date("Y-m") }}';
    this.disabled = true; this.textContent = 'Memproses...';
    try {
        const res = await fetch(`${API_BASE}/karyawan/proses-batch`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: JSON.stringify({ periode })
        });
        if(!res.ok) throw new Error('Gagal batch');
        const hasil = await res.json();
        alert(`Berhasil memproses ${hasil.length} slip gaji untuk periode ${periode}`);
    } catch(e) {
        console.error(e);
        alert('Gagal memproses batch');
    } finally {
        this.disabled = false; this.textContent = 'Proses Batch (Semua Karyawan)';
    }
});
</script>
@endpush

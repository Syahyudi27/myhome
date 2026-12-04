@extends('layouts.master')
@section('title', 'Simulasi KPR - Arunika')

@section('content')
<x-nav-home />

<!-- Container disamakan lebarnya dengan navbar (max-w-6xl mx-auto) -->
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-36 mb-20">
    
    <!-- Header Halaman -->
    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-900">Simulasi Kredit Pemilikan Rumah (KPR)</h1>
        <p class="text-sm md:text-base text-gray-500 mt-1">Masukkan rincian harga dan pinjaman untuk melihat estimasi cicilan bulanan Anda.</p>
    </div>

    <!-- Grid 2 Kolom: Kiri Form (7 kolom), Kanan Hasil (5 kolom) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- KOLOM KIRI: FORM INPUT -->
        <div class="lg:col-span-7 bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">
            <form id="formKpr" class="space-y-5">
                <!-- Input Harga Properti -->
                <div>
                    <label for="hargaProperti" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Harga Properti (Rp)
                    </label>
                    <input type="text" inputmode="numeric" id="hargaProperti" value="1.400.000.000" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none text-gray-800 font-medium"
                        placeholder="">
                </div>

                <!-- Input Uang Muka (DP) -->
                <div class="grid grid-cols-3 gap-4">
                    <div class="col-span-2">
                        <label for="dpNominal" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Uang Muka / DP (Rp)
                        </label>
                        <input type="text" inputmode="numeric" id="dpNominal" required readonly
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none text-gray-800 font-medium" placeholder="0">
                    </div>
                    <div>
                        <label for="dpPersen" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            DP (%)
                        </label>
                        <input type="number" id="dpPersen" min="0" max="99" step="0.1"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none text-gray-800 font-medium" placeholder="Masukan DP (Rp)">
                    </div>
                </div>

                <!-- Input Suku Bunga & Tenor -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="sukuBunga" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Suku Bunga (% / Tahun)
                        </label>
                        <input type="number" id="sukuBunga" min="0" max="50" step="0.01" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none text-gray-800 font-medium" placeholder="Masukan Suku Bunga">
                        <p class="text-xs text-gray-400 mt-1.5">Rata-rata promo KPR: 4% – 6%</p>
                    </div>

                    <div>
                        <label for="tenor" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Jangka Waktu (Tahun)
                        </label>
                        <input type="number" id="tenor" value="15" min="1" max="30" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none text-gray-800 font-medium">
                        <p class="text-xs text-gray-400 mt-1.5">Maksimal 25 – 30 tahun</p>
                    </div>
                </div>

                <!-- Tombol Hitung (Warna disesuaikan dengan tema hijau Arunika) -->
                <div class="pt-2">
                    <button type="submit"
                        class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3.5 px-6 rounded-xl transition duration-200 cursor-pointer shadow-sm">
                        Hitung Cicilan KPR
                    </button>
                </div>
            </form>
        </div>

        <!-- KOLOM KANAN: HASIL SIMULASI -->
        <div class="lg:col-span-5 bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8 lg:sticky lg:top-32">
            <div class="p-5 bg-emerald-50/70 border border-emerald-100 rounded-xl">
                <p class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Estimasi Cicilan per Bulan</p>
                <p id="hasilCicilan" class="text-3xl font-extrabold text-emerald-950 mt-1">Rp 0</p>
            </div>

            <div class="mt-5 space-y-3 text-sm border-b border-gray-100 pb-5">
                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Harga Properti</span>
                    <span id="ringkasanHarga" class="font-semibold text-gray-800">Rp 0</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Uang Muka (DP)</span>
                    <span id="ringkasanDp" class="font-semibold text-gray-800">Rp 0</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Plafon Pinjaman</span>
                    <span id="hasilPlafon" class="font-bold text-gray-900">Rp 0</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Total Pembayaran</span>
                    <span id="hasilTotal" class="font-semibold text-gray-800">Rp 0</span>
                </div>
            </div>

            <p class="text-xs text-gray-400 mt-4 leading-relaxed">
                *Hasil perhitungan merupakan estimasi awal dan belum termasuk biaya provisi, administrasi bank, asuransi, serta pajak (BPHTB/AJB).
            </p>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('formKpr');
        const inputHarga = document.getElementById('hargaProperti');
        const inputDpNominal = document.getElementById('dpNominal');
        const inputDpPersen = document.getElementById('dpPersen');
        const inputBunga = document.getElementById('sukuBunga');
        const inputTenor = document.getElementById('tenor');

        const parseAngka = (nilai) => {
            if (!nilai) return 0;
            return parseFloat(nilai.toString().replace(/\./g, '').replace(/[^0-9]/g, '')) || 0;
        };

        const formatTitik = (angka) => {
            if (!angka && angka !== 0) return '';
            return Math.round(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        };

        const formatRupiah = (angka) => {
            return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
        };

        inputHarga.addEventListener('input', (e) => {
            const harga = parseAngka(e.target.value);
            e.target.value = harga > 0 ? formatTitik(harga) : '';

            const persen = parseFloat(inputDpPersen.value) || 0;
            const dpBaru = Math.round(harga * (persen / 100));
            inputDpNominal.value = dpBaru > 0 ? formatTitik(dpBaru) : '';

            hitungKpr();
        });

        inputDpNominal.addEventListener('input', (e) => {
            const dp = parseAngka(e.target.value);
            e.target.value = dp > 0 ? formatTitik(dp) : '';

            const harga = parseAngka(inputHarga.value);
            if (harga > 0) {
                inputDpPersen.value = ((dp / harga) * 100).toFixed(1);
            }
            hitungKpr();
        });

        inputDpPersen.addEventListener('input', () => {
            const harga = parseAngka(inputHarga.value);
            const persen = parseFloat(inputDpPersen.value) || 0;
            const dpBaru = Math.round(harga * (persen / 100));
            inputDpNominal.value = dpBaru > 0 ? formatTitik(dpBaru) : '';
            hitungKpr();
        });

        inputBunga.addEventListener('input', hitungKpr);
        inputTenor.addEventListener('input', hitungKpr);

        function hitungKpr() {
            const harga = parseAngka(inputHarga.value);
            const dp = parseAngka(inputDpNominal.value);
            const bungaTahunan = parseFloat(inputBunga.value) || 0;
            const tenorTahun = parseInt(inputTenor.value) || 1;

            const plafon = Math.max(0, harga - dp);
            const totalBulan = tenorTahun * 12;
            const bungaBulanan = (bungaTahunan / 100) / 12;

            let cicilanPerBulan = 0;

            if (plafon > 0) {
                if (bungaBulanan === 0) {
                    cicilanPerBulan = plafon / totalBulan;
                } else {
                    const faktor = Math.pow(1 + bungaBulanan, totalBulan);
                    cicilanPerBulan = (plafon * (bungaBulanan * faktor)) / (faktor - 1);
                }
            }

            const totalPembayaran = cicilanPerBulan * totalBulan;

            document.getElementById('hasilCicilan').textContent = formatRupiah(cicilanPerBulan);
            document.getElementById('ringkasanHarga').textContent = formatRupiah(harga);
            document.getElementById('ringkasanDp').textContent = formatRupiah(dp);
            document.getElementById('hasilPlafon').textContent = formatRupiah(plafon);
            document.getElementById('hasilTotal').textContent = formatRupiah(totalPembayaran);
        }

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            hitungKpr();
        });

        hitungKpr();
    });
</script>
@endsection
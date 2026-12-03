@extends('layouts.master')
@section('title', 'Homi Home Page')
@section('content')
    <!-- Navigation Bar -->
    <x-nav-home />

    <section class="mt-[130px] w-full max-w-6xl mx-auto px-5 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col text-center mb-8 gap-y-4">
            <h3 class="text-indigo-950 text-5xl">
                Paket & Harga
            </h3>
            <p class="font-semibold">Pilih paket yang sesuai dengan kebutuhan pemasaran properti Anda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

            <!-- FREEMIUM -->
            <div class="my-card flex h-full flex-col gap-y-5 rounded-2xl bg-white p-5 shadow-sm border border-neutral-200">

                <div class="flex flex-col gap-y-1">
                    <h3 class="text-xl font-bold text-neutral-800">Freemium</h3>
                    <p class="text-sm leading-relaxed text-neutral-500">
                        Untuk agent pemula yang ingin mulai memasarkan properti.
                    </p>
                </div>

                <div class="flex flex-col gap-y-1">
                    <h3 class="text-3xl font-bold text-neutral-800">Gratis</h3>
                    <p class="text-sm text-neutral-500">Rp0 / bulan</p>
                </div>

                <div class="flex flex-col gap-y-3">
                    <p class="text-sm font-semibold text-neutral-800">Fasilitas yang didapat:</p>

                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Maksimal 1 properti aktif
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Profil agent
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Unggah foto properti
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Informasi kontak agent
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Dashboard agent
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Statistik kunjungan dasar
                    </div>
                </div>

                <a href="/paket/freemium"
                    class="mt-auto inline-flex w-full items-center justify-center rounded-xl bg-[#16A078] px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                    Mulai Gratis
                </a>
            </div>


            <!-- SINGLE LISTING -->
            <div class="my-card flex h-full flex-col gap-y-5 rounded-2xl bg-white p-5 shadow-sm border border-neutral-200">

                <div class="flex flex-col gap-y-1">
                    <h3 class="text-xl font-bold text-neutral-800">Single Listing</h3>
                    <p class="text-sm leading-relaxed text-neutral-500">
                        Untuk agent yang hanya ingin memasang beberapa properti.
                    </p>
                </div>

                <div class="flex flex-col gap-y-1">
                    <h3 class="text-3xl font-bold text-neutral-800">Rp24.999</h3>
                    <p class="text-sm text-neutral-500">Per properti / 30 hari</p>
                </div>

                <div class="flex flex-col gap-y-3">
                    <p class="text-sm font-semibold text-neutral-800">Fasilitas yang didapat:</p>

                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        1 properti untuk setiap pembayaran
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Masa tayang 30 hari
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Profil dan informasi kontak agent
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Unggah foto properti
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Tanpa biaya langganan bulanan
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Dapat memperpanjang masa tayang
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Dapat membeli Sundul secara terpisah
                    </div>
                </div>



                <a href="/paket/single-listing"
                    class="mt-auto inline-flex w-full items-center justify-center rounded-xl bg-[#16A078] px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                    Pilih Single Listing
                </a>
            </div>


            <!-- GROWTH -->
            <div class="my-card flex h-full flex-col gap-y-5 rounded-2xl bg-white p-5 shadow-sm border border-neutral-200">

                <div class="flex flex-col gap-y-1">
                    <h3 class="text-xl font-bold text-neutral-800">Growth</h3>
                    <p class="text-sm leading-relaxed text-neutral-500">
                        Untuk agent yang aktif memasarkan banyak properti.
                    </p>
                </div>

                <div class="flex flex-col gap-y-1">
                    <h3 class="text-3xl font-bold text-neutral-800">Rp99.000</h3>
                    <p class="text-sm text-neutral-500">Per bulan</p>
                </div>

                <div class="flex flex-col gap-y-3">
                    <p class="text-sm font-semibold text-neutral-800">Fasilitas yang didapat:</p>

                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Maksimal 20 properti aktif
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Profil agent terverifikasi
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        2 kuota Sundul setiap bulan
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Statistik kunjungan properti
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Laporan performa bulanan
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Prioritas dukungan
                    </div>
                </div>

                <a href="/paket/growth"
                    class="mt-auto inline-flex w-full items-center justify-center rounded-xl bg-[#16A078] px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                    Pilih Growth
                </a>
            </div>


            <!-- PREMIUM -->
            <div class="my-card flex h-full flex-col gap-y-5 rounded-2xl bg-white p-5 shadow-sm border-2 border-blue-600">

                <div class="flex flex-col gap-y-1">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-bold text-neutral-800">Premium</h3>
                        <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                            Terbaik
                        </span>
                    </div>
                    <p class="text-sm leading-relaxed text-neutral-500">
                        Untuk agent profesional dengan banyak properti.
                    </p>
                </div>

                <div class="flex flex-col gap-y-1">
                    <h3 class="text-3xl font-bold text-neutral-800">Rp249.000</h3>
                    <p class="text-sm text-neutral-500">Per bulan</p>
                </div>

                <div class="flex flex-col gap-y-3">
                    <p class="text-sm font-semibold text-neutral-800">Fasilitas yang didapat:</p>

                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Maksimal 50 properti aktif
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Profil agent terverifikasi
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        10 kuota Sundul setiap bulan
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Analitik properti lengkap
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Laporan performa bulanan
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Prioritas dukungan
                    </div>
                    <div class="flex items-start gap-2 text-sm text-neutral-600">
                        <span class="text-green-600">✓</span>
                        Lencana Premium pada profil agent
                    </div>
                </div>

                <a href="/paket/premium"
                    class="mt-auto inline-flex w-full items-center justify-center rounded-xl bg-[#16A078] px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                    Pilih Premium
                </a>
            </div>

        </div>


    </section>
@endsection
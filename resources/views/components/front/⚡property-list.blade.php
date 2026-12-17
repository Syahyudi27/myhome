<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\House;

new class extends Component {
    public string $filterStatus = 'semua';

    public function setFilter(string $status): void
    {
        $this->filterStatus = $status;
    }

    #[Computed]
    public function properties()
    {
        $query = House::with(['listing_type', 'category', 'city']);

        if ($this->filterStatus !== 'semua') {
            $query->whereHas('listing_type', function ($query) {
                $query->where('slug', $this->filterStatus);
            });
        }


        return $query->latest()->get();
    }
};
?>

<div>

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <!-- Bagian Kiri: Judul & Jumlah -->
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-1">
                @if ($filterStatus === 'jual')
                    Daftar Properti Dijual
                @elseif ($filterStatus === 'sewa')
                    Daftar Properti Disewa
                @else
                    Semua Daftar Properti
                @endif
            </h1>

            <p class="text-sm text-gray-500">
                Menampilkan {{ $this->properties->count() }} properti.
            </p>
        </div>

        <!-- Bagian Kanan: Tombol Filter -->
        <div class="flex gap-2">
            <button type="button" wire:click="setFilter('semua')"
                class="px-4 py-2 rounded-lg border cursor-pointer {{ $filterStatus === 'semua' ? 'bg-[#16a078] text-white border-[#16a078]' : 'bg-white text-gray-700 border-gray-300' }}">
                Semua
            </button>
            <button type="button" wire:click="setFilter('jual')"
                class="px-4 py-2 rounded-lg border cursor-pointer {{ $filterStatus === 'jual' ? 'bg-[#16a078] text-white border-[#16a078]' : 'bg-white text-gray-700 border-gray-300' }}">
                Dijual
            </button>
            <button type="button" wire:click="setFilter('sewa')"
                class="px-4 py-2 rounded-lg border cursor-pointer {{ $filterStatus === 'sewa' ? 'bg-[#16a078] text-white border-[#16a078]' : 'bg-white text-gray-700 border-gray-300' }}">
                Disewa
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($this->properties as $house)
            <article wire:key="house-{{ $house->id }}"
                class="group bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition duration-200 flex flex-col">

                <!-- Gambar Properti -->
                <div class="relative aspect-[16/10] bg-gray-200 overflow-hidden">
                    <a href="{{ route('front.details', $house->slug) }}" class="block w-full h-full">
                        @if ($house->thumbnail)
                            <img src="{{ Storage::disk('public')->url($house->thumbnail) }}" alt="{{ $house->name }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">
                                Foto belum tersedia
                            </div>
                        @endif
                    </a>

                    <!-- Badge Status & Tipe (otomatis tampil jika kolom tersedia di database) -->
                    <div class="absolute top-3 left-3 flex gap-1.5 pointer-events-none">
                        @php
                            $listingType = $house->listing_type?->name;
                        @endphp

                        @if (!empty($listingType))
                            @php
                                $isJual = in_array(strtolower($listingType), ['jual', 'dijual']);
                                $isSewa = in_array(strtolower($listingType), ['sewa', 'disewa']);
                                $badgeColor = match (true) {
                                    $isJual => 'bg-emerald-600',
                                    $isSewa => 'bg-amber-500',
                                    default => 'bg-gray-700',
                                };
                            @endphp
                            <span
                                class="{{ $badgeColor }} px-3 py-1 rounded-full text-xs font-bold text-white uppercase tracking-wide shadow-sm">
                                {{ $listingType }}
                            </span>
                        @endif

                        @if (!empty($house->type))
                            <span
                                class="px-2.5 py-1 rounded-full text-xs font-semibold bg-white/90 text-gray-800 backdrop-blur-sm">
                                {{ $house->type }}
                            </span>
                        @endif
                    </div>

                    <!-- Tombol Wishlist -->
                    <button type="button" aria-label="Simpan ke wishlist"
                        class="absolute top-3 right-3 z-10 w-9 h-9 bg-white/90 hover:bg-white rounded-full flex items-center justify-center text-gray-600 hover:text-rose-500 shadow-sm transition cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </button>
                </div>

                <!-- Isi Kartu -->
                <div class="p-5 flex-1 flex flex-col">
                    <!-- Harga (otomatis tampil jika kolom price tersedia) -->
                    @if (!empty($house->price))
                        <div class="mb-2">
                            <p class="text-xl font-extrabold text-gray-900">
                                Rp {{ number_format($house->price, 0, ',', '.') }}
                            </p>
                        </div>
                    @endif

                    <!-- Judul & Lokasi -->
                    <h3 class="font-bold text-gray-800 text-base line-clamp-2 hover:text-emerald-600 transition">
                        <a href="{{ route('front.details', $house->slug) }}">{{ $house->name }}</a>
                    </h3>
                    <p class="text-xs text-gray-500 flex items-center gap-1 mt-1.5">
                        <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>{{ $house->city?->name ?? 'Lokasi tidak tersedia' }}</span>
                    </p>

                    <!-- Spesifikasi -->
                    <div
                        class="mt-4 pt-3 border-t border-gray-100 flex flex-wrap items-center gap-x-3 gap-y-1.5 text-xs text-gray-600 font-medium">
                        <span><strong class="text-gray-800">{{ $house->bedroom }}</strong> KT</span>
                        <span class="text-gray-300">•</span>
                        <span><strong class="text-gray-800">{{ $house->bathroom }}</strong> KM</span>
                        <span class="text-gray-300">•</span>
                        <span>LT: <strong class="text-gray-800">{{ $house->land_area }} m²</strong></span>
                        @if (!empty($house->building_area))
                            <span class="text-gray-300">•</span>
                            <span>LB: <strong class="text-gray-800">{{ $house->building_area }} m²</strong></span>
                        @endif
                        <span class="text-gray-300">•</span>
                        <span
                            class="px-1.5 py-0.5 bg-gray-100 text-gray-700 rounded font-semibold">{{ $house->certificate }}</span>
                    </div>

                    <!-- Footer Agen & WhatsApp -->
                    <div class="mt-auto pt-4">
                        <div class="pt-3 border-t border-gray-100 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <div
                                    class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 font-bold text-xs flex items-center justify-center shrink-0">
                                    A
                                </div>
                                <div class="truncate">
                                    <p class="text-xs font-semibold text-gray-800 truncate">{{ $house->contact_name }}</p>
                                    <p class="text-[11px] text-gray-400">Agen Terverifikasi</p>
                                </div>
                            </div>

                            <a href="https://wa.me/{{ $house->contact_phone }}?text={{ urlencode('Halo, saya tertarik dengan properti: ' . $house->name) }}"
                                target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg transition shrink-0">
                                <span>WhatsApp</span>
                            </a>
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <p class="col-span-full text-center text-gray-500 py-10">
                Belum ada properti yang tersedia.
            </p>
        @endforelse
    </div>
</div>
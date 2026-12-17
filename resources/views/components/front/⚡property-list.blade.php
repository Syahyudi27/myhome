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

    <h1 class="text-3xl font-bold text-gray-900 mb-2">
        @if ($filterStatus === 'jual')
            Daftar Properti Dijual
        @elseif ($filterStatus === 'sewa')
            Daftar Properti Disewa
        @else
            Semua Daftar Properti
        @endif
    </h1>


    <p class="text-sm text-gray-500 mb-6">
        Menampilkan {{ $this->properties->count() }} properti.
    </p>

    <div class="flex gap-2 mb-6">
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

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($this->properties as $house)
            <div wire:key="house-{{ $house->id }}"
                class="card relative flex flex-col rounded-xl ring-1 ring-tedja-border p-[10px] pb-5 gap-3 bg-white hover:ring-2 hover:ring-tedja-blue transition-all duration-300">
                <a href="{{ route('front.details', $house->slug) }}" class="flex flex-col gap-3">
                    <div class="thumbnail-container relative w-full h-[240px] rounded-xl overflow-hidden bg-gray-100">
                        @if ($house->thumbnail)
                            <img src="{{ Storage::disk('public')->url($house->thumbnail) }}" class="w-full h-full object-cover"
                                alt="{{ $house->name }}">
                        @endif
                    </div>
                    <div class="flex flex-col gap-[18px] px-[10px]">
                        <div class="flex flex-col gap-[6px]">
                            <h3 class="font-bold text-lg">{{ $house->name }}</h3>
                            <div class="flex items-center gap-[6px]">
                                <img src="{{ asset('assets/images/icons/location.svg') }}" class="size-5 flex shrink-0"
                                    alt="icon">
                                <p class="font-semibold text-sm">
                                    {{ $house->city?->name ?? 'Lokasi tidak tersedia' }}
                                </p>
                            </div>
                        </div>
                        <hr class="border-tedja-border">
                        <div class="grid grid-cols-2 gap-y-[18px] gap-x-3">
                            <div class="flex items-center rounded-[14px] border border-tedja-border p-[10px] gap-[6px]">
                                <img src="{{ asset('assets/images/icons/slider-vertical.svg') }}"
                                    class="size-5 flex shrink-0" alt="icon">
                                <p class="font-semibold text-sm">{{ $house->bedroom }} Bedroom</p>
                            </div>
                            <div class="flex items-center rounded-[14px] border border-tedja-border p-[10px] gap-[6px]">
                                <img src="{{ asset('assets/images/icons/slider-horizontal.svg') }}"
                                    class="size-5 flex shrink-0" alt="icon">
                                <p class="font-semibold text-sm">{{ $house->bathroom }} Bathroom</p>
                            </div>
                            <div class="flex items-center rounded-[14px] border border-tedja-border p-[10px] gap-[6px]">
                                <img src="{{ asset('assets/images/icons/note-favorite.svg') }}" class="size-5 flex shrink-0"
                                    alt="icon">
                                <p class="font-semibold text-sm">{{ $house->certificate }}</p>
                            </div>
                            <div class="flex items-center rounded-[14px] border border-tedja-border p-[10px] gap-[6px]">
                                <img src="{{ asset('assets/images/icons/maximize-3.svg') }}" class="size-5 flex shrink-0"
                                    alt="icon">
                                <p class="font-semibold text-sm">{{ $house->land_area }} M²</p>
                            </div>
                        </div>
                    </div>
                </a>

                <button type="button" class="absolute top-[30px] right-[30px] z-10">
                    <img src="{{ asset('assets/images/icons/heart-white-fill.svg') }}" class="size-[50px] flex shrink-0"
                        alt="icon wishlist">
                </button>
            </div>
        @empty
            <p class="col-span-full text-gray-500 py-10">
                Belum ada properti yang tersedia.
            </p>
        @endforelse
    </div>
</div>
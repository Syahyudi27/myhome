<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\House;

new class extends Component {
    public string $filterStatus = 'semua';

    #[Computed]
    public function properties()
    {
        $query = House::with(['listingType', 'category', 'city']);

        if ($this->filterStatus !== 'semua') {
            $query->whereHas('listingType', function ($query) {
                $query->where('slug', $this->filterStatus);
            });
        }

        return $query->latest()->get();
    }
};

?>

<div>
    <h1 class="text-3xl font-bold text-gray-900 mb-2">
        @if ($filterStatus === 'dijual')
            Daftar Properti Dijual
        @elseif ($filterStatus === 'disewa')
            Daftar Properti Disewa
        @else
            Semua Daftar Properti
        @endif
    </h1>

    <p class="text-sm text-gray-500 mb-6">
        Menampilkan {{ $this->properties->count() }} properti.
    </p>

    <div class="flex gap-2 mb-6">
        <button wire:click="setFilter('semua')">Semua</button>
        <button wire:click="setFilter('dijual')">Dijual</button>
        <button wire:click="setFilter('disewa')">Disewa</button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($this->properties as $house)

        @endforeach
    </div>
</div>
<nav class="relative w-full flex items-center justify-center px-[75px] sm:text-center">
    <div
        class="fixed top-0 flex items-center justify-between w-full max-w-[1130px] rounded-xl p-2 bg-white mt-[30px] z-30">
        <a href="{{ route('front.index') }}" class="flex shrink-0 w-30">
            <img class="" src="{{ asset('assets/images/logos/arunika.png') }}" alt="logo"
                class="h-10 w-auto object-contain">
        </a>
        <ul class="flex items-center gap-[30px]">
            <li class="group active">
                <a href="{{ route('front.index') }}"
                    class="hover:font-bold group-[.active]:font-bold transition-all duration-300">Beranda</a>
            </li>
            <li class="group">
                <a href="{{ route('front.property') }}"
                    class="hover:font-bold group-[.active]:font-bold transition-all duration-300">
                    Properti
                </a>
            </li>
            </li>
            <li class="group">
                <a href="{{ route('front.simulation') }}"
                    class="hover:font-bold group-[.active]:font-bold transition-all duration-300">Simulasi KPR</a>
            </li>
            <li class="group">
                <a href="{{ route('front.pricing') }}"
                    class="hover:font-bold group-[.active]:font-bold transition-all duration-300">Paket & Harga</a>
            </li>
            <li class="group">
                <a href="#" class="hover:font-bold group-[.active]:font-bold transition-all duration-300">Panduan &
                    Artikel</a>
            </li>
        </ul>

        @guest
            <div class="flex items-center gap-3">
                {{-- Tombol Masuk --}}
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center
                            rounded-xl border border-[#123B5D]
                            bg-white px-5 py-[14px]
                            text-sm font-semibold text-[#123B5D]
                            hover:bg-[#123B5D] hover:text-white
                            transition-all duration-300">
                    Masuk
                </a>

                {{-- Tombol Daftar --}}
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center
                            rounded-xl bg-[#16A078]
                            px-5 py-[14px]
                            text-sm font-semibold text-white
                            hover:bg-[#128565]
                            transition-all duration-300">
                    Daftar
                </a>
            </div>
        @endguest


        @auth
            <button id="Profile" class="relative">
                <div class="flex items-center gap-[14px]">
                    <div class="flex text-right flex-col gap-0.5">
                        <p class="text-sm text-tedja-secondary">Howdy,</p>
                        <p class="font-semibold">{{ Auth::user()->name }}</p>
                    </div>
                    <div class="flex rounded-full size-[50px] overflow-hidden">
                        <img src="{{ Storage::url(Auth::user()->photo) }}" class="w-full h-full object-cover" alt="photo">
                    </div>
                </div>
                <ul
                    class="hidden absolute top-full mt-[10px] right-0 flex flex-col w-[170px] shrink-0 h-fit text-left rounded-xl border border-tedja-border py-5 px-5 bg-white shadow-[0px_10px_30px_0px_#B8B8B840] gap-[14px]">
                    <li>
                        <a href="#" class="hover:text-tedja-blue transition-all duration-300">Rewards</a>
                    </li>
                    <li>
                        <a href="my-mortgages.html" class="hover:text-tedja-blue transition-all duration-300">My
                            Mortgages</a>
                    </li>
                    <li>
                        <a href="#" class="hover:text-tedja-blue transition-all duration-300">Learn Property</a>
                    </li>
                    <li>
                        <a href="#" class="hover:text-tedja-blue transition-all duration-300">Settings</a>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <a href="{{ route('logout') }}" class="hover:text-tedja-blue transition-all duration-300"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </a>
                        </form>
                    </li>
                </ul>
            </button>
        @endauth
    </div>
</nav>

<nav class="fixed top-[30px] inset-x-0 z-30 px-5">
    <div
        class="mx-auto flex w-full max-w-[1130px] items-center justify-between rounded-xl bg-white p-2">
        <a href="{{ route('front.index') }}" class="flex shrink-0 w-30">
            <img src="{{ asset('assets/images/logos/arunika.png') }}" alt="logo"
                class="h-10 w-auto object-contain">
        </a>

        <ul class="flex items-center gap-[30px]">
            <li class="group active">
                <a href="{{ route('front.index') }}"
                    class="hover:font-bold group-[.active]:font-bold transition-all duration-300">Beranda</a>
            </li>
            <li class="group">
                <a href="{{ route('front.property') }}"
                    class="hover:font-bold group-[.active]:font-bold transition-all duration-300">
                    Properti
                </a>
            </li>
            <li class="group">
                <a href="{{ route('front.simulation') }}"
                    class="hover:font-bold group-[.active]:font-bold transition-all duration-300">Simulasi KPR</a>
            </li>
            <li class="group">
                <a href="{{ route('front.pricing') }}"
                    class="hover:font-bold group-[.active]:font-bold transition-all duration-300">Paket & Harga</a>
            </li>
            <li class="group">
                <a href="#"
                    class="hover:font-bold group-[.active]:font-bold transition-all duration-300">Panduan & Artikel</a>
            </li>
        </ul>

        @guest
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-[#123B5D] bg-white px-5 py-[14px] text-sm font-semibold text-[#123B5D] hover:bg-[#123B5D] hover:text-white transition-all duration-300">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-[#16A078] px-5 py-[14px] text-sm font-semibold text-white hover:bg-[#128565] transition-all duration-300">
                    Daftar
                </a>
            </div>
        @endguest

        @auth
            <button id="Profile" class="relative">
                <div class="flex items-center gap-[14px]">
                    <div class="flex text-right flex-col gap-0.5">
                        <p class="text-sm text-tedja-secondary">Howdy,</p>
                        <p class="font-semibold">{{ Auth::user()->name }}</p>
                    </div>
                    <div class="flex rounded-full size-[50px] overflow-hidden">
                        <img src="{{ Storage::url(Auth::user()->photo) }}" class="w-full h-full object-cover" alt="photo">
                    </div>
                </div>
                <ul
                    class="hidden absolute top-full mt-[10px] right-0 flex flex-col w-[170px] shrink-0 h-fit text-left rounded-xl border border-tedja-border py-5 px-5 bg-white shadow-[0px_10px_30px_0px_#B8B8B840] gap-[14px]">
                    <li>
                        <a href="#" class="hover:text-tedja-blue transition-all duration-300">Rewards</a>
                    </li>
                    <li>
                        <a href="my-mortgages.html" class="hover:text-tedja-blue transition-all duration-300">My Mortgages</a>
                    </li>
                    <li>
                        <a href="#" class="hover:text-tedja-blue transition-all duration-300">Learn Property</a>
                    </li>
                    <li>
                        <a href="#" class="hover:text-tedja-blue transition-all duration-300">Settings</a>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}" class="hover:text-tedja-blue transition-all duration-300"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </a>
                        </form>
                    </li>
                </ul>
            </button>
        @endauth
    </div>
</nav>


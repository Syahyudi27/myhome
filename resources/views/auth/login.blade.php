@extends('layouts.master')
@section('title', 'Masuk - Arunika')
@section('content')
    <!-- Navigation Bar -->
    <x-nav-home />

    <main class="flex min-h-screen">
        <form action="{{ route('login') }}" method="POST"
            class="flex items-center flex-1 pl-[calc(((100%-1280px)/2)+75px)] pt-[114px]">
            @csrf
            <div
                class="flex flex-col h-fit w-[500px] shrink-0 rounded-[20px] border border-tedja-border p-[30px] gap-5 bg-white">
                <h1 class="font-bold text-[28px] leading-[42px]">Selamat Datang Kembali!</h1>
                <div class="flex flex-col gap-2">
                    <p class="font-semibold">Alamat Email</p>
                    <label class="relative">
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="appearance-none outline-none w-full rounded-xl ring-1 ring-tedja-border py-[14px] pl-[54px] px-5 font-semibold placeholder:font-normal focus:ring-1 focus:ring-tedja-blue transition-all duration-300"
                            placeholder="Masukan alamat email" required>
                    </label>
                    <x-input-error :messages="$errors->get('email')" class="text-sm text-tedja-red" />
                </div>
                <div class="flex flex-col gap-2">
                    <p class="font-semibold">Kata Sandi</p>
                    <label class="relative">
                        <input type="password" name="password"
                            class="appearance-none outline-none w-full rounded-xl ring-1 ring-tedja-border py-[14px] pl-[54px] px-5 font-semibold placeholder:font-normal focus:ring-1 focus:ring-tedja-blue transition-all duration-300"
                            placeholder="Masukan kata sandi">
                    </label>
                    <x-input-error :messages="$errors->get('password')" class="text-sm text-tedja-red" />
                    <a href="{{ Route::has('password.request') ? route('password.request') : '#' }}"
                        class="hover:underline">Lupa Kata Sandi?</a>
                </div>
                <button type="submit"
                    class="rounded-full py-[14px] px-5 bg-[#16A078] w-full text-center text-white font-semibold">Masuk ke Akun</button>
            </div>
        </form>
        <div class="relative flex w-full max-w-[640px]">
            <div class="fixed top-0 h-screen w-full max-w-[640px] overflow-hidden">
                <img src="{{ asset('assets/images/backgrounds/login-hero.jpg') }}" class="w-full h-full object-cover"
                    alt="banner">
                <div class="absolute bottom-0 w-full px-[30px] pb-[30px]">
                    <div class="flex flex-col rounded-[30px] border border-tedja-border p-4 gap-[14px] bg-white">
                        <div class="flex">
                            <img src="{{ asset('assets/images/icons/Star 1.svg') }}" class="flex shrink-0" alt="star">
                            <img src="{{ asset('assets/images/icons/Star 1.svg') }}" class="flex shrink-0" alt="star">
                            <img src="{{ asset('assets/images/icons/Star 1.svg') }}" class="flex shrink-0" alt="star">
                            <img src="{{ asset('assets/images/icons/Star 1.svg') }}" class="flex shrink-0" alt="star">
                            <img src="{{ asset('assets/images/icons/Star 1.svg') }}" class="flex shrink-0" alt="star">
                        </div>
                        <p class="font-semibold leading-[28px]">Homi membantu kami menemukan rumah impian dengan proses yang mudah dan informasi harga yang transparan. Sangat membantu keluarga muda!</p>
                        <div class="flex items-center gap-[14px]">
                            <div class="flex size-[60px] rounded-full overflow-hidden">
                                <img src="{{ asset('assets/images/photos/profile-3.png') }}"
                                    class="w-full h-full object-cover" alt="photo profile">
                            </div>
                            <div>
                                <p class="font-semibold">Raka Pratama</p>
                                <p class="text-sm text-tedja-secondary">Karyawan Swasta</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('after-scripts')
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endpush
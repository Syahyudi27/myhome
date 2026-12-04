    @extends('layouts.master')
    @section('title', 'Daftar - Arunika')

    @section('content')
        <!-- Navigation Bar -->
        <x-nav-home />

        <main class="flex min-h-screen">
                <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data" class="flex items-center flex-1 pl-[calc(((100%-1280px)/2)+75px)]">
                @csrf    
                <div class="flex flex-col w-[500px] h-[658px] shrink-0 overflow-y-scroll rounded-[20px] border border-tedja-border p-[30px] gap-5 mt-[114px] bg-white hide-scrollbar">
                        <h1 class="font-bold text-[28px] leading-[42px]">Buat Akun Hunivora</h1>
                        <div class="relative flex items-center gap-5">
                            <div class="flex size-[100px] rounded-xl overflow-hidden">
                                <img id="photo-container" src="assets/images/icons/default-avatar.svg" class="w-full h-full object-cover" alt="photo">
                            </div> 
                            <input id="file-input" name="photo" type="file" class="absolute opacity-0">
                            <div class="flex flex-col gap-2">
                                <p class="font-semibold">Foto Profile</p>
                                <button type="button" id="remove-photo" class="hidden rounded-[50px] w-fit py-[6px] px-3 bg-tedja-red font-semibold text-sm text-white">Hapus Foto</button>
                                <button type="button" id="add-photo" class="rounded-xl w-fit py-[6px] px-3  bg-[#16A078] text-white font-semibold text-sm">Tambah Foto</button>
                            </div>
                            <x-input-error :messages="$errors->get('photo')" class="text-sm text-tedja-red" />
                        </div>
                        <div class="flex flex-col gap-2">
                            <p class="font-semibold">Nama Lengkap</p>
                            <label class="relative">
                                <!-- <img src="assets/images/icons/profile.svg" class="absolute size-6 transform -translate-y-1/2 top-1/2 left-5" alt="icon"> -->
                                <input type="text" name="name" class="appearance-none outline-none w-full rounded-xl ring-1 ring-tedja-border py-[14px] px-5 font-semibold placeholder:font-normal focus:ring-1 focus:ring-tedja-blue transition-all duration-300" placeholder="Masukan Nama Lengkap">
                            </label>
                            <x-input-error :messages="$errors->get('name')" class="text-sm text-tedja-red" />
                        </div>
                        <div class="flex flex-col gap-2">
                            <p class="font-semibold">Alamat Email</p>
                            <label class="relative">
                                <!-- <img src="assets/images/icons/sms.svg" class="absolute size-6 transform -translate-y-1/2 top-1/2 left-5" alt="icon"> -->
                                <input type="email" name="email" class="appearance-none outline-none w-full rounded-xl ring-1 ring-tedja-border py-[14px] px-5 font-semibold placeholder:font-normal focus:ring-1 focus:ring-tedja-blue transition-all duration-300" placeholder="Masukan Alamat Email">
                            </label>
                            <x-input-error :messages="$errors->get('email')" class="text-sm text-tedja-red" />
                        </div>
                        <div class="flex flex-col gap-2">
                            <p class="font-semibold">WhatsApp Number</p>
                            <label class="relative">
                                <!-- <img src="assets/images/icons/messages.svg" class="absolute size-6 transform -translate-y-1/2 top-1/2 left-5" alt="icon"> -->
                                <input type="tel" name="phone" class="appearance-none outline-none w-full rounded-xl ring-1 ring-tedja-border py-[14px] px-5 font-semibold placeholder:font-normal focus:ring-1 focus:ring-tedja-blue transition-all duration-300" placeholder="Masukan Nomor WhatsApp ">
                            </label>
                            <x-input-error :messages="$errors->get('phone')" class="text-sm text-tedja-red" />
                        </div>
                        <div class="flex flex-col gap-2">
                            <p class="font-semibold">Kata Sandi</p>
                            <label class="relative">
                                <!-- <img src="assets/images/icons/lock.svg" class="absolute size-6 transform -translate-y-1/2 top-1/2 left-5" alt="icon"> -->
                                <input type="password" name="password" class="appearance-none outline-none w-full rounded-xl ring-1 ring-tedja-border py-[14px]  px-5 font-semibold placeholder:font-normal focus:ring-1 focus:ring-tedja-blue transition-all duration-300" placeholder="Masukan Kata Sandi">
                            </label>
                            <x-input-error :messages="$errors->get('password')" class="text-sm text-tedja-red" />
                        </div>
                        <div class="flex flex-col gap-2">
                            <p class="font-semibold">Konfirmasi Password</p>
                            <label class="relative">
                                <!-- <img src="assets/images/icons/lock.svg" class="absolute size-6 transform -translate-y-1/2 top-1/2 left-5" alt="icon"> -->
                                <input type="password" name="password_confirmation" class="appearance-none outline-none w-full rounded-xl ring-1 ring-tedja-border py-[14px] px-5 font-semibold placeholder:font-normal focus:ring-1 focus:ring-tedja-blue transition-all duration-300" placeholder="Masukan Konfirmasi Password">
                            </label>
                            <x-input-error :messages="$errors->get('password_confirmation')" class="text-sm text-tedja-red" />
                        </div>
                        <hr class="border-[#F2F2F4]">
                        <div class="flex items-center justify-center gap-[6px]">
                            <img src="assets/images/icons/security-safe-blue-fill.svg" class="size-6 flex shrink-0" alt="icon">
                            <p class="font-semibold">Daftar dengan aman dan mulai perjalanan properti Anda bersama Hunivora.</p>
                        </div>
                        <hr class="border-[#F2F2F4]">
                        <button type="submit" class="rounded-xl py-[14px] bg-[#16A078] text-white px-5 w-full text-center font-semibold">Buat Akun Sekarang</button>
                    </div>
                </form>
                <div class="relative flex w-full max-w-[640px]">
                    <div class="fixed top-0 h-screen w-full max-w-[640px] overflow-hidden">
                        <img src="assets/images/backgrounds/login-banner.png" class="w-full h-full object-cover" alt="banner">
                        <div class="absolute bottom-0 w-full px-[30px] pb-[30px]">
                            <div class="flex flex-col rounded-[30px] border border-tedja-border p-4 gap-[14px] bg-white">
                                <div class="flex">
                                    <img src="assets/images/icons/Star 1.svg" class="flex shrink-0" alt="star">
                                    <img src="assets/images/icons/Star 1.svg" class="flex shrink-0" alt="star">
                                    <img src="assets/images/icons/Star 1.svg" class="flex shrink-0" alt="star">
                                    <img src="assets/images/icons/Star 1.svg" class="flex shrink-0" alt="star">
                                    <img src="assets/images/icons/Star 1.svg" class="flex shrink-0" alt="star">
                                </div>
                                <p class="font-semibold leading-[28px]">  Bergabung dengan Hunivora dan temukan berbagai pilihan
        properti untuk dijual dari berbagai lokasi!</p>
                                <div class="flex items-center gap-[14px]">
                                    <div class="flex size-[60px] rounded-xl overflow-hidden">
                                        <img src="assets/images/photos/profile.png" class="w-full h-full object-cover" alt="photo profile">
                                    </div>
                                    <div>
                                        <p class="font-semibold">Sarina Dwi</p>
                                        <p class="text-sm text-tedja-secondary">House Designer</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        
    @endsection

    @push('after-scripts')
        <script src="{{ asset('js/photo-upload.js') }}"></script>
    @endpush
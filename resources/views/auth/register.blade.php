<x-guest-layout>
    <div class="min-h-screen bg-white flex">

        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-blue-700 via-blue-600 to-blue-500 relative overflow-hidden items-center justify-center px-12">
            <div class="absolute inset-0 bg-blue-900/10"></div>

            <div class="relative z-10 max-w-md text-white">
                <h1 class="text-5xl font-extrabold tracking-tight">
                    PusatKost
                </h1>

                <p class="mt-6 text-xl leading-relaxed text-blue-50">
                    Temukan kost terbaik dengan mudah, cepat, dan nyaman.
                </p>

                <div class="mt-10 grid grid-cols-2 gap-4">
                    <div class="rounded-2xl bg-white/15 backdrop-blur p-5">
                        <p class="text-3xl font-bold">24/7</p>
                        <p class="mt-1 text-sm text-blue-50">Akses kapan saja</p>
                    </div>

                    <div class="rounded-2xl bg-white/15 backdrop-blur p-5">
                        <p class="text-3xl font-bold">Aman</p>
                        <p class="mt-1 text-sm text-blue-50">Data terlindungi</p>
                    </div>
                </div>
            </div>

            <div class="absolute -bottom-24 -right-24 w-72 h-72 bg-white/10 rounded-full"></div>
            <div class="absolute -top-20 -left-20 w-56 h-56 bg-white/10 rounded-full"></div>
        </div>

        <div class="w-full lg:w-1/2 min-h-screen flex flex-col items-center justify-center bg-gray-50 px-6 py-8 mx-auto lg:py-0">
            
            <div class="w-full sm:max-w-md my-8">
                <div class="lg:hidden text-center mb-8">
                    <h1 class="text-4xl font-extrabold text-blue-600">
                        PusatKost
                    </h1>
                    <p class="mt-2 text-sm text-gray-600">
                        Temukan kost terbaik dengan mudah
                    </p>
                </div>

                <div class="mb-4">
                    <a href="{{ url('/') }}"
                       class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-800 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali ke Beranda
                    </a>
                </div>

                <div class="w-full bg-white rounded-lg shadow border md:mt-0 xl:p-0">
                    <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                        <h2 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl">
                            Buat Akun Baru
                        </h2>
                        
                        <p class="text-sm text-gray-600">Daftar akun baru PusatKost Anda</p>

                        <form method="POST" action="{{ route('register') }}" class="space-y-4 md:space-y-6">
                            @csrf

                            <div>
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900">
                                    Nama Lengkap
                                </label>
                                <input id="name" 
                                       type="text" 
                                       name="name" 
                                       value="{{ old('name') }}" 
                                       required 
                                       autofocus 
                                       autocomplete="name" 
                                       placeholder="Nama" 
                                       class="bg-white border border-gray-300 text-gray-900 sm:text-sm rounded-lg outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">
                                <x-input-error :messages="$errors->get('name')" class="mt-2"/>
                            </div>

                            <div>
                                <label for="email" class="block mb-2 text-sm font-medium text-gray-900">
                                    Alamat Email
                                </label>
                                <input id="email" 
                                       type="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       required 
                                       autocomplete="username" 
                                       placeholder="name@gmail.com" 
                                       class="bg-white border border-gray-300 text-gray-900 sm:text-sm rounded-lg outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">
                                <x-input-error :messages="$errors->get('email')" class="mt-2"/>
                            </div>

                            <div>
                                <label for="role" class="block mb-2 text-sm font-medium text-gray-900">
                                    Daftar Sebagai
                                </label>
                                <select id="role" name="role" required class="bg-white border border-gray-300 text-gray-900 sm:text-sm rounded-lg outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">
                                    {{-- Penambahan Opsi Default Pilih Peran --}}
                                    <option value="" disabled {{ old('role') ? '' : 'selected' }}>Pilih peran Anda</option>
                                   
                                    <option value="mahasiswa unsulbar" {{ old('role') == 'mahasiswa unsulbar' ? 'selected' : '' }}>Mahasiswa Unsulbar</option>
                                    <option value="pemilik kost" {{ old('role') == 'pemilik kost' ? 'selected' : '' }}>Pemilik Kost</option>
                                </select>
                                <x-input-error :messages="$errors->get('role')" class="mt-2"/>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                {{-- Password Utama --}}
                                <div x-data="{ show: false }">
                                    <label for="password" class="block mb-2 text-sm font-medium text-gray-900">
                                        Password
                                    </label>
                                    <div class="relative w-full" style="position: relative;">
                                        <input id="password" 
                                               :type="show ? 'text' : 'password'" 
                                               name="password" 
                                               required 
                                               autocomplete="new-password" 
                                               placeholder="••••••••" 
                                               class="bg-white border border-gray-300 text-gray-900 sm:text-sm rounded-lg outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5"
                                               style="padding-right: 2.5rem;">
                                        
                                        <button type="button" @click="show = !show" class="text-gray-400 hover:text-gray-600 focus:outline-none" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); display: flex; align-items: center; justify-content: center; background: transparent; border: none; padding: 0;">
                                            <svg x-show="show" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                            <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    <x-input-error :messages="$errors->get('password')" class="mt-2"/>
                                </div>

                                {{-- Konfirmasi Password --}}
                                <div x-data="{ show: false }">
                                    <label for="password_confirmation" class="block mb-2 text-sm font-medium text-gray-900">
                                        Konfirmasi Password
                                    </label>
                                    <div class="relative w-full" style="position: relative;">
                                        <input id="password_confirmation" 
                                               :type="show ? 'text' : 'password'" 
                                               name="password_confirmation" 
                                               required 
                                               autocomplete="new-password" 
                                               placeholder="••••••••" 
                                               class="bg-white border border-gray-300 text-gray-900 sm:text-sm rounded-lg outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5"
                                               style="padding-right: 2.5rem;">
                                        
                                        <button type="button" @click="show = !show" class="text-gray-400 hover:text-gray-600 focus:outline-none" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); display: flex; align-items: center; justify-content: center; background: transparent; border: none; padding: 0;">
                                            <svg x-show="show" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                            <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2"/>
                                </div>
                            </div>

                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm px-5 py-2.5 text-center outline-none transition cursor-pointer">
                                Daftar Sekarang
                            </button>

                            <p class="text-sm font-light text-gray-500 text-center mt-4">
                                Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:underline transition">Masuk di sini</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
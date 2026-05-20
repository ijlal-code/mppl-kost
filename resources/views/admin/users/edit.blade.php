<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Profil User: ') . $user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg border border-gray-100">
                <div class="max-w-xl">
                    <header>
                        <h2 class="text-lg font-bold text-gray-900">
                            {{ __('Informasi Profil & Hak Akses') }}
                        </h2>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ __("Perbarui nama, email, dan hak akses (role) akun user ini secara penuh.") }}
                        </p>
                    </header>

                    <form method="post" action="{{ route('admin.users.update', $user->id) }}" class="mt-6 space-y-6">
                        @csrf
                        @method('patch')

                        <div>
                            <x-input-label for="name" :value="__('Nama Lengkap')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div>
                            <x-input-label for="email" :value="__('Alamat Email')" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('email')" />
                        </div>

                        <div>
                            <x-input-label for="role" :value="__('Tipe Akun (Role)')" />
                            <select id="role" name="role" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" required>
                                <option value="umum" {{ old('role', $user->role) === 'umum' ? 'selected' : '' }}>Masyarakat Umum / Pemilik Kost</option>
                                <option value="mahasiswa unsulbar" {{ old('role', $user->role) === 'mahasiswa unsulbar' ? 'selected' : '' }}>Mahasiswa Unsulbar</option>
                                <option value="superadmin" {{ old('role', $user->role) === 'superadmin' ? 'selected' : '' }}>Superadmin Sistem</option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('role')" />
                        </div>

                        <div class="flex items-center gap-4 mt-8 pt-4 border-t border-gray-100">
                            <x-primary-button class="bg-blue-600 hover:bg-blue-700">{{ __('Simpan Perubahan') }}</x-primary-button>
                            <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition">
                                {{ __('Batal') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
@extends('layouts.fullscreen-layout')

@section('content')
    <div class="relative z-1 min-h-screen"
        style="background: linear-gradient(135deg, #f0f7ff 0%, #e8f4fd 50%, #f0f7ff 100%);">
        <div class="relative flex h-screen w-full flex-col justify-center lg:flex-row">

            <!-- Form Kiri -->
            <div class="flex w-full flex-1 flex-col lg:w-1/2">
                <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center px-8">

                    {{-- Header form --}}
                    <div class="mb-8">
                        {{-- Icon --}}
                        <div class="mb-6 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl"
                                style="background: linear-gradient(135deg, #1e3a5f, #2563eb);">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 2V22M12 2L9 5M12 2L15 5M12 22L9 19M12 22L15 19" stroke="rgba(147,197,253,0.9)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M2 12H22M2 12L5 9M2 12L5 15M22 12L19 9M22 12L19 15" stroke="rgba(147,197,253,0.9)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <span class="text-lg font-bold tracking-widest uppercase"
                                style="background: linear-gradient(135deg, #1e3a5f, #2563eb); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                                Frozeria
                            </span>
                        </div>

                        <h1 class="text-3xl font-bold text-gray-800 mb-2">
                            Selamat Datang
                        </h1>
                        <p class="text-sm text-gray-500">
                            Masukkan kredensial Anda untuk mengakses sistem.
                        </p>
                    </div>

                    {{-- Card form --}}
                    <div class="rounded-2xl bg-white p-8 shadow-xl shadow-blue-100/50 border border-blue-50">

                        {{-- Pesan error --}}
                        @if(session('error'))
                            <div class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-600 border border-red-200 flex items-center gap-2">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ session('error') }}
                            </div>
                        @endif

                        <form method="POST" action="/login">
                            @csrf
                            <div class="space-y-5">

                                {{-- Username --}}
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-gray-600">
                                        Username
                                    </label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                        </span>
                                        <input
                                            type="text"
                                            name="username"
                                            value="{{ old('username') }}"
                                            placeholder="Masukkan username"
                                            required
                                            class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50 pl-10 pr-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-blue-400 focus:bg-white focus:ring-3 focus:ring-blue-100 focus:outline-none transition-all @error('username') border-red-400 bg-red-50 @enderror" />
                                    </div>
                                    @error('username')
                                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Password --}}
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-gray-600">
                                        Password
                                    </label>
                                    <div x-data="{ showPassword: false }" class="relative">
                                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                            </svg>
                                        </span>
                                        <input
                                            :type="showPassword ? 'text' : 'password'"
                                            name="password"
                                            placeholder="Masukkan password"
                                            required
                                            class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50 pl-10 pr-11 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-blue-400 focus:bg-white focus:ring-3 focus:ring-blue-100 focus:outline-none transition-all @error('password') border-red-400 bg-red-50 @enderror" />
                                        <span
                                            @click="showPassword = !showPassword"
                                            class="absolute top-1/2 right-3 -translate-y-1/2 cursor-pointer text-gray-400 hover:text-blue-500 transition-colors">
                                            <svg x-show="!showPassword" class="fill-current" width="18" height="18" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M10.0002 13.8619C7.23361 13.8619 4.86803 12.1372 3.92328 9.70241C4.86804 7.26761 7.23361 5.54297 10.0002 5.54297C12.7667 5.54297 15.1323 7.26762 16.0771 9.70243C15.1323 12.1372 12.7667 13.8619 10.0002 13.8619ZM10.0002 4.04297C6.48191 4.04297 3.49489 6.30917 2.4155 9.4593C2.3615 9.61687 2.3615 9.78794 2.41549 9.94552C3.49488 13.0957 6.48191 15.3619 10.0002 15.3619C13.5184 15.3619 16.5055 13.0957 17.5849 9.94555C17.6389 9.78797 17.6389 9.6169 17.5849 9.45932C16.5055 6.30919 13.5184 4.04297 10.0002 4.04297ZM9.99151 7.84413C8.96527 7.84413 8.13333 8.67606 8.13333 9.70231C8.13333 10.7286 8.96527 11.5605 9.99151 11.5605H10.0064C11.0326 11.5605 11.8646 10.7286 11.8646 9.70231C11.8646 8.67606 11.0326 7.84413 10.0064 7.84413H9.99151Z" fill="currentColor" />
                                            </svg>
                                            <svg x-show="showPassword" class="fill-current" width="18" height="18" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M4.63803 3.57709C4.34513 3.2842 3.87026 3.2842 3.57737 3.57709C3.28447 3.86999 3.28447 4.34486 3.57737 4.63775L4.85323 5.91362C3.74609 6.84199 2.89363 8.06395 2.4155 9.45936C2.3615 9.61694 2.3615 9.78801 2.41549 9.94558C3.49488 13.0957 6.48191 15.3619 10.0002 15.3619C11.255 15.3619 12.4422 15.0737 13.4994 14.5598L15.3625 16.4229C15.6554 16.7158 16.1302 16.7158 16.4231 16.4229C16.716 16.13 16.716 15.6551 16.4231 15.3622L4.63803 3.57709ZM12.3608 13.4212L10.4475 11.5079C10.3061 11.5423 10.1584 11.5606 10.0064 11.5606H9.99151C8.96527 11.5606 8.13333 10.7286 8.13333 9.70237C8.13333 9.5461 8.15262 9.39434 8.18895 9.24933L5.91885 6.97923C5.03505 7.69015 4.34057 8.62704 3.92328 9.70247C4.86803 12.1373 7.23361 13.8619 10.0002 13.8619C10.8326 13.8619 11.6287 13.7058 12.3608 13.4212ZM16.0771 9.70249C15.7843 10.4569 15.3552 11.1432 14.8199 11.7311L15.8813 12.7925C16.6329 11.9813 17.2187 11.0143 17.5849 9.94561C17.6389 9.78803 17.6389 9.61696 17.5849 9.45938C16.5055 6.30925 13.5184 4.04303 10.0002 4.04303C9.13525 4.04303 8.30244 4.17999 7.52218 4.43338L8.75139 5.66259C9.1556 5.58413 9.57311 5.54303 10.0002 5.54303C12.7667 5.54303 15.1323 7.26768 16.0771 9.70249Z" fill="currentColor" />
                                            </svg>
                                        </span>
                                    </div>
                                    @error('password')
                                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Tombol Login --}}
                                <div class="pt-2">
                                    <button type="submit"
                                        class="relative flex w-full items-center justify-center gap-2 overflow-hidden rounded-xl px-4 py-3 text-sm font-semibold text-white transition-all duration-300 hover:shadow-lg hover:shadow-blue-200 hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-blue-400/50"
                                        style="background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);">
                                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                        </svg>
                                        Login
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>

                    {{-- Footer kecil --}}
                    <p class="mt-6 text-center text-xs text-gray-400">
                        &copy; {{ date('Y') }} Frozeria. All rights reserved.
                    </p>

                </div>
            </div>

            <!-- Panel Kanan -->
            <div class="relative hidden h-full w-full lg:flex lg:w-1/2 overflow-hidden"
                style="background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);">

                {{-- Grid pattern --}}
                <div class="absolute inset-0 pointer-events-none">
                    <svg class="absolute inset-0 w-full h-full" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <pattern id="grid" width="50" height="50" patternUnits="userSpaceOnUse">
                                <path d="M 50 0 L 0 0 0 50" fill="none" stroke="rgba(99,179,237,0.15)" stroke-width="1"/>
                            </pattern>
                        </defs>
                        <rect width="100%" height="100%" fill="url(#grid)" />
                    </svg>
                </div>

                {{-- Lingkaran dekoratif blur --}}
                <div class="absolute top-1/4 left-1/4 w-72 h-72 rounded-full pointer-events-none"
                    style="background: radial-gradient(circle, rgba(56,189,248,0.15) 0%, transparent 70%);"></div>
                <div class="absolute bottom-1/4 right-1/4 w-96 h-96 rounded-full pointer-events-none"
                    style="background: radial-gradient(circle, rgba(99,102,241,0.15) 0%, transparent 70%);"></div>

                {{-- Konten tengah --}}
                <div class="relative z-10 flex flex-col items-center justify-center w-full h-full text-center px-10">

                    {{-- Icon snowflake --}}
                    <div class="mb-6 p-4 rounded-2xl"
                        style="background: rgba(255,255,255,0.05); border: 1px solid rgba(147,197,253,0.2); backdrop-filter: blur(10px);">
                        <svg width="56" height="56" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2V22M12 2L9 5M12 2L15 5M12 22L9 19M12 22L15 19" stroke="rgba(147,197,253,0.9)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M2 12H22M2 12L5 9M2 12L5 15M22 12L19 9M22 12L19 15" stroke="rgba(147,197,253,0.9)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M5.636 5.636L18.364 18.364M5.636 5.636L5.636 9.636M5.636 5.636L9.636 5.636M18.364 18.364L18.364 14.364M18.364 18.364L14.364 18.364" stroke="rgba(147,197,253,0.6)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M18.364 5.636L5.636 18.364M18.364 5.636H14.364M18.364 5.636V9.636M5.636 18.364H9.636M5.636 18.364V14.364" stroke="rgba(147,197,253,0.6)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>

                    {{-- Nama brand --}}
                    <h1 class="font-extrabold tracking-widest uppercase mb-3"
                        style="
                            font-size: 3.5rem;
                            letter-spacing: 0.3em;
                            background: linear-gradient(180deg, #ffffff 0%, #93c5fd 50%, #60a5fa 100%);
                            -webkit-background-clip: text;
                            -webkit-text-fill-color: transparent;
                            background-clip: text;
                            filter: drop-shadow(0 0 20px rgba(147,197,253,0.5));
                        ">
                        Frozeria
                    </h1>

                    {{-- Garis dekoratif --}}
                    <div class="flex items-center gap-3 mb-4">
                        <div class="h-px w-16" style="background: linear-gradient(to right, transparent, rgba(147,197,253,0.6));"></div>
                        <div class="w-1.5 h-1.5 rounded-full bg-blue-300 opacity-70"></div>
                        <div class="h-px w-16" style="background: linear-gradient(to left, transparent, rgba(147,197,253,0.6));"></div>
                    </div>

                    {{-- Tagline --}}
                    <p class="text-blue-200 text-sm tracking-widest uppercase opacity-80">
                        Sistem Manajemen Stok Frozen Food
                    </p>

                </div>
            </div>

        </div>
    </div>
@endsection
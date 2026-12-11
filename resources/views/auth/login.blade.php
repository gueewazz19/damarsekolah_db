<x-guest-layout>
    <main class="relative grid min-h-screen lg:grid-cols-[1.08fr_.92fr]">
        <section class="relative hidden overflow-hidden bg-gradient-to-br from-indigo-950 via-indigo-800 to-violet-600 p-12 lg:flex lg:flex-col lg:justify-between">
            <div class="absolute -left-24 top-1/3 h-72 w-72 rounded-full border-[44px] border-white/5"></div>
            <div class="absolute -bottom-32 -right-24 h-96 w-96 rounded-full bg-cyan-400/10"></div>
            <a href="/" class="relative flex items-center gap-3 text-xl font-bold text-white">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-indigo-700 shadow-lg">S</span>
                Sekolah Digital
            </a>
            <div class="relative max-w-xl">
                <p class="mb-4 text-sm font-semibold uppercase tracking-[0.25em] text-indigo-200">Portal Akademik</p>
                <h1 class="text-5xl font-bold leading-tight text-white">Belajar, mengelola, dan berkembang.</h1>
                <p class="mt-5 text-lg leading-8 text-indigo-100">Masuk untuk mengakses dashboard sesuai peran akun: Admin atau Siswa.</p>
            </div>
            <p class="relative text-sm text-indigo-200">&copy; {{ date('Y') }} Sekolah Digital</p>
        </section>

        <section class="flex items-center justify-center px-6 py-10 sm:px-10">
            <div class="w-full max-w-md">
                <div class="mb-8 lg:hidden">
                    <a href="/" class="inline-flex items-center gap-3 text-lg font-bold text-white">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600">S</span>
                        Sekolah Digital
                    </a>
                </div>
                <div class="rounded-3xl border border-white/10 bg-white p-7 shadow-2xl sm:p-9">
                    <p class="text-sm font-semibold text-indigo-600">Selamat datang kembali</p>
                    <h2 class="mt-2 text-3xl font-bold text-slate-950">Masuk ke akun</h2>
                    <p class="mt-2 text-sm text-slate-500">Gunakan email dan password yang telah terdaftar.</p>

                    <x-auth-session-status class="mt-5" :status="session('status')" />

                    <form class="mt-7" method="POST" action="{{ route('login') }}">
                        @csrf
                        <div>
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" class="mt-2 block w-full rounded-xl border-slate-300 py-3" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                        <div class="mt-5">
                            <x-input-label for="password" :value="__('Password')" />
                            <x-text-input id="password" class="mt-2 block w-full rounded-xl border-slate-300 py-3" type="password" name="password" required autocomplete="current-password" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>
                        <div class="mt-5 flex items-center justify-between">
                            <label for="remember_me" class="inline-flex items-center">
                                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                                <span class="ms-2 text-sm text-slate-600">Ingat saya</span>
                            </label>
                            @if (Route::has('password.request'))
                                <a class="text-sm font-semibold text-indigo-600 hover:text-indigo-800" href="{{ route('password.request') }}">Lupa password?</a>
                            @endif
                        </div>
                        <button type="submit" class="mt-7 w-full rounded-xl bg-indigo-600 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-indigo-200 transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Masuk Sekarang
                        </button>
                    </form>
                    <div class="mt-6 border-t border-slate-100 pt-5 text-center">
                        <p class="text-sm text-slate-500">Belum punya akun?
                            <a href="{{ route('register') }}" class="font-bold text-indigo-600 hover:text-indigo-800">Daftar sebagai siswa</a>
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>
</x-guest-layout>

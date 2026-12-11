<x-guest-layout>
    <main class="flex min-h-screen items-center justify-center px-6 py-10">
        <div class="w-full max-w-md rounded-3xl border border-white/10 bg-white p-7 shadow-2xl sm:p-9">
            <p class="text-sm font-semibold text-indigo-600">Pendaftaran Akun</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-950">Buat akun siswa</h1>
            <p class="mt-2 text-sm text-slate-500">Akun baru otomatis mendapatkan hak akses sebagai siswa.</p>
            <form class="mt-7" method="POST" action="{{ route('register') }}">
                @csrf
                <div>
                    <x-input-label for="name" :value="__('Nama')" />
                    <x-text-input id="name" class="mt-2 block w-full rounded-xl border-slate-300 py-3" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
                <div class="mt-5">
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" class="mt-2 block w-full rounded-xl border-slate-300 py-3" type="email" name="email" :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>
                <div class="mt-5">
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password" class="mt-2 block w-full rounded-xl border-slate-300 py-3" type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>
                <div class="mt-5">
                    <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />
                    <x-text-input id="password_confirmation" class="mt-2 block w-full rounded-xl border-slate-300 py-3" type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>
                <button type="submit" class="mt-7 w-full rounded-xl bg-indigo-600 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-indigo-200 transition hover:bg-indigo-700">
                    Daftar Sekarang
                </button>
            </form>
            <p class="mt-6 text-center text-sm text-slate-500">Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-indigo-600 hover:text-indigo-800">Masuk</a>
            </p>
        </div>
    </main>
</x-guest-layout>

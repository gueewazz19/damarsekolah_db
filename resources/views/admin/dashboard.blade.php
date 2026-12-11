<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-indigo-600">Panel Administrasi</p>
            <h2 class="text-xl font-bold text-gray-900">Dashboard Admin</h2>
        </div>
    </x-slot>

    <div class="min-h-[calc(100vh-8rem)] bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-700 via-indigo-600 to-violet-500 px-6 py-8 shadow-xl sm:px-10 sm:py-10">
                <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-white/10"></div>
                <div class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-center">
                    <div>
                        <p class="mb-2 text-sm font-semibold uppercase tracking-[0.2em] text-indigo-100">Selamat datang</p>
                        <h1 class="text-3xl font-bold text-white sm:text-4xl">{{ Auth::user()->name }}</h1>
                        <p class="mt-3 max-w-xl text-indigo-100">Kelola seluruh aktivitas aplikasi sekolah dari satu pusat kontrol yang aman dan mudah digunakan.</p>
                    </div>
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-3xl font-bold text-white ring-1 ring-white/30">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                </div>
            </section>

            <section class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.5a7.5 7.5 0 100 15 7.5 7.5 0 000-15zm0 3v4l3 2"/></svg>
                    </div>
                    <p class="mt-5 text-sm font-medium text-slate-500">Status Akun</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900">Administrator</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5-1a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="mt-5 text-sm font-medium text-slate-500">Hak Akses</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900">Aktif</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:col-span-2 lg:col-span-1">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <p class="mt-5 text-sm font-medium text-slate-500">Area Terlindungi</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900">Admin Saja</p>
                </article>
            </section>
        </div>
    </div>
</x-app-layout>

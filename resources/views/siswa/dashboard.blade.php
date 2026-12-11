<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-sky-600">Portal Pembelajaran</p>
            <h2 class="text-xl font-bold text-gray-900">Dashboard Siswa</h2>
        </div>
    </x-slot>

    <div class="min-h-[calc(100vh-8rem)] bg-sky-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-sky-600 via-cyan-500 to-teal-400 px-6 py-8 shadow-xl sm:px-10 sm:py-10">
                <div class="absolute -bottom-24 -right-12 h-64 w-64 rounded-full border-[32px] border-white/10"></div>
                <div class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-center">
                    <div>
                        <p class="mb-2 text-sm font-semibold uppercase tracking-[0.2em] text-sky-100">Halo, siswa!</p>
                        <h1 class="text-3xl font-bold text-white sm:text-4xl">{{ Auth::user()->name }}</h1>
                        <p class="mt-3 max-w-xl text-sky-50">Pantau profil dan aktivitas belajar kamu dengan tampilan yang rapi dan mudah dipahami.</p>
                    </div>
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full bg-white/15 text-3xl font-bold text-white ring-4 ring-white/20">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                </div>
            </section>

            <section class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <article class="rounded-2xl border border-sky-100 bg-white p-6 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-sky-100 text-sky-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <p class="mt-5 text-sm font-medium text-slate-500">Nama Pengguna</p>
                    <p class="mt-1 truncate text-xl font-bold text-slate-900">{{ Auth::user()->name }}</p>
                </article>

                <article class="rounded-2xl border border-sky-100 bg-white p-6 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-teal-100 text-teal-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-18 8h18a2 2 0 002-2V6a2 2 0 00-2-2H3a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </div>
                    <p class="mt-5 text-sm font-medium text-slate-500">Email</p>
                    <p class="mt-1 truncate text-xl font-bold text-slate-900">{{ Auth::user()->email }}</p>
                </article>

                <article class="rounded-2xl border border-sky-100 bg-white p-6 shadow-sm sm:col-span-2 lg:col-span-1">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-100 text-violet-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253c1.168-.776 2.754-1.253 4.5-1.253 1.746 0 3.332.477 4.5 1.253v-13C19.832 5.477 18.246 5 16.5 5c-1.746 0-3.332.477-4.5 1.253z"/></svg>
                    </div>
                    <p class="mt-5 text-sm font-medium text-slate-500">Peran Akun</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900">Siswa</p>
                </article>
            </section>
        </div>
    </div>
</x-app-layout>

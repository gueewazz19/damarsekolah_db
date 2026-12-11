<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Sekolah Digital</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <main class="relative min-h-screen overflow-hidden bg-slate-950">
            <div class="absolute inset-0">
                <div class="absolute -left-32 -top-32 h-96 w-96 rounded-full bg-indigo-600/30 blur-3xl"></div>
                <div class="absolute -bottom-32 right-0 h-96 w-96 rounded-full bg-cyan-500/20 blur-3xl"></div>
            </div>

            <nav class="relative mx-auto flex max-w-7xl items-center justify-between px-6 py-6 lg:px-8">
                <a href="/" class="flex items-center gap-3 text-lg font-bold text-white">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-500 shadow-lg shadow-indigo-950">S</span>
                    Sekolah Digital
                </a>

                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-xl bg-white px-5 py-3 text-sm font-bold text-slate-900 shadow-lg transition hover:bg-indigo-50">
                        Buka Dashboard
                    </a>
                @else
                    <div class="flex items-center gap-3">
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="hidden text-sm font-semibold text-slate-300 transition hover:text-white sm:block">Daftar</a>
                        @endif
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="rounded-xl bg-white px-5 py-3 text-sm font-bold text-slate-900 shadow-lg transition hover:bg-indigo-50">Masuk</a>
                        @endif
                    </div>
                @endauth
            </nav>

            <section class="relative mx-auto grid min-h-[calc(100vh-93px)] max-w-7xl items-center gap-12 px-6 pb-16 lg:grid-cols-2 lg:px-8">
                <div>
                    <div class="inline-flex items-center rounded-full border border-indigo-400/20 bg-indigo-400/10 px-4 py-2 text-sm font-semibold text-indigo-200">
                        Portal Login Multi-Role
                    </div>
                    <h1 class="mt-7 max-w-2xl text-5xl font-bold leading-[1.08] text-white sm:text-6xl">
                        Belajar lebih teratur dengan
                        <span class="bg-gradient-to-r from-indigo-300 to-cyan-300 bg-clip-text text-transparent">Sekolah Digital.</span>
                    </h1>
                    <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">
                        Sistem autentikasi aman dengan dashboard khusus untuk Admin dan Siswa.
                    </p>
                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        @guest
                            <a href="{{ route('login') }}" class="rounded-xl bg-indigo-500 px-6 py-4 text-center text-sm font-bold text-white shadow-lg shadow-indigo-950 transition hover:bg-indigo-400">
                                Masuk Sekarang
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="rounded-xl border border-white/15 bg-white/5 px-6 py-4 text-center text-sm font-bold text-white transition hover:bg-white/10">
                                    Daftar sebagai Siswa
                                </a>
                            @endif
                        @else
                            <a href="{{ route('dashboard') }}" class="rounded-xl bg-indigo-500 px-6 py-4 text-center text-sm font-bold text-white shadow-lg shadow-indigo-950 transition hover:bg-indigo-400">
                                Buka Dashboard
                            </a>
                        @endguest
                    </div>
                </div>

                <div class="relative hidden lg:block">
                    <div class="absolute -inset-8 rounded-[3rem] bg-gradient-to-br from-indigo-500/20 to-cyan-400/10 blur-2xl"></div>
                    <div class="relative rounded-[2rem] border border-white/10 bg-white/5 p-5 backdrop-blur-xl">
                        <div class="rounded-2xl border border-white/10 bg-slate-900 p-6">
                            <div class="mb-6 flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Ringkasan</p>
                                    <p class="mt-1 text-xl font-bold text-white">Portal Akun</p>
                                </div>
                                <div class="h-10 w-10 rounded-xl bg-indigo-500/20"></div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="rounded-2xl bg-indigo-500 p-5">
                                    <p class="text-sm text-indigo-100">Admin</p>
                                    <p class="mt-3 text-lg font-bold text-white">Kelola Sistem</p>
                                </div>
                                <div class="rounded-2xl bg-cyan-500 p-5">
                                    <p class="text-sm text-cyan-950/70">Siswa</p>
                                    <p class="mt-3 text-lg font-bold text-slate-950">Akses Belajar</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </body>
</html>

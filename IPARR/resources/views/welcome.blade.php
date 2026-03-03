<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IPARR - Ikatan Persaudaraan Alumni Rasana Rasyidah</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans text-gray-900 bg-gray-50">

<header class="absolute inset-x-0 top-0 z-50 bg-black/40 backdrop-blur-sm border-b border-white/10">
        <nav class="flex items-center justify-between p-6 lg:px-8" aria-label="Global">
            <div class="flex lg:flex-1">
                <a href="/" class="-m-1.5 p-1.5 flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-600 text-white rounded-full flex items-center justify-center font-bold text-xl shadow-lg border border-indigo-400">
                        RR
                    </div>
                    <span class="font-bold text-xl text-white tracking-tight drop-shadow-md">IPARR</span>
                </a>
            </div>

            <div class="flex gap-x-6 md:gap-x-10">
                <a href="{{ route('berita.index') }}" class="text-[10px] md:text-sm font-bold leading-6 text-white hover:text-indigo-300 transition drop-shadow-md border-b-2 border-transparent hover:border-indigo-300 px-1">
                    Portal Informasi
                </a>
                <a href="{{ route('jobs.index') }}" class="text-[10px] md:text-sm font-bold leading-6 text-white hover:text-indigo-300 transition drop-shadow-md border-b-2 border-transparent hover:border-indigo-300 px-1">
                    Lowongan Kerja
                </a>
            </div>

            <div class="flex flex-1 justify-end gap-2 md:gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-[10px] md:text-sm font-semibold leading-6 text-white hover:text-indigo-300 drop-shadow-md">Dashboard &rarr;</a>
                    @else
                        <a href="{{ route('login') }}" class="text-[10px] md:text-sm font-semibold leading-6 text-white bg-indigo-600 hover:bg-indigo-500 px-3 py-1.5 rounded-md transition border border-indigo-400">Log in</a>
                    @endauth
                @endif
            </div>
        </nav>
    </header>

    <main>
        <div class="relative w-full h-[500px] md:h-[700px] overflow-hidden bg-gray-900" id="hero-slider">
            <div class="flex transition-transform duration-700 ease-in-out h-full" id="slider-track">
                @forelse ($carousels as $carousel)
                    <div class="min-w-full flex-shrink-0 relative h-full">
                        <img src="{{ asset('storage/' . $carousel->image) }}" alt="Slider Image" class="w-full h-full object-cover opacity-60">
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-6 mt-10">
                            @if($carousel->title)
                                <h1 class="text-4xl md:text-6xl font-bold text-white mb-4 drop-shadow-lg">{{ $carousel->title }}</h1>
                            @endif
                            @if($carousel->description)
                                <p class="text-lg md:text-2xl text-gray-200 max-w-3xl drop-shadow-md font-medium">{{ $carousel->description }}</p>
                            @endif
                            @if($loop->first)
                                <div class="mt-10 flex items-center justify-center gap-x-6">
                                    <a href="{{ route('register') }}" class="rounded-md bg-indigo-600 px-6 py-3 text-sm font-bold text-white shadow-lg hover:bg-indigo-500 transition border border-indigo-400">
                                        Bergabung Sekarang
                                    </a>
                                    <a href="#kegiatan" class="text-sm font-bold leading-6 text-white hover:text-indigo-300 transition drop-shadow-md">
                                        Lihat Kegiatan <span aria-hidden="true">↓</span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="min-w-full flex-shrink-0 relative h-full bg-gradient-to-r from-indigo-900 to-gray-900">
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-6">
                            <h1 class="text-4xl font-bold tracking-tight text-white sm:text-6xl mb-6 drop-shadow-lg">
                                Mari Terhubung Kembali Bersama <span class="text-indigo-400">Almamater</span>
                            </h1>
                            <p class="mt-6 text-lg leading-8 text-gray-300 max-w-2xl">
                                Selamat datang di portal resmi Ikatan Persaudaraan Alumni SMK Plus Rasana Rasyidah.
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>

            @if(isset($carousels) && $carousels->count() > 1)
                <button id="prevSlide" class="absolute left-4 top-1/2 -translate-y-1/2 bg-black/40 hover:bg-black/80 text-white w-12 h-12 flex items-center justify-center rounded-full transition text-2xl font-bold z-10">&#10094;</button>
                <button id="nextSlide" class="absolute right-4 top-1/2 -translate-y-1/2 bg-black/40 hover:bg-black/80 text-white w-12 h-12 flex items-center justify-center rounded-full transition text-2xl font-bold z-10">&#10095;</button>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const track = document.getElementById('slider-track');
                        const slides = track.children;
                        const prevBtn = document.getElementById('prevSlide');
                        const nextBtn = document.getElementById('nextSlide');
                        let currentIndex = 0;
                        const totalSlides = slides.length;
                        function updateSlider() { track.style.transform = `translateX(-${currentIndex * 100}%)`; }
                        nextBtn.addEventListener('click', () => { currentIndex = (currentIndex === totalSlides - 1) ? 0 : currentIndex + 1; updateSlider(); });
                        prevBtn.addEventListener('click', () => { currentIndex = (currentIndex === 0) ? totalSlides - 1 : currentIndex - 1; updateSlider(); });
                        setInterval(() => { currentIndex = (currentIndex === totalSlides - 1) ? 0 : currentIndex + 1; updateSlider(); }, 5000);
                    });
                </script>
            @endif
        </div>

        <div id="kegiatan" class="bg-white py-16 sm:py-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Agenda Terdekat</h2>
                    <p class="mt-2 text-lg leading-8 text-gray-600">Jangan lewatkan momentum kebersamaan kita bersama keluarga besar almamater.</p>
                </div>
                <div class="mx-auto mt-10 max-w-2xl sm:mt-14 lg:mt-16 lg:max-w-none">
                    <div class="grid grid-cols-1 gap-x-8 gap-y-16 lg:grid-cols-3 justify-items-center">
                        @forelse ($agendas as $agenda)
                            <div class="flex flex-col bg-gray-50 rounded-2xl p-8 border border-gray-100 shadow-sm max-w-xl w-full text-center hover:shadow-md transition">
                                <div class="flex items-center justify-center w-16 h-16 bg-indigo-100 text-indigo-600 rounded-full mb-6 mx-auto text-2xl">🗓️</div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $agenda->title }}</h3>
                                <p class="text-indigo-600 font-semibold mb-4 text-sm">
                                    Pelaksanaan: {{ \Carbon\Carbon::parse($agenda->event_date)->format('d F Y') }}
                                </p>
                                <p class="text-gray-600 text-base mb-6 line-clamp-3">{{ $agenda->content }}</p>
                                <div class="mt-auto">
                                    @auth
                                        <a href="{{ route('berita.index') }}" class="text-indigo-600 font-semibold hover:underline">Cek Detail di Portal &rarr;</a>
                                    @else
                                        <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">Login untuk Detail &rarr;</a>
                                    @endauth
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full flex flex-col items-center justify-center bg-gray-50 rounded-2xl p-8 border border-gray-100 shadow-sm w-full max-w-3xl text-center">
                                <div class="text-4xl mb-4 text-gray-400">📭</div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2">Belum ada agenda terdekat</h3>
                                <p class="text-gray-600">Nantikan informasi kegiatan alumni selanjutnya di sini!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <footer class="bg-gray-900 py-10 text-center">
            <p class="text-sm text-gray-400">
                &copy; {{ date('Y') }} Ikatan Persaudaraan Alumni Rasana Rasyidah (IPARR). All rights reserved.
            </p>
        </footer>
    </main>

</body>
</html>
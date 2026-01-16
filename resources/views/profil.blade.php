        @extends('layouts.app')

        @section('title', 'Profile - Portfolio')

        @section('content')
        <header class="pt-32 pb-16 px-6 bg-gradient-to-br from-blue-50 to-indigo-50">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 space-y-6">
                    <span class="bg-blue-100 text-blue-700 px-4 py-1 rounded-full text-sm font-semibold">Inovasi Digital 2024</span>
                    <h1 class="text-5xl md:text-7xl font-extrabold leading-tight">
                        WELCOME <span class="text-blue-600">MUHAMMAD KEN FARREL WAHAB</span>
                    </h1>
                    <p class="text-lg text-slate-600 max-w-lg">
                        Yuk kenali saya lebih dekat melalui website pribadi ini. Temukan proyek, keahlian, dan cara menghubungi saya di sini.
                    </p>
                    <div class="flex gap-4">
                        <a href="/projects" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:shadow-lg transition">Lihat Proyek</a>
                        <a href="/contact" class="border border-slate-300 px-8 py-3 rounded-lg font-semibold hover:bg-slate-50 transition">Hubungi Saya</a>
                    </div>
                </div>
                <div class="md:w-1/2 mt-12 md:mt-0 relative">
                    <div class="w-full h-[400px] bg-gradient-to-br from-blue-400 to-indigo-500 rounded-2xl shadow-2xl overflow-hidden flex items-center justify-center text-white italic">
                        <img 
    src="{{ asset('images/ken.jpg') }}"
    class="w-full h-full object-cover rounded-2xl shadow-xl transition duration-500 hover:scale-125"
    alt="Profile Photo">


                    </div>
                </div>
            </div>
        </header>

        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-6 text-center">
                <h2 class="text-3xl font-bold mb-12">Mengapa Memilih Kami?</h2>
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="p-8 border border-slate-100 rounded-2xl hover:shadow-xl transition group">
                        <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-6 mx-auto group-hover:bg-blue-600 group-hover:text-white transition">
                            <i class="fa-solid fa-rocket text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Performa Cepat</h3>
                        <p class="text-slate-500">Optimasi kecepatan tingkat tinggi untuk pengalaman pengguna terbaik.</p>
                    </div>
                    <div class="p-8 border border-slate-100 rounded-2xl hover:shadow-xl transition group">
                        <div class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center mb-6 mx-auto group-hover:bg-indigo-600 group-hover:text-white transition">
                            <i class="fa-solid fa-layer-group text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Desain Modern</h3>
                        <p class="text-slate-500">Visual yang bersih dan mengikuti tren desain industri terkini.</p>
                    </div>
                    <div class="p-8 border border-slate-100 rounded-2xl hover:shadow-xl transition group">
                        <div class="w-14 h-14 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center mb-6 mx-auto group-hover:bg-purple-600 group-hover:text-white transition">
                            <i class="fa-solid fa-mobile-screen text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Fully Responsive</h3>
                        <p class="text-slate-500">Tampilan sempurna di perangkat apa pun, dari HP hingga Desktop.</p>
                    </div>
                </div>
            </div>
        </section>
        @endsection
@extends('layouts.app')

@section('title', 'Home - Portfolio Muhammad Ken Farrel Wahab')

@section('content')
<!-- Hero Section with Enhanced Animated Background -->
<header class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <!-- Animated Background Image with Overlay -->
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900 via-purple-900 to-indigo-900">
        <!-- Background Image -->
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-20 animate-bg-pan"
             style="background-image: url('https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2069&q=80')"></div>

        <!-- Animated Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-br from-blue-600/30 via-purple-600/20 to-indigo-600/30 animate-gradient-shift"></div>

        <!-- Animated Mesh Pattern -->
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="mesh" x="0" y="0" width="10" height="10" patternUnits="userSpaceOnUse">
                        <path d="M 10 0 L 0 0 0 10" fill="none" stroke="white" stroke-width="0.5" opacity="0.3"/>
                    </pattern>
                    <linearGradient id="meshGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="rgba(255,255,255,0.1)">
                            <animate attributeName="stop-color" values="rgba(255,255,255,0.1);rgba(59,130,246,0.2);rgba(255,255,255,0.1)" dur="4s" repeatCount="indefinite"/>
                        </stop>
                        <stop offset="100%" stop-color="rgba(59,130,246,0.1)">
                            <animate attributeName="stop-color" values="rgba(59,130,246,0.1);rgba(255,255,255,0.2);rgba(59,130,246,0.1)" dur="4s" repeatCount="indefinite"/>
                        </stop>
                    </linearGradient>
                </defs>
                <rect width="100%" height="100%" fill="url(#mesh)" opacity="0.3"/>
                <rect width="100%" height="100%" fill="url(#meshGradient)"/>
            </svg>
        </div>
    </div>

    <!-- Enhanced Animated Particles -->
    <div class="absolute inset-0 overflow-hidden">
        <!-- Large Floating Particles -->
        <div class="absolute top-1/4 left-1/4 w-4 h-4 bg-blue-400 rounded-full animate-float opacity-30 shadow-lg shadow-blue-400/50"></div>
        <div class="absolute top-1/3 right-1/3 w-3 h-3 bg-purple-400 rounded-full animate-float-delayed opacity-40 shadow-lg shadow-purple-400/50"></div>
        <div class="absolute bottom-1/4 left-1/2 w-5 h-5 bg-indigo-400 rounded-full animate-float-slow opacity-25 shadow-lg shadow-indigo-400/50"></div>
        <div class="absolute top-1/2 right-1/4 w-2 h-2 bg-pink-400 rounded-full animate-float opacity-35 shadow-lg shadow-pink-400/50"></div>
        <div class="absolute bottom-1/3 right-1/2 w-3 h-3 bg-cyan-400 rounded-full animate-float-delayed opacity-45 shadow-lg shadow-cyan-400/50"></div>

        <!-- Medium Particles -->
        <div class="absolute top-1/6 left-1/6 w-2 h-2 bg-yellow-400 rounded-full animate-ping opacity-50"></div>
        <div class="absolute top-2/3 right-1/6 w-2 h-2 bg-green-400 rounded-full animate-pulse opacity-40"></div>
        <div class="absolute bottom-1/6 left-1/3 w-2 h-2 bg-orange-400 rounded-full animate-bounce opacity-45"></div>

        <!-- Small Scattered Particles -->
        <div class="absolute top-1/5 right-1/5 w-1 h-1 bg-white rounded-full animate-ping opacity-60"></div>
        <div class="absolute top-3/4 left-1/5 w-1 h-1 bg-white rounded-full animate-pulse opacity-70"></div>
        <div class="absolute bottom-1/5 right-1/3 w-1 h-1 bg-white rounded-full animate-bounce opacity-65"></div>
        <div class="absolute top-1/2 left-2/3 w-1 h-1 bg-white rounded-full animate-ping opacity-55"></div>
    </div>

    <!-- Enhanced Floating Geometric Shapes -->
    <div class="absolute top-20 left-10 w-24 h-24 bg-gradient-to-r from-blue-400/30 to-purple-400/30 rounded-full animate-float backdrop-blur-sm border border-white/20"></div>
    <div class="absolute top-40 right-20 w-20 h-20 bg-gradient-to-r from-purple-400/25 to-pink-400/25 rounded-lg animate-float-delayed backdrop-blur-sm border border-white/20 transform rotate-45"></div>
    <div class="absolute bottom-32 left-20 w-28 h-28 bg-gradient-to-r from-indigo-400/20 to-cyan-400/20 rounded-full animate-float-slow backdrop-blur-sm border border-white/20"></div>
    <div class="absolute top-1/3 left-1/6 w-16 h-16 bg-gradient-to-r from-yellow-400/30 to-orange-400/30 rounded-lg animate-float backdrop-blur-sm border border-white/20 transform -rotate-12"></div>
    <div class="absolute bottom-1/4 right-1/4 w-18 h-18 bg-gradient-to-r from-green-400/25 to-teal-400/25 rounded-full animate-float-delayed backdrop-blur-sm border border-white/20"></div>

    <!-- Animated Wave Pattern -->
    <div class="absolute bottom-0 left-0 w-full h-32 overflow-hidden">
        <svg class="absolute bottom-0 overflow-hidden" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" version="1.1" viewBox="0 0 2560 100" x="0" y="0">
            <polygon class="fill-white" points="2560 0 2560 100 0 100"></polygon>
            <path class="fill-blue-50 animate-wave" d="M0,30 Q800,0 1600,30 T3200,30 V100 H0 Z">
                <animate attributeName="d" dur="10s" repeatCount="indefinite"
                    values="M0,30 Q800,0 1600,30 T3200,30 V100 H0 Z;
                            M0,40 Q800,20 1600,40 T3200,40 V100 H0 Z;
                            M0,20 Q800,40 1600,20 T3200,20 V100 H0 Z;
                            M0,30 Q800,0 1600,30 T3200,30 V100 H0 Z"/>
            </path>
        </svg>
    </div>

    <!-- Animated Grid Overlay -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white to-transparent animate-shimmer"></div>
        <div class="grid grid-cols-12 grid-rows-6 h-full w-full">
            <div class="border-r border-b border-white/10 animate-pulse"></div>
            <div class="border-r border-b border-white/10 animate-pulse" style="animation-delay: 0.1s"></div>
            <div class="border-r border-b border-white/10 animate-pulse" style="animation-delay: 0.2s"></div>
            <div class="border-r border-b border-white/10 animate-pulse" style="animation-delay: 0.3s"></div>
            <div class="border-r border-b border-white/10 animate-pulse" style="animation-delay: 0.4s"></div>
            <div class="border-r border-b border-white/10 animate-pulse" style="animation-delay: 0.5s"></div>
            <div class="border-r border-b border-white/10 animate-pulse" style="animation-delay: 0.6s"></div>
            <div class="border-r border-b border-white/10 animate-pulse" style="animation-delay: 0.7s"></div>
            <div class="border-r border-b border-white/10 animate-pulse" style="animation-delay: 0.8s"></div>
            <div class="border-r border-b border-white/10 animate-pulse" style="animation-delay: 0.9s"></div>
            <div class="border-r border-b border-white/10 animate-pulse" style="animation-delay: 1.0s"></div>
            <div class="border-b border-white/10 animate-pulse" style="animation-delay: 1.1s"></div>
        </div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 py-20">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div class="space-y-8 animate-fade-in-up">
                <div class="inline-flex items-center px-4 py-2 bg-white/10 backdrop-blur-md text-white rounded-full text-sm font-semibold animate-pulse-slow border border-white/20">
                    <span class="w-2 h-2 bg-white rounded-full mr-2 animate-ping"></span>
                    Inovasi Digital 2024
                </div>

                <div class="space-y-4">
                    <h1 class="text-4xl md:text-6xl lg:text-7xl font-extrabold leading-tight text-white drop-shadow-lg">
                        <span class="block">WELCOME</span>
                        <span class="block bg-gradient-to-r from-white via-blue-200 to-purple-200 bg-clip-text text-transparent animate-gradient-x drop-shadow-lg">
                            MUHAMMAD KEN FARREL WAHAB
                        </span>
                    </h1>
                    <div class="w-24 h-1 bg-gradient-to-r from-white to-blue-200 rounded-full animate-pulse shadow-lg"></div>
                </div>

                <p class="text-lg md:text-xl text-white/90 max-w-lg leading-relaxed animate-fade-in-up-delayed drop-shadow-md">
                    Yuk kenali saya lebih dekat melalui website pribadi ini. Temukan proyek, keahlian, dan cara menghubungi saya di sini.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 animate-fade-in-up-delayed-2">
                    <a href="{{ route('projects') }}"
                       class="group relative bg-white text-blue-600 px-8 py-4 rounded-xl font-semibold text-center transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-2xl overflow-hidden backdrop-blur-sm border border-white/20">
                        <span class="relative z-10 flex items-center justify-center">
                            <i class="fas fa-rocket mr-2 group-hover:animate-bounce"></i>
                            Lihat Proyek
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-50 to-purple-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </a>

                    <a href="{{ route('contact') }}"
                       class="group relative border-2 border-white/30 text-white px-8 py-4 rounded-xl font-semibold text-center transform hover:scale-105 transition-all duration-300 hover:border-white hover:shadow-lg backdrop-blur-sm btn-ripple">
                        <span class="flex items-center justify-center">
                            <i class="fas fa-envelope mr-2 group-hover:animate-pulse"></i>
                            Hubungi Saya
                        </span>
                    </a>
                </div>

                <!-- Social Links -->
                <div class="flex space-x-4 pt-4 animate-fade-in-up-delayed-3">
                    <a href="https://www.linkedin.com/in/muhammad-ken-farrel-wahab" target="_blank" class="w-12 h-12 bg-white/10 backdrop-blur-md text-white rounded-full flex items-center justify-center transform hover:scale-110 transition-all duration-300 hover:shadow-lg border border-white/20" data-tooltip="LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="https://github.com/kenfarrel" target="_blank" class="w-12 h-12 bg-white/10 backdrop-blur-md text-white rounded-full flex items-center justify-center transform hover:scale-110 transition-all duration-300 hover:shadow-lg border border-white/20" data-tooltip="GitHub">
                        <i class="fab fa-github"></i>
                    </a>
                    <a href="https://twitter.com/kenfarrel" target="_blank" class="w-12 h-12 bg-white/10 backdrop-blur-md text-white rounded-full flex items-center justify-center transform hover:scale-110 transition-all duration-300 hover:shadow-lg border border-white/20" data-tooltip="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="https://www.instagram.com/kenfarrel" target="_blank" class="w-12 h-12 bg-white/10 backdrop-blur-md text-white rounded-full flex items-center justify-center transform hover:scale-110 transition-all duration-300 hover:shadow-lg border border-white/20" data-tooltip="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>

            <!-- Right Content - Profile Image -->
            <div class="relative animate-fade-in-right">
                <div class="relative">
                    <!-- Enhanced Background Glow -->
                    <div class="absolute -inset-6 bg-gradient-to-r from-white/20 via-blue-200/30 to-purple-200/30 rounded-3xl blur-2xl opacity-60 animate-pulse-slow"></div>

                    <!-- Main Image Container -->
                    <div class="relative bg-gradient-to-br from-white/10 via-blue-500/20 to-purple-500/20 backdrop-blur-lg rounded-3xl shadow-2xl overflow-hidden transform hover:scale-105 transition-all duration-500 group border border-white/20">
                        <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                        <img
                            src="{{ asset('images/ken.jpg') }}"
                            class="w-full h-[500px] object-cover transform group-hover:scale-110 transition-transform duration-700"
                            alt="Muhammad Ken Farrel Wahab">

                        <!-- Enhanced Overlay Content -->
                        <div class="absolute bottom-6 left-6 right-6 text-white opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-y-4 group-hover:translate-y-0">
                            <h3 class="text-xl font-bold mb-2 drop-shadow-lg">Muhammad Ken Farrel Wahab</h3>
                            <p class="text-sm opacity-90 drop-shadow-md">Full Stack Developer & UI/UX Designer</p>
                        </div>
                    </div>

                    <!-- Enhanced Floating Elements -->
                    <div class="absolute -top-4 -right-4 w-8 h-8 bg-white/20 backdrop-blur-md rounded-full animate-bounce opacity-80 border border-white/30"></div>
                    <div class="absolute -bottom-4 -left-4 w-6 h-6 bg-white/20 backdrop-blur-md rounded-full animate-ping opacity-60 border border-white/30"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <div class="w-6 h-10 border-2 border-white/50 rounded-full flex justify-center backdrop-blur-sm bg-white/10">
            <div class="w-1 h-3 bg-white rounded-full mt-2 animate-pulse"></div>
        </div>
    </div>
</header>

<!-- Features Section with Enhanced Animations -->
<section class="py-24 bg-gradient-to-br from-gray-800 via-gray-700 to-gray-800 relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-br from-blue-800/10 to-purple-800/10"></div>
        <div class="absolute top-10 left-10 w-32 h-32 bg-blue-700/20 rounded-full"></div>
        <div class="absolute bottom-10 right-10 w-24 h-24 bg-purple-700/20 rounded-full"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6">
        <div class="text-center mb-16 animate-fade-in-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-4">
                Mengapa <span class="bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">Memilih Kami?</span>
            </h2>
            <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full mx-auto mb-6"></div>
            <p class="text-lg text-gray-300 max-w-2xl mx-auto">
                Kami berkomitmen memberikan pengalaman terbaik dengan teknologi terkini dan desain yang memukau
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="group relative bg-gray-800 p-8 rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-500 border border-gray-700 overflow-hidden animate-fade-in-up-delayed">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-900/50 to-indigo-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-2xl flex items-center justify-center mb-6 mx-auto transform group-hover:scale-110 group-hover:rotate-12 transition-all duration-300 shadow-lg">
                        <i class="fas fa-rocket text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4 text-center">Performa Cepat</h3>
                    <p class="text-gray-300 text-center leading-relaxed">
                        Optimasi kecepatan tingkat tinggi untuk pengalaman pengguna terbaik dengan teknologi terkini.
                    </p>
                </div>
                <!-- Hover Effect -->
                <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-blue-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></div>
            </div>

            <!-- Feature 2 -->
            <div class="group relative bg-gray-800 p-8 rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-500 border border-gray-700 overflow-hidden animate-fade-in-up-delayed-2">
                <div class="absolute inset-0 bg-gradient-to-br from-purple-900/50 to-pink-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-2xl flex items-center justify-center mb-6 mx-auto transform group-hover:scale-110 group-hover:rotate-12 transition-all duration-300 shadow-lg">
                        <i class="fas fa-layer-group text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4 text-center">Desain Modern</h3>
                    <p class="text-gray-300 text-center leading-relaxed">
                        Visual yang bersih dan mengikuti tren desain industri terkini dengan animasi yang halus.
                    </p>
                </div>
                <!-- Hover Effect -->
                <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-purple-500 to-purple-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></div>
            </div>

            <!-- Feature 3 -->
            <div class="group relative bg-gray-800 p-8 rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-500 border border-gray-700 overflow-hidden animate-fade-in-up-delayed-3">
                <div class="absolute inset-0 bg-gradient-to-br from-green-900/50 to-emerald-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-2xl flex items-center justify-center mb-6 mx-auto transform group-hover:scale-110 group-hover:rotate-12 transition-all duration-300 shadow-lg">
                        <i class="fas fa-shield-alt text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4 text-center">Keamanan Terjamin</h3>
                    <p class="text-gray-300 text-center leading-relaxed">
                        Implementasi keamanan terbaik untuk melindungi data Anda dengan standar internasional.
                    </p>
                </div>
                <!-- Hover Effect -->
                <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-green-500 to-green-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-20 bg-gradient-to-r from-gray-900 to-gray-800 text-white relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-br from-blue-500 to-purple-500"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Pencapaian & Statistik</h2>
            <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full mx-auto"></div>
        </div>

        <div class="grid md:grid-cols-4 gap-8">
            <div class="text-center animate-fade-in-up">
                <div class="text-5xl font-bold text-blue-400 mb-2" data-counter="50">0</div>
                <p class="text-gray-300">Proyek Selesai</p>
            </div>
            <div class="text-center animate-fade-in-up-delayed">
                <div class="text-5xl font-bold text-purple-400 mb-2" data-counter="100">0</div>
                <p class="text-gray-300">Klien Puas</p>
            </div>
            <div class="text-center animate-fade-in-up-delayed-2">
                <div class="text-5xl font-bold text-pink-400 mb-2" data-counter="5">0</div>
                <p class="text-gray-300">Tahun Pengalaman</p>
            </div>
            <div class="text-center animate-fade-in-up-delayed-3">
                <div class="text-5xl font-bold text-green-400 mb-2" data-counter="24">0</div>
                <p class="text-gray-300">Jam Support</p>
            </div>
        </div>
    </div>
</section>

<!-- Mari Berkolaborasi Section -->
<section class="py-20 bg-gradient-to-br from-gray-800 via-gray-700 to-gray-800 text-white relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-br from-blue-800/10 to-purple-800/10"></div>
        <div class="absolute top-10 left-10 w-32 h-32 bg-blue-700/20 rounded-full animate-pulse"></div>
        <div class="absolute bottom-10 right-10 w-24 h-24 bg-purple-700/20 rounded-full animate-pulse"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6 text-center">
        <div class="mb-12 animate-fade-in-up">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">
                Mari <span class="bg-gradient-to-r from-yellow-300 to-pink-300 bg-clip-text text-transparent animate-pulse">Berkolaborasi!</span>
            </h2>
            <div class="w-24 h-1 bg-gradient-to-r from-yellow-400 to-pink-400 rounded-full mx-auto mb-6"></div>
            <p class="text-lg text-gray-300 max-w-2xl mx-auto leading-relaxed">
                Saya siap berkolaborasi dan membangun sesuatu yang luar biasa bersama Anda. Mari kita wujudkan visi dan ide kreatif menjadi realitas!
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-6 justify-center items-center animate-fade-in-up-delayed">
            <a href="{{ route('contact') }}"
               class="group relative bg-gradient-to-r from-yellow-400 to-pink-400 text-black px-8 py-4 rounded-xl font-semibold text-center transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-2xl overflow-hidden">
                <span class="relative z-10 flex items-center justify-center">
                    <i class="fas fa-handshake mr-2 group-hover:animate-bounce"></i>
                    Mulai Kolaborasi
                </span>
                <div class="absolute inset-0 bg-gradient-to-r from-yellow-300 to-pink-300 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </a>

            <a href="{{ route('projects') }}"
               class="group relative border-2 border-white/30 text-white px-8 py-4 rounded-xl font-semibold text-center transform hover:scale-105 transition-all duration-300 hover:border-white hover:shadow-lg backdrop-blur-sm">
                <span class="flex items-center justify-center">
                    <i class="fas fa-eye mr-2 group-hover:animate-pulse"></i>
                    Lihat Portofolio
                </span>
            </a>
        </div>

        <!-- Social Links -->
        <div class="flex justify-center space-x-6 mt-12 animate-fade-in-up-delayed-2">
            <a href="https://www.linkedin.com/in/muhammad-ken-farrel-wahab" target="_blank" class="w-12 h-12 bg-white/10 backdrop-blur-md text-white rounded-full flex items-center justify-center transform hover:scale-110 transition-all duration-300 hover:shadow-lg border border-white/20" data-tooltip="LinkedIn">
                <i class="fab fa-linkedin-in"></i>
            </a>
            <a href="https://github.com/kenfarrel" target="_blank" class="w-12 h-12 bg-white/10 backdrop-blur-md text-white rounded-full flex items-center justify-center transform hover:scale-110 transition-all duration-300 hover:shadow-lg border border-white/20" data-tooltip="GitHub">
                <i class="fab fa-github"></i>
            </a>
            <a href="https://twitter.com/kenfarrel" target="_blank" class="w-12 h-12 bg-white/10 backdrop-blur-md text-white rounded-full flex items-center justify-center transform hover:scale-110 transition-all duration-300 hover:shadow-lg border border-white/20" data-tooltip="Twitter">
                <i class="fab fa-twitter"></i>
            </a>
            <a href="https://www.instagram.com/kenfarrel" target="_blank" class="w-12 h-12 bg-white/10 backdrop-blur-md text-white rounded-full flex items-center justify-center transform hover:scale-110 transition-all duration-300 hover:shadow-lg border border-white/20" data-tooltip="Instagram">
                <i class="fab fa-instagram"></i>
            </a>
        </div>
    </div>
</section>
@endsection

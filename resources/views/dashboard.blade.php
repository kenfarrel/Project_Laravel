<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Muhammad Ken Farrel Wahab</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">
    <!-- Enhanced Navigation with Dynamic Effects -->
    <nav class="bg-white/90 backdrop-blur-md shadow-lg sticky top-0 z-50 border-b border-gray-200 relative overflow-hidden">
        <!-- Animated Background Elements -->
        <div class="absolute inset-0">
            <!-- Multiple Layered Background Images -->
            <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-2 animate-bg-pan"
                 style="background-image: url('https://images.unsplash.com/photo-1555949963-aa79dcee981c?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80')"></div>
            <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-1 animate-bg-pan-reverse"
                 style="background-image: url('https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2069&q=80'); animation-delay: 3s;"></div>

            <!-- Subtle Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600/3 via-purple-600/2 to-indigo-600/3 animate-gradient-shift"></div>

            <!-- Floating Navigation Particles -->
            <div class="absolute top-2 left-1/4 w-2 h-2 bg-blue-400 rounded-full animate-particle-float opacity-30 shadow-lg shadow-blue-400/50"></div>
            <div class="absolute top-4 right-1/3 w-1.5 h-1.5 bg-purple-400 rounded-full animate-particle-float opacity-40 shadow-lg shadow-purple-400/50" style="animation-delay: 1s;"></div>
            <div class="absolute bottom-2 left-1/2 w-2.5 h-2.5 bg-indigo-400 rounded-full animate-particle-float opacity-25 shadow-lg shadow-indigo-400/50" style="animation-delay: 2s;"></div>
            <div class="absolute top-3 right-1/4 w-1 h-1 bg-pink-400 rounded-full animate-particle-float opacity-35 shadow-lg shadow-pink-400/50" style="animation-delay: 0.5s;"></div>

            <!-- Subtle Grid Pattern -->
            <div class="absolute inset-0 opacity-2">
                <div class="grid grid-cols-24 grid-rows-2 h-full w-full">
                    <div class="border-r border-gray-200/20 animate-pulse"></div>
                    <div class="border-r border-gray-200/20 animate-pulse" style="animation-delay: 0.1s"></div>
                    <div class="border-r border-gray-200/20 animate-pulse" style="animation-delay: 0.2s"></div>
                    <div class="border-r border-gray-200/20 animate-pulse" style="animation-delay: 0.3s"></div>
                    <div class="border-r border-gray-200/20 animate-pulse" style="animation-delay: 0.4s"></div>
                    <div class="border-r border-gray-200/20 animate-pulse" style="animation-delay: 0.5s"></div>
                    <div class="border-r border-gray-200/20 animate-pulse" style="animation-delay: 0.6s"></div>
                    <div class="border-r border-gray-200/20 animate-pulse" style="animation-delay: 0.7s"></div>
                    <div class="border-r border-gray-200/20 animate-pulse" style="animation-delay: 0.8s"></div>
                    <div class="border-r border-gray-200/20 animate-pulse" style="animation-delay: 0.9s"></div>
                    <div class="border-r border-gray-200/20 animate-pulse" style="animation-delay: 1.0s"></div>
                    <div class="border-r border-gray-200/20 animate-pulse" style="animation-delay: 1.1s"></div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/dashboard" class="text-xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent hover:scale-105 transition-transform duration-300 animate-glow-pulse drop-shadow-sm">
                        Portfolio
                    </a>
                </div>
                <div class="flex items-center space-x-8">
                    <a href="/dashboard" class="text-gray-800 hover:text-blue-600 font-medium relative group transition-colors duration-300 drop-shadow-sm">
                        Home
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="/projects" class="text-gray-800 hover:text-blue-600 font-medium relative group transition-colors duration-300 drop-shadow-sm">
                        Projects
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="/skills" class="text-gray-800 hover:text-blue-600 font-medium relative group transition-colors duration-300 drop-shadow-sm">
                        Skills
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="/contact" class="text-gray-800 hover:text-blue-600 font-medium relative group transition-colors duration-300 drop-shadow-sm">
                        Contact
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="{{ route('admin.messages') }}" class="text-purple-700 hover:text-purple-800 font-medium relative group transition-colors duration-300 drop-shadow-sm">
                        <i class="fas fa-envelope mr-1"></i>Messages
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-purple-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-700 hover:text-gray-800 font-medium relative group transition-colors duration-300 drop-shadow-sm">
                            <i class="fas fa-sign-out-alt mr-1"></i>Logout
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-gray-600 group-hover:w-full transition-all duration-300"></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section with Enhanced Animated Background -->
    <header class="relative min-h-screen flex items-center justify-center overflow-hidden">
        <!-- Animated Background Image with Overlay -->
        <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900">
            <!-- Background Image - Tech/Coding Theme -->
            <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-15 animate-bg-pan"
                 style="background-image: url('https://images.unsplash.com/photo-1461749280684-dccba630e2f6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2069&q=80')"></div>

            <!-- Animated Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-br from-blue-600/20 via-indigo-600/15 to-purple-600/20 animate-gradient-shift"></div>

            <!-- Animated Code Pattern -->
            <div class="absolute inset-0 opacity-5">
                <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <defs>
                        <pattern id="code" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                            <text x="2" y="8" font-family="monospace" font-size="3" fill="white" opacity="0.3">&lt;/&gt;</text>
                            <text x="12" y="18" font-family="monospace" font-size="2" fill="white" opacity="0.2">{ }</text>
                        </pattern>
                        <linearGradient id="codeGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="rgba(59,130,246,0.1)">
                                <animate attributeName="stop-color" values="rgba(59,130,246,0.1);rgba(147,51,234,0.15);rgba(59,130,246,0.1)" dur="6s" repeatCount="indefinite"/>
                            </stop>
                            <stop offset="100%" stop-color="rgba(147,51,234,0.1)">
                                <animate attributeName="stop-color" values="rgba(147,51,234,0.1);rgba(59,130,246,0.15);rgba(147,51,234,0.1)" dur="6s" repeatCount="indefinite"/>
                            </stop>
                        </linearGradient>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#code)"/>
                    <rect width="100%" height="100%" fill="url(#codeGradient)"/>
                </svg>
            </div>
        </div>

        <!-- Enhanced Animated Particles - Tech Theme -->
        <div class="absolute inset-0 overflow-hidden">
            <!-- Large Floating Particles -->
            <div class="absolute top-1/4 left-1/4 w-4 h-4 bg-cyan-400 rounded-full animate-float opacity-30 shadow-lg shadow-cyan-400/50"></div>
            <div class="absolute top-1/3 right-1/3 w-3 h-3 bg-blue-400 rounded-full animate-float-delayed opacity-40 shadow-lg shadow-blue-400/50"></div>
            <div class="absolute bottom-1/4 left-1/2 w-5 h-5 bg-indigo-400 rounded-full animate-float-slow opacity-25 shadow-lg shadow-indigo-400/50"></div>
            <div class="absolute top-1/2 right-1/4 w-2 h-2 bg-purple-400 rounded-full animate-float opacity-35 shadow-lg shadow-purple-400/50"></div>
            <div class="absolute bottom-1/3 right-1/2 w-3 h-3 bg-pink-400 rounded-full animate-float-delayed opacity-45 shadow-lg shadow-pink-400/50"></div>

            <!-- Code-like Particles -->
            <div class="absolute top-1/6 left-1/6 w-2 h-2 bg-green-400 rounded-full animate-ping opacity-50 shadow-lg shadow-green-400/50"></div>
            <div class="absolute top-2/3 right-1/6 w-2 h-2 bg-yellow-400 rounded-full animate-pulse opacity-40 shadow-lg shadow-yellow-400/50"></div>
            <div class="absolute bottom-1/6 left-1/3 w-2 h-2 bg-orange-400 rounded-full animate-bounce opacity-45 shadow-lg shadow-orange-400/50"></div>

            <!-- Binary-like Particles -->
            <div class="absolute top-1/5 right-1/5 w-1 h-1 bg-white rounded-full animate-ping opacity-60"></div>
            <div class="absolute top-3/4 left-1/5 w-1 h-1 bg-white rounded-full animate-pulse opacity-70"></div>
            <div class="absolute bottom-1/5 right-1/3 w-1 h-1 bg-white rounded-full animate-bounce opacity-65"></div>
            <div class="absolute top-1/2 left-2/3 w-1 h-1 bg-white rounded-full animate-ping opacity-55"></div>
        </div>

        <!-- Enhanced Floating Geometric Shapes - Tech Theme -->
        <div class="absolute top-20 left-10 w-24 h-24 bg-gradient-to-r from-cyan-400/30 to-blue-400/30 rounded-full animate-float backdrop-blur-sm border border-white/20"></div>
        <div class="absolute top-40 right-20 w-20 h-20 bg-gradient-to-r from-blue-400/25 to-indigo-400/25 rounded-lg animate-float-delayed backdrop-blur-sm border border-white/20 transform rotate-45"></div>
        <div class="absolute bottom-32 left-20 w-28 h-28 bg-gradient-to-r from-indigo-400/20 to-purple-400/20 rounded-full animate-float-slow backdrop-blur-sm border border-white/20"></div>
        <div class="absolute top-1/3 left-1/6 w-16 h-16 bg-gradient-to-r from-green-400/30 to-cyan-400/30 rounded-lg animate-float backdrop-blur-sm border border-white/20 transform -rotate-12"></div>
        <div class="absolute bottom-1/4 right-1/4 w-18 h-18 bg-gradient-to-r from-purple-400/25 to-pink-400/25 rounded-full animate-float-delayed backdrop-blur-sm border border-white/20"></div>

        <!-- Animated Circuit Pattern -->
        <div class="absolute bottom-0 left-0 w-full h-40 overflow-hidden">
            <svg class="absolute bottom-0 overflow-hidden" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" version="1.1" viewBox="0 0 2560 160" x="0" y="0">
                <polygon class="fill-white" points="2560 0 2560 160 0 160"></polygon>
                <path class="fill-cyan-50 animate-wave" d="M0,50 Q800,20 1600,50 T3200,50 V160 H0 Z">
                    <animate attributeName="d" dur="12s" repeatCount="indefinite"
                        values="M0,50 Q800,20 1600,50 T3200,50 V160 H0 Z;
                                M0,70 Q800,40 1600,70 T3200,70 V160 H0 Z;
                                M0,30 Q800,60 1600,30 T3200,30 V160 H0 Z;
                                M0,50 Q800,20 1600,50 T3200,50 V160 H0 Z"/>
                </path>
            </svg>
        </div>

        <!-- Animated Grid Overlay - Tech Theme -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-cyan-200 to-transparent animate-shimmer"></div>
            <div class="grid grid-cols-16 grid-rows-8 h-full w-full">
                <div class="border-r border-b border-cyan-200/20 animate-pulse"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.05s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.1s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.15s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.2s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.25s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.3s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.35s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.4s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.45s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.5s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.55s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.6s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.65s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.7s"></div>
                <div class="border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.75s"></div>
            </div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 py-20">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="space-y-8 animate-fade-in-up">
                    <div class="inline-flex items-center px-4 py-2 bg-white/10 backdrop-blur-md text-white rounded-full text-sm font-semibold animate-pulse-slow border border-white/20">
                        <span class="w-2 h-2 bg-white rounded-full mr-2 animate-ping"></span>
                        Welcome to My Portfolio
                    </div>

                    <div class="space-y-4">
                        <h1 class="text-4xl md:text-6xl lg:text-7xl font-extrabold leading-tight text-white drop-shadow-lg">
                            <span class="block">WELCOME</span>
                            <span class="block bg-gradient-to-r from-white via-cyan-200 to-blue-200 bg-clip-text text-transparent animate-gradient-x drop-shadow-lg">
                                MUHAMMAD KEN FARREL WAHAB
                            </span>
                        </h1>
                        <div class="w-24 h-1 bg-gradient-to-r from-white to-cyan-200 rounded-full animate-pulse shadow-lg"></div>
                    </div>

                    <p class="text-lg md:text-xl text-white/90 max-w-lg leading-relaxed animate-fade-in-up-delayed drop-shadow-md">
                        Yuk kenali saya lebih dekat melalui website pribadi ini. Temukan proyek, keahlian, dan cara menghubungi saya di sini.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 animate-fade-in-up-delayed-2">
                        <a href="/projects"
                           class="group relative bg-white text-blue-600 px-8 py-4 rounded-xl font-semibold text-center transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-2xl overflow-hidden backdrop-blur-sm border border-white/20">
                            <span class="relative z-10 flex items-center justify-center">
                                <i class="fas fa-rocket mr-2 group-hover:animate-bounce"></i>
                                Lihat Proyek
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-blue-50 to-purple-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </a>

                        <a href="/contact"
                           class="group relative border-2 border-white/30 text-white px-8 py-4 rounded-xl font-semibold text-center transform hover:scale-105 transition-all duration-300 hover:border-white hover:shadow-lg backdrop-blur-sm btn-ripple">
                            <span class="flex items-center justify-center">
                                <i class="fas fa-envelope mr-2 group-hover:animate-pulse"></i>
                                Hubungi Saya
                            </span>
                        </a>
                    </div>

                    <!-- Social Links -->
                    <div class="flex space-x-4 pt-4 animate-fade-in-up-delayed-3">
                        <a href="#" class="w-12 h-12 bg-white/10 backdrop-blur-md text-white rounded-full flex items-center justify-center transform hover:scale-110 transition-all duration-300 hover:shadow-lg border border-white/20" data-tooltip="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-white/10 backdrop-blur-md text-white rounded-full flex items-center justify-center transform hover:scale-110 transition-all duration-300 hover:shadow-lg border border-white/20" data-tooltip="GitHub">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-white/10 backdrop-blur-md text-white rounded-full flex items-center justify-center transform hover:scale-110 transition-all duration-300 hover:shadow-lg border border-white/20" data-tooltip="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-white/10 backdrop-blur-md text-white rounded-full flex items-center justify-center transform hover:scale-110 transition-all duration-300 hover:shadow-lg border border-white/20" data-tooltip="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>

                <!-- Right Content - Profile Image -->
                <div class="relative animate-fade-in-right">
                    <div class="relative">
                        <!-- Enhanced Background Glow -->
                        <div class="absolute -inset-6 bg-gradient-to-r from-white/20 via-cyan-200/30 to-blue-200/30 rounded-3xl blur-2xl opacity-60 animate-pulse-slow"></div>

                        <!-- Main Image Container -->
                        <div class="relative bg-gradient-to-br from-white/10 via-cyan-500/20 to-blue-500/20 backdrop-blur-lg rounded-3xl shadow-2xl overflow-hidden transform hover:scale-105 transition-all duration-500 group border border-white/20">
                            <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                            <img src="{{ asset('images/ken.jpg') }}" alt="Muhammad Ken Farrel Wahab" class="w-full h-[500px] object-cover transform group-hover:scale-110 transition-transform duration-700">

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
            <div class="w-6 h-10 border-2 border-white/40 rounded-full flex justify-center backdrop-blur-sm">
                <div class="w-1 h-3 bg-white/60 rounded-full mt-2 animate-pulse"></div>
            </div>
        </div>
    </header>

    <!-- About Section with Enhanced Animated Background -->
    <section class="py-24 bg-gradient-to-br from-slate-800 via-blue-900 to-indigo-900 relative overflow-hidden">
        <!-- Animated Background Elements -->
        <div class="absolute inset-0">
            <!-- Background Image Overlay -->
            <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-10 animate-bg-pan"
                 style="background-image: url('https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2069&q=80')"></div>

            <!-- Animated Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-br from-blue-600/15 via-indigo-600/10 to-purple-600/15 animate-gradient-shift"></div>

            <!-- Floating Tech Particles -->
            <div class="absolute top-1/4 left-1/4 w-3 h-3 bg-cyan-400 rounded-full animate-float opacity-40 shadow-lg shadow-cyan-400/50"></div>
            <div class="absolute top-1/3 right-1/3 w-2 h-2 bg-blue-400 rounded-full animate-float-delayed opacity-50 shadow-lg shadow-blue-400/50"></div>
            <div class="absolute bottom-1/4 left-1/2 w-4 h-4 bg-indigo-400 rounded-full animate-float-slow opacity-35 shadow-lg shadow-indigo-400/50"></div>
            <div class="absolute top-1/2 right-1/4 w-2 h-2 bg-purple-400 rounded-full animate-float opacity-45 shadow-lg shadow-purple-400/50"></div>
            <div class="absolute bottom-1/3 right-1/2 w-3 h-3 bg-pink-400 rounded-full animate-float-delayed opacity-55 shadow-lg shadow-pink-400/50"></div>

            <!-- Geometric Shapes -->
            <div class="absolute top-20 right-20 w-16 h-16 bg-gradient-to-r from-cyan-400/20 to-blue-400/20 rounded-full animate-float backdrop-blur-sm border border-white/10"></div>
            <div class="absolute bottom-32 left-20 w-20 h-20 bg-gradient-to-r from-blue-400/15 to-indigo-400/15 rounded-lg animate-float-delayed backdrop-blur-sm border border-white/10 transform rotate-45"></div>
            <div class="absolute top-1/3 left-1/6 w-12 h-12 bg-gradient-to-r from-indigo-400/25 to-purple-400/25 rounded-full animate-float-slow backdrop-blur-sm border border-white/10"></div>
        </div>

        <!-- Animated Grid Pattern -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-cyan-200 to-transparent animate-shimmer"></div>
            <div class="grid grid-cols-12 grid-rows-6 h-full w-full">
                <div class="border-r border-b border-cyan-200/20 animate-pulse"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.1s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.2s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.3s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.4s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.5s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.6s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.7s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.8s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 0.9s"></div>
                <div class="border-r border-b border-cyan-200/20 animate-pulse" style="animation-delay: 1.0s"></div>
                <div class="border-b border-cyan-200/20 animate-pulse" style="animation-delay: 1.1s"></div>
            </div>
        </div>

        <div class="relative max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 animate-fade-in-up">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-4 drop-shadow-lg">
                    Tentang <span class="bg-gradient-to-r from-cyan-200 to-blue-200 bg-clip-text text-transparent animate-gradient-x">Saya</span>
                </h2>
                <div class="w-24 h-1 bg-gradient-to-r from-cyan-200 to-blue-200 rounded-full mx-auto mb-6 animate-pulse shadow-lg"></div>
                <p class="text-lg text-white/90 max-w-3xl mx-auto drop-shadow-md">
                    Saya adalah mahasiswa yang passionate dalam dunia teknologi dan pengembangan software.
                    Saya senang belajar hal baru dan mengembangkan solusi digital yang inovatif.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="group relative bg-white/10 backdrop-blur-lg p-8 rounded-2xl shadow-2xl hover:shadow-cyan-500/25 transform hover:-translate-y-2 transition-all duration-500 border border-white/20 overflow-hidden animate-fade-in-up-delayed">
                    <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/20 to-blue-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative z-10 text-center">
                        <div class="w-16 h-16 bg-gradient-to-r from-cyan-400 to-blue-500 text-white rounded-2xl flex items-center justify-center mb-6 mx-auto transform group-hover:scale-110 group-hover:rotate-12 transition-all duration-300 shadow-lg shadow-cyan-400/50">
                            <i class="fas fa-code text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4 drop-shadow-lg">Web Development</h3>
                        <p class="text-white/80 leading-relaxed drop-shadow-md">
                            Spesialis dalam pengembangan aplikasi web modern dengan teknologi terkini seperti Laravel, React, dan Node.js.
                        </p>
                    </div>
                    <!-- Hover Effect -->
                    <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-cyan-400 to-blue-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></div>
                </div>

                <!-- Feature 2 -->
                <div class="group relative bg-white/10 backdrop-blur-lg p-8 rounded-2xl shadow-2xl hover:shadow-green-500/25 transform hover:-translate-y-2 transition-all duration-500 border border-white/20 overflow-hidden animate-fade-in-up-delayed-2">
                    <div class="absolute inset-0 bg-gradient-to-br from-green-500/20 to-emerald-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative z-10 text-center">
                        <div class="w-16 h-16 bg-gradient-to-r from-green-400 to-emerald-500 text-white rounded-2xl flex items-center justify-center mb-6 mx-auto transform group-hover:scale-110 group-hover:rotate-12 transition-all duration-300 shadow-lg shadow-green-400/50">
                            <i class="fas fa-mobile-alt text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4 drop-shadow-lg">Mobile Apps</h3>
                        <p class="text-white/80 leading-relaxed drop-shadow-md">
                            Pengalaman dalam pengembangan aplikasi mobile untuk berbagai platform menggunakan Flutter dan React Native.
                        </p>
                    </div>
                    <!-- Hover Effect -->
                    <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-green-400 to-emerald-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></div>
                </div>

                <!-- Feature 3 -->
                <div class="group relative bg-white/10 backdrop-blur-lg p-8 rounded-2xl shadow-2xl hover:shadow-purple-500/25 transform hover:-translate-y-2 transition-all duration-500 border border-white/20 overflow-hidden animate-fade-in-up-delayed-3">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-500/20 to-pink-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative z-10 text-center">
                        <div class="w-16 h-16 bg-gradient-to-r from-purple-400 to-pink-500 text-white rounded-2xl flex items-center justify-center mb-6 mx-auto transform group-hover:scale-110 group-hover:rotate-12 transition-all duration-300 shadow-lg shadow-purple-400/50">
                            <i class="fas fa-database text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4 drop-shadow-lg">Database Design</h3>
                        <p class="text-white/80 leading-relaxed drop-shadow-md">
                            Ahli dalam perancangan dan optimasi database untuk performa maksimal dengan MySQL dan MongoDB.
                        </p>
                    </div>
                    <!-- Hover Effect -->
                    <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-purple-400 to-pink-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Preview with Enhanced Animated Background -->
    <section class="py-24 bg-gradient-to-br from-slate-900 via-purple-900 to-indigo-900 relative overflow-hidden">
        <!-- Animated Background Elements -->
        <div class="absolute inset-0">
            <!-- Multiple Layered Background Images -->
            <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-6 animate-bg-pan"
                 style="background-image: url('https://images.unsplash.com/photo-1555949963-aa79dcee981c?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80')"></div>
            <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-4 animate-bg-pan-reverse"
                 style="background-image: url('https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2069&q=80'); animation-delay: 3s;"></div>

            <!-- Animated Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-br from-purple-600/15 via-indigo-600/10 to-pink-600/15 animate-gradient-shift"></div>

            <!-- Interactive Floating Tech Particles -->
            <div class="absolute top-1/4 left-1/4 w-4 h-4 bg-purple-400 rounded-full animate-particle-float opacity-60 shadow-lg shadow-purple-400/70"></div>
            <div class="absolute top-1/3 right-1/3 w-3 h-3 bg-indigo-400 rounded-full animate-particle-float opacity-70 shadow-lg shadow-indigo-400/70" style="animation-delay: 1s;"></div>
            <div class="absolute bottom-1/4 left-1/2 w-5 h-5 bg-pink-400 rounded-full animate-particle-float opacity-50 shadow-lg shadow-pink-400/70" style="animation-delay: 2s;"></div>
            <div class="absolute top-1/2 right-1/4 w-2 h-2 bg-violet-400 rounded-full animate-particle-float opacity-65 shadow-lg shadow-violet-400/70" style="animation-delay: 0.5s;"></div>
            <div class="absolute bottom-1/3 right-1/2 w-3 h-3 bg-fuchsia-400 rounded-full animate-particle-float opacity-75 shadow-lg shadow-fuchsia-400/70" style="animation-delay: 1.5s;"></div>

            <!-- Magnetic Floating Elements -->
            <div class="absolute top-20 right-20 w-12 h-12 bg-gradient-to-r from-purple-400/25 to-indigo-400/25 rounded-full animate-float backdrop-blur-sm border border-white/20 animate-magnetic-hover"></div>
            <div class="absolute bottom-32 left-20 w-16 h-16 bg-gradient-to-r from-indigo-400/20 to-pink-400/20 rounded-lg animate-float-delayed backdrop-blur-sm border border-white/20 animate-magnetic-hover transform rotate-45"></div>
            <div class="absolute top-1/3 left-1/6 w-10 h-10 bg-gradient-to-r from-pink-400/30 to-violet-400/30 rounded-full animate-float-slow backdrop-blur-sm border border-white/20 animate-magnetic-hover"></div>

            <!-- Code Symbols with Glow -->
            <div class="absolute top-1/5 right-1/5 text-purple-400/50 text-3xl font-mono animate-glow-pulse opacity-40">&lt;/&gt;</div>
            <div class="absolute bottom-1/5 left-1/5 text-indigo-400/50 text-2xl font-mono animate-glow-pulse opacity-45" style="animation-delay: 1s;">{ }</div>
            <div class="absolute top-3/4 right-1/3 text-pink-400/50 text-xl font-mono animate-glow-pulse opacity-35" style="animation-delay: 2s;">=&gt;</div>
        </div>

        <!-- Enhanced Animated Grid Pattern -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-purple-200 to-transparent animate-shimmer"></div>
            <div class="grid grid-cols-16 grid-rows-8 h-full w-full">
                <div class="border-r border-b border-purple-200/20 animate-pulse"></div>
                <div class="border-r border-b border-purple-200/20 animate-pulse" style="animation-delay: 0.1s"></div>
                <div class="border-r border-b border-purple-200/20 animate-pulse" style="animation-delay: 0.2s"></div>
                <div class="border-r border-b border-purple-200/20 animate-pulse" style="animation-delay: 0.3s"></div>
                <div class="border-r border-b border-purple-200/20 animate-pulse" style="animation-delay: 0.4s"></div>
                <div class="border-r border-b border-purple-200/20 animate-pulse" style="animation-delay: 0.5s"></div>
                <div class="border-r border-b border-purple-200/20 animate-pulse" style="animation-delay: 0.6s"></div>
                <div class="border-r border-b border-purple-200/20 animate-pulse" style="animation-delay: 0.7s"></div>
                <div class="border-r border-b border-purple-200/20 animate-pulse" style="animation-delay: 0.8s"></div>
                <div class="border-r border-b border-purple-200/20 animate-pulse" style="animation-delay: 0.9s"></div>
                <div class="border-r border-b border-purple-200/20 animate-pulse" style="animation-delay: 1.0s"></div>
                <div class="border-b border-purple-200/20 animate-pulse" style="animation-delay: 1.1s"></div>
            </div>
        </div>

        <!-- Dynamic Circuit Pattern -->
        <div class="absolute top-0 left-0 w-full h-40 overflow-hidden opacity-10">
            <svg class="absolute top-0 overflow-hidden" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" version="1.1" viewBox="0 0 2560 160" x="0" y="0">
                <path class="fill-purple-50 animate-wave" d="M0,40 Q800,10 1600,40 T3200,40 V0 H0 Z">
                    <animate attributeName="d" dur="15s" repeatCount="indefinite"
                        values="M0,40 Q800,10 1600,40 T3200,40 V0 H0 Z;
                                M0,60 Q800,30 1600,60 T3200,60 V0 H0 Z;
                                M0,20 Q800,50 1600,20 T3200,20 V0 H0 Z;
                                M0,40 Q800,10 1600,40 T3200,40 V0 H0 Z"/>
                </path>
            </svg>
        </div>

        <div class="relative max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 animate-fade-in-up">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-4 drop-shadow-lg">
                    Keahlian <span class="bg-gradient-to-r from-purple-200 to-pink-200 bg-clip-text text-transparent animate-gradient-x">Utama</span>
                </h2>
                <div class="w-24 h-1 bg-gradient-to-r from-purple-200 to-pink-200 rounded-full mx-auto mb-6 animate-pulse shadow-lg"></div>
                <p class="text-lg text-white/90 drop-shadow-md">Teknologi dan tools yang saya kuasai dengan dedikasi tinggi</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Laravel Skill -->
                <div class="group bg-white/10 backdrop-blur-lg p-6 rounded-2xl shadow-2xl hover:shadow-red-500/25 transform hover:-translate-y-2 transition-all duration-500 border border-white/20 overflow-hidden animate-fade-in-up-delayed">
                    <div class="text-center mb-4">
                        <div class="w-16 h-16 bg-gradient-to-r from-red-400 to-red-500 text-white rounded-2xl flex items-center justify-center mb-4 mx-auto transform group-hover:scale-110 group-hover:rotate-12 transition-all duration-300 shadow-lg shadow-red-400/50">
                            <i class="fab fa-laravel text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2 drop-shadow-lg">Laravel</h3>
                        <div class="relative">
                            <div class="w-full bg-white/20 rounded-full h-3 mb-2 overflow-hidden backdrop-blur-sm animate-magnetic-hover">
                                <div class="bg-gradient-to-r from-red-400 to-red-500 h-3 rounded-full animate-progress-fill shadow-lg shadow-red-400/70" style="width: 0%" data-width="85%"></div>
                            </div>
                            <span class="text-sm text-white/80 font-medium drop-shadow-md animate-glow-pulse">85% Expert</span>
                        </div>
                    </div>
                </div>

                <!-- PHP Skill -->
                <div class="group bg-white/10 backdrop-blur-lg p-6 rounded-2xl shadow-2xl hover:shadow-indigo-500/25 transform hover:-translate-y-2 transition-all duration-500 border border-white/20 overflow-hidden animate-fade-in-up-delayed-2">
                    <div class="text-center mb-4">
                        <div class="w-16 h-16 bg-gradient-to-r from-indigo-400 to-indigo-500 text-white rounded-2xl flex items-center justify-center mb-4 mx-auto transform group-hover:scale-110 group-hover:rotate-12 transition-all duration-300 shadow-lg shadow-indigo-400/50">
                            <i class="fab fa-php text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2 drop-shadow-lg">PHP</h3>
                        <div class="relative">
                            <div class="w-full bg-white/20 rounded-full h-3 mb-2 overflow-hidden backdrop-blur-sm animate-magnetic-hover">
                                <div class="bg-gradient-to-r from-indigo-400 to-indigo-500 h-3 rounded-full animate-progress-fill shadow-lg shadow-indigo-400/70" style="width: 0%" data-width="90%"></div>
                            </div>
                            <span class="text-sm text-white/80 font-medium drop-shadow-md animate-glow-pulse">90% Expert</span>
                        </div>
                    </div>
                </div>

                <!-- JavaScript Skill -->
                <div class="group bg-white/10 backdrop-blur-lg p-6 rounded-2xl shadow-2xl hover:shadow-yellow-500/25 transform hover:-translate-y-2 transition-all duration-500 border border-white/20 overflow-hidden animate-fade-in-up-delayed-3">
                    <div class="text-center mb-4">
                        <div class="w-16 h-16 bg-gradient-to-r from-yellow-400 to-yellow-500 text-white rounded-2xl flex items-center justify-center mb-4 mx-auto transform group-hover:scale-110 group-hover:rotate-12 transition-all duration-300 shadow-lg shadow-yellow-400/50">
                            <i class="fab fa-js text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2 drop-shadow-lg">JavaScript</h3>
                        <div class="relative">
                            <div class="w-full bg-white/20 rounded-full h-3 mb-2 overflow-hidden backdrop-blur-sm animate-magnetic-hover">
                                <div class="bg-gradient-to-r from-yellow-400 to-yellow-500 h-3 rounded-full animate-progress-fill shadow-lg shadow-yellow-400/70" style="width: 0%" data-width="80%"></div>
                            </div>
                            <span class="text-sm text-white/80 font-medium drop-shadow-md animate-glow-pulse">80% Advanced</span>
                        </div>
                    </div>
                </div>

                <!-- React Skill -->
                <div class="group bg-white/10 backdrop-blur-lg p-6 rounded-2xl shadow-2xl hover:shadow-blue-500/25 transform hover:-translate-y-2 transition-all duration-500 border border-white/20 overflow-hidden animate-fade-in-up-delayed">
                    <div class="text-center mb-4">
                        <div class="w-16 h-16 bg-gradient-to-r from-blue-400 to-blue-500 text-white rounded-2xl flex items-center justify-center mb-4 mx-auto transform group-hover:scale-110 group-hover:rotate-12 transition-all duration-300 shadow-lg shadow-blue-400/50">
                            <i class="fab fa-react text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2 drop-shadow-lg">React</h3>
                        <div class="relative">
                            <div class="w-full bg-white/20 rounded-full h-3 mb-2 overflow-hidden backdrop-blur-sm animate-magnetic-hover">
                                <div class="bg-gradient-to-r from-blue-400 to-blue-500 h-3 rounded-full animate-progress-fill shadow-lg shadow-blue-400/70" style="width: 0%" data-width="75%"></div>
                            </div>
                            <span class="text-sm text-white/80 font-medium drop-shadow-md animate-glow-pulse">75% Advanced</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12 animate-fade-in-up-delayed-2">
                <a href="/skills" class="group relative bg-white text-purple-600 px-8 py-4 rounded-xl font-semibold text-center transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-2xl overflow-hidden backdrop-blur-sm border border-white/20 btn-ripple inline-block">
                    <span class="relative z-10 flex items-center justify-center">
                        <i class="fas fa-eye mr-2 group-hover:animate-bounce"></i>
                        Lihat Semua Skills
                    </span>
                    <div class="absolute inset-0 bg-gradient-to-r from-purple-50 to-pink-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </a>
            </div>
        </div>
    </section>

    <!-- Projects Preview with Enhanced Dynamic Effects -->
    <section class="py-24 bg-gradient-to-br from-slate-800 via-green-900 to-teal-900 relative overflow-hidden">
        <!-- Enhanced Animated Background Elements -->
        <div class="absolute inset-0">
            <!-- Multiple Background Images with Parallax Effect -->
            <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-8 animate-bg-pan"
                 style="background-image: url('https://images.unsplash.com/photo-1551650975-87deedd944c3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1974&q=80')"></div>
            <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-6 animate-bg-pan-reverse"
                 style="background-image: url('https://images.unsplash.com/photo-1461749280684-dccba630e2f6?ixlib=rb-4.0.3&auto=format&fit=crop&w=2069&q=80'); animation-delay: 2s;"></div>

            <!-- Animated Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-br from-green-600/15 via-teal-600/10 to-cyan-600/15 animate-gradient-shift"></div>

            <!-- Enhanced Floating Tech Particles -->
            <div class="absolute top-1/4 left-1/4 w-4 h-4 bg-green-400 rounded-full animate-float opacity-50 shadow-lg shadow-green-400/60 animate-pulse"></div>
            <div class="absolute top-1/3 right-1/3 w-3 h-3 bg-teal-400 rounded-full animate-float-delayed opacity-60 shadow-lg shadow-teal-400/60 animate-bounce"></div>
            <div class="absolute bottom-1/4 left-1/2 w-5 h-5 bg-cyan-400 rounded-full animate-float-slow opacity-45 shadow-lg shadow-cyan-400/60 animate-ping"></div>
            <div class="absolute top-1/2 right-1/4 w-2 h-2 bg-emerald-400 rounded-full animate-float opacity-55 shadow-lg shadow-emerald-400/60"></div>
            <div class="absolute bottom-1/3 right-1/2 w-3 h-3 bg-lime-400 rounded-full animate-float-delayed opacity-65 shadow-lg shadow-lime-400/60 animate-pulse"></div>

            <!-- Interactive Floating Elements -->
            <div class="absolute top-1/6 left-1/6 w-6 h-6 bg-gradient-to-r from-green-400/30 to-teal-400/30 rounded-full animate-float-slow backdrop-blur-sm border border-white/20 animate-spin-slow"></div>
            <div class="absolute bottom-1/6 right-1/6 w-8 h-8 bg-gradient-to-r from-cyan-400/25 to-emerald-400/25 rounded-lg animate-float backdrop-blur-sm border border-white/20 animate-bounce-slow"></div>
            <div class="absolute top-2/3 left-1/3 w-4 h-4 bg-gradient-to-r from-teal-400/35 to-cyan-400/35 rounded-full animate-float-delayed backdrop-blur-sm border border-white/20 animate-pulse-slow"></div>

            <!-- Code Symbols Floating -->
            <div class="absolute top-1/5 right-1/5 text-green-400/40 text-2xl font-mono animate-float-slow opacity-30">&lt;/&gt;</div>
            <div class="absolute bottom-1/5 left-1/5 text-cyan-400/40 text-xl font-mono animate-float opacity-40">{ }</div>
            <div class="absolute top-3/4 right-1/3 text-teal-400/40 text-lg font-mono animate-float-delayed opacity-35">=&gt;</div>
        </div>

        <!-- Enhanced Animated Grid Pattern -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-green-200 to-transparent animate-shimmer"></div>
            <div class="grid grid-cols-16 grid-rows-8 h-full w-full">
                <div class="border-r border-b border-green-200/20 animate-pulse"></div>
                <div class="border-r border-b border-green-200/20 animate-pulse" style="animation-delay: 0.1s"></div>
                <div class="border-r border-b border-green-200/20 animate-pulse" style="animation-delay: 0.2s"></div>
                <div class="border-r border-b border-green-200/20 animate-pulse" style="animation-delay: 0.3s"></div>
                <div class="border-r border-b border-green-200/20 animate-pulse" style="animation-delay: 0.4s"></div>
                <div class="border-r border-b border-green-200/20 animate-pulse" style="animation-delay: 0.5s"></div>
                <div class="border-r border-b border-green-200/20 animate-pulse" style="animation-delay: 0.6s"></div>
                <div class="border-r border-b border-green-200/20 animate-pulse" style="animation-delay: 0.7s"></div>
                <div class="border-r border-b border-green-200/20 animate-pulse" style="animation-delay: 0.8s"></div>
                <div class="border-r border-b border-green-200/20 animate-pulse" style="animation-delay: 0.9s"></div>
                <div class="border-r border-b border-green-200/20 animate-pulse" style="animation-delay: 1.0s"></div>
                <div class="border-b border-green-200/20 animate-pulse" style="animation-delay: 1.1s"></div>
            </div>
        </div>

        <!-- Dynamic Wave Animation -->
        <div class="absolute bottom-0 left-0 w-full h-32 overflow-hidden">
            <svg class="absolute bottom-0 overflow-hidden" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" version="1.1" viewBox="0 0 2560 160" x="0" y="0">
                <polygon class="fill-slate-900" points="2560 0 2560 160 0 160"></polygon>
                <path class="fill-green-50 animate-wave opacity-30" d="M0,60 Q800,30 1600,60 T3200,60 V160 H0 Z">
                    <animate attributeName="d" dur="8s" repeatCount="indefinite"
                        values="M0,60 Q800,30 1600,60 T3200,60 V160 H0 Z;
                                M0,80 Q800,50 1600,80 T3200,80 V160 H0 Z;
                                M0,40 Q800,70 1600,40 T3200,40 V160 H0 Z;
                                M0,60 Q800,30 1600,60 T3200,60 V160 H0 Z"/>
                </path>
            </svg>
        </div>

        <div class="relative max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 animate-fade-in-up">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-4 drop-shadow-lg">
                    Proyek <span class="bg-gradient-to-r from-green-200 to-teal-200 bg-clip-text text-transparent animate-gradient-x">Terbaru</span>
                </h2>
                <div class="w-24 h-1 bg-gradient-to-r from-green-200 to-teal-200 rounded-full mx-auto mb-6 animate-pulse shadow-lg"></div>
                <p class="text-lg text-white/90 drop-shadow-md">Beberapa proyek inovatif yang telah saya kerjakan dengan passion</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Project 1 -->
                <div class="group relative bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl hover:shadow-blue-500/25 transform hover:-translate-y-4 transition-all duration-500 border border-white/20 overflow-hidden animate-fade-in-up-delayed">
                    <div class="relative overflow-hidden">
                        <div class="h-48 bg-gradient-to-br from-blue-400 via-blue-500 to-blue-600 flex items-center justify-center transform group-hover:scale-110 transition-transform duration-500">
                            <i class="fas fa-shopping-cart text-white text-5xl group-hover:animate-bounce"></i>
                        </div>
                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                        <!-- Project Type Badge -->
                        <div class="absolute top-4 right-4 bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold opacity-0 group-hover:opacity-100 transform translate-y-2 group-hover:translate-y-0 transition-all duration-300 backdrop-blur-sm">
                            Web App
                        </div>
                    </div>

                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-white mb-3 group-hover:text-blue-300 transition-colors duration-300 drop-shadow-lg">E-Commerce Website</h3>
                        <p class="text-white/80 mb-6 leading-relaxed drop-shadow-md">
                            Platform e-commerce lengkap dengan sistem pembayaran terintegrasi, dashboard admin, dan pengalaman user yang luar biasa.
                        </p>

                        <div class="flex flex-wrap gap-2 mb-6">
                            <span class="px-3 py-1 bg-blue-500/20 text-blue-200 rounded-full text-sm font-medium hover:bg-blue-500/30 transition-colors duration-300 backdrop-blur-sm border border-blue-400/30">Laravel</span>
                            <span class="px-3 py-1 bg-green-500/20 text-green-200 rounded-full text-sm font-medium hover:bg-green-500/30 transition-colors duration-300 backdrop-blur-sm border border-green-400/30">Vue.js</span>
                            <span class="px-3 py-1 bg-purple-500/20 text-purple-200 rounded-full text-sm font-medium hover:bg-purple-500/30 transition-colors duration-300 backdrop-blur-sm border border-purple-400/30">MySQL</span>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex space-x-3">
                            <a href="#" class="flex-1 bg-white text-blue-600 py-2 px-4 rounded-lg font-semibold text-center transform hover:scale-105 transition-all duration-300 hover:shadow-lg backdrop-blur-sm border border-white/20 btn-ripple">
                                <i class="fas fa-external-link-alt mr-1"></i> Live Demo
                            </a>
                            <a href="#" class="flex-1 border border-white/30 text-white py-2 px-4 rounded-lg font-semibold text-center transform hover:scale-105 transition-all duration-300 hover:border-blue-300 hover:text-blue-300 backdrop-blur-sm btn-ripple">
                                <i class="fab fa-github mr-1"></i> Code
                            </a>
                        </div>
                    </div>

                    <!-- Hover Effect Line -->
                    <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 to-blue-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></div>
                </div>

                <!-- Project 2 -->
                <div class="group relative bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl hover:shadow-green-500/25 transform hover:-translate-y-4 transition-all duration-500 border border-white/20 overflow-hidden animate-fade-in-up-delayed-2">
                    <div class="relative overflow-hidden">
                        <div class="h-48 bg-gradient-to-br from-green-400 via-green-500 to-green-600 flex items-center justify-center transform group-hover:scale-110 transition-transform duration-500">
                            <i class="fas fa-tasks text-white text-5xl group-hover:animate-bounce"></i>
                        </div>
                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                        <!-- Project Type Badge -->
                        <div class="absolute top-4 right-4 bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold opacity-0 group-hover:opacity-100 transform translate-y-2 group-hover:translate-y-0 transition-all duration-300 backdrop-blur-sm">
                            Full Stack
                        </div>
                    </div>

                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-white mb-3 group-hover:text-green-300 transition-colors duration-300 drop-shadow-lg">Task Management App</h3>
                        <p class="text-white/80 mb-6 leading-relaxed drop-shadow-md">
                            Aplikasi manajemen tugas modern dengan fitur kolaborasi tim real-time, tracking progress, dan notifikasi cerdas.
                        </p>

                        <div class="flex flex-wrap gap-2 mb-6">
                            <span class="px-3 py-1 bg-blue-500/20 text-blue-200 rounded-full text-sm font-medium hover:bg-blue-500/30 transition-colors duration-300 backdrop-blur-sm border border-blue-400/30">React</span>
                            <span class="px-3 py-1 bg-green-500/20 text-green-200 rounded-full text-sm font-medium hover:bg-green-500/30 transition-colors duration-300 backdrop-blur-sm border border-green-400/30">Node.js</span>
                            <span class="px-3 py-1 bg-purple-500/20 text-purple-200 rounded-full text-sm font-medium hover:bg-purple-500/30 transition-colors duration-300 backdrop-blur-sm border border-purple-400/30">MongoDB</span>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex space-x-3">
                            <a href="#" class="flex-1 bg-white text-green-600 py-2 px-4 rounded-lg font-semibold text-center transform hover:scale-105 transition-all duration-300 hover:shadow-lg backdrop-blur-sm border border-white/20 btn-ripple">
                                <i class="fas fa-external-link-alt mr-1"></i> Live Demo
                            </a>
                            <a href="#" class="flex-1 border border-white/30 text-white py-2 px-4 rounded-lg font-semibold text-center transform hover:scale-105 transition-all duration-300 hover:border-green-300 hover:text-green-300 backdrop-blur-sm btn-ripple">
                                <i class="fab fa-github mr-1"></i> Code
                            </a>
                        </div>
                    </div>

                    <!-- Hover Effect Line -->
                    <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-green-400 to-green-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></div>
                </div>

                <!-- Project 3 -->
                <div class="group relative bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl hover:shadow-purple-500/25 transform hover:-translate-y-4 transition-all duration-500 border border-white/20 overflow-hidden animate-fade-in-up-delayed-3">
                    <div class="relative overflow-hidden">
                        <div class="h-48 bg-gradient-to-br from-purple-400 via-purple-500 to-purple-600 flex items-center justify-center transform group-hover:scale-110 transition-transform duration-500">
                            <i class="fas fa-mobile-alt text-white text-5xl group-hover:animate-bounce"></i>
                        </div>
                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                        <!-- Project Type Badge -->
                        <div class="absolute top-4 right-4 bg-purple-500 text-white px-3 py-1 rounded-full text-sm font-semibold opacity-0 group-hover:opacity-100 transform translate-y-2 group-hover:translate-y-0 transition-all duration-300 backdrop-blur-sm">
                            Mobile App
                        </div>
                    </div>

                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-white mb-3 group-hover:text-purple-300 transition-colors duration-300 drop-shadow-lg">Mobile Learning App</h3>
                        <p class="text-white/80 mb-6 leading-relaxed drop-shadow-md">
                            Aplikasi pembelajaran mobile interaktif dengan konten multimedia, quiz, dan sistem tracking kemajuan siswa.
                        </p>

                        <div class="flex flex-wrap gap-2 mb-6">
                            <span class="px-3 py-1 bg-blue-500/20 text-blue-200 rounded-full text-sm font-medium hover:bg-blue-500/30 transition-colors duration-300 backdrop-blur-sm border border-blue-400/30">Flutter</span>
                            <span class="px-3 py-1 bg-green-500/20 text-green-200 rounded-full text-sm font-medium hover:bg-green-500/30 transition-colors duration-300 backdrop-blur-sm border border-green-400/30">Firebase</span>
                            <span class="px-3 py-1 bg-purple-500/20 text-purple-200 rounded-full text-sm font-medium hover:bg-purple-500/30 transition-colors duration-300 backdrop-blur-sm border border-purple-400/30">Dart</span>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex space-x-3">
                            <a href="#" class="flex-1 bg-white text-purple-600 py-2 px-4 rounded-lg font-semibold text-center transform hover:scale-105 transition-all duration-300 hover:shadow-lg backdrop-blur-sm border border-white/20 btn-ripple">
                                <i class="fas fa-external-link-alt mr-1"></i> Live Demo
                            </a>
                            <a href="#" class="flex-1 border border-white/30 text-white py-2 px-4 rounded-lg font-semibold text-center transform hover:scale-105 transition-all duration-300 hover:border-purple-300 hover:text-purple-300 backdrop-blur-sm btn-ripple">
                                <i class="fab fa-github mr-1"></i> Code
                            </a>
                        </div>
                    </div>

                    <!-- Hover Effect Line -->
                    <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-purple-400 to-purple-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></div>
                </div>
            </div>

            <div class="text-center mt-12 animate-fade-in-up-delayed">
                <a href="/projects" class="group relative bg-white text-green-600 px-8 py-4 rounded-xl font-semibold text-center transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-2xl overflow-hidden backdrop-blur-sm border border-white/20 btn-ripple inline-block">
                    <span class="relative z-10 flex items-center justify-center">
                        <i class="fas fa-arrow-right mr-2 group-hover:animate-bounce"></i>
                        Lihat Semua Proyek
                    </span>
                    <div class="absolute inset-0 bg-gradient-to-r from-green-50 to-teal-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </a>
            </div>
        </div>
    </section>

    <!-- Contact CTA with Dynamic Effects -->
    <section class="py-24 bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-700 text-white relative overflow-hidden">
        <!-- Enhanced Animated Background -->
        <div class="absolute inset-0">
            <!-- Multiple Layered Background Images -->
            <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-8 animate-bg-pan"
                 style="background-image: url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80')"></div>
            <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-6 animate-bg-pan-reverse"
                 style="background-image: url('https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80'); animation-delay: 5s;"></div>

            <!-- Dynamic Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-br from-blue-500/30 via-purple-600/25 to-indigo-700/30 animate-gradient-shift"></div>

            <!-- Interactive Floating Elements -->
            <div class="absolute top-1/4 left-1/4 w-6 h-6 bg-yellow-300 rounded-full animate-particle-float opacity-70 shadow-lg shadow-yellow-300/60"></div>
            <div class="absolute top-1/3 right-1/3 w-5 h-5 bg-pink-300 rounded-full animate-particle-float opacity-60 shadow-lg shadow-pink-300/60" style="animation-delay: 1.5s;"></div>
            <div class="absolute bottom-1/4 left-1/2 w-7 h-7 bg-blue-300 rounded-full animate-particle-float opacity-50 shadow-lg shadow-blue-300/60" style="animation-delay: 2.5s;"></div>
            <div class="absolute top-1/2 right-1/4 w-4 h-4 bg-purple-300 rounded-full animate-particle-float opacity-65 shadow-lg shadow-purple-300/60" style="animation-delay: 0.8s;"></div>
            <div class="absolute bottom-1/3 right-1/2 w-5 h-5 bg-indigo-300 rounded-full animate-particle-float opacity-75 shadow-lg shadow-indigo-300/60" style="animation-delay: 1.8s;"></div>

            <!-- Magnetic Floating Shapes -->
            <div class="absolute top-20 right-20 w-16 h-16 bg-gradient-to-r from-yellow-400/25 to-pink-400/25 rounded-full animate-float backdrop-blur-sm border border-white/20 animate-magnetic-hover"></div>
            <div class="absolute bottom-32 left-20 w-20 h-20 bg-gradient-to-r from-blue-400/20 to-purple-400/20 rounded-lg animate-float-delayed backdrop-blur-sm border border-white/20 animate-magnetic-hover transform rotate-45"></div>
            <div class="absolute top-1/3 left-1/6 w-12 h-12 bg-gradient-to-r from-pink-400/30 to-indigo-400/30 rounded-full animate-float-slow backdrop-blur-sm border border-white/20 animate-magnetic-hover"></div>

            <!-- Animated Code Symbols -->
            <div class="absolute top-1/5 right-1/5 text-yellow-300/60 text-4xl font-mono animate-glow-pulse opacity-50">&lt;/&gt;</div>
            <div class="absolute bottom-1/5 left-1/5 text-pink-300/60 text-3xl font-mono animate-glow-pulse opacity-45" style="animation-delay: 1.2s;">{ }</div>
            <div class="absolute top-3/4 right-1/3 text-blue-300/60 text-2xl font-mono animate-glow-pulse opacity-40" style="animation-delay: 2.4s;">=&gt;</div>

            <!-- Enhanced Grid Pattern -->
            <div class="absolute inset-0 opacity-8">
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white to-transparent animate-shimmer"></div>
                <div class="grid grid-cols-20 grid-rows-10 h-full w-full">
                    <div class="border-r border-b border-white/10 animate-pulse"></div>
                    <div class="border-r border-b border-white/10 animate-pulse" style="animation-delay: 0.05s"></div>
                    <div class="border-r border-b border-white/10 animate-pulse" style="animation-delay: 0.1s"></div>
                    <div class="border-r border-b border-white/10 animate-pulse" style="animation-delay: 0.15s"></div>
                    <div class="border-r border-b border-white/10 animate-pulse" style="animation-delay: 0.2s"></div>
                    <div class="border-r border-b border-white/10 animate-pulse" style="animation-delay: 0.25s"></div>
                    <div class="border-r border-b border-white/10 animate-pulse" style="animation-delay: 0.3s"></div>
                    <div class="border-r border-b border-white/10 animate-pulse" style="animation-delay: 0.35s"></div>
                    <div class="border-r border-b border-white/10 animate-pulse" style="animation-delay: 0.4s"></div>
                    <div class="border-r border-b border-white/10 animate-pulse" style="animation-delay: 0.45s"></div>
                    <div class="border-r border-b border-white/10 animate-pulse" style="animation-delay: 0.5s"></div>
                    <div class="border-b border-white/10 animate-pulse" style="animation-delay: 0.55s"></div>
                </div>
            </div>

            <!-- Dynamic Wave Pattern -->
            <div class="absolute bottom-0 left-0 w-full h-32 overflow-hidden opacity-15">
                <svg class="absolute bottom-0 overflow-hidden" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" version="1.1" viewBox="0 0 2560 160" x="0" y="0">
                    <path class="fill-white animate-wave" d="M0,80 Q640,40 1280,80 T2560,80 V160 H0 Z">
                        <animate attributeName="d" dur="12s" repeatCount="indefinite"
                            values="M0,80 Q640,40 1280,80 T2560,80 V160 H0 Z;
                                    M0,100 Q640,60 1280,100 T2560,100 V160 H0 Z;
                                    M0,60 Q640,20 1280,60 T2560,60 V160 H0 Z;
                                    M0,80 Q640,40 1280,80 T2560,80 V160 H0 Z"/>
                    </path>
                </svg>
            </div>
        </div>

        <div class="relative max-w-7xl mx-auto px-6 text-center">
            <div class="animate-fade-in-up">
                <h2 class="text-4xl md:text-5xl font-bold mb-6">
                    Mari <span class="bg-gradient-to-r from-yellow-300 to-pink-300 bg-clip-text text-transparent animate-typing overflow-hidden whitespace-nowrap border-r-4 border-yellow-300">Berkolaborasi!</span>
                </h2>
                <div class="w-24 h-1 bg-gradient-to-r from-yellow-300 to-pink-300 rounded-full mx-auto mb-8"></div>
                <p class="text-xl mb-12 text-blue-100 max-w-3xl mx-auto leading-relaxed">
                    Tertarik untuk bekerja sama dalam project menarik, mengembangkan ide inovatif, atau punya pertanyaan seputar teknologi? 
                    Saya siap berkolaborasi dan membangun sesuatu yang luar biasa bersama Anda. Mari kita wujudkan visi dan ide kreatif menjadi realitas!
                </p>

                <div class="flex flex-col sm:flex-row gap-6 justify-center items-center animate-fade-in-up-delayed">
                    <a href="/contact" class="group relative bg-white text-blue-600 px-8 py-4 rounded-xl font-semibold text-center transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-2xl overflow-hidden btn-ripple">
                        <span class="relative z-10 flex items-center justify-center">
                            <i class="fas fa-envelope mr-2 group-hover:animate-bounce"></i>
                            Hubungi Saya
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-50 to-purple-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </a>

                    <a href="/projects" class="group relative border-2 border-white/30 text-white px-8 py-4 rounded-xl font-semibold text-center transform hover:scale-105 transition-all duration-300 hover:border-white hover:shadow-lg btn-ripple">
                        <span class="flex items-center justify-center">
                            <i class="fas fa-briefcase mr-2 group-hover:animate-pulse"></i>
                            Lihat Portfolio
                        </span>
                    </a>
                </div>

                <!-- Quick Contact Info -->
                <div class="mt-16 grid md:grid-cols-3 gap-8 animate-fade-in-up-delayed-2">
                    <div class="group text-center bg-white/10 backdrop-blur-lg p-6 rounded-2xl shadow-2xl hover:shadow-yellow-500/25 transform hover:-translate-y-2 transition-all duration-500 border border-white/20 overflow-hidden animate-magnetic-hover">
                        <div class="w-16 h-16 bg-gradient-to-r from-yellow-400 to-yellow-500 text-white rounded-2xl flex items-center justify-center mx-auto mb-4 transform group-hover:scale-110 group-hover:rotate-12 transition-all duration-300 shadow-lg shadow-yellow-400/50">
                            <i class="fas fa-phone text-2xl"></i>
                        </div>
                        <h3 class="font-semibold mb-2 text-white drop-shadow-lg">Phone</h3>
                        <p class="text-blue-100 drop-shadow-md animate-glow-pulse">+62 812-3456-7890</p>
                    </div>
                    <div class="group text-center bg-white/10 backdrop-blur-lg p-6 rounded-2xl shadow-2xl hover:shadow-pink-500/25 transform hover:-translate-y-2 transition-all duration-500 border border-white/20 overflow-hidden animate-magnetic-hover">
                        <div class="w-16 h-16 bg-gradient-to-r from-pink-400 to-pink-500 text-white rounded-2xl flex items-center justify-center mx-auto mb-4 transform group-hover:scale-110 group-hover:rotate-12 transition-all duration-300 shadow-lg shadow-pink-400/50">
                            <i class="fas fa-envelope text-2xl"></i>
                        </div>
                        <h3 class="font-semibold mb-2 text-white drop-shadow-lg">Email</h3>
                        <p class="text-blue-100 drop-shadow-md animate-glow-pulse">kenfarrel@example.com</p>
                    </div>
                    <div class="group text-center bg-white/10 backdrop-blur-lg p-6 rounded-2xl shadow-2xl hover:shadow-blue-500/25 transform hover:-translate-y-2 transition-all duration-500 border border-white/20 overflow-hidden animate-magnetic-hover">
                        <div class="w-16 h-16 bg-gradient-to-r from-blue-400 to-blue-500 text-white rounded-2xl flex items-center justify-center mx-auto mb-4 transform group-hover:scale-110 group-hover:rotate-12 transition-all duration-300 shadow-lg shadow-blue-400/50">
                            <i class="fas fa-map-marker-alt text-2xl"></i>
                        </div>
                        <h3 class="font-semibold mb-2 text-white drop-shadow-lg">Location</h3>
                        <p class="text-blue-100 drop-shadow-md animate-glow-pulse">Jakarta, Indonesia</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer with Enhanced Design -->
    <footer class="bg-gradient-to-br from-gray-900 via-gray-800 to-black text-white relative overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-br from-blue-500 to-purple-500"></div>
            <div class="absolute top-10 right-10 w-32 h-32 bg-blue-400 rounded-full"></div>
            <div class="absolute bottom-10 left-10 w-24 h-24 bg-purple-400 rounded-full"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-6 py-16">
            <div class="grid md:grid-cols-4 gap-8">
                <!-- Brand Section -->
                <div class="animate-fade-in-up">
                    <h3 class="text-2xl font-bold mb-6 bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
                        Muhammad Ken Farrel Wahab
                    </h3>
                    <p class="text-gray-400 mb-6 leading-relaxed">
                        Mahasiswa yang passionate dalam dunia teknologi dan pengembangan software. Saya senang menciptakan solusi inovatif untuk masalah kompleks.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-full flex items-center justify-center transform hover:scale-110 transition-all duration-300 hover:shadow-lg" data-tooltip="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gradient-to-r from-gray-600 to-gray-700 text-white rounded-full flex items-center justify-center transform hover:scale-110 transition-all duration-300 hover:shadow-lg" data-tooltip="GitHub">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gradient-to-r from-blue-400 to-blue-500 text-white rounded-full flex items-center justify-center transform hover:scale-110 transition-all duration-300 hover:shadow-lg" data-tooltip="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://www.instagram.com/farel_19_04/" class="w-10 h-10 bg-gradient-to-r from-pink-500 to-pink-600 text-white rounded-full flex items-center justify-center transform hover:scale-110 transition-all duration-300 hover:shadow-lg" data-tooltip="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="animate-fade-in-up-delayed">
                    <h3 class="text-xl font-semibold mb-6 text-white">Quick Links</h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="/dashboard" class="text-gray-400 hover:text-white transition-colors duration-300 flex items-center group">
                                <i class="fas fa-home mr-2 group-hover:text-blue-400 transition-colors duration-300"></i>
                                Home
                            </a>
                        </li>
                        <li>
                            <a href="/projects" class="text-gray-400 hover:text-white transition-colors duration-300 flex items-center group">
                                <i class="fas fa-briefcase mr-2 group-hover:text-blue-400 transition-colors duration-300"></i>
                                Projects
                            </a>
                        </li>
                        <li>
                            <a href="/skills" class="text-gray-400 hover:text-white transition-colors duration-300 flex items-center group">
                                <i class="fas fa-code mr-2 group-hover:text-blue-400 transition-colors duration-300"></i>
                                Skills
                            </a>
                        </li>
                        <li>
                            <a href="/contact" class="text-gray-400 hover:text-white transition-colors duration-300 flex items-center group">
                                <i class="fas fa-envelope mr-2 group-hover:text-blue-400 transition-colors duration-300"></i>
                                Contact
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="animate-fade-in-up-delayed-2">
                    <h3 class="text-xl font-semibold mb-6 text-white">Services</h3>
                    <ul class="space-y-3">
                        <li class="text-gray-400 flex items-center">
                            <i class="fas fa-check text-green-400 mr-2"></i>
                            Web Development
                        </li>
                        <li class="text-gray-400 flex items-center">
                            <i class="fas fa-check text-green-400 mr-2"></i>
                            Mobile Apps
                        </li>
                        <li class="text-gray-400 flex items-center">
                            <i class="fas fa-check text-green-400 mr-2"></i>
                            UI/UX Design
                        </li>
                        <li class="text-gray-400 flex items-center">
                            <i class="fas fa-check text-green-400 mr-2"></i>
                            Database Design
                        </li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div class="animate-fade-in-up-delayed-3">
                    <h3 class="text-xl font-semibold mb-6 text-white">Stay Connected</h3>
                    <p class="text-gray-400 mb-4">Dapatkan update terbaru tentang project dan teknologi terbaru.</p>
                    <div class="space-y-3">
                        <input type="email" placeholder="Enter your email" class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-blue-500 transition-colors duration-300">
                        <button class="w-full bg-gradient-to-r from-blue-500 to-purple-600 text-white py-2 px-4 rounded-lg font-semibold hover:shadow-lg transform hover:scale-105 transition-all duration-300 btn-ripple">
                            <i class="fas fa-paper-plane mr-2"></i> Subscribe
                        </button>
                    </div>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="border-t border-gray-800 mt-12 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="text-gray-400 text-center md:text-left mb-4 md:mb-0">
                        <p>&copy; 2024 Muhammad Ken Farrel Wahab. All rights reserved.</p>
                        <p class="text-sm mt-1">Made with <i class="fas fa-heart text-red-500 animate-pulse"></i> and lots of coffee</p>
                    </div>
                    <div class="flex space-x-6 text-sm text-gray-400">
                        <a href="#" class="hover:text-white transition-colors duration-300">Privacy Policy</a>
                        <a href="#" class="hover:text-white transition-colors duration-300">Terms of Service</a>
                        <a href="#" class="hover:text-white transition-colors duration-300">Sitemap</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll to Top Button -->
        <button id="scrollToTop" class="fixed bottom-8 right-8 w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-full shadow-lg opacity-0 transform translate-y-4 transition-all duration-300 hover:scale-110 focus:outline-none focus:ring-4 focus:ring-blue-300">
            <i class="fas fa-arrow-up"></i>
        </button>
    </footer>

    <script>
        // Scroll to Top functionality
        const scrollToTopBtn = document.getElementById('scrollToTop');

        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                scrollToTopBtn.classList.remove('opacity-0', 'translate-y-4');
                scrollToTopBtn.classList.add('opacity-100', 'translate-y-0');
            } else {
                scrollToTopBtn.classList.add('opacity-0', 'translate-y-4');
                scrollToTopBtn.classList.remove('opacity-100', 'translate-y-0');
            }
        });

        scrollToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Animate Progress Bars on Scroll
        const animateProgressBars = () => {
            const progressBars = document.querySelectorAll('[data-width]');
            const observerOptions = {
                threshold: 0.3,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const bar = entry.target;
                        const width = bar.getAttribute('data-width');
                        setTimeout(() => {
                            bar.style.width = width;
                            bar.style.transition = 'width 2s cubic-bezier(0.4, 0, 0.2, 1)';
                        }, 500);
                        observer.unobserve(bar);
                    }
                });
            }, observerOptions);

            progressBars.forEach(bar => observer.observe(bar));
        };

        // Magnetic Hover Effect for Skill Cards and Contact Cards
        const addMagneticEffect = () => {
            const skillCards = document.querySelectorAll('.group.bg-white\\/10');
            const contactCards = document.querySelectorAll('.group.text-center.bg-white\\/10');

            const allCards = [...skillCards, ...contactCards];

            allCards.forEach(card => {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left - rect.width / 2;
                    const y = e.clientY - rect.top - rect.height / 2;

                    card.style.transform = `translate(${x * 0.1}px, ${y * 0.1}px) translateY(-8px)`;
                });

                card.addEventListener('mouseleave', () => {
                    card.style.transform = '';
                });
            });
        };

        // Initialize animations when DOM is loaded
        document.addEventListener('DOMContentLoaded', () => {
            animateProgressBars();
            addMagneticEffect();
        });
    </script>
</body>
</html>

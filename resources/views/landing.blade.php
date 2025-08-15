<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillPath - Temukan Pelatihan Terbaik</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>
<body class="min-h-screen overflow-y-auto overflow-x-hidden" 
      style="background-image: url('{{ asset('images/Hero-section.png') }}'); background-size: cover; background-position: center;">

<!-- Navbar -->
<nav class="bg-blue-900 px-6 sm:px-12 lg:px-24 py-4 flex justify-between items-center shadow-sm">
    <div class="text-white font-bold text-xl ml-4 sm:ml-6 lg:ml-12">SkillPath</div>
    <div class="flex space-x-4 mr-4 sm:mr-6 lg:mr-12">
        <a href="#" id="login-button" 
           class="bg-white text-blue-900 px-4 py-2 rounded-lg hover:bg-gray-100 transition">
            Login
        </a>
    </div>
</nav>

    <!-- Hero Section -->
    <div class="container mx-auto px-6 flex flex-col lg:flex-row items-center justify-between py-8 lg:py-0">

        <!-- Bagian Teks -->
        <div class="w-full lg:w-1/2 lg:pr-16 mb-10 lg:mb-0">
            <h1 class="text-5xl font-bold mb-6 text-blue-900">
                Temukan Pelatihan Terbaik untuk Anda
            </h1>
            <p class="text-xl mb-8 text-gray-700">
                Platform pencarian pelatihan yang membantu karyawan menemui pelatihan terbaik, sesuai, 
                dan siap pengembangan diri.
            </p>
            <a href="{{ route('halaman.rekomendasi') }}" class="bg-blue-900 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-800 transition inline-block">
                Mulai Sekarang
            </a>
        </div>

        <!-- Bagian Gambar -->
        <div class="w-full lg:w-1/2 flex justify-center lg:justify-end">
            <section class="w-full flex justify-center">
                <div class="rounded-lg overflow-visible w-full max-w-sm md:max-w-[500px]">
                    <img src="{{ asset('images/orangpanah.png') }}" 
                         alt="SkillPath Landing" 
                         class="w-full h-auto object-contain max-h-[90vh]">
                </div>
            </section>
        </div>
    </div>

    <!-- Modal Login -->
    <div id="login-modal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-lg p-8 shadow-2xl w-96 sm:w-[30rem] relative">
            <button id="close-modal" 
                    class="absolute top-4 right-4 text-gray-600 hover:text-gray-900">
                &times;
            </button>
            <h2 class="text-xl sm:text-2xl font-bold mb-6 text-blue-900 text-center">Login</h2>
            <form id="login-form">
                <div class="mb-4">
                    <label for="email" class="block text-gray-700 mb-2">Email</label>
                    <input type="email" id="email" name="email" 
                           class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300 text-gray-900" 
                           placeholder="Masukkan email Anda" required>
                </div>
                <div class="mb-6">
                    <label for="password" class="block text-gray-700 mb-2">Password</label>
                    <input type="password" id="password" name="password" 
                           class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300 text-gray-900" 
                           placeholder="Masukkan password Anda" required>
                </div>
                <button type="submit" 
                        class="w-full bg-blue-900 text-white py-3 rounded-lg hover:bg-blue-800 transition">
                    Masuk
                </button>
            </form>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RuangNadin | Dashboard Pastel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Menggunakan warna pastel custom jika tidak ada di Tailwind secara default */
        :root {
            --color-pastel-pink-50: #fff0f5; /* Blush */
            --color-pastel-pink-100: #ffe4e6; /* Misty Rose */
            --color-pastel-pink-200: #fbcfe8; /* Light Pink */
            --color-pastel-pink-300: #f9a8d4; /* Cotton Candy */
            --color-pastel-pink-400: #f472b6; /* Cherry Blossom */
            --color-pastel-pink-500: #ec4899; /* Raspberry */
            --color-pastel-pink-600: #db2777; /* Deep Raspberry */
            --color-pastel-pink-700: #be185d; /* Rose Red */
            --color-pastel-pink-800: #9d174d; /* Dark Rose */
            --color-pastel-pink-900: #831238; /* Maroon */

            --color-soft-gray: #f8fafc; /* Slate 50 */
            --color-text-dark: #374151; /* Gray 700 */
        }

        .bg-pastel-pink-50 { background-color: var(--color-pastel-pink-50); }
        .bg-pastel-pink-100 { background-color: var(--color-pastel-pink-100); }
        .bg-pastel-pink-200 { background-color: var(--color-pastel-pink-200); }
        .bg-pastel-pink-300 { background-color: var(--color-pastel-pink-300); }
        .bg-pastel-pink-400 { background-color: var(--color-pastel-pink-400); }
        .bg-pastel-pink-500 { background-color: var(--color-pastel-pink-500); }
        .bg-pastel-pink-600 { background-color: var(--color-pastel-pink-600); }
        .text-pastel-pink-500 { color: var(--color-pastel-pink-500); }
        .text-pastel-pink-700 { color: var(--color-pastel-pink-700); }
        .placeholder-pastel-pink-300::placeholder { color: var(--color-pastel-pink-300); }
        .border-pastel-pink-200 { border-color: var(--color-pastel-pink-200); }
        .border-pastel-pink-300 { border-color: var(--color-pastel-pink-300); }
        .border-pastel-pink-400 { border-color: var(--color-pastel-pink-400); }
        .focus\:border-pastel-pink-500:focus { border-color: var(--color-pastel-pink-500); }
        .focus\:ring-pastel-pink-200:focus { --tw-ring-color: var(--color-pastel-pink-200); }
        .hover\:bg-pastel-pink-600:hover { background-color: var(--color-pastel-pink-600); }
        .hover\:text-pastel-pink-100:hover { color: var(--color-pastel-pink-100); }
        
        .cute-gradient-pastel {
            background-image: linear-gradient(to bottom right, var(--color-pastel-pink-50), var(--color-pastel-pink-100), var(--color-pastel-pink-200));
        }

        /* Custom scrollbar untuk tampilan yang lebih lucu dengan warna pastel */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: var(--color-pastel-pink-100); /* Misty Rose */
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: var(--color-pastel-pink-400); /* Cherry Blossom */
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--color-pastel-pink-500); /* Raspberry */
        }
    </style>
</head>
<body class="cute-gradient-pastel min-h-screen font-sans text-gray-800">

    <div class="flex h-screen overflow-hidden">

        <aside class="w-64 bg-pastel-pink-400 text-white p-6 flex flex-col shadow-xl z-10">
            <div class="text-center mb-10 mt-4">
                <h1 class="text-4xl font-extrabold text-white drop-shadow-lg">RuangNadin</h1>
                <p class="text-pastel-pink-100 text-sm mt-1">Musik bikin senyum</p>
            </div>

            <nav class="flex-1 space-y-4">
                <a href="#" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-pastel-pink-500 transition-all duration-200 group">
                    <span class="text-2xl">🏠</span>
                    <span class="text-lg font-semibold group-hover:text-pastel-pink-100">Dashboard</span>
                </a>
                <a href="#" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-pastel-pink-500 transition-all duration-200 group">
                    <span class="text-2xl">🎵</span>
                    <span class="text-lg font-semibold group-hover:text-pastel-pink-100">Jelajahi Musik</span>
                </a>
                <a href="#" class="flex items-center space-x-3 p-3 rounded-xl bg-pastel-pink-500 text-white shadow-inner">
                    <span class="text-2xl">💖</span>
                    <span class="text-lg font-semibold">Playlistku</span>
                </a>
                <a href="#" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-pastel-pink-500 transition-all duration-200 group">
                    <span class="text-2xl">🌟</span>
                    <span class="text-lg font-semibold group-hover:text-pastel-pink-100">Favorit</span>
                </a>
                <a href="#" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-pastel-pink-500 transition-all duration-200 group">
                    <span class="text-2xl">⚙️</span>
                    <span class="text-lg font-semibold group-hover:text-pastel-pink-100">Pengaturan</span>
                </a>
            </nav>

            <div class="mt-auto pt-6 border-t border-pastel-pink-300 text-center">
                <a href="#" class="flex items-center justify-center space-x-2 p-3 rounded-xl bg-pastel-pink-600 hover:bg-pastel-pink-700 transition-all duration-200 text-sm">
                    <span class="text-xl">👋</span>
                    <span class="font-medium">Keluar</span>
                </a>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-white shadow-sm p-4 flex items-center justify-between sticky top-0 z-10">
                <div class="flex items-center space-x-4">
                    <button class="text-gray-500 md:hidden">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                    </button>
                    <div class="relative">
                        <input type="text" placeholder="Cari musik lucu..."
                               class="pl-10 pr-4 py-2 rounded-full border border-pastel-pink-200 focus:border-pastel-pink-400 focus:ring focus:ring-pastel-pink-100 focus:ring-opacity-50 transition duration-150 ease-in-out bg-pastel-pink-50 text-pastel-pink-700 placeholder-pastel-pink-300">
                        <span class="absolute left-3 top-2.5 text-pastel-pink-300">
                            🔍
                        </span>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <button class="text-pastel-pink-500 hover:text-pastel-pink-700 text-3xl transition">🔔</button>
                    <div class="flex items-center space-x-2">
                        <img src="https://via.placeholder.com/40/fbcfe8/ffffff?text=U" alt="User Avatar" class="h-10 w-10 rounded-full border-2 border-pastel-pink-300">
                        <span class="font-semibold text-pastel-pink-700 hidden md:block">Nadin Gemes</span>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-8 custom-scrollbar">
                
                <section class="mb-10">
                    <h2 class="text-3xl font-bold text-pastel-pink-700 mb-6 drop-shadow-md">🎶 Sedang Diputar...</h2>
                    <div class="bg-white rounded-3xl shadow-lg p-6 flex items-center space-x-6 transform hover:scale-105 transition-all duration-300 cursor-pointer border-2 border-pastel-pink-100">
                        <img src="nadin 1.jfif" alt="Album Cover" class="h-28 w-28 rounded-xl shadow-md">
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-pastel-pink-800">Bertaut</h3>
                            <p class="text-gray-600 text-lg">Oleh: Nadin Amizah</p>
                            <div class="flex items-center space-x-4 mt-3">
                                <button class="text-pastel-pink-600 text-4xl hover:text-pastel-pink-800 transition">⏪</button>
                                <button class="text-pastel-pink-600 text-5xl hover:text-pastel-pink-800 transition">▶️</button>
                                <button class="text-pastel-pink-600 text-4xl hover:text-pastel-pink-800 transition">⏩</button>
                            </div>
                            <div class="w-full bg-pastel-pink-200 rounded-full h-2.5 mt-4">
                                <div class="bg-pastel-pink-500 h-2.5 rounded-full" style="width: 60%;"></div>
                            </div>
                            <div class="flex justify-between text-sm text-gray-500 mt-1">
                                <span>02:30</span>
                                <span>04:15</span>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="mb-10">
                    <h2 class="text-3xl font-bold text-pastel-pink-700 mb-6 drop-shadow-md">💖 Rekomendasi Gemes untukmu</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        <div class="bg-white rounded-2xl shadow-md p-4 text-center transform hover:scale-105 transition-all duration-300 cursor-pointer border-2 border-pastel-pink-100">
                            <img src="nadin2.jpg" alt="Album Cover Ah" class="w-full h-40 object-cover rounded-xl mb-3 shadow-sm">
                            <h3 class="text-lg font-semibold text-pastel-pink-700">Ah</h3>
                            <p class="text-gray-500 text-sm">Nadin Amizah</p>
                            <a href="https://youtu.be/3rf16_Q77WQ?si=cyq62ZvwwZvu2vTx" target="_blank" class="mt-3 px-4 py-2 bg-pastel-pink-500 text-white rounded-full hover:bg-pastel-pink-600 transition text-sm inline-block">
                                ▶️ Dengarkan
                            </a>
                        </div>
                        <div class="bg-white rounded-2xl shadow-md p-4 text-center transform hover:scale-105 transition-all duration-300 cursor-pointer border-2 border-pastel-pink-100">
                            <img src="nadin3.jpg" alt="Album Cover Berpayung Tuhan" class="w-full h-40 object-cover rounded-xl mb-3 shadow-sm">
                            <h3 class="text-lg font-semibold text-pastel-pink-700">Berpayung Tuhan</h3>
                            <p class="text-gray-500 text-sm">Nadin Amizah</p>
                            <a href="https://www.youtube.com/watch?v=your-youtube-link-for-berpayung-tuhan" target="_blank" class="mt-3 px-4 py-2 bg-pastel-pink-500 text-white rounded-full hover:bg-pastel-pink-600 transition text-sm inline-block">
                                ▶️ Dengarkan
                            </a>
                        </div>
                        <div class="bg-white rounded-2xl shadow-md p-4 text-center transform hover:scale-105 transition-all duration-300 cursor-pointer border-2 border-pastel-pink-100">
                            <img src="nadin4.jpg" alt="Album Cover Tapi Diterima" class="w-full h-40 object-cover rounded-xl mb-3 shadow-sm">
                            <h3 class="text-lg font-semibold text-pastel-pink-700">Tapi Diterima</h3>
                            <p class="text-gray-500 text-sm">Nadin Amizah</p>
                            <a href="https://www.youtube.com/watch?v=your-youtube-link-for-tapi-diterima" target="_blank" class="mt-3 px-4 py-2 bg-pastel-pink-500 text-white rounded-full hover:bg-pastel-pink-600 transition text-sm inline-block">
                                ▶️ Dengarkan
                            </a>
                        </div>
                        <div class="bg-white rounded-2xl shadow-md p-4 text-center transform hover:scale-105 transition-all duration-300 cursor-pointer border-2 border-pastel-pink-100">
                            <img src="nadin5.jpg" alt="Album Cover Rayuan Perempuan Gila" class="w-full h-40 object-cover rounded-xl mb-3 shadow-sm">
                            <h3 class="text-lg font-semibold text-pastel-pink-700">Rayuan Perempuan Gila</h3>
                            <p class="text-gray-500 text-sm">Nadin Amizah</p>
                            <a href="https://www.youtube.com/watch?v=your-youtube-link-for-rayuan-perempuan-gila" target="_blank" class="mt-3 px-4 py-2 bg-pastel-pink-500 text-white rounded-full hover:bg-pastel-pink-600 transition text-sm inline-block">
                                ▶️ Dengarkan
                            </a>
                        </div>
                    </div>
                </section>

                <section>
                    <h2 class="text-3xl font-bold text-pastel-pink-700 mb-6 drop-shadow-md">✨ Playlist Terbaru Kamu</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div class="bg-white rounded-2xl shadow-md p-5 flex items-center space-x-4 transform hover:scale-105 transition-all duration-300 cursor-pointer border-2 border-pastel-pink-100">
                            <img src="https://via.placeholder.com/80/f9a8d4/ffffff?text=P1" alt="Playlist Cover" class="h-20 w-20 rounded-lg shadow-sm">
                            <div>
                                <h3 class="text-xl font-semibold text-pastel-pink-700">Momen Santai</h3>
                                <p class="text-gray-500 text-sm">15 Lagu • Pop & Akustik</p>
                            </div>
                        </div>
                        <div class="bg-white rounded-2xl shadow-md p-5 flex items-center space-x-4 transform hover:scale-105 transition-all duration-300 cursor-pointer border-2 border-pastel-pink-100">
                            <img src="https://via.placeholder.com/80/f9a8d4/ffffff?text=P2" alt="Playlist Cover" class="h-20 w-20 rounded-lg shadow-sm">
                            <div>
                                <h3 class="text-xl font-semibold text-pastel-pink-700">Semangat Pagi</h3>
                                <p class="text-gray-500 text-sm">10 Lagu • Motivasi</p>
                            </div>
                        </div>
                        <div class="bg-white rounded-2xl shadow-md p-5 flex items-center space-x-4 transform hover:scale-105 transition-all duration-300 cursor-pointer border-2 border-pastel-pink-100">
                            <img src="https://via.placeholder.com/80/f9a8d4/ffffff?text=P3" alt="Playlist Cover" class="h-20 w-20 rounded-lg shadow-sm">
                            <div>
                                <h3 class="text-xl font-semibold text-pastel-pink-700">Nostalgia Imut</h3>
                                <p class="text-gray-500 text-sm">20 Lagu • 90s & 2000s</p>
                            </div>
                        </div>
                    </div>
                </section>

            </main>
        </div>
    </div>

</body>
</html>
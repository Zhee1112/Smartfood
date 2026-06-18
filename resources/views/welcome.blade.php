<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SmartFood - Track Nutrition You</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700;800&family=Hanken+Grotesk:wght@400;500;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#003ec7',
                        'primary-container': '#0052ff',
                        'on-primary': '#ffffff',
                        'secondary-container': '#00e0ff',
                        surface: '#f9f9f9',
                        'on-surface': '#1b1b1b',
                        'surface-container-lowest': '#ffffff',
                    },
                    fontFamily: {
                        display: ['Bricolage Grotesque', 'sans-serif'],
                        body: ['Hanken Grotesk', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                },
            },
        }
    </script>
    <style>
        .kalcer-border { border: 2px solid #1b1b1b; }
        .kalcer-shadow { box-shadow: 4px 4px 0px #000000; }
        .kalcer-shadow-lg { box-shadow: 6px 6px 0px #000000; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="bg-surface font-body min-h-screen">
    <!-- Header -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-surface border-b-2 border-on-surface">
        <div class="max-w-6xl mx-auto px-5 py-4 flex justify-between items-center">
            <h1 class="font-display text-2xl font-bold text-primary uppercase italic">SmartFood</h1>
            <div class="flex gap-3">
                <a href="{{ route('login') }}" class="px-4 py-2 font-mono text-sm font-bold text-on-surface hover:bg-gray-100 transition-colors">Masuk</a>
                <a href="{{ route('register') }}" class="px-4 py-2 font-mono text-sm font-bold text-on-primary bg-primary-container kalcer-border kalcer-shadow hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all">Daftar</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <main class="pt-24 pb-16 px-5">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col lg:flex-row items-center gap-12">
                <!-- Left Content -->
                <div class="flex-1 text-center lg:text-left">
                    <span class="inline-block font-mono text-xs font-bold text-primary uppercase tracking-widest mb-4">Nutrition Tracker App</span>
                    <h2 class="font-display text-5xl lg:text-7xl font-extrabold text-on-surface leading-tight mb-6">
                        Track<br>
                        <span class="text-primary">Nutrition</span><br>
                        You Eat
                    </h2>
                    <p class="text-lg text-gray-600 mb-8 max-w-md mx-auto lg:mx-0">
                        Scan makanan, dapatkan data nutrisi instan. Fokus pada makanan Indonesia dengan AI yang sudah dilatih khusus.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="{{ route('register') }}" class="px-8 py-4 font-mono text-sm font-bold text-on-primary bg-primary-container kalcer-border kalcer-shadow-lg hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all text-center">
                            MULAI SEKARANG
                        </a>
                        <a href="#features" class="px-8 py-4 font-mono text-sm font-bold text-on-surface bg-surface-container-lowest kalcer-border kalcer-shadow hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all text-center">
                            FITUR
                        </a>
                    </div>
                </div>

                <!-- Right Content - Phone Mockup -->
                <div class="flex-1 flex justify-center">
                    <div class="relative w-72 h-[500px] bg-surface-container-lowest kalcer-border kalcer-shadow-lg rounded-3xl overflow-hidden">
                        <!-- Phone Notch -->
                        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-32 h-6 bg-on-surface rounded-b-2xl"></div>

                        <!-- Phone Screen Content -->
                        <div class="pt-8 px-4">
                            <!-- Mini Calorie Ring -->
                            <div class="flex justify-center mb-4">
                                <div class="relative w-36 h-36">
                                    <svg class="w-full h-full transform -rotate-90">
                                        <circle cx="50%" cy="50%" fill="transparent" r="60" stroke="#e2e2e2" stroke-width="12"/>
                                        <circle cx="50%" cy="50%" fill="transparent" r="60" stroke="#0052ff" stroke-width="12" stroke-dasharray="377" stroke-dashoffset="100" stroke-linecap="round"/>
                                    </svg>
                                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                                        <span class="font-display text-2xl font-bold text-on-surface">1,450</span>
                                        <span class="font-mono text-[10px] text-gray-500">/ 2,000 kcal</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Mini Macro Cards -->
                            <div class="grid grid-cols-3 gap-2 mb-4">
                                <div class="bg-white kalcer-border p-2 rounded-lg text-center">
                                    <span class="font-mono text-[8px] text-primary font-bold">P</span>
                                    <p class="font-display text-sm font-bold">65g</p>
                                </div>
                                <div class="bg-white kalcer-border p-2 rounded-lg text-center">
                                    <span class="font-mono text-[8px] text-primary font-bold">C</span>
                                    <p class="font-display text-sm font-bold">180g</p>
                                </div>
                                <div class="bg-white kalcer-border p-2 rounded-lg text-center">
                                    <span class="font-mono text-[8px] text-primary font-bold">F</span>
                                    <p class="font-display text-sm font-bold">40g</p>
                                </div>
                            </div>

                            <!-- Mini Meal Cards -->
                            <div class="space-y-2">
                                <div class="bg-white kalcer-border p-3 rounded-lg flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gray-200 kalcer-border rounded-lg flex items-center justify-center">
                                        <span class="material-symbols-outlined text-sm">restaurant</span>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-display text-xs font-bold">Nasi Goreng</p>
                                        <p class="font-mono text-[8px] text-gray-500">450 kcal</p>
                                    </div>
                                </div>
                                <div class="bg-white kalcer-border p-3 rounded-lg flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gray-200 kalcer-border rounded-lg flex items-center justify-center">
                                        <span class="material-symbols-outlined text-sm">local_fire_department</span>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-display text-xs font-bold">Ayam Bakar</p>
                                        <p class="font-mono text-[8px] text-gray-500">380 kcal</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div id="features" class="max-w-6xl mx-auto mt-24">
            <div class="text-center mb-12">
                <span class="font-mono text-xs font-bold text-primary uppercase tracking-widest">Fitur Utama</span>
                <h3 class="font-display text-4xl font-bold text-on-surface mt-2">Kenapa SmartFood?</h3>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <!-- Feature 1 -->
                <div class="bg-surface-container-lowest kalcer-border kalcer-shadow p-6 hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all">
                    <div class="w-12 h-12 bg-primary-container kalcer-border rounded-xl flex items-center justify-center mb-4">
                        <span class="material-symbols-outlined text-on-primary">photo_camera</span>
                    </div>
                    <h4 class="font-display text-xl font-bold mb-2">Scan & Analyze</h4>
                    <p class="text-gray-600 text-sm">Foto makanan, dapatkan data nutrisi instan. Didukung AI Gemini untuk akurasi tinggi.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-surface-container-lowest kalcer-border kalcer-shadow p-6 hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all">
                    <div class="w-12 h-12 bg-secondary-container kalcer-border rounded-xl flex items-center justify-center mb-4">
                        <span class="material-symbols-outlined">restaurant</span>
                    </div>
                    <h4 class="font-display text-xl font-bold mb-2">Makanan Lokal</h4>
                    <p class="text-gray-600 text-sm">Fokus pada makanan Indonesia. Nasi goreng, sate, gado-gado, dan ribuan makanan lainnya.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-surface-container-lowest kalcer-border kalcer-shadow p-6 hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all">
                    <div class="w-12 h-12 bg-primary-container kalcer-border rounded-xl flex items-center justify-center mb-4">
                        <span class="material-symbols-outlined text-on-primary">bar_chart</span>
                    </div>
                    <h4 class="font-display text-xl font-bold mb-2">Track Progress</h4>
                    <p class="text-gray-600 text-sm">Dashboard lengkap dengan grafik harian, mingguan, dan target nutrisi personal.</p>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="max-w-4xl mx-auto mt-24">
            <div class="bg-on-surface kalcer-border kalcer-shadow-lg p-8 md:p-12 rounded-2xl text-center">
                <h3 class="font-display text-3xl md:text-4xl font-bold text-white mb-4">Siap Mulai Hidup Sehat?</h3>
                <p class="text-gray-300 mb-8 max-w-lg mx-auto">Bergabung dengan ribuan pengguna yang sudah merasakan manfaat SmartFood. Gratis, tanpa iklan.</p>
                <a href="{{ route('register') }}" class="inline-block px-8 py-4 font-mono text-sm font-bold text-on-surface bg-primary-container kalcer-border hover:translate-x-[2px] hover:translate-y-[2px] transition-all">
                    DAFTAR SEKARANG
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t-2 border-on-surface bg-surface-container-lowest">
        <div class="max-w-6xl mx-auto px-5 py-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <h4 class="font-display text-xl font-bold text-primary uppercase italic">SmartFood</h4>
                <p class="font-mono text-xs text-gray-500">© 2026 SmartFood. Track Your Nutrition.</p>
            </div>
        </div>
    </footer>
</body>
</html>

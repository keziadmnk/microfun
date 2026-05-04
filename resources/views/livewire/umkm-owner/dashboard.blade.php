<!-- UMKM Owner Dashboard with AI Matching Button -->
<!-- File: resources/views/livewire/umkm-owner/dashboard.blade.php -->

<x-layouts.main>
    <section class="py-12 bg-gradient-to-r from-primary/10 to-secondary/10">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-primary mb-2">Dashboard UMKM</h1>
                    <p class="text-zinc-600">Kelola bisnis dan temukan peluang pendanaan</p>
                </div>
                <div class="mt-6 md:mt-0">
                    <a href="{{ route('register.umkm-business') }}" class="btn btn-primary gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Tambah UMKM Baru
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- AI Matching Section (Main CTA) -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <livewire:umkm-owner.ai-matching-engine />
        </div>
    </section>

    <!-- My UMKM Section -->
    <section class="py-12 bg-zinc-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl md:text-3xl font-bold text-primary">UMKM Saya</h2>
                <a href="{{ route('my-umkm.index') }}" class="text-primary hover:text-primary-700 font-semibold text-sm">
                    Lihat Semua →
                </a>
            </div>

            <!-- UMKM Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Sample UMKM Card -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition">
                    <div class="h-32 bg-primary/10 flex items-center justify-center">
                        <span class="text-5xl font-bold text-primary/30">📦</span>
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-primary mb-1">UMKM Saya</h3>
                        <p class="text-sm text-zinc-600 mb-4">Belum ada UMKM terdaftar. Mulai dengan menambah bisnis Anda.</p>
                        <a href="{{ route('register.umkm-business') }}" class="btn btn-sm btn-primary w-full">
                            Daftar UMKM
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl md:text-3xl font-bold text-primary mb-8">Statistik</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total UMKM -->
                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-primary">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-zinc-600 text-sm font-medium">Total UMKM</p>
                            <p class="text-3xl font-bold text-primary mt-2">0</p>
                        </div>
                        <div class="text-5xl opacity-20">📦</div>
                    </div>
                </div>

                <!-- Total Funding Requests -->
                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-secondary">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-zinc-600 text-sm font-medium">Permintaan Pendanaan</p>
                            <p class="text-3xl font-bold text-secondary mt-2">0</p>
                        </div>
                        <div class="text-5xl opacity-20">💰</div>
                    </div>
                </div>

                <!-- Total Funding Received -->
                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-accent">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-zinc-600 text-sm font-medium">Dana Terkumpul</p>
                            <p class="text-3xl font-bold text-accent mt-2">Rp 0</p>
                        </div>
                        <div class="text-5xl opacity-20">🎯</div>
                    </div>
                </div>

                <!-- Active Mentoring -->
                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-primary">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-zinc-600 text-sm font-medium">Mentor Aktif</p>
                            <p class="text-3xl font-bold text-primary mt-2">0</p>
                        </div>
                        <div class="text-5xl opacity-20">👨‍🏫</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Links Section -->
    <section class="py-12 bg-zinc-50">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl md:text-3xl font-bold text-primary mb-8">Akses Cepat</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('my-umkm.index') }}" class="p-6 bg-white rounded-lg hover:shadow-lg transition cursor-pointer group">
                    <div class="text-3xl mb-3">📋</div>
                    <h3 class="font-semibold text-primary group-hover:text-primary-700">UMKM Saya</h3>
                    <p class="text-sm text-zinc-600">Kelola semua usaha Anda</p>
                </a>

                <a href="{{ route('funding-requests.index') }}" class="p-6 bg-white rounded-lg hover:shadow-lg transition cursor-pointer group">
                    <div class="text-3xl mb-3">💎</div>
                    <h3 class="font-semibold text-primary group-hover:text-primary-700">Permintaan Pendanaan</h3>
                    <p class="text-sm text-zinc-600">Kelola funding request</p>
                </a>

                <a href="{{ route('mentoring.index') }}" class="p-6 bg-white rounded-lg hover:shadow-lg transition cursor-pointer group">
                    <div class="text-3xl mb-3">📞</div>
                    <h3 class="font-semibold text-primary group-hover:text-primary-700">Mentoring</h3>
                    <p class="text-sm text-zinc-600">Dapatkan panduan ahli</p>
                </a>

                <a href="{{ route('user.ai-matching') }}" class="p-6 bg-gradient-to-br from-secondary/20 to-primary/20 rounded-lg hover:shadow-lg transition cursor-pointer group border border-secondary/30">
                    <div class="text-3xl mb-3">🤖</div>
                    <h3 class="font-semibold text-primary group-hover:text-primary-700">AI Matching</h3>
                    <p class="text-sm text-zinc-600">Cari funder & mentor</p>
                </a>

                <a href="{{ route('user.ai-advisor') }}" class="p-6 bg-gradient-to-br from-secondary/20 to-primary/20 rounded-lg hover:shadow-lg transition cursor-pointer group border border-secondary/30">
                    <div class="text-3xl mb-3">💬</div>
                    <h3 class="font-semibold text-primary group-hover:text-primary-700">AI Advisor <span class="text-xs font-bold text-secondary">NEW</span></h3>
                    <p class="text-sm text-zinc-600">Konsultasi bisnis AI</p>
                </a>
            </div>
        </div>
    </section>

    <!-- Resources Section (Optional) -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl md:text-3xl font-bold text-primary mb-8">Panduan & Resources</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center text-2xl">
                            📖
                        </div>
                        <h3 class="font-bold text-primary">Cara Menggunakan AI Matching</h3>
                    </div>
                    <p class="text-sm text-zinc-600 mb-4">Pelajari cara memanfaatkan AI Matching untuk menemukan funder dan mentor yang tepat.</p>
                    <a href="{{ route('user.ai-matching') }}" class="text-primary text-sm font-semibold hover:underline">Baca Panduan →</a>
                </div>

                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 rounded-lg bg-secondary/10 flex items-center justify-center text-2xl">
                            💡
                        </div>
                        <h3 class="font-bold text-primary">Tips Mendapatkan Pendanaan</h3>
                    </div>
                    <p class="text-sm text-zinc-600 mb-4">Strategi efektif untuk meningkatkan peluang UMKM Anda mendapatkan pendanaan.</p>
                    <a href="#" class="text-primary text-sm font-semibold hover:underline">Pelajari Lebih Lanjut →</a>
                </div>

                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 rounded-lg bg-accent/10 flex items-center justify-center text-2xl">
                            ❓
                        </div>
                        <h3 class="font-bold text-primary">FAQ</h3>
                    </div>
                    <p class="text-sm text-zinc-600 mb-4">Pertanyaan yang sering diajukan tentang platform dan pendanaan UMKM.</p>
                    <a href="#" class="text-primary text-sm font-semibold hover:underline">Buka FAQ →</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.main>

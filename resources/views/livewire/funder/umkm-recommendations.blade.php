{{-- Funder UMKM Recommendations View --}}
{{-- File: resources/views/livewire/funder/umkm-recommendations.blade.php --}}

<div>

    {{-- ========================= HEADER ========================= --}}
    <div class="rounded-2xl overflow-hidden border border-secondary/20 shadow-lg mb-8">
        <div class="h-1.5 w-full bg-gradient-to-r from-secondary via-primary to-secondary"></div>
        <div class="bg-gradient-to-br from-primary/5 via-white to-secondary/5 p-7">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                <div class="flex items-start gap-5">
                    {{-- Icon --}}
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-secondary to-primary flex items-center justify-center shadow-md shadow-secondary/30 flex-shrink-0">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-secondary/15 text-secondary border border-secondary/20">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5a4 4 0 100-8 4 4 0 000 8z" />
                                </svg>
                                AI POWERED
                            </span>
                        </div>
                        <h2 class="text-2xl md:text-3xl font-bold text-primary">Rekomendasi UMKM untuk Anda</h2>
                        <p class="text-zinc-600 mt-1 text-sm md:text-base">
                            Sistem AI menganalisis profil investasi Anda dan menemukan UMKM terbaik yang sesuai dengan minat dan kapasitas Anda.
                        </p>
                    </div>
                </div>

                {{-- Stats --}}
                <div class="flex gap-4 flex-shrink-0">
                    <div class="text-center p-4 bg-white rounded-xl border border-zinc-200 shadow-sm min-w-[80px]">
                        <p class="text-2xl font-bold text-primary">{{ count($umkms) }}</p>
                        <p class="text-xs text-zinc-500 mt-0.5">UMKM</p>
                    </div>
                    <div class="text-center p-4 bg-white rounded-xl border border-zinc-200 shadow-sm min-w-[80px]">
                        <p class="text-2xl font-bold text-secondary">AI</p>
                        <p class="text-xs text-zinc-500 mt-0.5">Rekomendasi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ========================= FILTER BAR ========================= --}}
    <div class="bg-white rounded-xl border border-zinc-200 shadow-sm p-4 mb-7">
        <div class="flex flex-wrap items-center gap-3">
            <div class="flex items-center gap-1.5 text-sm font-semibold text-zinc-600 mr-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                Filter:
            </div>

            {{-- Sector Filter --}}
            <select
                wire:model.live="filterSector"
                class="select select-bordered select-sm bg-base-100 text-sm min-w-[150px]"
            >
                <option value="all">📁 Semua Sektor</option>
                <option value="kuliner">🍜 Kuliner</option>
                <option value="fashion">👗 Fashion</option>
                <option value="agribisnis">🌾 Agribisnis</option>
                <option value="kerajinan">🎨 Kerajinan</option>
            </select>

            {{-- Funding Range Filter --}}
            <select
                wire:model.live="filterFunding"
                class="select select-bordered select-sm bg-base-100 text-sm min-w-[180px]"
            >
                <option value="all">💰 Semua Rentang Dana</option>
                <option value="small">< Rp 500 juta</option>
                <option value="medium">Rp 500 juta – Rp 2 miliar</option>
                <option value="large">> Rp 2 miliar</option>
            </select>

            {{-- Sort Filter --}}
            <select
                wire:model.live="sortBy"
                class="select select-bordered select-sm bg-base-100 text-sm min-w-[160px]"
            >
                <option value="match">🎯 Skor Tertinggi</option>
                <option value="funding_asc">💰 Dana: Terkecil</option>
                <option value="funding_desc">💰 Dana: Terbesar</option>
            </select>

            {{-- Reset --}}
            <button
                wire:click="resetFilters"
                class="btn btn-sm btn-ghost gap-1.5 text-zinc-500 hover:text-primary ml-auto"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Reset Filter
            </button>
        </div>
    </div>

    {{-- ========================= UMKM CARDS ========================= --}}
    @if (!empty($umkms))
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach ($umkms as $index => $umkm)
                @php
                    $score = $umkm['matchScore'];
                    $scoreColor = $score >= 85 ? '#16a34a' : ($score >= 75 ? '#CEA761' : '#6b7280');
                    $scoreLabelColor = $score >= 85 ? 'text-green-600' : ($score >= 75 ? 'text-secondary' : 'text-zinc-500');
                @endphp
                <div class="group bg-white rounded-2xl border border-zinc-200 shadow-sm hover:shadow-xl hover:border-secondary/30 transition-all duration-300 overflow-hidden flex flex-col">

                    {{-- Top strip --}}
                    <div class="h-1 w-full bg-gradient-to-r from-primary to-secondary"></div>

                    {{-- Image Section --}}
                    <div class="relative h-44 overflow-hidden bg-gradient-to-br from-primary/20 via-secondary/10 to-primary/5">
                        <img
                            src="{{ $umkm['image'] }}"
                            alt="{{ $umkm['name'] }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            loading="lazy"
                        >
                        {{-- Fallback placeholder jika gambar gagal load --}}
                        <div class="absolute inset-0 hidden items-center justify-center bg-gradient-to-br from-primary/15 via-secondary/10 to-primary/5">
                            <div class="flex flex-col items-center gap-2 text-primary/40">
                                <svg class="w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                <span class="text-xs font-semibold">{{ $umkm['sector'] }}</span>
                            </div>
                        </div>
                        {{-- Gradient overlay --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>

                        {{-- AI Badge top-left --}}
                        <div class="absolute top-3 left-3">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-secondary/90 text-white backdrop-blur-sm shadow">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5a4 4 0 100-8 4 4 0 000 8z" />
                                </svg>
                                AI Pick
                            </span>
                        </div>

                        {{-- Rank top-right --}}
                        <div class="absolute top-3 right-3">
                            <div class="w-8 h-8 rounded-full bg-white/90 backdrop-blur-sm flex items-center justify-center shadow">
                                <span class="text-xs font-bold text-primary">#{{ $index + 1 }}</span>
                            </div>
                        </div>

                        {{-- Sector badge - bottom-left --}}
                        <div class="absolute bottom-3 left-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-primary/90 text-white backdrop-blur-sm shadow">
                                {{ $umkm['sector'] }}
                            </span>
                        </div>

                        {{-- Match Score - bottom-right --}}
                        <div class="absolute bottom-3 right-3">
                            <div class="relative w-12 h-12 bg-white/90 backdrop-blur-sm rounded-full shadow flex items-center justify-center">
                                <svg class="absolute inset-0 w-12 h-12 -rotate-90" viewBox="0 0 36 36">
                                    <circle cx="18" cy="18" r="14" fill="none" stroke="#e5e7eb" stroke-width="3" />
                                    <circle cx="18" cy="18" r="14"
                                        fill="none"
                                        stroke="{{ $scoreColor }}"
                                        stroke-width="3"
                                        stroke-dasharray="{{ round($score * 0.879, 1) }} 87.9"
                                        stroke-linecap="round"
                                    />
                                </svg>
                                <span class="text-xs font-bold {{ $scoreLabelColor }} relative z-10">{{ $score }}%</span>
                            </div>
                        </div>
                    </div>

                    {{-- Card Body --}}
                    <div class="p-5 flex-1 flex flex-col">

                        {{-- Title --}}
                        <h3 class="font-bold text-zinc-900 text-lg mb-3 leading-snug">{{ $umkm['name'] }}</h3>

                        {{-- Info Grid --}}
                        <div class="space-y-2 mb-4">
                            <div class="flex items-center justify-between py-2 border-b border-zinc-100">
                                <span class="flex items-center gap-1.5 text-xs text-zinc-500">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Kebutuhan Dana
                                </span>
                                <span class="text-sm font-bold text-primary">{{ $umkm['fundingNeeded'] }}</span>
                            </div>
                            <div class="flex items-center justify-between py-2 border-b border-zinc-100">
                                <span class="flex items-center gap-1.5 text-xs text-zinc-500">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    </svg>
                                    Lokasi
                                </span>
                                <span class="text-xs font-medium text-zinc-700 text-right">{{ $umkm['location'] }}</span>
                            </div>
                            <div class="flex items-center justify-between py-2">
                                <span class="flex items-center gap-1.5 text-xs text-zinc-500">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Pemilik
                                </span>
                                <span class="text-xs font-medium text-zinc-700">{{ $umkm['owner'] }}</span>
                            </div>
                        </div>

                        {{-- AI Insight --}}
                        <div class="flex-1 bg-gradient-to-br from-secondary/5 to-primary/5 border border-secondary/15 rounded-xl p-3.5 mb-4">
                            <div class="flex items-start gap-2.5">
                                <div class="w-6 h-6 rounded-lg bg-secondary/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <svg class="w-3.5 h-3.5 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-secondary mb-1">💡 AI Insight</p>
                                    <p class="text-xs text-zinc-700 leading-relaxed">{{ $umkm['insight'] }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex gap-2 mt-auto">
                            <a href="{{ route('umkm.detail', $umkm['id']) }}" class="btn btn-sm btn-ghost flex-1 text-zinc-600 hover:text-primary hover:bg-primary/5 gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                Detail
                            </a>
                            <button class="btn btn-sm btn-secondary text-secondary-content flex-1 gap-1 shadow-sm">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                                Danai Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Disclaimer --}}
        <div class="mt-8 p-4 bg-amber-50 border border-amber-200 rounded-xl flex items-start gap-3">
            <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-xs text-amber-700 leading-relaxed">
                <strong>Disclaimer:</strong> Rekomendasi ini bersifat ilustratif dan dihasilkan oleh sistem AI berdasarkan parameter investasi Anda. Lakukan analisis mandiri dan due diligence sebelum mengambil keputusan pendanaan.
            </p>
        </div>

    @else
        {{-- ========================= EMPTY STATE ========================= --}}
        <div class="text-center py-16 bg-white rounded-2xl border border-zinc-200">
            <div class="w-20 h-20 mx-auto rounded-2xl bg-zinc-100 flex items-center justify-center mb-4">
                <svg class="w-10 h-10 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-xl font-bold text-zinc-800 mb-2">Tidak ada rekomendasi</h3>
            <p class="text-zinc-500 mb-6 max-w-sm mx-auto">Coba ubah filter atau reset untuk menemukan UMKM yang lebih sesuai dengan profil investasi Anda.</p>
            <button wire:click="resetFilters" class="btn btn-primary gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Reset Filter
            </button>
        </div>
    @endif

    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .group {
            animation: fadeInUp 0.35s ease-out both;
        }
    </style>

</div>

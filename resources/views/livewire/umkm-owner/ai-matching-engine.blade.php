{{-- AI Matching Engine Component View --}}
{{-- Digunakan oleh: App\Livewire\UmkmOwner\AiMatchingEngine::render() --}}
{{-- Di-embed di: dashboard.blade.php & Volt page --}}

<div x-data="{}">

    {{-- ===================== INITIAL STATE ===================== --}}
    @if (!$showMatching && !$isLoading && !$showResults)
        <div class="rounded-2xl overflow-hidden border border-secondary/20 shadow-lg">
            {{-- Top color bar --}}
            <div class="h-1.5 w-full bg-gradient-to-r from-secondary via-primary to-secondary"></div>

            <div class="bg-gradient-to-br from-primary/5 via-white to-secondary/5 p-8 md:p-10">
                <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                    {{-- AI Brain Icon --}}
                    <div class="flex-shrink-0">
                        <div class="relative w-20 h-20 rounded-2xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center shadow-lg shadow-primary/30">
                            <svg class="w-10 h-10 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                            </svg>
                            {{-- Pulse ring --}}
                            <span class="absolute inset-0 rounded-2xl bg-gradient-to-br from-primary to-secondary opacity-0 animate-ping" style="animation-duration: 3s;"></span>
                        </div>
                    </div>

                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-secondary/15 text-secondary border border-secondary/20 tracking-wide">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                POWERED BY AI
                            </span>
                        </div>
                        <h2 class="text-2xl md:text-3xl font-bold text-primary mb-2 leading-tight">
                            Cari Funder & Mentor dengan AI
                        </h2>
                        <p class="text-zinc-600 text-sm md:text-base leading-relaxed max-w-2xl">
                            Sistem AI kami menganalisis profil bisnis, sektor usaha, dan kebutuhan Anda untuk menemukan
                            <strong class="text-primary">funder</strong> dan <strong class="text-primary">mentor</strong>
                            yang paling sesuai — dilengkapi skor kecocokan berbasis data nyata.
                        </p>
                    </div>
                </div>

                {{-- Feature Highlights --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-8 mb-8">
                    <div class="flex items-start gap-3 p-4 bg-white rounded-xl border border-zinc-100 shadow-sm">
                        <div class="w-9 h-9 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-zinc-800">Skor Kecocokan AI</p>
                            <p class="text-xs text-zinc-500 mt-0.5">Analisis multi-dimensi berbasis profil bisnis Anda</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 p-4 bg-white rounded-xl border border-zinc-100 shadow-sm">
                        <div class="w-9 h-9 rounded-lg bg-secondary/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-zinc-800">3 Funder + 3 Mentor</p>
                            <p class="text-xs text-zinc-500 mt-0.5">Rekomendasi terkurasi sesuai sektor & kebutuhan modal</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 p-4 bg-white rounded-xl border border-zinc-100 shadow-sm">
                        <div class="w-9 h-9 rounded-lg bg-accent/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-zinc-800">Penjelasan AI Insight</p>
                            <p class="text-xs text-zinc-500 mt-0.5">Alasan mengapa setiap rekomen cocok untuk bisnis Anda</p>
                        </div>
                    </div>
                </div>

                {{-- CTA --}}
                <div class="flex flex-col sm:flex-row gap-3">
                    <button
                        wire:click="startAIMatching"
                        wire:loading.attr="disabled"
                        id="btn-start-ai-matching"
                        class="btn btn-primary btn-lg gap-3 flex-1 sm:flex-none shadow-md shadow-primary/30 hover:shadow-lg transition-all duration-200 hover:-translate-y-0.5"
                    >
                        <span wire:loading.remove wire:target="startAIMatching">
                            <svg class="w-5 h-5 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </span>
                        <span wire:loading wire:target="startAIMatching">
                            <svg class="w-5 h-5 inline-block animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </span>
                        <span wire:loading.remove wire:target="startAIMatching">Mulai Analisis AI</span>
                        <span wire:loading wire:target="startAIMatching">Memproses...</span>
                    </button>
                    <a href="{{ route('umkm') }}" class="btn btn-ghost btn-lg gap-2 flex-1 sm:flex-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        Jelajahi UMKM
                    </a>
                </div>
            </div>
        </div>
    @endif

    {{-- ===================== LOADING STATE ===================== --}}
    @if ($isLoading)
        <div class="rounded-2xl border border-base-300 bg-white overflow-hidden shadow-lg">
            <div class="h-1.5 w-full bg-gradient-to-r from-secondary via-primary to-secondary animate-pulse"></div>
            <div class="p-10 md:p-14 text-center">
                {{-- Animated AI Icon --}}
                <div class="flex justify-center mb-7">
                    <div class="relative w-24 h-24">
                        <div class="w-24 h-24 rounded-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center shadow-xl shadow-primary/30">
                            <svg class="w-12 h-12 text-white" style="animation: spin 6s linear infinite;" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                            </svg>
                        </div>
                        {{-- Orbit rings --}}
                        <div class="absolute inset-0 rounded-full border-2 border-secondary/40 animate-ping" style="animation-duration: 1.5s;"></div>
                        <div class="absolute inset-[-8px] rounded-full border border-secondary/20 animate-ping" style="animation-duration: 2s; animation-delay: 0.5s;"></div>
                    </div>
                </div>

                <h3 class="text-2xl font-bold text-primary mb-2">AI sedang menganalisis usaha Anda...</h3>
                <p class="text-zinc-500 mb-8 max-w-md mx-auto text-sm">Kami sedang mencari funder dan mentor yang paling sesuai dengan profil bisnis Anda</p>

                {{-- Step Checklist --}}
                <div class="max-w-sm mx-auto mb-8 space-y-3 text-left">
                    @php
                        $steps = [
                            ['threshold' => 20, 'label' => 'Membaca profil bisnis Anda'],
                            ['threshold' => 40, 'label' => 'Menganalisis sektor & kebutuhan modal'],
                            ['threshold' => 60, 'label' => 'Menghitung skor kecocokan funder'],
                            ['threshold' => 80, 'label' => 'Mencocokkan profil mentor terbaik'],
                            ['threshold' => 100, 'label' => 'Menyiapkan laporan rekomendasi AI'],
                        ];
                    @endphp
                    @foreach($steps as $step)
                        <div class="flex items-center gap-3 transition-colors duration-500 {{ $loadingProgress >= $step['threshold'] ? 'text-primary' : 'text-zinc-400' }}">
                            @if($loadingProgress >= $step['threshold'])
                                <svg class="w-5 h-5 flex-shrink-0 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                            @else
                                <div class="w-5 h-5 rounded-full border-2 border-current flex-shrink-0 {{ $loadingProgress >= ($step['threshold'] - 20) ? 'animate-spin border-t-transparent' : '' }}"></div>
                            @endif
                            <span class="text-sm font-medium">{{ $step['label'] }}</span>
                        </div>
                    @endforeach
                </div>

                {{-- Progress Bar --}}
                <div class="w-full max-w-md mx-auto">
                    <div class="flex justify-between text-xs text-zinc-500 mb-1.5">
                        <span>Progress Analisis</span>
                        <span class="font-bold text-primary">{{ $loadingProgress }}%</span>
                    </div>
                    <div class="w-full bg-base-200 rounded-full h-3 overflow-hidden">
                        <div
                            class="bg-gradient-to-r from-secondary to-primary h-3 rounded-full transition-all duration-500 ease-out"
                            style="width: {{ $loadingProgress }}%"
                        ></div>
                    </div>
                    <p class="text-xs text-zinc-400 mt-2">⏱️ Estimasi selesai: ~5 detik</p>
                </div>
            </div>
        </div>
    @endif

    {{-- ===================== RESULTS STATE ===================== --}}
    @if ($showResults)
        <div style="animation: fadeInUp 0.4s ease-out;">

            {{-- Results Header --}}
            <div class="rounded-2xl overflow-hidden border border-green-200 shadow-md mb-7">
                <div class="h-1.5 w-full bg-gradient-to-r from-green-400 via-secondary to-green-400"></div>
                <div class="bg-gradient-to-r from-green-50 to-secondary/5 p-5">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-green-800">Analisis AI Selesai!</h3>
                                <p class="text-sm text-zinc-600">
                                    Ditemukan <strong class="text-primary">{{ count($funders) }} Funder</strong> dan
                                    <strong class="text-primary">{{ count($mentors) }} Mentor</strong> yang cocok dengan bisnis Anda
                                </p>
                            </div>
                        </div>
                        <button
                            wire:click="resetMatching"
                            class="btn btn-sm btn-ghost gap-1.5 text-zinc-600 flex-shrink-0"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            Analisis Ulang
                        </button>
                    </div>
                </div>
            </div>

            {{-- Tab Switcher --}}
            <div class="flex gap-2 mb-6 p-1 bg-base-200 rounded-xl w-fit">
                <button
                    wire:click="switchTab('funder')"
                    class="flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200
                        {{ $activeTab === 'funder' ? 'bg-white text-primary shadow-md' : 'text-zinc-600 hover:text-primary' }}"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Funder
                    <span class="inline-flex items-center justify-center w-5 h-5 text-xs rounded-full {{ $activeTab === 'funder' ? 'bg-primary text-white' : 'bg-zinc-300 text-zinc-600' }}">
                        {{ count($funders) }}
                    </span>
                </button>
                <button
                    wire:click="switchTab('mentor')"
                    class="flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200
                        {{ $activeTab === 'mentor' ? 'bg-white text-primary shadow-md' : 'text-zinc-600 hover:text-primary' }}"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Mentor
                    <span class="inline-flex items-center justify-center w-5 h-5 text-xs rounded-full {{ $activeTab === 'mentor' ? 'bg-primary text-white' : 'bg-zinc-300 text-zinc-600' }}">
                        {{ count($mentors) }}
                    </span>
                </button>
            </div>

            {{-- Funder Cards --}}
            @if ($activeTab === 'funder')
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach ($funders as $index => $funder)
                        <x-ai-recommendation-card
                            :name="$funder['name']"
                            :organization="$funder['organization']"
                            :type="$funder['type']"
                            :matchScore="$funder['matchScore']"
                            :fields="$funder['fields']"
                            :insight="$funder['insight']"
                            :actionButtonText="$funder['actionButton']"
                            :rank="$index + 1"
                        />
                    @endforeach
                </div>
            @endif

            {{-- Mentor Cards --}}
            @if ($activeTab === 'mentor')
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach ($mentors as $index => $mentor)
                        <x-ai-recommendation-card
                            :name="$mentor['name']"
                            :organization="$mentor['organization']"
                            :type="$mentor['type']"
                            :matchScore="$mentor['matchScore']"
                            :fields="$mentor['fields']"
                            :insight="$mentor['insight']"
                            :actionButtonText="$mentor['actionButton']"
                            :rank="$index + 1"
                        />
                    @endforeach
                </div>
            @endif

            {{-- Disclaimer --}}
            <div class="mt-8 p-4 bg-amber-50 border border-amber-200 rounded-xl flex items-start gap-3">
                <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-xs text-amber-700 leading-relaxed">
                    <strong>Catatan Prototype:</strong> Rekomendasi ini dihasilkan oleh sistem AI berdasarkan profil bisnis Anda dan bersifat ilustratif. Lakukan due diligence sebelum mengajukan pendanaan atau mentoring.
                </p>
            </div>

        </div>
    @endif

    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }
    </style>

</div>

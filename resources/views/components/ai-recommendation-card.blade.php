{{-- AI Recommendation Card Component --}}
{{-- Usage: <x-ai-recommendation-card :name="..." :organization="..." :type="..." :matchScore="..." :fields="[]" :insight="..." :actionButtonText="..." :rank="1" /> --}}

@props([
    'name',
    'organization' => '',
    'type' => 'Funder',
    'matchScore' => 0,
    'fields' => [],
    'insight' => '',
    'actionButtonText' => 'Ajukan',
    'rank' => null,
])

@php
    $isFunder = $type === 'Funder';
    $scoreColor = $matchScore >= 85 ? 'text-green-600' : ($matchScore >= 75 ? 'text-secondary' : 'text-zinc-600');
    $scoreBg = $matchScore >= 85 ? 'bg-green-50 border-green-200' : ($matchScore >= 75 ? 'bg-secondary/10 border-secondary/20' : 'bg-zinc-50 border-zinc-200');
    $initial = mb_strtoupper(mb_substr($name, 0, 1));
    $rankColors = ['from-secondary to-amber-600', 'from-zinc-400 to-zinc-600', 'from-amber-700 to-amber-900'];
    $rankColor = isset($rankColors[($rank ?? 1) - 1]) ? $rankColors[($rank ?? 1) - 1] : 'from-zinc-400 to-zinc-600';
@endphp

<div class="group relative bg-white rounded-2xl border border-zinc-200 shadow-sm hover:shadow-xl hover:border-secondary/30 transition-all duration-300 overflow-hidden flex flex-col">

    {{-- Top color strip --}}
    <div class="h-1 w-full bg-gradient-to-r {{ $isFunder ? 'from-primary to-secondary' : 'from-secondary to-accent' }}"></div>

    {{-- AI Badge + Rank --}}
    <div class="flex items-center justify-between px-5 pt-4">
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-secondary/10 text-secondary border border-secondary/20">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5a4 4 0 100-8 4 4 0 000 8z" />
            </svg>
            AI Recommendation
        </span>
        @if($rank)
            <div class="w-7 h-7 rounded-full bg-gradient-to-br {{ $rankColor }} flex items-center justify-center shadow-sm">
                <span class="text-white text-xs font-bold">#{{ $rank }}</span>
            </div>
        @endif
    </div>

    {{-- Card Body --}}
    <div class="p-5 flex-1 flex flex-col">

        {{-- Avatar + Name + Score --}}
        <div class="flex items-start gap-4 mb-4">
            {{-- Avatar --}}
            <div class="relative flex-shrink-0">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br {{ $isFunder ? 'from-primary/20 to-secondary/20' : 'from-secondary/20 to-accent/20' }} flex items-center justify-center border-2 {{ $isFunder ? 'border-primary/20' : 'border-secondary/20' }}">
                    <span class="text-xl font-bold {{ $isFunder ? 'text-primary' : 'text-secondary' }}">{{ $initial }}</span>
                </div>
                {{-- Role icon badge --}}
                <div class="absolute -bottom-1.5 -right-1.5 w-6 h-6 rounded-full {{ $isFunder ? 'bg-primary' : 'bg-secondary' }} flex items-center justify-center shadow">
                    @if($isFunder)
                        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    @else
                        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    @endif
                </div>
            </div>

            {{-- Name & Role --}}
            <div class="flex-1 min-w-0">
                <h3 class="font-bold text-zinc-900 text-base leading-tight truncate">{{ $name }}</h3>
                @if($organization)
                    <p class="text-xs text-zinc-500 mt-0.5 truncate">{{ $organization }}</p>
                @endif
                <span class="inline-flex items-center mt-1.5 px-2 py-0.5 rounded-full text-xs font-semibold {{ $isFunder ? 'bg-primary/10 text-primary' : 'bg-secondary/10 text-secondary' }}">
                    {{ $type }}
                </span>
            </div>

            {{-- Match Score --}}
            <div class="flex-shrink-0 text-center">
                <div class="relative w-16 h-16">
                    <svg class="w-16 h-16 -rotate-90" viewBox="0 0 36 36">
                        <circle cx="18" cy="18" r="15.5" fill="none" stroke="#e5e7eb" stroke-width="3" />
                        <circle
                            cx="18" cy="18" r="15.5"
                            fill="none"
                            stroke="{{ $matchScore >= 85 ? '#16a34a' : ($matchScore >= 75 ? '#CEA761' : '#6b7280') }}"
                            stroke-width="3"
                            stroke-dasharray="{{ round($matchScore * 0.974, 1) }} 97.4"
                            stroke-linecap="round"
                        />
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-sm font-bold {{ $scoreColor }}">{{ $matchScore }}%</span>
                    </div>
                </div>
                <p class="text-xs text-zinc-400 mt-0.5">Match</p>
            </div>
        </div>

        {{-- Fields / Keahlian --}}
        <div class="mb-4">
            <p class="text-xs font-semibold text-zinc-400 uppercase tracking-wide mb-2">
                {{ $isFunder ? 'Bidang Investasi' : 'Keahlian' }}
            </p>
            <div class="flex flex-wrap gap-1.5">
                @foreach($fields as $field)
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-base-200 text-zinc-700 border border-zinc-200">
                        {{ $field }}
                    </span>
                @endforeach
            </div>
        </div>

        {{-- AI Insight Box --}}
        <div class="flex-1 bg-gradient-to-br from-secondary/5 to-primary/5 border border-secondary/15 rounded-xl p-4 mb-5">
            <div class="flex items-start gap-2.5">
                <div class="w-6 h-6 rounded-lg bg-secondary/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                    <svg class="w-3.5 h-3.5 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-secondary mb-1 tracking-wide">💡 AI Insight</p>
                    <p class="text-xs text-zinc-700 leading-relaxed">{{ $insight }}</p>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex gap-2 mt-auto">
            <button class="btn btn-sm btn-ghost flex-1 text-zinc-600 hover:text-primary hover:bg-primary/5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                Lihat Profil
            </button>
            <button class="btn btn-sm {{ $isFunder ? 'btn-primary' : 'btn-secondary text-secondary-content' }} flex-1 gap-1.5 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                </svg>
                {{ $actionButtonText }}
            </button>
        </div>
    </div>
</div>

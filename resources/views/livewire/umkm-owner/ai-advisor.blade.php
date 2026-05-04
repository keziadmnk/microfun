{{-- AI Business Advisor Chat View --}}
{{-- Component: App\Livewire\UmkmOwner\AiAdvisor --}}

<div
    x-data="{
        scrollToBottom() {
            this.$nextTick(() => {
                const el = document.getElementById('chat-messages');
                if (el) el.scrollTop = el.scrollHeight;
            });
        }
    }"
    x-init="scrollToBottom()"
    @message-sent.window="scrollToBottom()"
    class="flex flex-col lg:flex-row gap-6 h-full"
>

    {{-- ═══════════════════════════════════════════════════════
         LEFT PANEL: Business Context
    ═══════════════════════════════════════════════════════ --}}
    <aside class="lg:w-72 xl:w-80 flex-shrink-0 space-y-4">

        {{-- Business Profile Card --}}
        <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm overflow-hidden">
            {{-- Card Header --}}
            <div class="h-1 w-full bg-gradient-to-r from-secondary via-primary to-secondary"></div>
            <div class="p-5">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center flex-shrink-0 shadow-sm">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-zinc-400 uppercase tracking-widest">Business Context</p>
                        <p class="text-sm font-bold text-primary leading-tight">Profil Usaha Anda</p>
                    </div>
                </div>

                <ul class="space-y-3">
                    <li class="flex flex-col gap-0.5">
                        <span class="text-xs font-semibold text-zinc-400 uppercase tracking-wide">Nama Usaha</span>
                        <span class="text-sm font-semibold text-zinc-800">{{ $businessContext['name'] }}</span>
                    </li>
                    <li class="h-px bg-zinc-100"></li>
                    <li class="flex flex-col gap-0.5">
                        <span class="text-xs font-semibold text-zinc-400 uppercase tracking-wide">Sektor</span>
                        <span class="text-sm font-medium text-zinc-700">{{ $businessContext['sector'] }}</span>
                    </li>
                    <li class="h-px bg-zinc-100"></li>
                    <li class="flex flex-col gap-0.5">
                        <span class="text-xs font-semibold text-zinc-400 uppercase tracking-wide">Omzet / Bulan</span>
                        <span class="text-sm font-bold text-secondary">{{ $businessContext['monthly_revenue'] }}</span>
                    </li>
                    <li class="h-px bg-zinc-100"></li>
                    <li class="flex flex-col gap-0.5">
                        <span class="text-xs font-semibold text-zinc-400 uppercase tracking-wide">Karyawan</span>
                        <span class="text-sm font-medium text-zinc-700">{{ $businessContext['employee_count'] }}</span>
                    </li>
                    <li class="h-px bg-zinc-100"></li>
                    <li class="flex flex-col gap-0.5">
                        <span class="text-xs font-semibold text-zinc-400 uppercase tracking-wide">Masalah Utama</span>
                        <span class="inline-flex items-center gap-1 mt-0.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-600 border border-red-200">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            {{ $businessContext['main_problem'] }}
                        </span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- AI Status Badge --}}
        <div class="bg-gradient-to-br from-primary/5 to-secondary/10 border border-secondary/20 rounded-xl p-4 flex items-start gap-3">
            <div class="relative flex-shrink-0 mt-0.5">
                <div class="w-3 h-3 rounded-full bg-green-500 shadow shadow-green-500/50"></div>
                <div class="absolute inset-0 w-3 h-3 rounded-full bg-green-500 animate-ping opacity-60"></div>
            </div>
            <div>
                <p class="text-xs font-bold text-primary">AI Advisor Aktif</p>
                <p class="text-xs text-zinc-500 mt-0.5 leading-relaxed">Berbasis analisis profil bisnis Anda secara real-time</p>
            </div>
        </div>

        {{-- Quick Stats --}}
        <div class="bg-white rounded-xl border border-zinc-200 shadow-sm p-4">
            <p class="text-xs font-bold text-zinc-400 uppercase tracking-widest mb-3">Insight Bisnis</p>
            <div class="space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-zinc-600">Kesehatan Bisnis</span>
                    <div class="flex items-center gap-1.5">
                        <div class="w-20 h-1.5 bg-zinc-100 rounded-full overflow-hidden">
                            <div class="h-full w-3/4 bg-green-500 rounded-full"></div>
                        </div>
                        <span class="text-xs font-bold text-green-600">75%</span>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-xs text-zinc-600">Potensi Pertumbuhan</span>
                    <div class="flex items-center gap-1.5">
                        <div class="w-20 h-1.5 bg-zinc-100 rounded-full overflow-hidden">
                            <div class="h-full w-4/5 bg-secondary rounded-full"></div>
                        </div>
                        <span class="text-xs font-bold text-secondary">80%</span>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-xs text-zinc-600">Daya Saing Pasar</span>
                    <div class="flex items-center gap-1.5">
                        <div class="w-20 h-1.5 bg-zinc-100 rounded-full overflow-hidden">
                            <div class="h-full w-3/5 bg-primary rounded-full"></div>
                        </div>
                        <span class="text-xs font-bold text-primary">60%</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Reset Button --}}
        <button
            wire:click="resetChat"
            class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-zinc-200 bg-white text-sm font-medium text-zinc-600 hover:text-primary hover:border-primary/30 hover:bg-primary/5 transition-all duration-200"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            Mulai Sesi Baru
        </button>

    </aside>

    {{-- ═══════════════════════════════════════════════════════
         RIGHT PANEL: Chat Interface
    ═══════════════════════════════════════════════════════ --}}
    <div class="flex-1 flex flex-col bg-white rounded-2xl border border-zinc-200 shadow-sm overflow-hidden min-h-0">

        {{-- Chat Header --}}
        <div class="flex items-center gap-4 p-5 border-b border-zinc-100 bg-gradient-to-r from-primary to-primary-600 flex-shrink-0">
            {{-- AI Avatar --}}
            <div class="relative flex-shrink-0">
                <div class="w-11 h-11 rounded-xl bg-white/10 backdrop-blur flex items-center justify-center border border-white/20 shadow">
                    <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full bg-green-400 border-2 border-primary-600"></span>
            </div>

            {{-- Info --}}
            <div class="flex-1 min-w-0">
                <h2 class="text-white font-bold text-sm leading-tight">AI Business Advisor</h2>
                <p class="text-white/60 text-xs">Konsultan bisnis personal untuk UMKM Anda</p>
            </div>

            {{-- Powered badge --}}
            <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/10 border border-white/20 text-xs font-semibold text-white/80">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                Powered by AI
            </span>
        </div>

        {{-- ── Messages Area ───────────────────────────────── --}}
        <div
            id="chat-messages"
            class="flex-1 overflow-y-auto p-5 space-y-5 scroll-smooth"
            style="min-height: 400px; max-height: 520px;"
        >
            @foreach($messages as $message)
                @if($message['role'] === 'ai')
                    {{-- AI Bubble --}}
                    <div class="flex items-start gap-3">
                        {{-- Avatar --}}
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary to-secondary flex items-center justify-center flex-shrink-0 shadow-sm">
                            <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                        </div>

                        {{-- Bubble --}}
                        <div class="flex-1 max-w-xl">
                            @if(isset($message['type']) && $message['type'] === 'structured')
                                {{-- Structured AI response --}}
                                <div class="bg-zinc-50 border border-zinc-200 rounded-2xl rounded-tl-sm overflow-hidden shadow-sm">
                                    {{-- Main content --}}
                                    <div class="p-4">
                                        <p class="text-sm text-zinc-800 leading-relaxed font-medium">
                                            {!! nl2br(e(strip_tags($message['content']))) !!}
                                        </p>
                                    </div>

                                    @if(isset($message['analysis']) && $message['analysis'])
                                        {{-- Analysis block --}}
                                        <div class="px-4 pb-3">
                                            <div class="bg-blue-50 border border-blue-100 rounded-xl p-3 flex items-start gap-2.5">
                                                <div class="w-5 h-5 rounded-lg bg-blue-500 flex items-center justify-center flex-shrink-0 mt-0.5">
                                                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p class="text-xs font-bold text-blue-700 mb-0.5">📊 Analisis</p>
                                                    <p class="text-xs text-blue-700 leading-relaxed">{{ $message['analysis'] }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @if(isset($message['steps']) && count($message['steps']) > 0)
                                        {{-- Steps block --}}
                                        <div class="px-4 pb-4">
                                            <div class="border border-secondary/20 bg-secondary/5 rounded-xl p-3">
                                                <p class="text-xs font-bold text-secondary mb-2.5 flex items-center gap-1.5">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                                    </svg>
                                                    Langkah Praktis
                                                </p>
                                                <ul class="space-y-2">
                                                    @foreach($message['steps'] as $i => $step)
                                                        <li class="flex items-start gap-2.5">
                                                            <span class="flex-shrink-0 w-5 h-5 rounded-full bg-secondary text-white text-xs font-bold flex items-center justify-center mt-0.5">{{ $i + 1 }}</span>
                                                            <span class="text-xs text-zinc-700 leading-relaxed">{{ $step }}</span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @else
                                {{-- Welcome / simple message --}}
                                <div class="bg-zinc-50 border border-zinc-200 rounded-2xl rounded-tl-sm p-4 shadow-sm">
                                    <p class="text-sm text-zinc-800 leading-relaxed">
                                        {!! str_replace('**', '<strong>', str_replace('**', '</strong>', e($message['content']))) !!}
                                    </p>
                                </div>
                            @endif
                            <p class="text-xs text-zinc-400 mt-1 ml-1">{{ $message['timestamp'] ?? '' }}</p>
                        </div>
                    </div>

                @else
                    {{-- User Bubble --}}
                    <div class="flex items-start justify-end gap-3">
                        <div class="max-w-sm">
                            <div class="bg-gradient-to-br from-primary to-primary-600 rounded-2xl rounded-tr-sm p-4 shadow-sm">
                                <p class="text-sm text-white leading-relaxed">{{ $message['content'] }}</p>
                            </div>
                            <p class="text-xs text-zinc-400 mt-1 text-right mr-1">{{ $message['timestamp'] ?? '' }}</p>
                        </div>
                        <div class="w-8 h-8 rounded-lg bg-zinc-200 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                    </div>
                @endif
            @endforeach

            {{-- AI Typing Indicator --}}
            @if($isTyping)
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary to-secondary flex items-center justify-center flex-shrink-0 shadow-sm">
                        <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>
                    <div class="bg-zinc-50 border border-zinc-200 rounded-2xl rounded-tl-sm px-4 py-3 shadow-sm">
                        <div class="flex items-center gap-1.5">
                            <div class="w-2 h-2 rounded-full bg-zinc-400 animate-bounce" style="animation-delay: 0ms"></div>
                            <div class="w-2 h-2 rounded-full bg-zinc-400 animate-bounce" style="animation-delay: 150ms"></div>
                            <div class="w-2 h-2 rounded-full bg-zinc-400 animate-bounce" style="animation-delay: 300ms"></div>
                            <span class="ml-2 text-xs text-zinc-400 font-medium">AI sedang menganalisis bisnis Anda...</span>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- ── Quick Suggestions ───────────────────────────── --}}
        @if(!$hasStarted)
            <div class="px-5 pb-3 flex-shrink-0">
                <p class="text-xs font-semibold text-zinc-400 uppercase tracking-widest mb-2.5">💡 Pertanyaan Cepat</p>
                <div class="flex flex-wrap gap-2">
                    @foreach($suggestions as $suggestion)
                        <button
                            wire:click="useSuggestion('{{ $suggestion['text'] }}')"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium border border-zinc-200 bg-white text-zinc-700 hover:border-primary/40 hover:text-primary hover:bg-primary/5 transition-all duration-150 shadow-sm"
                        >
                            <span>{{ $suggestion['icon'] }}</span>
                            {{ $suggestion['text'] }}
                        </button>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- ── Input Area ──────────────────────────────────── --}}
        <div class="p-4 border-t border-zinc-100 bg-zinc-50/50 flex-shrink-0">
            <form wire:submit.prevent="sendMessage" class="flex items-end gap-3">
                <div class="flex-1 relative">
                    <textarea
                        wire:model="input"
                        id="chat-input"
                        rows="1"
                        placeholder="Tanyakan tentang bisnis Anda..."
                        class="w-full px-4 py-3 pr-4 text-sm bg-white border border-zinc-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary resize-none transition-all duration-200 leading-relaxed"
                        style="min-height: 46px; max-height: 120px;"
                        x-data
                        @keydown.enter.prevent="if(!$event.shiftKey) { $wire.sendMessage() }"
                        @input="$el.style.height = 'auto'; $el.style.height = Math.min($el.scrollHeight, 120) + 'px'"
                    ></textarea>
                </div>

                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    id="btn-send-advisor"
                    class="flex-shrink-0 w-11 h-11 rounded-xl bg-primary hover:bg-primary-600 disabled:opacity-50 disabled:cursor-not-allowed text-white flex items-center justify-center transition-all duration-200 shadow-md shadow-primary/30 hover:shadow-lg hover:-translate-y-0.5"
                >
                    <span wire:loading.remove wire:target="sendMessage">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                    </span>
                    <span wire:loading wire:target="sendMessage">
                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </span>
                </button>
            </form>
            <p class="text-xs text-zinc-400 mt-2 text-center">
                Tekan <kbd class="px-1.5 py-0.5 rounded bg-zinc-200 text-zinc-600 font-mono text-xs">Enter</kbd> untuk kirim · <kbd class="px-1.5 py-0.5 rounded bg-zinc-200 text-zinc-600 font-mono text-xs">Shift+Enter</kbd> untuk baris baru
            </p>
        </div>

    </div>{{-- end chat panel --}}

</div>

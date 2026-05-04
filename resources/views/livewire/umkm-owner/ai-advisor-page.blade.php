<?php
/**
 * Volt Page: AI Business Advisor Chatbot
 * Route: user/ai-advisor  (name: user.ai-advisor)
 * File: resources/views/livewire/umkm-owner/ai-advisor-page.blade.php
 */

use function Livewire\Volt\{layout, state, mount};

layout('components.layouts.user.dashboard');

state([]);
mount(function () {
    // Auth & role guard via middleware
});
?>

<div class="container mx-auto px-4 py-8">
    <div class="flex gap-6 items-start">
        {{-- Sidebar --}}
        <x-user.sidebar :user="auth()->user()" />

        {{-- Main Content --}}
        <main class="flex-1 min-w-0">

            {{-- Page Header --}}
            <div class="mb-6">
                <nav class="flex items-center gap-2 text-sm text-zinc-500 mb-3" aria-label="Breadcrumb">
                    <a href="{{ route('dashboard') }}" class="hover:text-primary transition flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                        Dashboard
                    </a>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                    <span class="font-semibold text-primary flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                        AI Business Advisor
                    </span>
                </nav>

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-primary flex items-center gap-2">
                            <span>AI Business Advisor</span>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-secondary/15 text-secondary border border-secondary/20 text-xs font-bold">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                AI
                            </span>
                        </h1>
                        <p class="text-sm text-zinc-500 mt-1">Konsultasikan bisnis Anda dengan AI advisor berbasis data profil usaha Anda</p>
                    </div>

                    {{-- Info badge --}}
                    <div class="flex items-center gap-2 px-3 py-2 bg-amber-50 border border-amber-200 rounded-lg">
                        <svg class="w-4 h-4 text-amber-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-xs text-amber-700 font-medium">Mode Prototype – Data Ilustratif</span>
                    </div>
                </div>
            </div>

            {{-- AI Advisor Chat Component --}}
            <livewire:umkm-owner.ai-advisor />

        </main>
    </div>
</div>

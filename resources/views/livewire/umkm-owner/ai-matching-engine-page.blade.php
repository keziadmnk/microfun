<?php
/**
 * Volt Page: AI Matching Engine – Full Page for UMKM Owner
 * Route: user/ai-matching  (name: user.ai-matching)
 * File: resources/views/livewire/umkm-owner/ai-matching-engine-page.blade.php
 *
 * NOTE: This is the standalone Volt page; the core AI engine logic
 * lives in AiMatchingEngine.php Livewire component.
 */

use function Livewire\Volt\{state, mount};

state([]);
mount(function () {
    // Auth guard is handled by route middleware
});
?>

<x-layouts.user.dashboard title="AI Investment Matching">
    @section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="flex gap-6">
            {{-- Sidebar --}}
            <x-user.sidebar :user="auth()->user()" />

            {{-- Main Content --}}
            <main class="flex-1 min-w-0">
                {{-- Page Breadcrumb --}}
                <div class="flex items-center gap-2 text-sm text-zinc-500 mb-6">
                    <a href="{{ route('dashboard') }}" class="hover:text-primary transition">Dashboard</a>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="font-medium text-primary">AI Investment Matching</span>
                </div>

                {{-- The AI Engine Component --}}
                <livewire:umkm-owner.ai-matching-engine />
            </main>
        </div>
    </div>
    @endsection
</x-layouts.user.dashboard>

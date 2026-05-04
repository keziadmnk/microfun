<?php
/**
 * Volt Page: UMKM Recommendations (Funder)
 * Route: funder/recommendations  (name: funder.recommendations)
 * File: resources/views/livewire/funder/umkm-recommendations-page.blade.php
 *
 * FIX: Livewire Volt requires a single root HTML tag.
 * Using layout() with $slot support (no @section/@yield).
 */

use function Livewire\Volt\{layout, state, mount};

layout('components.layouts.user.dashboard');

state(['title' => 'Rekomendasi UMKM – AI Investment']);
mount(function () {
    // Route middleware handles auth & role guard
});
?>

<div class="container mx-auto px-4 py-8">
    <div class="flex gap-6 items-start">
        {{-- Sidebar --}}
        <x-user.sidebar :user="auth()->user()" />

        {{-- Main Content --}}
        <main class="flex-1 min-w-0">

            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-2 text-sm text-zinc-500 mb-6" aria-label="Breadcrumb">
                <a href="{{ route('dashboard') }}" class="hover:text-primary transition flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    Dashboard
                </a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span class="font-semibold text-primary flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5a4 4 0 100-8 4 4 0 000 8z" />
                    </svg>
                    Rekomendasi UMKM (AI)
                </span>
            </nav>

            {{-- Funder UMKM Recommendations Component --}}
            <livewire:funder.umkm-recommendations />

        </main>
    </div>
</div>

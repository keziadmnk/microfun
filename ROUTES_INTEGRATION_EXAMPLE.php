<?php

/**
 * CONTOH INTEGRASI AI MATCHING ENGINE KE ROUTES
 * 
 * File: routes/web.php
 * 
 * Tambahkan kode di bawah ke dalam User routes middleware group
 * yang sudah ada di project (role:user)
 */

// ============================================
// AI MATCHING ENGINE ROUTES (UNTUK UMKM OWNER)
// ============================================

Route::middleware(['auth', 'verified', 'role:user'])->group(function () {
    
    // ... existing UMKM routes ...

    // AI Matching Route menggunakan Volt (single-file component)
    // Path: resources/views/livewire/umkm-owner/ai-matching-engine.blade.php
    Volt::route('user/ai-matching', 'umkm-owner.ai-matching-engine')
        ->name('ai-matching');

    // Alternative: Jika ingin menggunakan controller + view
    // Route::get('user/ai-matching', [AiMatchingController::class, 'show'])->name('ai-matching');
});

// ============================================
// FUNDER RECOMMENDATIONS ROUTES
// ============================================

Route::middleware(['auth', 'verified', 'role:user'])->group(function () {
    
    // ... existing Funder routes ...

    // UMKM Recommendations untuk Funder
    // Path: resources/views/livewire/funder/umkm-recommendations.blade.php
    Volt::route('funder/recommendations', 'funder.umkm-recommendations')
        ->name('funder.recommendations');

    // Alternative: Dengan prefix route
    // Route::prefix('funder')->name('funder.')->group(function () {
    //     Volt::route('recommendations', 'funder.umkm-recommendations')->name('recommendations');
    // });
});

/**
 * CATATAN:
 * 
 * 1. Pastikan folder sudah ada:
 *    - resources/views/livewire/umkm-owner/
 *    - resources/views/livewire/funder/
 * 
 * 2. Pastikan class Livewire sudah dibuat:
 *    - app/Livewire/UmkmOwner/AiMatchingEngine.php
 *    - app/Livewire/Funder/UmkmRecommendations.php
 * 
 * 3. Setelah tambah route, jalankan:
 *    php artisan route:list | grep ai-matching
 *    php artisan route:list | grep recommendations
 * 
 * 4. Test di browser:
 *    http://localhost:8000/user/ai-matching
 *    http://localhost:8000/funder/recommendations
 * 
 * 5. Jika route tidak ter-load, clear cache:
 *    php artisan route:clear
 *    php artisan config:clear
 *    php artisan view:clear
 */

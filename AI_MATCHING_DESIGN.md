# AI Investment Matching Engine - Design & UI Structure

## 📋 Daftar Isi
1. [Alur User Flow](#alur-user-flow)
2. [UI Components](#ui-components)
3. [UMKM Owner - Halaman Utama](#umkm-owner---halaman-utama)
4. [Loading State](#loading-state)
5. [Hasil Matching - UMKM Owner](#hasil-matching---umkm-owner)
6. [Funder - Halaman Rekomendasi](#funder---halaman-rekomendasi)
7. [Contoh Kode Blade/Livewire](#contoh-kode-bladelivewire)

---

## Alur User Flow

### UMKM Owner:
```
Dashboard UMKM → Klik "Cari Funder & Mentor dengan AI" 
  → Loading ("AI sedang menganalisis usaha Anda...")
  → Tampilkan hasil (3 Funder + 3 Mentor)
  → Klik card → Buka modal "Ajukan Pendanaan/Mentoring"
```

### Funder:
```
Dashboard Funder → Section "Rekomendasi UMKM untuk Anda" 
  → Tampilkan 4-6 card UMKM dengan match score
  → Klik card → Buka modal detail atau ajukan pendanaan
```

---

## UI Components

### 1. Button "Cari Funder & Mentor dengan AI"
```
Lokasi: Dashboard UMKM, di atas list UMKM milik user
Type: Primary button dengan icon AI
Ukuran: Full width (mobile) atau 50% (desktop)
Text: "🤖 Cari Funder & Mentor dengan AI"
```

### 2. Recommendation Card
```
Layout: card-based (DaisyUI card)
Konten:
  - Header: [Avatar] [Nama] [Role Badge] [Match Score %]
  - Body: Bidang minat/keahlian, Penjelasan AI
  - Footer: Action buttons (Ajukan Pendanaan / Ajukan Mentoring)
```

### 3. AI Label / Badge
```
Styling: bg-secondary text-secondary-content, rounded
Text: "🤖 AI Recommendation" atau "✨ AI Insight"
Placement: Di atas card title atau section header
```

### 4. Match Score Indicator
```
Design: Circular percentage + progress bar
Color: Menggunakan gradient (secondary → primary)
Example: "87% Match"
```

---

## UMKM Owner - Halaman Utama

### Layout Section: "Temukan Funder & Mentor"

```
┌─────────────────────────────────────────────────┐
│                                                  │
│         🤖 CARI FUNDER & MENTOR DENGAN AI       │ (Header)
│    Gunakan AI untuk menemukan mitra investasi   │ (Subheader)
│                                                  │
│  ┌──────────────────────────────────────────┐   │
│  │  [🤖 Mulai AI Matching] [Lihat Tips]     │   │ (2 buttons)
│  └──────────────────────────────────────────┘   │
│                                                  │
└─────────────────────────────────────────────────┘
```

### Button Action:
- **Primary Button**: "🤖 Mulai AI Matching"
  - Class: `btn btn-primary w-full`
  - Trigger: Show loading state
  
- **Secondary Button**: "Lihat Tips"
  - Class: `btn btn-ghost`
  - Action: Show tooltip/modal dengan tips

---

## Loading State

### Visual:
```
┌─────────────────────────────────────────────┐
│                                              │
│             ⏳ MENGANALISIS...               │
│                                              │
│  AI sedang menganalisis data usaha Anda     │
│  dan mencari mitra terbaik...               │
│                                              │
│  [Animated spinner]                         │
│  ████░░░░░░░░░░░░░░░░░░░░░░░░░░░░ 35%     │
│                                              │
│  Estimasi waktu: ~5 detik                   │
│                                              │
└─────────────────────────────────────────────┘
```

### HTML Structure:
```html
<div class="flex flex-col items-center justify-center py-20">
  <div class="mb-6">
    <span class="loading loading-spinner loading-lg text-secondary"></span>
  </div>
  <h3 class="text-xl font-bold text-primary mb-2">AI sedang menganalisis usaha Anda...</h3>
  <p class="text-zinc-600 mb-6">Mencari funder dan mentor yang paling sesuai...</p>
  <div class="w-full max-w-md bg-base-200 rounded-full h-2">
    <div class="bg-secondary h-2 rounded-full" style="width: 35%"></div>
  </div>
  <p class="text-sm text-zinc-500 mt-2">Estimasi waktu: ~5 detik</p>
</div>
```

---

## Hasil Matching - UMKM Owner

### Layout:

```
┌────────────────────────────────────────────────────────────┐
│  ✅ Hasil Analisis AI                                      │
│  Kami menemukan 3 Funder dan 3 Mentor yang cocok!          │
└────────────────────────────────────────────────────────────┘

TAB: [FUNDER (3)] [MENTOR (3)]

┌────────────────────────────────────────────────────────────┐
│ SECTION: FUNDER RECOMMENDATIONS                            │
└────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│ 🤖 AI Recommendation                                            │
│                                                                  │
│ [Avatar] Investasi Minang Sejahtera          87% Match Score   │
│          Ahmad Hidayat (Funder)              ████████░░        │
│                                                                  │
│ Bidang Minat: F&B, Ekspor, UMKM Kuliner                        │
│                                                                  │
│ 💡 AI Insight:                                                  │
│ "Cocok karena usaha Anda di bidang kuliner dan funder ini      │
│  memiliki portfolio investasi khusus sektor F&B dengan track   │
│  record 15+ tahun."                                             │
│                                                                  │
│ [Ajukan Pendanaan] [Lihat Profil]                              │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│ 🤖 AI Recommendation                                            │
│                                                                  │
│ [Avatar] PT Minang Investment              84% Match Score     │
│          Siti Nurhaliza (Funder)           ████████░░          │
│                                                                  │
│ Bidang Minat: Startup, Fashion, Tech                           │
│                                                                  │
│ 💡 AI Insight:                                                  │
│ "Match karena fokus pada UMKM dengan potensi pertumbuhan tinggi│
│  dan lokasi di Sumatera Barat yang strategis."                 │
│                                                                  │
│ [Ajukan Pendanaan] [Lihat Profil]                              │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│ 🤖 AI Recommendation                                            │
│                                                                  │
│ [Avatar] Danabagi Indonesia                79% Match Score     │
│          Risky Pratama (Funder)            ███████░░░          │
│                                                                  │
│ Bidang Minat: Agribisnis, Kuliner, Kerajinan                   │
│                                                                  │
│ 💡 AI Insight:                                                  │
│ "Investasi mereka fokus pada produk tradisional Minangkabau    │
│  dengan nilai eksport yang tinggi."                             │
│                                                                  │
│ [Ajukan Pendanaan] [Lihat Profil]                              │
└─────────────────────────────────────────────────────────────────┘
```

### Recommendation Card Detail:

#### Header (Top section):
- Avatar circular (60px)
- Name + Role Badge: `<span class="badge badge-secondary">Funder</span>`
- Match Score: Circular progress + percentage

#### Body:
- Bidang Minat: List dengan format `"Bidang 1, Bidang 2, Bidang 3"`
- AI Insight: Justify text, warna muted

#### Footer:
- 2 buttons:
  - Primary: "Ajukan Pendanaan" / "Ajukan Mentoring"
  - Ghost: "Lihat Profil"

---

## MENTOR Recommendations (Similar Layout)

```
┌─────────────────────────────────────────────────────────────────┐
│ 🤖 AI Recommendation                                            │
│                                                                  │
│ [Avatar] Bayu Andrawati, S.E., M.M.      91% Match Score      │
│          CEO - Kuliner Export Co. (Mentor) ██████████░         │
│                                                                  │
│ Keahlian: Marketing, F&B Business, Social Media, Export        │
│                                                                  │
│ 💡 AI Insight:                                                  │
│ "Mentor dengan 15+ tahun pengalaman di bidang kuliner dan ekspor│
│  yang sesuai dengan profil bisnis Anda. Reputasi: ⭐ 4.9/5"    │
│                                                                  │
│ [Ajukan Mentoring] [Lihat Profil]                              │
└─────────────────────────────────────────────────────────────────┘
```

---

## Funder - Halaman Rekomendasi

### Layout:

```
┌────────────────────────────────────────────────────────────┐
│  💼 Rekomendasi UMKM untuk Anda                            │
│  Temukan UMKM yang menarik untuk didanai                   │
│                                                             │
│  Filter: [Semua Sektor] [Kebutuhan Dana] [Lokasi]         │
└────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│ 🤖 AI Recommendation                                            │
│                                                                  │
│ [Hero Image]                          Rendang Uni Rina    │
│                                        82% Match Score    │
│ [Card Image showing product]                                   │
│                                                                  │
│ Sektor: Kuliner                                                │
│ Kebutuhan Dana: Rp 500 juta                                    │
│ Lokasi: Solok, Sumatera Barat                                  │
│ Pemilik: Rina Sari (UMKM Owner)                               │
│                                                                  │
│ 💡 AI Insight:                                                  │
│ "UMKM kuliner dengan track record 20+ tahun. Cocok untuk      │
│  portfolio ekspor Anda karena produk berkualitas dan demand    │
│  pasar tinggi di pasar internasional."                         │
│                                                                  │
│ [Danai Sekarang] [Lihat Detail]                                │
└─────────────────────────────────────────────────────────────────┘
```

---

## Contoh Kode Blade/Livewire

### 1. Button "Cari Funder & Mentor dengan AI" (UMKM Dashboard)

```blade
<!-- File: resources/views/livewire/umkm-owner/dashboard.blade.php -->

<section class="mb-12">
    <div class="bg-gradient-to-r from-primary/5 to-secondary/5 rounded-xl p-8 border border-secondary/20">
        <!-- Header -->
        <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 rounded-lg bg-secondary/20 flex items-center justify-center text-2xl">
                🤖
            </div>
            <div>
                <h2 class="text-2xl font-bold text-primary">Cari Funder & Mentor dengan AI</h2>
                <p class="text-zinc-600 text-sm">Gunakan AI untuk menemukan mitra investasi yang paling sesuai dengan bisnis Anda</p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-3">
            <button wire:click="startAIMatching" class="btn btn-primary flex-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
                Mulai AI Matching
            </button>
            <button class="btn btn-ghost flex-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Lihat Tips
            </button>
        </div>
    </div>
</section>
```

### 2. Recommendation Card Component

```blade
<!-- File: resources/views/livewire/components/ai-recommendation-card.blade.php -->

<div class="card bg-base-100 shadow-md border border-base-300 hover:shadow-lg transition">
    <!-- AI Label -->
    <div class="absolute -top-3 left-6">
        <span class="badge badge-secondary gap-1 text-secondary-content">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5a4 4 0 100-8 4 4 0 000 8z"></path>
            </svg>
            AI Recommendation
        </span>
    </div>

    <div class="card-body pt-8">
        <!-- Header: Avatar + Name + Match Score -->
        <div class="flex items-start justify-between mb-4">
            <div class="flex items-center gap-3 flex-1">
                <div class="avatar">
                    <div class="w-12 rounded-full bg-primary/10 flex items-center justify-center">
                        <span class="text-2xl">👤</span>
                    </div>
                </div>
                <div class="flex-1">
                    <h3 class="card-title text-lg text-primary">{{ $name }}</h3>
                    <p class="text-sm text-zinc-600">{{ $organization ?? $role }}</p>
                </div>
            </div>
            
            <!-- Match Score -->
            <div class="flex flex-col items-end">
                <div class="radial-progress bg-secondary text-secondary-content" 
                     style="--value:{{ $matchScore }}; --size:3.5rem;">
                    <span class="font-bold text-sm">{{ $matchScore }}%</span>
                </div>
            </div>
        </div>

        <!-- Role Badge -->
        <div class="mb-3">
            <span class="badge badge-primary text-primary-content">{{ $type }}</span>
        </div>

        <!-- Field of Interest -->
        <div class="mb-4">
            <p class="text-xs text-zinc-500 font-semibold mb-1">Bidang Minat / Keahlian:</p>
            <p class="text-sm text-base-content">{{ implode(', ', $fields) }}</p>
        </div>

        <!-- AI Insight -->
        <div class="bg-secondary/5 border border-secondary/20 rounded-lg p-3 mb-4">
            <div class="flex items-start gap-2">
                <span class="text-xl">💡</span>
                <div>
                    <p class="text-xs font-semibold text-secondary mb-1">AI Insight:</p>
                    <p class="text-sm text-base-content leading-relaxed">{{ $insight }}</p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="card-actions justify-end gap-2">
            <button class="btn btn-sm btn-ghost">Lihat Profil</button>
            <button class="btn btn-sm btn-secondary">{{ $actionButtonText }}</button>
        </div>
    </div>
</div>
```

### 3. Results Section (Tabs)

```blade
<!-- File: resources/views/livewire/umkm-owner/ai-matching-results.blade.php -->

<section class="mb-12">
    <!-- Success Message -->
    <div class="alert alert-success mb-8">
        <svg class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <div>
            <h3 class="font-bold">Hasil Analisis AI Selesai!</h3>
            <div class="text-sm">Kami menemukan 3 Funder dan 3 Mentor yang cocok dengan profil bisnis Anda.</div>
        </div>
    </div>

    <!-- Tabs -->
    <div role="tablist" class="tabs tabs-bordered mb-8">
        <input type="radio" name="ai_match_tabs" role="tab" class="tab font-semibold" aria-label="Funder (3)" checked />
        <div role="tabpanel" class="tab-content p-0">
            <!-- Funder Cards Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Repeat recommendation card for each funder -->
                <x-livewire.components.ai-recommendation-card 
                    :name="'Investasi Minang Sejahtera'"
                    :organization="'Ahmad Hidayat'"
                    :type="'Funder'"
                    :matchScore="87"
                    :fields="['F&B', 'Ekspor', 'UMKM Kuliner']"
                    :insight="'Cocok karena usaha Anda di bidang kuliner dan funder ini memiliki portfolio investasi khusus sektor F&B dengan track record 15+ tahun.'"
                    :actionButtonText="'Ajukan Pendanaan'"
                />
            </div>
        </div>

        <input type="radio" name="ai_match_tabs" role="tab" class="tab font-semibold" aria-label="Mentor (3)" />
        <div role="tabpanel" class="tab-content p-0">
            <!-- Mentor Cards Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Repeat recommendation card for each mentor -->
                <x-livewire.components.ai-recommendation-card 
                    :name="'Bayu Andrawati, S.E., M.M.'"
                    :organization="'CEO - Kuliner Export Co.'"
                    :type="'Mentor'"
                    :matchScore="91"
                    :fields="['Marketing', 'F&B Business', 'Social Media', 'Export Management']"
                    :insight="'Mentor dengan 15+ tahun pengalaman di bidang kuliner dan ekspor yang sesuai dengan profil bisnis Anda. Reputasi: ⭐ 4.9/5'"
                    :actionButtonText="'Ajukan Mentoring'"
                />
            </div>
        </div>
    </div>
</section>
```

### 4. Funder Dashboard - UMKM Recommendations

```blade
<!-- File: resources/views/livewire/funder/umkm-recommendations.blade.php -->

<section class="mb-12">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-primary flex items-center gap-2">
                <span>💼</span> Rekomendasi UMKM untuk Anda
            </h2>
            <p class="text-zinc-600">Temukan UMKM menarik yang sesuai dengan fokus investasi Anda</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="mb-6 flex flex-wrap gap-2">
        <select class="select select-bordered select-sm">
            <option>Semua Sektor</option>
            <option>Kuliner</option>
            <option>Fashion</option>
            <option>Agribisnis</option>
        </select>
        <select class="select select-bordered select-sm">
            <option>Semua Rentang Dana</option>
            <option>&lt; Rp 500 juta</option>
            <option>Rp 500 juta - Rp 2 miliar</option>
            <option>&gt; Rp 2 miliar</option>
        </select>
    </div>

    <!-- UMKM Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- UMKM Recommendation Card 1 -->
        <div class="card bg-base-100 shadow-md border border-base-300 overflow-hidden hover:shadow-lg transition">
            <!-- AI Label -->
            <div class="absolute -top-3 left-6 z-10">
                <span class="badge badge-secondary gap-1 text-secondary-content">
                    🤖 AI Recommendation
                </span>
            </div>

            <!-- Image -->
            <figure class="relative h-40 pt-2">
                <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836" alt="Rendang" class="w-full h-full object-cover">
                <!-- Match Score Badge -->
                <div class="absolute top-4 right-4">
                    <div class="radial-progress bg-secondary text-secondary-content" 
                         style="--value:82; --size:3rem;">
                        <span class="font-bold text-xs">82%</span>
                    </div>
                </div>
            </figure>

            <div class="card-body">
                <h3 class="card-title text-primary">Rendang Uni Rina</h3>
                
                <!-- Details -->
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-zinc-600">Sektor:</span>
                        <span class="font-semibold text-base-content">Kuliner</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-600">Kebutuhan Dana:</span>
                        <span class="font-semibold text-base-content">Rp 500 juta</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-600">Lokasi:</span>
                        <span class="font-semibold text-base-content">Solok, SB</span>
                    </div>
                </div>

                <!-- AI Insight -->
                <div class="bg-secondary/5 border border-secondary/20 rounded-lg p-3 my-3">
                    <p class="text-xs font-semibold text-secondary mb-1">💡 AI Insight:</p>
                    <p class="text-xs text-base-content leading-relaxed">UMKM kuliner dengan track record 20+ tahun. Cocok untuk portfolio ekspor Anda karena produk berkualitas dan demand pasar tinggi.</p>
                </div>

                <!-- Action Buttons -->
                <div class="card-actions justify-end gap-2">
                    <button class="btn btn-sm btn-ghost">Lihat Detail</button>
                    <button class="btn btn-sm btn-secondary">Danai Sekarang</button>
                </div>
            </div>
        </div>

        <!-- Repeat for more UMKM cards -->
    </div>
</section>
```

---

## Data Statis untuk Testing

### Funder Recommendations (untuk UMKM Owner)

```json
[
  {
    "id": 1,
    "name": "Investasi Minang Sejahtera",
    "funderName": "Ahmad Hidayat",
    "type": "Funder",
    "fields": ["F&B", "Ekspor", "UMKM Kuliner"],
    "matchScore": 87,
    "insight": "Cocok karena usaha Anda di bidang kuliner dan funder ini memiliki portfolio investasi khusus sektor F&B dengan track record 15+ tahun.",
    "actionButton": "Ajukan Pendanaan"
  },
  {
    "id": 2,
    "name": "PT Minang Investment",
    "funderName": "Siti Nurhaliza",
    "type": "Funder",
    "fields": ["Startup", "Fashion", "Tech"],
    "matchScore": 84,
    "insight": "Match karena fokus pada UMKM dengan potensi pertumbuhan tinggi dan lokasi di Sumatera Barat yang strategis.",
    "actionButton": "Ajukan Pendanaan"
  },
  {
    "id": 3,
    "name": "Danabagi Indonesia",
    "funderName": "Risky Pratama",
    "type": "Funder",
    "fields": ["Agribisnis", "Kuliner", "Kerajinan"],
    "matchScore": 79,
    "insight": "Investasi mereka fokus pada produk tradisional Minangkabau dengan nilai eksport yang tinggi.",
    "actionButton": "Ajukan Pendanaan"
  }
]
```

### Mentor Recommendations (untuk UMKM Owner)

```json
[
  {
    "id": 1,
    "name": "Bayu Andrawati, S.E., M.M.",
    "organization": "CEO - Kuliner Export Co.",
    "type": "Mentor",
    "fields": ["Marketing", "F&B Business", "Social Media", "Export Management"],
    "matchScore": 91,
    "rating": 4.9,
    "experience": "15+ tahun",
    "insight": "Mentor dengan 15+ tahun pengalaman di bidang kuliner dan ekspor yang sesuai dengan profil bisnis Anda. Reputasi: ⭐ 4.9/5",
    "actionButton": "Ajukan Mentoring"
  }
]
```

### UMKM Recommendations (untuk Funder)

```json
[
  {
    "id": 1,
    "name": "Rendang Uni Rina",
    "sector": "Kuliner",
    "fundingNeeded": "Rp 500 juta",
    "location": "Solok, Sumatera Barat",
    "owner": "Rina Sari",
    "matchScore": 82,
    "insight": "UMKM kuliner dengan track record 20+ tahun. Cocok untuk portfolio ekspor Anda karena produk berkualitas dan demand pasar tinggi.",
    "image": "https://images.unsplash.com/photo-1504674900247-0877df9cc836"
  }
]
```

---

## Warna & Typography Guide

### AI Section Styling:
- **Background**: `bg-gradient-to-r from-primary/5 to-secondary/5`
- **Border**: `border border-secondary/20`
- **Label Badge**: `badge badge-secondary`
- **Insight Box**: `bg-secondary/5 border border-secondary/20`

### Match Score Color:
- **Progress**: `radial-progress bg-secondary text-secondary-content`
- **Text**: `text-secondary font-bold`

### Button Styling:
- **Primary CTA**: `btn btn-primary` (Ajukan Pendanaan, Danai Sekarang, Mulai AI Matching)
- **Secondary Info**: `btn btn-ghost` (Lihat Tips, Lihat Profil, Lihat Detail)

---

## Responsive Breakpoints

- **Mobile**: Cards full-width, single column
- **Tablet** (md): 2 cards per row
- **Desktop** (lg): 2-3 cards per row depending on context

---

## Next Steps (Implementasi)

1. Create Livewire Component: `AiMatchingEngine`
2. Create Blade Component: `AiRecommendationCard`
3. Add Routes: `/ai-matching`, `/ai-matching-results`
4. Add Database Models: `AiMatchingSession`, `MatchingLog` (optional)
5. Add API endpoint for AI matching logic
6. Integrate with Funder & UMKM Owner dashboards

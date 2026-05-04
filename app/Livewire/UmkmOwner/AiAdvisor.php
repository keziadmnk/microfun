<?php

declare(strict_types=1);

namespace App\Livewire\UmkmOwner;

use Livewire\Component;

class AiAdvisor extends Component
{
    // Chat state
    public array  $messages      = [];
    public string $input         = '';
    public bool   $isTyping      = false;
    public bool   $hasStarted    = false;

    // Business context (static prototype data)
    public array $businessContext = [
        'name'        => 'Keripik Balado Uni Kezi',
        'sector'      => 'Makanan & Minuman (F&B)',
        'monthly_revenue' => 'Rp 5.200.000',
        'main_problem'    => 'Pemasaran & Jangkauan Pasar',
        'employee_count'  => '3 karyawan',
        'established'     => '2021',
    ];

    // Quick suggestion prompts
    public array $suggestions = [
        ['icon' => '📈', 'text' => 'Cara meningkatkan penjualan?'],
        ['icon' => '💰', 'text' => 'Strategi harga produk'],
        ['icon' => '🗺️', 'text' => 'Ekspansi ke pasar baru'],
        ['icon' => '✂️', 'text' => 'Mengurangi biaya operasional'],
        ['icon' => '📱', 'text' => 'Pemasaran digital untuk UMKM'],
        ['icon' => '🤝', 'text' => 'Cara mendapatkan investor'],
    ];

    public function mount(): void
    {
        // Welcome message dari AI
        $this->messages = [
            [
                'role'      => 'ai',
                'content'   => $this->buildWelcomeMessage(),
                'type'      => 'welcome',
                'timestamp' => now()->format('H:i'),
            ],
        ];
    }

    /**
     * Kirim pesan user dan generate respon AI
     */
    public function sendMessage(): void
    {
        $message = trim($this->input);
        if (empty($message)) {
            return;
        }

        $this->hasStarted = true;
        $this->input = '';

        // Tambah pesan user
        $this->messages[] = [
            'role'      => 'user',
            'content'   => $message,
            'type'      => 'text',
            'timestamp' => now()->format('H:i'),
        ];

        // Simulate AI typing delay via JS dispatch
        $this->isTyping = true;
        $this->dispatch('ai-typing-start');

        // Generate AI response (static prototype)
        $response = $this->generateAIResponse($message);

        $this->isTyping = false;
        $this->messages[] = [
            'role'      => 'ai',
            'content'   => $response['content'],
            'type'      => $response['type'],
            'analysis'  => $response['analysis']  ?? null,
            'steps'     => $response['steps']      ?? null,
            'timestamp' => now()->format('H:i'),
        ];

        $this->dispatch('message-sent');
    }

    /**
     * Gunakan quick suggestion
     */
    public function useSuggestion(string $text): void
    {
        $this->input = $text;
        $this->sendMessage();
    }

    /**
     * Reset conversation
     */
    public function resetChat(): void
    {
        $this->hasStarted = false;
        $this->isTyping   = false;
        $this->input      = '';
        $this->mount();
    }

    public function render()
    {
        return view('livewire.umkm-owner.ai-advisor');
    }

    // ─────────────────────────────────────────────────────────
    //  Private helpers
    // ─────────────────────────────────────────────────────────

    private function buildWelcomeMessage(): string
    {
        $name = $this->businessContext['name'];
        $sector = $this->businessContext['sector'];
        return "Selamat datang! Saya **AI Business Advisor** Anda. Saya telah menganalisis profil bisnis **{$name}** di sektor {$sector}. Silakan ajukan pertanyaan tentang strategi bisnis, pemasaran, atau tantangan yang sedang Anda hadapi.";
    }

    private function generateAIResponse(string $message): array
    {
        $lower = mb_strtolower($message);
        $biz   = $this->businessContext;

        // ── Penjualan ─────────────────────────────────────────
        if (str_contains_any($lower, ['penjualan', 'jualan', 'omzet', 'pendapatan'])) {
            return [
                'type'     => 'structured',
                'content'  => "Berdasarkan data usaha **{$biz['name']}** dengan omzet {$biz['monthly_revenue']}/bulan, bisnis Anda memiliki potensi pertumbuhan signifikan.",
                'analysis' => "Omzet saat ini berada di kisaran rata-rata UMKM F&B skala kecil. Dengan optimasi yang tepat, target 2-3× lipat dalam 6 bulan sangat realistis.",
                'steps'    => [
                    'Aktifkan penjualan di GoFood & ShopeeFood untuk menjangkau pelanggan baru',
                    'Buat paket bundling produk untuk meningkatkan nilai rata-rata transaksi',
                    'Gunakan WhatsApp Business dengan katalog produk dan auto-reply',
                    'Targetkan reseller lokal dengan margin 15-20% untuk memperluas distribusi',
                ],
            ];
        }

        // ── Harga ─────────────────────────────────────────────
        if (str_contains_any($lower, ['harga', 'pricing', 'tarif', 'modal', 'margin'])) {
            return [
                'type'     => 'structured',
                'content'  => "Strategi penetapan harga adalah faktor kritis dalam profitabilitas bisnis kuliner seperti **{$biz['name']}**.",
                'analysis' => "Kesalahan umum UMKM F&B adalah menetapkan harga terlalu rendah. Pastikan harga mencakup biaya bahan (40%), operasional (20%), dan menyisakan margin laba minimal 30-40%.",
                'steps'    => [
                    'Hitung HPP (Harga Pokok Produksi) secara akurat termasuk listrik, gas, dan tenaga kerja',
                    'Bandingkan harga kompetitor di platform online sebelum menetapkan harga final',
                    'Terapkan psychological pricing (Rp 19.900 vs Rp 20.000) untuk persepsi nilai lebih baik',
                    'Buat tier produk: Regular, Premium, dan Gift Box untuk menjangkau segmen berbeda',
                ],
            ];
        }

        // ── Ekspansi ──────────────────────────────────────────
        if (str_contains_any($lower, ['ekspansi', 'pasar baru', 'cabang', 'franchise', 'distribusi'])) {
            return [
                'type'     => 'structured',
                'content'  => "Ekspansi adalah langkah strategis yang perlu dipersiapkan matang untuk **{$biz['name']}** sebelum dieksekusi.",
                'analysis' => "Dengan {$biz['employee_count']} dan omzet {$biz['monthly_revenue']}, Anda sudah berada di titik yang tepat untuk mulai memikirkan skalabilitas. Fokuskan ekspansi secara bertahap.",
                'steps'    => [
                    'Dokumentasikan SOP produksi secara detail agar mudah direplikasi',
                    'Uji pasar online (Tokopedia, Shopee) sebelum membuka toko fisik di lokasi baru',
                    'Pertimbangkan sistem konsinyasi di minimarket atau supermarket lokal',
                    'Daftarkan produk ke program UMKM Kemenkop untuk akses ke pasar ekspor',
                ],
            ];
        }

        // ── Biaya ─────────────────────────────────────────────
        if (str_contains_any($lower, ['biaya', 'cost', 'hemat', 'efisiensi', 'pengeluaran'])) {
            return [
                'type'     => 'structured',
                'content'  => "Efisiensi biaya adalah kunci profitabilitas jangka panjang. Saya mengidentifikasi beberapa area potensial penghematan untuk usaha Anda.",
                'analysis' => "Rata-rata UMKM F&B mengalokasikan 55-65% revenue untuk biaya operasional. Mengoptimalkan ini bahkan 10% bisa secara signifikan meningkatkan laba bersih.",
                'steps'    => [
                    'Beli bahan baku dalam jumlah lebih besar langsung dari supplier untuk mendapat diskon volume',
                    'Manfaatkan waktu off-peak untuk produksi batch guna menghemat energi',
                    'Gunakan aplikasi free seperti BukuWarung atau BukuKas untuk tracking keuangan otomatis',
                    'Pertimbangkan co-production dengan UMKM lain untuk berbagi biaya operasional',
                ],
            ];
        }

        // ── Digital Marketing ─────────────────────────────────
        if (str_contains_any($lower, ['digital', 'sosmed', 'instagram', 'tiktok', 'online', 'marketing', 'pemasaran'])) {
            return [
                'type'     => 'structured',
                'content'  => "Pemasaran digital adalah investasi terbaik untuk UMKM seperti **{$biz['name']}** dengan anggaran terbatas namun dampak yang besar.",
                'analysis' => "Bisnis F&B sangat bergantung pada visual dan ulasan. Platform Instagram dan TikTok adalah yang paling efektif untuk kategori makanan dengan konten yang konsisten.",
                'steps'    => [
                    'Buat konten video proses pembuatan produk (behind-the-scenes) di TikTok & Reels',
                    'Konsisten posting minimal 3× seminggu di jam peak (11.00-13.00 & 19.00-21.00)',
                    'Kirim sample produk ke micro-influencer kuliner lokal (1k-10k followers)',
                    'Manfaatkan fitur Google Business Profile agar mudah ditemukan di Google Maps',
                ],
            ];
        }

        // ── Investor/Funding ──────────────────────────────────
        if (str_contains_any($lower, ['investor', 'modal', 'pendanaan', 'funding', 'pinjaman', 'kredit'])) {
            return [
                'type'     => 'structured',
                'content'  => "Mendapatkan pendanaan eksternal membutuhkan persiapan yang matang. Berikut strategi yang relevan untuk **{$biz['name']}**.",
                'analysis' => "Platform Microvest menghubungkan Anda langsung dengan investor yang tertarik pada sektor F&B. Siapkan laporan keuangan minimal 3 bulan terakhir dan business plan sederhana.",
                'steps'    => [
                    'Lengkapi profil UMKM Anda di Microvest dengan foto produk dan cerita bisnis yang menarik',
                    'Buat proposal pendanaan dengan rincian penggunaan dana dan proyeksi return investor',
                    'Daftarkan ke KUR (Kredit Usaha Rakyat) BRI/BNI dengan bunga 3-6% per tahun',
                    'Ikuti program inkubator bisnis LPDB-KUMKM untuk akses pendanaan non-bank',
                ],
            ];
        }

        // ── Default fallback ──────────────────────────────────
        return [
            'type'     => 'structured',
            'content'  => "Pertanyaan yang bagus! Berdasarkan profil **{$biz['name']}** di sektor {$biz['sector']}, berikut rekomendasi strategis saya.",
            'analysis' => "Setiap keputusan bisnis perlu didasarkan pada data. Dengan omzet {$biz['monthly_revenue']}/bulan dan {$biz['employee_count']}, fokus utama Anda sebaiknya pada konsistensi kualitas dan jangkauan pasar.",
            'steps'    => [
                'Evaluasi kinerja bulanan dengan metrik: omzet, jumlah transaksi, dan kepuasan pelanggan',
                'Identifikasi produk terlaris dan fokuskan sumber daya pada pengembangan lini tersebut',
                'Bangun database pelanggan setia dan program loyalitas sederhana',
                'Konsultasikan rencana bisnis 6 bulan ke depan dengan mentor berpengalaman di platform ini',
            ],
        ];
    }
}

// Helper function: str_contains_any
if (!function_exists('str_contains_any')) {
    function str_contains_any(string $haystack, array $needles): bool
    {
        foreach ($needles as $needle) {
            if (str_contains($haystack, $needle)) return true;
        }
        return false;
    }
}

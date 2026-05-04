<?php

declare(strict_types=1);

namespace App\Livewire\UmkmOwner;

use Livewire\Component;
use Livewire\Attributes\On;

class AiMatchingEngine extends Component
{
    // State management
    public bool $showMatching = false;
    public bool $isLoading = false;
    public int $loadingProgress = 0;
    public bool $showResults = false;
    public string $activeTab = 'funder';

    // Mounted hook
    public function mount(): void
    {
        $this->showMatching = false;
        $this->isLoading = false;
        $this->showResults = false;
        $this->loadingProgress = 0;
    }

    /**
     * Start AI Matching Process – simulated progress via polling
     */
    public function startAIMatching(): void
    {
        $this->showMatching = true;
        $this->isLoading = true;
        $this->showResults = false;
        $this->loadingProgress = 0;

        // Simulate incremental progress (blocking for prototype)
        foreach ([20, 40, 60, 80, 100] as $step) {
            $this->loadingProgress = $step;
            usleep(600000); // 0.6s each step = ~3s total
        }

        // Complete
        $this->isLoading = false;
        $this->showResults = true;
        $this->dispatch('aiMatching:completed');
    }

    /**
     * Switch between Funder and Mentor result tabs
     */
    public function switchTab(string $tab): void
    {
        $this->activeTab = in_array($tab, ['funder', 'mentor']) ? $tab : 'funder';
    }

    /**
     * Reset back to initial state
     */
    public function resetMatching(): void
    {
        $this->showMatching = false;
        $this->isLoading = false;
        $this->showResults = false;
        $this->loadingProgress = 0;
        $this->activeTab = 'funder';
    }

    public function render()
    {
        return view('livewire.umkm-owner.ai-matching-engine', [
            'funders' => $this->getFundersData(),
            'mentors' => $this->getMentorsData(),
        ]);
    }

    /**
     * Get static funder recommendation data (prototype data)
     */
    private function getFundersData(): array
    {
        return [
            [
                'id'           => 1,
                'name'         => 'Investasi Minang Sejahtera',
                'organization' => 'Ahmad Hidayat',
                'type'         => 'Funder',
                'fields'       => ['F&B', 'Ekspor', 'UMKM Kuliner'],
                'matchScore'   => 87,
                'insight'      => 'Cocok karena usaha Anda di bidang kuliner dan funder ini memiliki portfolio investasi khusus sektor F&B dengan track record 15+ tahun. Fokus pada produk dengan potensi ekspor tinggi.',
                'actionButton' => 'Ajukan Pendanaan',
            ],
            [
                'id'           => 2,
                'name'         => 'PT Minang Investment',
                'organization' => 'Siti Nurhaliza',
                'type'         => 'Funder',
                'fields'       => ['Startup', 'Fashion', 'Tech'],
                'matchScore'   => 84,
                'insight'      => 'Match karena fokus pada UMKM dengan potensi pertumbuhan tinggi dan lokasi di Sumatera Barat yang strategis untuk pengembangan ekspor ke pasar ASEAN.',
                'actionButton' => 'Ajukan Pendanaan',
            ],
            [
                'id'           => 3,
                'name'         => 'Danabagi Indonesia',
                'organization' => 'Risky Pratama',
                'type'         => 'Funder',
                'fields'       => ['Agribisnis', 'Kuliner', 'Kerajinan'],
                'matchScore'   => 79,
                'insight'      => 'Investasi mereka fokus pada produk tradisional Minangkabau dengan nilai ekspor tinggi. Aktif bermitra dengan brand internasional sejak 2018.',
                'actionButton' => 'Ajukan Pendanaan',
            ],
        ];
    }

    /**
     * Get static mentor recommendation data (prototype data)
     */
    private function getMentorsData(): array
    {
        return [
            [
                'id'           => 1,
                'name'         => 'Bayu Andrawati, S.E., M.M.',
                'organization' => 'CEO – Kuliner Export Co.',
                'type'         => 'Mentor',
                'fields'       => ['Marketing', 'F&B Business', 'Social Media', 'Export Management'],
                'matchScore'   => 91,
                'insight'      => 'Mentor dengan 15+ tahun pengalaman di bidang kuliner dan ekspor yang sesuai dengan profil bisnis Anda. Rating: ⭐ 4.9/5 dari 340 mentee aktif.',
                'actionButton' => 'Ajukan Mentoring',
            ],
            [
                'id'           => 2,
                'name'         => 'Rini Kusuma, S.T.',
                'organization' => 'Founder – Biz Growth Academy',
                'type'         => 'Mentor',
                'fields'       => ['Digital Marketing', 'E-Commerce', 'Social Selling'],
                'matchScore'   => 88,
                'insight'      => 'Spesialis transformasi digital untuk UMKM kuliner. Telah membimbing 120+ UMKM mencapai omnichannel sales yang sukses di marketplace nasional.',
                'actionButton' => 'Ajukan Mentoring',
            ],
            [
                'id'           => 3,
                'name'         => 'Hendra Wijaya, M.B.A.',
                'organization' => 'Business Consultant – Minang Partners',
                'type'         => 'Mentor',
                'fields'       => ['Business Strategy', 'Financing', 'Expansion'],
                'matchScore'   => 85,
                'insight'      => 'Konsultan bisnis berpengalaman membantu UMKM kuliner berkembang dari skala lokal ke nasional hingga ekspor internasional dengan metodologi terstruktur.',
                'actionButton' => 'Ajukan Mentoring',
            ],
        ];
    }
}

<?php

declare(strict_types=1);

namespace App\Livewire\Funder;

use Livewire\Component;

class UmkmRecommendations extends Component
{
    public string $filterSector = 'all';
    public string $filterFunding = 'all';
    public string $sortBy = 'match';

    public function render()
    {
        return view('livewire.funder.umkm-recommendations', [
            'umkms' => $this->getFilteredUmkmData(),
        ]);
    }

    /**
     * Reset all filters to defaults
     */
    public function resetFilters(): void
    {
        $this->filterSector = 'all';
        $this->filterFunding = 'all';
        $this->sortBy = 'match';
    }

    /**
     * Get filtered & sorted UMKM data
     */
    private function getFilteredUmkmData(): array
    {
        $data = $this->getUmkmData();

        // Filter by sector
        if ($this->filterSector !== 'all') {
            $data = array_filter($data, fn($u) => strtolower($u['sector']) === $this->filterSector);
        }

        // Filter by funding range
        if ($this->filterFunding !== 'all') {
            $data = array_filter($data, function ($u) {
                $val = $u['fundingNeededValue'];
                return match ($this->filterFunding) {
                    'small'  => $val < 500_000_000,
                    'medium' => $val >= 500_000_000 && $val <= 2_000_000_000,
                    'large'  => $val > 2_000_000_000,
                    default  => true,
                };
            });
        }

        // Sort
        usort($data, function ($a, $b) {
            return match ($this->sortBy) {
                'funding_asc'  => $a['fundingNeededValue'] <=> $b['fundingNeededValue'],
                'funding_desc' => $b['fundingNeededValue'] <=> $a['fundingNeededValue'],
                default        => $b['matchScore'] <=> $a['matchScore'], // match (default)
            };
        });

        return array_values($data);
    }

    /**
     * Static UMKM recommendation data for Funder (prototype)
     */
    private function getUmkmData(): array
    {
        return [
            [
                'id'                 => 1,
                'name'               => 'Rendang Uni Rina',
                'sector'             => 'Kuliner',
                'fundingNeeded'      => 'Rp 500 juta',
                'fundingNeededValue' => 500_000_000,
                'location'           => 'Solok, Sumatera Barat',
                'owner'              => 'Rina Sari',
                'matchScore'         => 82,
                'insight'            => 'UMKM kuliner dengan track record 20+ tahun. Cocok untuk portfolio ekspor Anda karena produk berkualitas tinggi dengan demand pasar internasional yang besar.',
                'image'              => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=900&auto=format&fit=crop&q=60',
            ],
            [
                'id'                 => 2,
                'name'               => 'Kain Songket Premium',
                'sector'             => 'Fashion',
                'fundingNeeded'      => 'Rp 300 juta',
                'fundingNeededValue' => 300_000_000,
                'location'           => 'Padang, Sumatera Barat',
                'owner'              => 'Sari Wulandari',
                'matchScore'         => 78,
                'insight'            => 'Pengrajin songket dengan desain inovatif dan pasar ekspor ke Asia Tenggara. Margin keuntungan menarik dengan branding premium yang sudah terbentuk.',
                'image'              => 'https://images.unsplash.com/photo-1508762590141-7e46071b0200?w=900&auto=format&fit=crop&q=60',
            ],
            [
                'id'                 => 3,
                'name'               => 'Jamur Tiram Organik',
                'sector'             => 'Agribisnis',
                'fundingNeeded'      => 'Rp 1,2 miliar',
                'fundingNeededValue' => 1_200_000_000,
                'location'           => 'Bukittinggi, Sumatera Barat',
                'owner'              => 'Irfan Harahap',
                'matchScore'         => 85,
                'insight'            => 'Agritech yang menggunakan teknologi modern untuk produksi jamur organik. Sudah memiliki sertifikasi internasional dan kontrak dengan distributor nasional besar.',
                'image'              => 'https://images.unsplash.com/photo-1557804506-669714d2e9d8?w=900&auto=format&fit=crop&q=60',
            ],
            [
                'id'                 => 4,
                'name'               => 'Teh Gayo Premium',
                'sector'             => 'Agribisnis',
                'fundingNeeded'      => 'Rp 800 juta',
                'fundingNeededValue' => 800_000_000,
                'location'           => 'Bener Meriah, Aceh',
                'owner'              => 'Ramli Ismail',
                'matchScore'         => 80,
                'insight'            => 'Produsen teh specialty dengan penghargaan internasional. Sedang ekspansi ke pasar Asia Tenggara & Eropa. Proyeksi ROI 40% dalam 2 tahun pertama.',
                'image'              => 'https://images.unsplash.com/photo-1597318879219-eef1bc5cd08c?w=900&auto=format&fit=crop&q=60',
            ],
            [
                'id'                 => 5,
                'name'               => 'Kerajinan Rotan Anyaman',
                'sector'             => 'Kerajinan',
                'fundingNeeded'      => 'Rp 400 juta',
                'fundingNeededValue' => 400_000_000,
                'location'           => 'Medan, Sumatra Utara',
                'owner'              => 'Budi Santoso',
                'matchScore'         => 76,
                'insight'            => 'Pengrajin rotan dengan desain kontemporer yang diminati pasar global. Potensi pertumbuhan tinggi dengan dukungan branding dan distribusi yang tepat.',
                'image'              => 'https://images.unsplash.com/photo-1533505273949-5d61351b8c45?w=900&auto=format&fit=crop&q=60',
            ],
            [
                'id'                 => 6,
                'name'               => 'Snack Tradisional Minang',
                'sector'             => 'Kuliner',
                'fundingNeeded'      => 'Rp 600 juta',
                'fundingNeededValue' => 600_000_000,
                'location'           => 'Payakumbuh, Sumatera Barat',
                'owner'              => 'Yeni Kusuma',
                'matchScore'         => 81,
                'insight'            => 'UMKM snack tradisional dengan resep keluarga yang unik dan sudah tersedia di 50+ toko retail. Butuh dana untuk ekspansi produksi dan packaging premium.',
                'image'              => 'https://images.unsplash.com/photo-1566618801313-e53d5b2db49c?w=900&auto=format&fit=crop&q=60',
            ],
        ];
    }
}

<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Symfony\Component\DomCrawler\Crawler;

class OpdScraperService
{
    /**
     * Pola pencarian kata kunci untuk indikator Setda
     */
    protected array $rules = [
        'tugas-fungsi' => [
            'keywords' => ['tugas dan fungsi', 'tupoksi', 'tugas pokok'],
            'url_hints' => ['tugas-dan-fungs', 'tupoksi'],
        ],
        'struktur-organisasi' => [
            'keywords' => ['struktur organisasi', 'bagan organisasi'],
            'url_hints' => ['struktur-organisasi', 'struktur'],
        ],
        'profil-pimpinan' => [
            'keywords' => ['profil pimpinan', 'kepala badan', 'sekretaris daerah', 'profil pejabat'],
            'url_hints' => ['profil-pimpinan', 'pimpinan'],
        ],
        'pengaduan' => [
            'keywords' => ['pengaduan', 'kontak aduan', 'wbs', 'lapor'],
            'url_hints' => ['aduan', 'pengaduan', 'kontak'],
        ],
        'faq-informasi' => [
            'keywords' => ['tata cara memperoleh informasi', 'prosedur informasi', 'faq'],
            'url_hints' => ['faq', 'permohonan-informasi'],
        ],
        'regulasi' => [
            'keywords' => ['regulasi', 'produk hukum', 'peraturan', 'download'],
            'url_hints' => ['download', 'regulasi', 'jdih'],
        ],
    ];

    /**
     * Crawl website OPD dan petakan link yang cocok
     */
    public function scanOpdWebsite(string $baseUrl): array
    {
        $baseUrl = rtrim($baseUrl, '/');
        $results = [];

        try {
            // Ambil halaman beranda
            $response = Http::timeout(15)
                ->withoutVerifying()
                ->get($baseUrl);

            if (!$response->successful()) {
                return ['error' => 'Gagal mengakses portal web OPD. Status: ' . $response->status()];
            }

            $crawler = new Crawler($response->body());

            // Telusuri seluruh tag link (<a>) di halaman
            $crawler->filter('a')->each(function (Crawler $node) use (&$results, $baseUrl) {
                $text = strtolower(trim($node->text()));
                $href = trim($node->attr('href') ?? '');

                if (empty($href) || str_starts_with($href, '#') || str_starts_with($href, 'javascript:')) {
                    return;
                }

                // Normalisasi URL relatif menjadi absolut
                if (!str_starts_with($href, 'http')) {
                    $href = $baseUrl . '/' . ltrim($href, '/');
                }

                // Uji kecocokan dengan rules indikator
                foreach ($this->rules as $indicatorKey => $rule) {
                    if (isset($results[$indicatorKey])) {
                        continue; // Lewati jika sudah dapat link terbaik
                    }

                    // Cek kecocokan teks menu
                    foreach ($rule['keywords'] as $keyword) {
                        if (str_contains($text, $keyword)) {
                            $results[$indicatorKey] = [
                                'found_text' => $text,
                                'url'        => $href,
                                'matched_by' => 'keyword: ' . $keyword,
                            ];
                            return;
                        }
                    }

                    // Cek kecocokan pola URL
                    foreach ($rule['url_hints'] as $hint) {
                        if (str_contains(strtolower($href), $hint)) {
                            $results[$indicatorKey] = [
                                'found_text' => $text,
                                'url'        => $href,
                                'matched_by' => 'url_hint: ' . $hint,
                            ];
                            return;
                        }
                    }
                }
            });

        } catch (\Exception $e) {
            return ['error' => 'Terjadi kendala scraping: ' . $e->getMessage()];
        }

        return $results;
    }
}
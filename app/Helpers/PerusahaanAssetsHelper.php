<?php

use App\Models\Perusahaan;
use Illuminate\Support\Collection;

if (! function_exists('perusahaanDefaultLogoUrl')) {
    function perusahaanDefaultLogoUrl(): string
    {
        return asset('images/perusahaan/default-logo.svg');
    }
}

if (! function_exists('perusahaanDefaultBannerUrl')) {
    function perusahaanDefaultBannerUrl(): string
    {
        return asset('images/perusahaan/default-banner.svg');
    }
}

if (! function_exists('perusahaanLogoUrl')) {
    function perusahaanLogoUrl(?string $logo = null): string
    {
        if (! filled($logo)) {
            return perusahaanDefaultLogoUrl();
        }

        $relative = 'storage/images/perusahaan/logo/'.$logo;
        if (is_file(public_path($relative))) {
            return asset($relative);
        }

        return perusahaanDefaultLogoUrl();
    }
}

if (! function_exists('perusahaanBannerUrls')) {
    /**
     * @return Collection<int, string>
     */
    function perusahaanBannerUrls(?Perusahaan $perusahaan): Collection
    {
        $urls = collect();

        foreach ($perusahaan?->galeris ?? [] as $galeri) {
            if (! filled($galeri->file)) {
                continue;
            }

            $relative = 'storage/images/perusahaan/galeri/'.$galeri->file;
            if (is_file(public_path($relative))) {
                $urls->push(asset($relative));
            }
        }

        if ($urls->isEmpty()) {
            $urls->push(perusahaanDefaultBannerUrl());
        }

        return $urls;
    }
}

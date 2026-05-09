<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\File;

class DownloadPsgcData extends Command
{
    protected $signature = 'psgc:download';
    protected $description = 'Download PSGC JSON data for offline use';

    public function handle()
    {
        $baseDir = public_path('psgc');
        if (!File::exists($baseDir)) {
            File::makeDirectory($baseDir, 0755, true);
        }

        $this->info("Downloading regions...");
        $regions = Http::withoutVerifying()->get('https://psgc.gitlab.io/api/regions')->json();
        File::put("$baseDir/regions.json", json_encode($regions));

        $this->info("Downloading provinces...");
        $provinces = Http::withoutVerifying()->get('https://psgc.gitlab.io/api/provinces')->json();
        File::put("$baseDir/provinces.json", json_encode($provinces));

        $this->info("Downloading cities/municipalities...");
        $cities = Http::withoutVerifying()->get('https://psgc.gitlab.io/api/cities-municipalities')->json();
        File::put("$baseDir/cities.json", json_encode($cities));

        $this->info("Downloading barangays... (This might take a while)");
        $barangays = Http::withoutVerifying()->get('https://psgc.gitlab.io/api/barangays')->json();
        File::put("$baseDir/barangays.json", json_encode($barangays));

        $this->info("Done! PSGC data is now saved locally in public/psgc");
    }
}

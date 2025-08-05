<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class FetchSponsorList extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fetch-sponsor-list';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch the latest sponsor list from the UK government website and save it as a CSV file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Scrape the following webpage for a CSV
        $url = 'https://www.gov.uk/government/publications/register-of-licensed-sponsors-workers';
        $response = Http::get($url);

        if (!$response->successful()) {
            $this->error('Failed to fetch the webpage.');
            return;
        }

        $content = $response->body();

        // Use regex to find the CSV link in the HTML content
        if (!preg_match('/href="([^"]+\.csv)"/', $content, $matches)) {
            $this->error('CSV link not found in the webpage.');
            return;
        }

        // Download the CSV file
        $csvUrl = $matches[1];
        $csvResponse = Http::get($csvUrl);

        if (!$csvResponse->successful()) {
            $this->error('Failed to download the CSV file.');
            return;
        }

        // Save the CSV file to storage
        $fileName = 'sponsor_list.csv';
        Storage::disk('local')->put($fileName, $csvResponse->body());

        $this->info('Sponsor list CSV downloaded successfully.');
    }
}

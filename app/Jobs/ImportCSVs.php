<?php

namespace App\Jobs;

use App\Models\SponsorListStatus;
use Illuminate\Bus\Batch;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ImportCSVs implements ShouldQueue
{
    use Queueable;


    public function __construct()
    {
        //
    }

    public function handle(): void
    {
        $csvData = Storage::disk('local')->get('sponsor_list.csv');
        $lines = explode("\n", $csvData);
        $totalLines = count($lines);
        $chunkSize = 10000;

        $jobs = [];

        for ($i = 0; $i < $totalLines; $i += $chunkSize) {
            $start = $i;
            $end = min($i + $chunkSize - 1, $totalLines - 1); // avoid going past end of file

            $jobs[] = new ImportCSV('sponsor_list.csv', $start, $end);
        }

        DB::table('sponsors')->truncate();

        Bus::batch($jobs)->before(function (Batch $batch) {
//            Cache::put('sponsor_list_status', SponsorListStatus::IN_PROGRESS, 60 * 60 * 24); // Cache for 24 hours
        })->progress(function (Batch $batch) {
            // A single job has completed successfully...
        })->then(function (Batch $batch) {
//            Cache::put('sponsor_list_status', SponsorListStatus::COMPLETED, 60 * 60 * 24); // Cache for 24 hours
        })->catch(function (Batch $batch, Throwable $e) {
//            Cache::put('sponsor_list_status', SponsorListStatus::FAILED, 60 * 60 * 24); // Cache for 24 hours
        })->finally(function (Batch $batch) {
        })->name('Populate Sponsors Table')
            ->dispatch();
    }
}

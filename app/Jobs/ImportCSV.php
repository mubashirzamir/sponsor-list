<?php

namespace App\Jobs;

use Exception;
use Illuminate\Bus\Batchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ImportCSV implements ShouldQueue
{
    use Batchable, Queueable;

    private array $lines;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private readonly string $filePathCSV,
        private readonly int    $start,
        private readonly int    $end
    )
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if ($this->batch()->cancelled()) {
            // Determine if the batch has been cancelled...
            return;
        }

        Log::info($this->job->getJobId() . ' - Importing sponsors from lines ' . $this->start . ' to ' . $this->end);

        $csvData = Storage::disk('local')->get($this->filePathCSV);
        $this->lines = explode("\n", $csvData);
        $this->lines = array_slice($this->lines, $this->start, $this->end - $this->start + 1);

        $sponsors = [];

        foreach ($this->lines as $line) {
            $fields = str_getcsv($line);

            if (trim($fields[0]) === '') {
                // Skip empty lines or lines without an organization name
                continue;
            }

            $sponsors[] = [
                'organization' => $fields[0],
                'town_or_city' => $fields[1] ?? null,
                'type_or_rating' => $fields[2] ?? null,
                'route' => $fields[3] ?? null,
            ];
        }

        if (count($sponsors) > 0) {
            DB::transaction(function () use ($sponsors) {
                try {
                    /**
                     * Chunking the insert to avoid the error:
                     * SQLSTATE[HY000]: General error: 1390 Prepared statement contains too many placeholders
                     */
                    foreach (array_chunk($sponsors, 1000) as $chunk) {
                        DB::table('sponsors')->insert($chunk);
                    }

                    Log::info($this->job->getJobId() . ' - Imported ' . count($sponsors) . ' sponsors from lines ' . $this->start . ' to ' . $this->end);
                } catch (Exception $e) {
                    Log::error($this->job->getJobId() . ': ' . $e->getMessage());
                }
            });
        } else {
            Log::error($this->job->getJobId() . ' - No sponsors found in lines ' . $this->start . ' to ' . $this->end);
        }
    }
}

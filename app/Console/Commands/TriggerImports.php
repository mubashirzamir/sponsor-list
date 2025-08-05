<?php

namespace App\Console\Commands;

use App\Jobs\ImportCSVs;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class TriggerImports extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:trigger-imports';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Trigger the import of CSV files into the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Triggering imports...');

        // Trigger the import job
        ImportCSVs::dispatch();

        $this->info('Imports triggered successfully.');
    }
}

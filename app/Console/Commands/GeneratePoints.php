<?php

namespace App\Console\Commands;

use App\Models\Report\MDomain;
use App\Services\CmsSekolahService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class GeneratePoints extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:point-cms {date?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate all point cms';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        Log::channel('pointcms')->info('===== STARTING GENERATE POINT =====');
        $date = $this->argument('date');

        $methods = [
            function () use ($date) {
                CmsSekolahService::generateContentPoint($date);
            },
            function () use ($date) {
                CmsSekolahService::generateViewPoint($date);
            },
            function () use ($date) {
                CmsSekolahService::generateLikePoint($date);
            },
            function () use ($date) {
                CmsSekolahService::generateDislikePoint($date);
            },
            function () use ($date) {
                CmsSekolahService::generateCommentPoint($date);
            }
        ];

        $this->output->title('Generate Point CMS');

        $bar = $this->output->createProgressBar(count($methods));
        $bar->start();
        foreach ($methods as $method) {
            $method();
            $bar->advance();
        }
        $bar->finish();

        Log::channel('pointcms')->info('===== FINISHED GENERATE POINT =====');

        return 0;
    }
}

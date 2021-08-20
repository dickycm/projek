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
    protected $signature = 'generate:point-cms {date? : date (ex: 2021-08-17)} {--type=point : content, view, like, dislike, comment}';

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
        $type = $this->option('type');

        $methods = [
            'content' => function () use ($date) {
                CmsSekolahService::generateContentPoint($date);
            },
            'view' => function () use ($date) {
                CmsSekolahService::generateViewPoint($date);
            },
            'like' => function () use ($date) {
                CmsSekolahService::generateLikePoint($date);
            },
            'dislike' => function () use ($date) {
                CmsSekolahService::generateDislikePoint($date);
            },
            'comment' => function () use ($date) {
                CmsSekolahService::generateCommentPoint($date);
            }
        ];

        $this->output->title('Generate Point CMS');

        if ($type != 'point') {
            $barCount = 1;
        } else {
            $barCount =  count($methods);
        }

        $bar = $this->output->createProgressBar($barCount);
        $bar->start();

        if ($type != 'point') {
            $methods[$type]();
            $bar->advance();
        } else {
            foreach ($methods as $key => $method) {
                $method();
                $bar->advance();
            }
        }

        $bar->finish();

        Log::channel('pointcms')->info('===== FINISHED GENERATE POINT =====');

        return 0;
    }
}

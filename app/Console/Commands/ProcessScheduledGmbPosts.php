<?php

namespace App\Console\Commands;

use App\Http\Controllers\Administrator\GmbPostController;
use Illuminate\Console\Command;

class ProcessScheduledGmbPosts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gmb:process-scheduled-posts
                            {--post= : Process only a specific scheduled Post ID}
                            {--batch=10 : Maximum number of target places to process per run}
                            {--max-seconds=25 : Maximum execution time budget in seconds per run}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process queued/scheduled GMB bulk posts in safe batches to avoid web request timeouts.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $postId = $this->option('post') ? (int) $this->option('post') : null;
        $batchSize = max(1, (int) $this->option('batch'));
        $maxSeconds = max(5, (int) $this->option('max-seconds'));

        /** @var GmbPostController $controller */
        $controller = app(GmbPostController::class);
        $result = $controller->processScheduledPosts($batchSize, $maxSeconds, $postId);

        if (!empty($result['locked'])) {
            $this->info($result['message'] ?? 'Another scheduled batch is currently running.');
            return self::SUCCESS;
        }

        $this->info(sprintf(
            'Processed %d place(s) (%d synced to Google, %d errors). Remaining scheduled posts: %d (remaining places: %d).',
            $result['processed'] ?? 0,
            $result['google_synced'] ?? 0,
            $result['failed'] ?? 0,
            $result['remaining_posts'] ?? 0,
            $result['remaining_places'] ?? 0
        ));

        return self::SUCCESS;
    }
}

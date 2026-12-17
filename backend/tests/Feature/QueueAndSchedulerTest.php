<?php

namespace Tests\Feature;

use App\Jobs\PruneExpiredTokensJob;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class QueueAndSchedulerTest extends TestCase
{
    public function test_scheduler_defines_pruning_tasks_and_worker_services_exist(): void
    {
        $exitCode = Artisan::call('schedule:list');
        $this->assertSame(0, $exitCode);

        $output = Artisan::output();
        $this->assertStringContainsString('sanctum:prune-expired', $output);
        $this->assertStringContainsString('queue:prune-failed', $output);

        $root = dirname(__DIR__, 3);
        foreach (['compose.yaml', 'compose.prod.yaml'] as $file) {
            $compose = file_get_contents("{$root}/{$file}");
            $this->assertIsString($compose);
            $this->assertStringContainsString('worker:', $compose);
            $this->assertStringContainsString('scheduler:', $compose);
            $this->assertStringContainsString('queue:work', $compose);
            $this->assertStringContainsString('schedule:work', $compose);
        }
    }

    public function test_prune_job_implements_should_be_unique_and_can_be_faked(): void
    {
        Queue::fake();

        $job = new PruneExpiredTokensJob();
        $this->assertInstanceOf(ShouldBeUnique::class, $job);
        $this->assertSame('prune-expired-tokens', $job->uniqueId());

        PruneExpiredTokensJob::dispatch();
        Queue::assertPushed(PruneExpiredTokensJob::class, 1);
    }
}

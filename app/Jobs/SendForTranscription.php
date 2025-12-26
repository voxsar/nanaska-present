<?php

namespace App\Jobs;

use App\Services\TranscriptionService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendForTranscription implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $filePath;
    public $attemptId;

    /**
     * Create a new job instance.
     */
    public function __construct(string $filePath, int $attemptId)
    {
        $this->filePath = $filePath;
        $this->attemptId = $attemptId;
    }

    /**
     * Execute the job.
     */
    public function handle(TranscriptionService $transcriptionService): void
    {
        Log::info('Sending file for transcription', [
            'attempt_id' => $this->attemptId,
            'file_path' => $this->filePath
        ]);

        $result = $transcriptionService->sendForTranscription($this->filePath, $this->attemptId);

        if ($result['success']) {
            Log::info('File sent for transcription successfully', [
                'attempt_id' => $this->attemptId,
                'file_path' => $this->filePath
            ]);
        } else {
            Log::error('Failed to send file for transcription', [
                'attempt_id' => $this->attemptId,
                'file_path' => $this->filePath,
                'error' => $result['error']
            ]);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('SendForTranscription job failed', [
            'attempt_id' => $this->attemptId,
            'file_path' => $this->filePath,
            'error' => $exception->getMessage()
        ]);
    }
}

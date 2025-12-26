<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Config;

class TranscriptionService
{
    protected $webhookUrl;

    public function __construct()
    {
        $this->webhookUrl = Config::get('services.transcription.upload_url', 'https://automation.nanaska.com/webhook/upload_audio_video');
    }

    /**
     * Send a file to the transcription service
     *
     * @param string $filePath The path to the file in storage
     * @param int|null $attemptId The presentation attempt ID
     * @return array Response from the webhook
     */
    public function sendForTranscription(string $filePath, ?int $attemptId = null): array
    {
        try {
            // Get the full path to the file
            $fullPath = Storage::disk('public')->path($filePath);

            if (!file_exists($fullPath)) {
                throw new \Exception("File not found: {$fullPath}");
            }

            // Build callback URL for transcription results (from config; fallback to named route)
            $callbackUrl = Config::get('services.transcription.callback_url') ?: URL::route('webhooks.transcription');

            // Send the file to the transcription service with extra fields
            $response = Http::attach(
                'file',
                file_get_contents($fullPath),
                basename($filePath)
            )->post($this->webhookUrl, [
                'attempt_id' => $attemptId,
                'callback_url' => $callbackUrl,
            ]);

            if ($response->successful()) {
                Log::info('File sent for transcription successfully', [
                    'file_path' => $filePath,
                    'attempt_id' => $attemptId,
                    'response' => $response->json()
                ]);

                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            } else {
                Log::error('Transcription service request failed', [
                    'file_path' => $filePath,
                    'attempt_id' => $attemptId,
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);

                return [
                    'success' => false,
                    'error' => 'Request failed with status: ' . $response->status()
                ];
            }
        } catch (\Exception $e) {
            Log::error('Error sending file for transcription', [
                'file_path' => $filePath,
                'attempt_id' => $attemptId,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Send multiple files for transcription
     *
     * @param array $filePaths Array of file paths
     * @return array Results for each file
     */
    public function sendMultipleForTranscription(array $filePaths): array
    {
        $results = [];

        foreach ($filePaths as $filePath) {
            $results[$filePath] = $this->sendForTranscription($filePath);
        }

        return $results;
    }
}

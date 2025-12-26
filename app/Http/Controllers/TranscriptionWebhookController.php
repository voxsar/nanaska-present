<?php

namespace App\Http\Controllers;

use App\Models\PresentationAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;

class TranscriptionWebhookController extends Controller
{
    /**
     * Handle incoming transcription results from the n8n webhook
     */
    public function handleTranscription(Request $request): JsonResponse
    {
        try {
            Log::info('Received transcription webhook', [
                'data' => $request->all()
            ]);

            // Validate the incoming request
            $validated = $request->validate([
                'attempt_id' => ['required', 'integer', 'exists:presentation_attempts,id'],
                'transcript' => ['nullable', 'string'],
                'visual_analysis' => ['nullable', 'string'],
            ]);

            // Find the presentation attempt
            $attempt = PresentationAttempt::findOrFail($validated['attempt_id']);

            // Update the attempt with transcription results
            $attempt->update([
                'transcript' => $validated['transcript'] ?? $attempt->transcript,
                'visual_analysis' => $validated['visual_analysis'] ?? $attempt->visual_analysis,
            ]);

            Log::info('Transcription updated successfully', [
                'attempt_id' => $attempt->id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Transcription updated successfully',
                'attempt_id' => $attempt->id
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Transcription webhook validation failed', [
                'errors' => $e->errors()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Error handling transcription webhook', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Internal server error',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

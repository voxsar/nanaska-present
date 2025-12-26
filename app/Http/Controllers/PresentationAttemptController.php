<?php

namespace App\Http\Controllers;

use App\Models\Presentation;
use App\Models\PresentationAttempt;
use App\Jobs\SendForTranscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class PresentationAttemptController extends Controller
{
    public function create(Presentation $presentation)
    {
        return Inertia::render('PresentationAttempts/Create', [
            'presentation' => [
                'id' => $presentation->id,
                'title' => $presentation->title,
                'description' => $presentation->description,
            ],
        ]);
    }

    public function store(Request $request, Presentation $presentation)
    {
        $validated = $request->validate([
            'video' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm,video/ogg', 'max:500000'],
            'audio' => ['nullable', 'file', 'mimetypes:audio/mpeg,audio/wav,audio/ogg,audio/webm', 'max:100000'],
        ]);

        $userId = Auth::id();
        $videoPath = null;
        $audioPath = null;

        // Store files in the attempts/<user_id>/ directory
        if ($request->file('video')) {
            $videoPath = $request->file('video')->store("attempts/{$userId}", 'public');
        }
        if ($request->file('audio')) {
            $audioPath = $request->file('audio')->store("attempts/{$userId}", 'public');
        }

        $attempt = PresentationAttempt::create([
            'presentation_id' => $presentation->id,
            'user_id' => $userId,
            'video_path' => $videoPath,
            'audio_path' => $audioPath,
            // transcript and visual_analysis are not set by user
        ]);

        // Dispatch transcription jobs for uploaded files
        if ($videoPath) {
            SendForTranscription::dispatch($videoPath, $attempt->id);
        }
        if ($audioPath) {
            SendForTranscription::dispatch($audioPath, $attempt->id);
        }

        return redirect()->route('presentations.show', $presentation->id)
            ->with('status', 'Attempt created successfully. Files are being processed for transcription.');
    }
}

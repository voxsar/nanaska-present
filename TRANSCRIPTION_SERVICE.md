# Transcription Service Integration

## Overview
This implementation integrates an automatic transcription service that processes video and audio files when a presentation attempt is saved.

## How It Works

### 1. File Upload and Storage
When a user clicks "Save Attempt":
- Files are uploaded and stored in `storage/app/public/attempts/<user_id>/` directory
- Supported formats:
  - **Video**: .mp4, .webm, .ogg (max 500MB)
  - **Audio**: .mp3, .wav, .ogg, .webm (max 100MB)

### 2. Transcription Process
After files are saved:
- A background job (`SendForTranscription`) is dispatched for each file
- Files are sent to: `https://automation.nanaska.com/webhook/upload_audio_video`
- The request includes:
  - `file`: The uploaded file (as expected by n8n)
  - `attempt_id`: The presentation attempt ID for tracking

### 3. Receiving Results
When n8n completes transcription, it should POST results to:
```
POST /api/webhooks/transcription
```

**Expected payload:**
```json
{
  "attempt_id": 123,
  "transcript": "The transcribed text...",
  "visual_analysis": "Optional visual analysis..."
}
```

## Files Created/Modified

### New Files
1. **`app/Services/TranscriptionService.php`**
   - Handles communication with the transcription webhook
   - Sends files with multipart/form-data
   - Logs all requests and responses

2. **`app/Jobs/SendForTranscription.php`**
   - Queued job for asynchronous file processing
   - Retries on failure
   - Comprehensive error logging

3. **`app/Http/Controllers/TranscriptionWebhookController.php`**
   - Receives transcription results from n8n
   - Updates the `presentation_attempts` table
   - Validates incoming data

### Modified Files
1. **`app/Http/Controllers/PresentationAttemptController.php`**
   - Changed storage path from `videos/` and `audio/` to `attempts/<user_id>/`
   - Dispatches transcription jobs after saving
   - Updated success message

2. **`routes/api.php`**
   - Added webhook route: `/api/webhooks/transcription`

## Database Fields
The `presentation_attempts` table stores:
- `video_path`: Path to video file (nullable)
- `audio_path`: Path to audio file (nullable)
- `transcript`: Transcribed text (nullable, updated by webhook)
- `visual_analysis`: Visual analysis results (nullable, updated by webhook)

## Queue Configuration
Make sure your queue worker is running:
```bash
php artisan queue:work
```

For production, use a process manager like Supervisor.

## Testing

### Test File Upload
1. Create a presentation attempt with video/audio
2. Check `storage/app/public/attempts/<user_id>/` for files
3. Verify job dispatched: `php artisan queue:work --once`
4. Check logs: `storage/logs/laravel.log`

### Test Webhook Reception
```bash
curl -X POST http://your-app.com/api/webhooks/transcription \
  -H "Content-Type: application/json" \
  -d '{
    "attempt_id": 1,
    "transcript": "Test transcription",
    "visual_analysis": "Test analysis"
  }'
```

## N8N Configuration
Your n8n workflow should:
1. Receive POST request with `file` and `attempt_id`
2. Process the file (transcription/analysis)
3. Send results back to `/api/webhooks/transcription` with:
   - `attempt_id`: The same ID received
   - `transcript`: The transcribed text
   - `visual_analysis`: Optional analysis results

## Logs
All transcription activities are logged:
- File uploads: Info level
- Successful sends: Info level
- Failures: Error level with full details

Check: `storage/logs/laravel.log`

## Security Notes
- The webhook endpoint is public (no authentication required)
- Consider adding a secret token for production
- File size limits are enforced in validation
- All operations are logged for auditing

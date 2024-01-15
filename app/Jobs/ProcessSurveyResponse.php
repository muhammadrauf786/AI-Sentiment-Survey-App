<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\SurveyResponse;
use OpenAI;
use Illuminate\Support\Facades\Log;

class ProcessSurveyResponse implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $responseId;

    public function __construct($responseId)
    {
        $this->responseId = $responseId;
    }

    public function handle()
    {
        $surveyResponse = SurveyResponse::find($this->responseId);
        
        if (!$surveyResponse) return;

        try {
            if (env('OPENAI_API_KEY', 'mock') === 'mock') {
                $sentiment = 0.8;
                $keywords = ['fast', 'easy', 'great'];
            } else {
                $client = OpenAI::client(env('OPENAI_API_KEY'));
                
                $prompt = "Analyze the sentiment of the following customer feedback. " .
                          "Return a JSON object with 'score' (float between -1.0 for very negative and 1.0 for very positive) " .
                          "and 'keywords' (array of strings representing main themes).\n\n" .
                          "Feedback: " . $surveyResponse->feedback;

                $result = $client->chat()->create([
                    'model' => 'gpt-3.5-turbo',
                    'messages' => [['role' => 'user', 'content' => $prompt]],
                    'response_format' => ['type' => 'json_object']
                ]);

                $data = json_decode($result->choices[0]->message->content, true);
                
                $sentiment = $data['score'] ?? 0.0;
                $keywords = $data['keywords'] ?? [];
            }

            $surveyResponse->update([
                'sentiment_score' => $sentiment,
                'keywords' => $keywords,
                'processed_at' => now(),
            ]);

        } catch (\Exception $e) {
            Log::error("Failed to process survey response {$this->responseId}: " . $e->getMessage());
        }
    }
}

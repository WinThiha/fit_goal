<?php

namespace App\Services;

use App\Exceptions\GeminiException;
use App\Models\User;
use Illuminate\Support\Facades\Http;

class GeminiService
{
    private string $apiKey;
    private string $baseUrl;
    private ?string $proxy;

    public function __construct()
    {
        $this->apiKey  = config('services.gemini.key');
        $model         = config('services.gemini.model', 'gemini-1.5-flash');
        $this->baseUrl = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";
        $this->proxy   = config('services.gemini.proxy') ?: null;
    }

    /**
     * Build an HTTP client, optionally routing through the configured proxy.
     */
    private function http(): \Illuminate\Http\Client\PendingRequest
    {
        $client = Http::withOptions([]);
        if ($this->proxy) {
            $client = Http::withOptions(['proxy' => $this->proxy]);
        }
        return $client;
    }

    /**
     * Parse food from text input. Returns structured array.
     */
    public function parseTextFood(string $text, string $locale): array
    {
        $prompt = $this->buildFoodParsePrompt($text, $locale);
        return $this->callGemini($prompt);
    }

    /**
     * Parse food from an image. Returns structured array.
     */
    public function parseImageFood(string $imagePath, string $locale): array
    {
        $imageData = base64_encode(file_get_contents(storage_path('app/public/' . $imagePath)));
        $mimeType = mime_content_type(storage_path('app/public/' . $imagePath));

        $prompt = $this->buildFoodParsePrompt(null, $locale, $imageData, $mimeType);
        return $this->callGemini($prompt, $imageData, $mimeType);
    }

    /**
     * Generate AI suggestions for the user based on context.
     */
    public function generateSuggestions(User $user, array $context): string
    {
        $prompt = $this->buildSuggestionsPrompt($user, $context);

        $response = $this->http()->post("{$this->baseUrl}?key={$this->apiKey}", [
            'contents' => [
                ['parts' => [['text' => $prompt]]]
            ],
        ]);

        if (!$response->successful()) {
            throw new GeminiException('Gemini API request failed: ' . $response->body());
        }

        $data = $response->json();
        return $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
    }

    /**
     * Make a Gemini API call and parse the JSON food response.
     */
    private function callGemini(string $textPrompt, ?string $imageData = null, ?string $mimeType = null): array
    {
        $parts = [['text' => $textPrompt]];

        if ($imageData && $mimeType) {
            $parts[] = [
                'inline_data' => [
                    'mime_type' => $mimeType,
                    'data'      => $imageData,
                ]
            ];
        }

        $response = $this->http()->post("{$this->baseUrl}?key={$this->apiKey}", [
            'contents' => [
                ['parts' => $parts]
            ],
        ]);

        if (!$response->successful()) {
            throw new GeminiException('Gemini API request failed: ' . $response->body());
        }

        $data = $response->json();
        $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';

        // Extract JSON from response (Gemini may wrap it in markdown code blocks)
        $text = preg_replace('/^```json\s*/m', '', $text);
        $text = preg_replace('/^```\s*/m', '', $text);
        $text = trim($text);

        $parsed = json_decode($text, true);

        if (json_last_error() !== JSON_ERROR_NONE || !isset($parsed['items']) || !isset($parsed['total_calories'])) {
            throw new GeminiException('Gemini returned an invalid or malformed JSON response.');
        }

        return $parsed;
    }

    /**
     * Build the food parsing prompt.
     */
    private function buildFoodParsePrompt(?string $text, string $locale, ?string $imageData = null, ?string $mimeType = null): string
    {
        $localeInstruction = $this->getLocaleInstruction($locale);

        $input = $text ? "Food description: \"{$text}\"" : "Analyze the food items visible in the image.";

        return <<<PROMPT
{$localeInstruction}

You are a nutrition expert. Analyze the following food input and return ONLY a valid JSON object with this exact structure:
{
  "items": [
    { "name": "Food name", "quantity": 1, "unit": "serving", "calories": 200 }
  ],
  "total_calories": 200
}

Rules:
- Return ONLY the JSON object, no markdown, no explanation.
- Estimate calories as accurately as possible.
- If you cannot identify any food, return {"items": [], "total_calories": 0}.

{$input}
PROMPT;
    }

    /**
     * Build the AI suggestions prompt.
     */
    private function buildSuggestionsPrompt(User $user, array $context): string
    {
        $locale = $user->locale ?? 'en';
        $localeInstruction = $this->getLocaleInstruction($locale);

        return <<<PROMPT
{$localeInstruction}

You are a personal diet and fitness coach. Based on the following user data, provide personalized diet and exercise suggestions.

User Profile:
- Age: {$context['age']}
- Gender: {$context['gender']}
- Current weight: {$context['weight_kg']} kg
- Target weight: {$context['target_weight_kg']} kg
- Height: {$context['height_cm']} cm
- BMI: {$context['bmi']} ({$context['bmi_category']})
- Activity level: {$context['activity_level']}
- Days remaining to goal: {$context['days_remaining']}

Calorie Data:
- Daily calorie target: {$context['daily_calorie_target']} kcal
- TDEE: {$context['tdee']} kcal
- Average daily intake (last 14 days): {$context['avg_14day_calories']} kcal

Weight Trend:
- Starting weight: {$context['starting_weight']} kg
- Current weight: {$context['weight_kg']} kg
- Change: {$context['weight_change']} kg

Provide a very precise, short, and actionable markdown summary (max 3 bullet points) covering diet, exercise, and goal feasibility. Be encouraging but perfectly concise.
PROMPT;
    }

    private function getLocaleInstruction(string $locale): string
    {
        return match($locale) {
            'my' => 'Respond in Myanmar (Burmese) language.',
            'ja' => '日本語で答えてください。',
            default => 'Respond in English.',
        };
    }
}

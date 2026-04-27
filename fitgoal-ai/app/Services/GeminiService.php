<?php

namespace App\Services;

use App\Exceptions\GeminiException;
use App\Models\User;
use Illuminate\Support\Facades\Http;

class GeminiService
{
    private const DAYS = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
    private const MEALS = ['breakfast', 'lunch', 'dinner'];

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
        $parsed = $this->callGeminiJson($prompt);

        if (!isset($parsed['items']) || !isset($parsed['total_calories'])) {
            throw new GeminiException('Gemini returned an invalid or malformed JSON response.');
        }

        return $parsed;
    }

    /**
     * Parse food from an image. Returns structured array.
     */
    public function parseImageFood(string $imagePath, string $locale): array
    {
        $imageData = base64_encode(file_get_contents(storage_path('app/public/' . $imagePath)));
        $mimeType = mime_content_type(storage_path('app/public/' . $imagePath));

        $prompt = $this->buildFoodParsePrompt(null, $locale, $imageData, $mimeType);
        $parsed = $this->callGeminiJson($prompt, $imageData, $mimeType);

        if (!isset($parsed['items']) || !isset($parsed['total_calories'])) {
            throw new GeminiException('Gemini returned an invalid or malformed JSON response.');
        }

        return $parsed;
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
     * Generate a 7-day (Mon-Sun) meal plan tailored to the user's profile and locale.
     */
    public function generateMealPlan(User $user): array
    {
        $locale = app()->getLocale();
        $prompt = $this->buildMealPlanPrompt($user, $locale);
        $parsed = $this->callGeminiJson($prompt);

        foreach (self::DAYS as $day) {
            if (!isset($parsed[$day]) || !is_array($parsed[$day])) {
                throw new GeminiException("Gemini meal plan response missing day: {$day}");
            }
            foreach (self::MEALS as $meal) {
                if (!isset($parsed[$day][$meal]['name'], $parsed[$day][$meal]['calories'])) {
                    throw new GeminiException("Gemini meal plan missing {$meal} for {$day}.");
                }
            }
            if (!isset($parsed[$day]['total'])) {
                throw new GeminiException("Gemini meal plan missing total for {$day}.");
            }
        }

        return $parsed;
    }

    /**
     * Make a Gemini API call and decode the JSON response.
     * Strips markdown code fences Gemini sometimes wraps responses in.
     */
    private function callGeminiJson(string $textPrompt, ?string $imageData = null, ?string $mimeType = null): array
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

        $text = preg_replace('/^```json\s*/m', '', $text);
        $text = preg_replace('/^```\s*/m', '', $text);
        $text = trim($text);

        $parsed = json_decode($text, true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($parsed)) {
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

    private function buildMealPlanPrompt(User $user, string $locale): string
    {
        $localeInstruction = $this->getLocaleInstruction($locale);
        $cuisineInstruction = $this->getCuisineInstruction($locale);

        $profile = $user->profile;
        $calorieTarget = $profile->daily_calorie_target;
        $weightDirection = $profile->target_weight_kg < $profile->weight_kg
            ? 'lose weight (calorie deficit)'
            : ($profile->target_weight_kg > $profile->weight_kg ? 'gain weight (calorie surplus)' : 'maintain weight');
        $activity = $profile->activity_level ?? 'sedentary';
        $age = $profile->age;
        $gender = $profile->gender;

        return <<<PROMPT
{$localeInstruction}

You are a nutritionist designing a 7-day meal plan.

User Profile:
- Age: {$age}
- Gender: {$gender}
- Activity level: {$activity}
- Goal: {$weightDirection}
- Daily calorie target: {$calorieTarget} kcal

{$cuisineInstruction}

Design a meal plan covering Monday through Sunday. Each day MUST contain exactly three meals: breakfast, lunch, and dinner. Each daily total SHOULD fall within roughly 10% of the {$calorieTarget} kcal target.

Return ONLY a valid JSON object with this EXACT structure (lowercase day keys, no markdown, no commentary):
{
  "monday":    { "breakfast": {"name": "...", "calories": 350}, "lunch": {"name": "...", "calories": 500}, "dinner": {"name": "...", "calories": 600}, "total": 1450 },
  "tuesday":   { "breakfast": {...}, "lunch": {...}, "dinner": {...}, "total": 0 },
  "wednesday": { "breakfast": {...}, "lunch": {...}, "dinner": {...}, "total": 0 },
  "thursday":  { "breakfast": {...}, "lunch": {...}, "dinner": {...}, "total": 0 },
  "friday":    { "breakfast": {...}, "lunch": {...}, "dinner": {...}, "total": 0 },
  "saturday":  { "breakfast": {...}, "lunch": {...}, "dinner": {...}, "total": 0 },
  "sunday":    { "breakfast": {...}, "lunch": {...}, "dinner": {...}, "total": 0 }
}

Rules:
- "name" is a string (the meal name in the requested language).
- "calories" and "total" are integers.
- Vary meals across the week; avoid repeating the exact same meal more than twice.
- Return ONLY the JSON object.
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

    private function getCuisineInstruction(string $locale): string
    {
        return match($locale) {
            'my' => 'Suggest meals typical of Myanmar (Burmese) cuisine.',
            'ja' => 'Suggest meals typical of Japanese cuisine.',
            default => 'Suggest balanced, internationally familiar meals.',
        };
    }
}

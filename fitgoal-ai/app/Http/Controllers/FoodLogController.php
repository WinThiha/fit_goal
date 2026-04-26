<?php

namespace App\Http\Controllers;

use App\Exceptions\GeminiException;
use App\Models\DailyFoodLog;
use App\Services\GeminiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;use Illuminate\View\View;

class FoodLogController extends Controller
{
    public function __construct(private GeminiService $gemini) {}

    /**
     * Show the food log entry form.
     */
    public function create(): View
    {
        return view('food.create');
    }

    /**
     * Analyze food input (text or image) via Gemini. Returns JSON.
     */
    public function analyze(Request $request): JsonResponse
    {
        $request->validate([
            'input_type' => ['required', 'in:text,image'],
            'raw_input'  => ['required_if:input_type,text', 'nullable', 'string'],
            'image'      => ['required_if:input_type,image', 'nullable', 'image', 'max:10240'],
        ]);

        $user = $request->user();
        $locale = $user->locale ?? 'en';

        try {
            if ($request->input_type === 'text') {
                $result = $this->gemini->parseTextFood($request->raw_input, $locale);
                return response()->json(['success' => true, 'data' => $result]);
            } else {
                // Store image temporarily for analysis
                $path = $request->file('image')->store('food-images', 'public');
                $result = $this->gemini->parseImageFood($path, $locale);
                return response()->json(['success' => true, 'data' => $result, 'image_path' => $path]);
            }
        } catch (GeminiException $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 422);
        }
    }

    /**
     * Save a confirmed food log entry.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'raw_input'       => ['required', 'string'],
            'input_type'      => ['required', 'in:text,image'],
            'image_path'      => ['nullable', 'string'],
            'gemini_response' => ['required', 'json'],
            'total_calories'  => ['required', 'numeric', 'min:0'],
            'log_date'        => ['required', 'date'],
        ]);

        DailyFoodLog::create([
            'user_id'         => $request->user()->id,
            'log_date'        => $request->log_date,
            'raw_input'       => $request->raw_input,
            'input_type'      => $request->input_type,
            'image_path'      => $request->image_path,
            'gemini_response' => json_decode($request->gemini_response, true),
            'total_calories'  => $request->total_calories,
        ]);

        return redirect()->route('dashboard')->with('success', __('food.log_saved'));
    }
}

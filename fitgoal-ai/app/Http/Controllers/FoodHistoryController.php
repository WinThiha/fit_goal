<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FoodHistoryController extends Controller
{
    /**
     * List food logs grouped by date with daily totals.
     */
    public function index(Request $request): View
    {
        $query = $request->user()->foodLogs();

        if ($request->filled('date')) {
            $query->whereDate('log_date', $request->date);
        }

        $logs = $query->selectRaw('log_date, SUM(total_calories) as day_total, COUNT(*) as entry_count')
            ->groupBy('log_date')
            ->orderByDesc('log_date')
            ->paginate(15);

        return view('food.history', compact('logs'));
    }

    /**
     * Return all entries for a specific date (for detail modal).
     */
    public function detail(Request $request, string $date): JsonResponse|View
    {
        $entries = $request->user()->foodLogs()
            ->whereDate('log_date', $date)
            ->orderBy('created_at')
            ->get();

        $dayTotal = $entries->sum('total_calories');
        $dailyTarget = $request->user()->profile?->daily_calorie_target ?? 2000;

        if ($request->wantsJson()) {
            return response()->json([
                'date'         => $date,
                'entries'      => $entries,
                'day_total'    => $dayTotal,
                'daily_target' => $dailyTarget,
                'gap'          => $dailyTarget - $dayTotal,
            ]);
        }

        return view('food.history-detail', compact('entries', 'date', 'dayTotal', 'dailyTarget'));
    }
}

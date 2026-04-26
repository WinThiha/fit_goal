<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LocaleController extends Controller
{
    public function update(Request $request): JsonResponse
    {
        $request->validate([
            'locale' => ['required', 'in:en,my,ja'],
        ]);

        $user = $request->user();
        $user->update(['locale' => $request->locale]);
        App::setLocale($request->locale);

        return response()->json(['success' => true, 'locale' => $request->locale]);
    }
}

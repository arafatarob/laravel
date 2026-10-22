<?php

namespace App\Http\Controllers;

use App\Services\AI\AiCaptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiCaptionController extends Controller
{
    public function __invoke(Request $request, AiCaptionService $captions): JsonResponse
    {
        $validated = $request->validate([
            'prompt' => ['required', 'string', 'max:2000'],
            'platform' => ['required', 'string', 'in:facebook,instagram,tiktok,youtube,twitter,pinterest'],
            'tone' => ['nullable', 'string', 'max:64'],
            'language' => ['required', 'string', 'in:en,bn,fr'],
            'context' => ['nullable', 'string', 'max:2000'],
        ]);

        return response()->json($captions->generate([
            'prompt' => $validated['prompt'],
            'platform' => $validated['platform'],
            'tone' => $validated['tone'] ?? 'friendly',
            'language' => match ($validated['language']) {
                'bn' => 'Bengali',
                'fr' => 'French',
                default => 'English',
            },
            'context' => $validated['context'] ?? '',
        ]));
    }
}

<?php

namespace App\Http\Controllers;

use App\Services\Literature\RandomReading;
use App\Services\WebsiteAnalytics;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class RandomReadingController extends Controller
{
    public function show(Request $request, RandomReading $reading)
    {
        $draw = $reading->draw($request->session(), 1);

        return response()->view('library.random-reading', [
            'quote' => $draw['quotes']->first(),
            'hasNext' => $draw['hasNext'],
        ])->header('Cache-Control', 'private, no-store');
    }

    public function next(Request $request, RandomReading $reading)
    {
        $validated = $request->validate(['limit' => ['sometimes', 'required', 'integer', 'min:1', 'max:5']]);
        
        return response()->json($reading->draw($request->session(), (int) ($validated['limit'] ?? 4), prefetch: true))
            ->header('Cache-Control', 'private, no-store');
    }

    public function event(Request $request, RandomReading $reading, WebsiteAnalytics $analytics)
    {
        $data = $request->validate([
            'event' => ['required', Rule::in(['open', 'next', 'previous', 'exit'])],
            'id' => ['required_unless:event,exit', 'nullable', 'integer', 'min:1'],
            'advance' => ['sometimes', 'boolean'],
        ]);

        $slug = $data['event'] === 'exit' ? null : $reading->eligible()->whereKey($data['id'])->value('slug');
        if ($slug !== null && in_array($data['event'], ['next', 'previous'], true)) {
            $reading->viewed($request->session(), (int) $data['id'], $data['event'] === 'next' && ($data['advance'] ?? false));
        }

        if ($analytics->countsRequest($request)) {
            $analytics->recordRandomReading($data['event'], $slug);
        }

        return response()->noContent();
    }
}

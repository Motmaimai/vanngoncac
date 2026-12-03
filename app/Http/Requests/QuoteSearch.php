<?php

namespace App\Http\Requests;

use App\Models\Quote;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class QuoteSearch extends FormRequest
{
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:150'],
            'topics' => ['nullable', 'string', 'max:255'],
            'work' => ['nullable', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'character' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(array_keys(Quote::STATUSES))],
            'type' => ['nullable', Rule::in(array_keys(Quote::TYPES))],
            'sort' => ['nullable', Rule::in(['latest', 'oldest'])],
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route('quotes.index');
    }
}

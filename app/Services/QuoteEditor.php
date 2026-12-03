<?php

namespace App\Services;

use App\Models\Quote;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class QuoteEditor
{
    public function validate(array $data): array
    {
        if (($data['verification_status'] ?? null) === 'verified') {
            Gate::authorize('verify', Quote::class);
        }

        if (($data['publication_status'] ?? null) === 'published') {
            $data['published_at'] ??= now();
        }

        $validator = Validator::make($data, [
            'verification_status' => ['required', Rule::in(array_keys(Quote::STATUSES))],
            'verification_note' => ['nullable', 'required_if:verification_status,verified', 'string', 'max:4000'],
            'chapter_reference' => ['nullable', 'required_if:verification_status,verified', 'string', 'max:255'],
            'source_url' => ['nullable', 'url:http,https', 'max:2048'],
            'publication_status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
        ], [
            'verification_note.required_if' => 'Nhập ghi chú đối chiếu để xác minh nguồn.',
            'chapter_reference.required_if' => 'Ghi rõ tài liệu, ấn bản, chương hoặc vị trí trích dẫn.',
            'source_url.url' => 'Liên kết nguồn phải dùng giao thức HTTP hoặc HTTPS.',
        ])->stopOnFirstFailure();

        $validator->validate();

        return $data;
    }
}

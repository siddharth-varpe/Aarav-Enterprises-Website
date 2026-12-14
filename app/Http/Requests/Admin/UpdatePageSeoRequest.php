<?php

namespace App\Http\Requests\Admin;

use App\Models\PageSeo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePageSeoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_indexable' => $this->boolean('is_indexable'),
            'confirm_noindex' => $this->boolean('confirm_noindex'),
            'remove_og_image' => $this->boolean('remove_og_image'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'seo_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'focus_keyword' => ['nullable', 'string', 'max:120'],
            'supporting_keywords_input' => ['nullable', 'string', 'max:1000'],
            'search_intent' => ['nullable', 'string', Rule::in(array_keys(PageSeo::SEARCH_INTENTS))],
            'target_location' => ['nullable', 'string', 'max:120'],
            'canonical_url' => ['nullable', 'url:http,https', 'max:255'],
            'is_indexable' => ['required', 'boolean'],
            'confirm_noindex' => ['accepted_if:is_indexable,false'],
            'og_image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_og_image' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'confirm_noindex.accepted_if' => 'Please confirm that you intentionally want search engines not to index this public page.',
        ];
    }

    /**
     * @return array<int, string>
     */
    public function parsedSupportingKeywords(): array
    {
        $raw = (string) $this->input('supporting_keywords_input', '');
        $parts = preg_split('/[\r\n,]+/', $raw) ?: [];

        return array_values(array_unique(array_filter(array_map('trim', $parts), fn (string $k) => $k !== '')));
    }
}

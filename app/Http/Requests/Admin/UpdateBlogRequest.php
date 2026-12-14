<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateBlogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    protected function prepareForValidation(): void
    {
        $rawSlug = trim((string) $this->input('slug', ''));
        $source = $rawSlug !== '' ? $rawSlug : (string) $this->input('title', '');

        $this->merge([
            'slug' => Str::slug($source),
            'is_featured' => $this->boolean('is_featured'),
            'is_indexable' => $this->boolean('is_indexable'),
            'remove_featured_image' => $this->boolean('remove_featured_image'),
            'remove_og_image' => $this->boolean('remove_og_image'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $blogId = (int) $this->route('id');

        return [
            'title' => ['required', 'string', 'min:3', 'max:200'],
            'slug' => ['required', 'string', 'min:2', 'max:220', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('blogs', 'slug')->ignore($blogId)],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string', 'min:10'],
            'featured_image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'featured_image_alt' => ['nullable', 'string', 'max:255'],
            'remove_featured_image' => ['boolean'],
            'category_id' => ['nullable', 'integer', 'exists:blog_categories,id'],
            'author_name' => ['nullable', 'string', 'max:120'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'is_featured' => ['boolean'],
            'published_at' => ['nullable', 'date'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'focus_keyword' => ['nullable', 'string', 'max:120'],
            'supporting_keywords_input' => ['nullable', 'string', 'max:500'],
            'canonical_url' => ['nullable', 'url:http,https', 'max:255'],
            'og_image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_og_image' => ['boolean'],
            'is_indexable' => ['boolean'],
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

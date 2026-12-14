<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreProductCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    protected function prepareForValidation(): void
    {
        $rawSlug = trim((string) $this->input('slug', ''));
        $source = $rawSlug !== '' ? $rawSlug : (string) $this->input('name', '');

        $this->merge([
            'slug' => Str::slug($source),
            'is_active' => $this->has('is_active') ? $this->boolean('is_active') : false,
            'display_order' => $this->input('display_order') === '' || $this->input('display_order') === null
                ? 0
                : (int) $this->input('display_order'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->categoryRules();
    }

    /**
     * @return array<string, mixed>
     */
    protected function categoryRules(?int $ignoreCategoryId = null): array
    {
        $slugRule = Rule::unique('product_categories', 'slug');
        if ($ignoreCategoryId !== null) {
            $slugRule = $slugRule->ignore($ignoreCategoryId);
        }

        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'slug' => ['required', 'string', 'min:2', 'max:140', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slugRule],
            'description' => ['nullable', 'string', 'max:600'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'remove_image' => ['nullable', 'boolean'],
            'is_active' => ['boolean'],
            'display_order' => ['integer', 'min:0', 'max:99999'],
        ];
    }
}

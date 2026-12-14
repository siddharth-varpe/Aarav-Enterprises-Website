<?php

namespace App\Http\Requests\Admin;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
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
            'price' => $this->input('price') === '' ? null : $this->input('price'),
            'offer_price' => $this->input('offer_price') === '' ? null : $this->input('offer_price'),
            'display_order' => $this->input('display_order') === '' || $this->input('display_order') === null
                ? 0
                : (int) $this->input('display_order'),
            'is_featured' => $this->boolean('is_featured'),
            'is_demo' => $this->boolean('is_demo'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->productRules();
    }

    /**
     * @return array<string, mixed>
     */
    protected function productRules(?int $ignoreProductId = null): array
    {
        $slugRule = Rule::unique('products', 'slug');
        if ($ignoreProductId !== null) {
            $slugRule = $slugRule->ignore($ignoreProductId);
        }

        return [
            'name' => ['required', 'string', 'min:2', 'max:200'],
            'slug' => ['required', 'string', 'min:2', 'max:220', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slugRule],
            'brand' => ['nullable', 'string', 'max:120'],
            'model_number' => ['nullable', 'string', 'max:120'],
            'category_id' => ['nullable', 'integer', 'exists:product_categories,id'],
            'short_description' => ['nullable', 'string', 'max:600'],
            'full_description' => ['nullable', 'string', 'max:20000'],
            'main_image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'demo_image_asset' => ['nullable', 'string', Rule::in(collect(Product::demoAssetCatalog())->pluck('image_path')->all())],
            'main_image_alt' => ['nullable', 'string', 'max:255'],
            'remove_main_image' => ['nullable', 'boolean'],
            'additional_images' => ['nullable', 'array', 'max:8'],
            'additional_images.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'additional_image_alts' => ['nullable', 'array'],
            'additional_image_alts.*' => ['nullable', 'string', 'max:255'],
            'existing_image_alts' => ['nullable', 'array'],
            'existing_image_alts.*' => ['nullable', 'string', 'max:255'],
            'remove_additional_images' => ['nullable', 'array'],
            'remove_additional_images.*' => ['integer'],
            'specs' => ['nullable', 'array', 'max:40'],
            'specs.*.name' => ['nullable', 'string', 'max:120'],
            'specs.*.value' => ['nullable', 'string', 'max:255'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:9999999.99'],
            'offer_price' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999.99',
                Rule::when($this->filled('price'), ['lte:price']),
            ],
            'price_display_mode' => ['required', Rule::in([Product::PRICE_SHOW, Product::PRICE_CONTACT, Product::PRICE_HIDE])],
            'availability_status' => ['required', Rule::in([Product::AVAIL_AVAILABLE, Product::AVAIL_OUT_OF_STOCK, Product::AVAIL_ENQUIRE])],
            'status' => ['required', Rule::in([Product::STATUS_DRAFT, Product::STATUS_PUBLISHED])],
            'is_featured' => ['boolean'],
            'is_demo' => ['boolean'],
            'display_order' => ['integer', 'min:0', 'max:99999'],
        ];
    }

    /**
     * Extract non-empty sanitized specification name/value pairs preserving row order.
     *
     * @return array<int, array{spec_name: string, spec_value: string, display_order: int}>
     */
    public function parsedSpecifications(): array
    {
        $rawSpecs = $this->input('specs', []);
        if (! is_array($rawSpecs)) {
            return [];
        }

        $rows = [];
        $order = 0;

        foreach ($rawSpecs as $item) {
            if (! is_array($item)) {
                continue;
            }

            $specName = trim((string) ($item['name'] ?? ''));
            $specValue = trim((string) ($item['value'] ?? ''));

            if ($specName === '' && $specValue === '') {
                continue;
            }

            if ($specName === '' || $specValue === '') {
                continue;
            }

            $rows[] = [
                'spec_name' => $specName,
                'spec_value' => $specValue,
                'display_order' => $order++,
            ];
        }

        return $rows;
    }
}

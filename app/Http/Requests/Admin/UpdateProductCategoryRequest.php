<?php

namespace App\Http\Requests\Admin;

class UpdateProductCategoryRequest extends StoreProductCategoryRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $categoryId = (int) $this->route('id');

        return $this->categoryRules($categoryId);
    }
}

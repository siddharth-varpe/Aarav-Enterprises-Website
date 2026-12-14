<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogCategoryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'description' => ['nullable', 'string', 'max:300'],
        ]);

        $slug = Str::slug($validated['name']);

        $request->merge(['_generated_slug' => $slug]);
        $request->validate([
            '_generated_slug' => ['required', 'string', Rule::unique('blog_categories', 'slug')],
        ], [
            '_generated_slug.unique' => 'A category with this name already exists.',
        ]);

        BlogCategory::query()->create([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('status', 'Category created.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $category = BlogCategory::query()->findOrFail($id);
        $category->delete();

        return back()->with('status', 'Category removed.');
    }
}

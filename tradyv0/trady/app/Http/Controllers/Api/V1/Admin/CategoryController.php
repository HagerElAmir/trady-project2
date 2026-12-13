<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Category::with([
                'parent',
                'children' => fn ($query) => $query->withCount('products')->orderBy('sort_order')->orderBy('name'),
            ])
            ->withCount('products');

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $categories = $query
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return response()->json($categories);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'icon_image' => 'nullable|image|max:4096',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id',
            'sort_order' => 'nullable|integer',
            'is_active' => 'sometimes|boolean',
        ]);

        $validated['slug'] = $this->uniqueSlug($validated['name']);
        $validated['is_active'] = $validated['is_active'] ?? true;
        unset($validated['icon_image']);

        if ($request->hasFile('icon_image')) {
            $validated['icon'] = $this->storeUpload($request->file('icon_image'));
        }

        $category = Category::create($validated);

        return response()->json([
            'message' => 'Category created',
            'category' => $category->load(['parent', 'children']),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $category = Category::with(['parent', 'children', 'products'])
            ->withCount('products')
            ->findOrFail($id);

        return response()->json($category);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'icon' => 'nullable|string|max:255',
            'icon_image' => 'nullable|image|max:4096',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        unset($validated['icon_image']);

        if ($request->hasFile('icon_image')) {
            $validated['icon'] = $this->storeUpload($request->file('icon_image'));
        }

        if (array_key_exists('parent_id', $validated) && (int) $validated['parent_id'] === $category->id) {
            return response()->json(['message' => 'A category cannot be its own parent.'], 422);
        }

        if (isset($validated['name'])) {
            $validated['slug'] = $this->uniqueSlug($validated['name'], $category->id);
        }

        $category->update($validated);

        return response()->json([
            'message' => 'Category updated',
            'category' => $category->load(['parent', 'children']),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        Category::findOrFail($id)->delete();
        return response()->json(['message' => 'Category deleted']);
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'category';
        $slug = $base;
        $suffix = 2;

        while (Category::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }

    private function storeUpload($file): string
    {
        $path = $file->store('categories', 'public');

        return '/storage/' . ltrim($path, '/');
    }
}

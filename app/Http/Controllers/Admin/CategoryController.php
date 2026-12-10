<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesTranslations;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\ImageUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class CategoryController extends Controller
{
    use HandlesTranslations;

    /** GET /admin/categories */
    public function index()
    {
        return view('admin.categories.index', [
            'categories' => Category::query()->withCount('products')->ordered()->get(),
        ]);
    }

    /** GET /admin/categories/create */
    public function create()
    {
        return view('admin.categories.form', ['category' => new Category()]);
    }

    /** POST /admin/categories */
    public function store(Request $request)
    {
        $request->validate($this->rules());

        $category = new Category();
        $this->fill($category, $request);
        $category->slug = $this->uniqueSlug('categories', $request->input('name_en') ?: $request->input('name_tk'));
        $category->save();

        $this->saveCover($request, $category);

        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }

    /** GET /admin/categories/{category}/edit */
    public function edit(Category $category)
    {
        return view('admin.categories.form', ['category' => $category]);
    }

    /** PUT /admin/categories/{category}  (the slug never changes, so links keep working) */
    public function update(Request $request, Category $category)
    {
        $request->validate($this->rules());

        $this->fill($category, $request);
        $category->save();

        $this->saveCover($request, $category);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated.');
    }

    /** DELETE /admin/categories/{category}  Also deletes its products and their uploaded photos. */
    public function destroy(Category $category)
    {
        foreach ($category->products as $product) {
            $product->deleteWithFiles();
        }

        $cover = $category->cover_image;
        $category->delete();

        Storage::disk('public')->delete(ImageUrl::onlyStored([$cover]));

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted.');
    }

    private function rules(): array
    {
        return [
            ...$this->translatedRules('name', 255),
            ...$this->translatedRules('description', 2000, required: false),
            'is_active' => 'boolean',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ];
    }

    private function fill(Category $category, Request $request): void
    {
        $this->fillTranslated($category, $request, ['name', 'description']);
        $category->is_active = $request->boolean('is_active');
    }

    /** New cover: crop to 1200x800, save as WebP, delete the old uploaded file. */
    private function saveCover(Request $request, Category $category): void
    {
        if (! $request->hasFile('cover')) {
            return;
        }

        $path = $request->image('cover')->cover(1200, 800)->toWebp()->storePublicly('categories', ImageUrl::disk());

        Storage::disk(ImageUrl::disk())->delete(ImageUrl::onlyStored([$category->cover_image]));

        $category->cover_image = $path;
        $category->save();
    }
}

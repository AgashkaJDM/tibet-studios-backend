<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesTranslations;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\ImageUrl;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    use HandlesTranslations;

    /** GET /admin/products  Optional filters: ?search= and ?category= */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category');

        $query = Product::query()->with(['category', 'images'])->orderBy('category_id')->ordered();

        if ($search) {
            $needle = '%'.addcslashes(mb_strtolower($search), '%_\\').'%';

            $query->where(function ($q) use ($needle) {
                foreach (config('tibet.locales') as $locale) {
                    $q->orWhereRaw('LOWER(name_'.$locale.') LIKE ?', [$needle]);
                }
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        return view('admin.products.index', [
            'products' => $query->paginate(15)->withQueryString(),
            'categories' => Category::query()->ordered()->get(),
            'search' => $search,
            'categoryId' => $categoryId,
        ]);
    }

    /** GET /admin/products/create */
    public function create()
    {
        return view('admin.products.form', [
            'product' => new Product(),
            'categories' => Category::query()->ordered()->get(),
        ]);
    }

    /** POST /admin/products */
    public function store(Request $request)
    {
        $request->validate($this->rules());

        $product = new Product();
        $this->fill($product, $request);
        $product->slug = $this->uniqueSlug('products', $request->input('name_en') ?: $request->input('name_tk'));
        $product->save();

        $this->saveGallery($request, $product);

        return redirect()->route('admin.products.index')->with('success', 'Product created.');
    }

    /** GET /admin/products/{product}/edit */
    public function edit(Product $product)
    {
        $product->load('images');

        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::query()->ordered()->get(),
        ]);
    }

    /** PUT /admin/products/{product} */
    public function update(Request $request, Product $product)
    {
        $request->validate($this->rules());

        $this->fill($product, $request);
        $product->save();

        $this->removeGalleryImages($request, $product);
        $this->sortGalleryImages($request, $product);
        $this->saveGallery($request, $product);

        return redirect()->route('admin.products.index')->with('success', 'Product updated.');
    }

    /** DELETE /admin/products/{product} */
    public function destroy(Product $product)
    {
        $product->deleteWithFiles();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }

    private function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            ...$this->translatedRules('name', 255),
            ...$this->translatedRules('description', 5000, required: false),
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'images' => 'nullable|array|max:20',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
            'delete_images' => 'nullable|array',
            'delete_images.*' => 'integer',
            'sort' => 'nullable|array',
            'sort.*' => 'integer|min:0|max:100000',
        ];
    }

    private function fill(Product $product, Request $request): void
    {
        $product->category_id = $request->input('category_id');
        $this->fillTranslated($product, $request, ['name', 'description']);
        $product->is_featured = $request->boolean('is_featured');
        $product->is_active = $request->boolean('is_active');
    }

    /** New photos: max 1600 px wide, WebP, put at the end of the list. The first photo is the cover. */
    private function saveGallery(Request $request, Product $product): void
    {
        $files = $request->file('images', []);
        $order = (int) $product->images()->max('sort_order');

        foreach (array_keys($files) as $index) {
            if (! $files[$index] instanceof UploadedFile) {
                continue;
            }

            $path = $request->image("images.$index")->scale(width: 1600)->toWebp()->storePublicly('products', ImageUrl::disk());

            $image = new ProductImage();
            $image->product_id = $product->id;
            $image->path = $path;
            $image->sort_order = ++$order;
            $image->save();
        }
    }

    /** Ticked "delete" boxes. Only photos of THIS product can be deleted. */
    private function removeGalleryImages(Request $request, Product $product): void
    {
        $images = $product->images()->whereIn('id', $request->input('delete_images', []))->get();

        Storage::disk(ImageUrl::disk())->delete(ImageUrl::onlyStored($images->pluck('path')->all()));

        $product->images()->whereIn('id', $images->pluck('id'))->delete();
    }

    /** The number typed next to each photo (lower number = shown first). */
    private function sortGalleryImages(Request $request, Product $product): void
    {
        foreach ($request->input('sort', []) as $id => $sortOrder) {
            $product->images()->where('id', $id)->update(['sort_order' => $sortOrder]);
        }
    }
}

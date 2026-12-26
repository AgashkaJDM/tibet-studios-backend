<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesTranslations;
use App\Http\Controllers\Controller;
use App\Services\ImageUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * One controller for the simple admin sections (banners).
 * A child class only describes its fields in config(); the views are shared (admin/simple/*).
 *
 * config() returns:
 *   model        Eloquent class
 *   route        route name prefix, e.g. "admin.banners"
 *   title        page title, e.g. "Banners"
 *   translated   [field => [label, type (input|textarea), max, required]]   saved as field_tk / field_ru / field_en
 *   plain        [field => [label, rules, help (optional)]]                 saved as one text column
 *   image        null or [label, width, height, dir]                        uploaded picture (cropped, WebP)
 *   list         the translated or plain field shown in the table
 */
abstract class SimpleCrudController extends Controller
{
    use HandlesTranslations;

    abstract protected function config(): array;

    public function index()
    {
        $config = $this->config();

        return view('admin.simple.index', [
            'config' => $config,
            'items' => $config['model']::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create()
    {
        $config = $this->config();

        return view('admin.simple.form', ['config' => $config, 'item' => new $config['model']()]);
    }

    public function store(Request $request)
    {
        $config = $this->config();
        $request->validate($this->rules($config, true));

        $item = new $config['model']();
        $this->fill($item, $request, $config);
        $this->saveImage($request, $item, $config);
        $item->save();

        return redirect()->route($config['route'].'.index')->with('success', 'Saved.');
    }

    public function edit($id)
    {
        $config = $this->config();

        return view('admin.simple.form', ['config' => $config, 'item' => $config['model']::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $config = $this->config();
        $item = $config['model']::findOrFail($id);

        $request->validate($this->rules($config, false));

        $this->fill($item, $request, $config);
        $this->saveImage($request, $item, $config);
        $item->save();

        return redirect()->route($config['route'].'.index')->with('success', 'Saved.');
    }

    public function destroy($id)
    {
        $config = $this->config();
        $item = $config['model']::findOrFail($id);

        if ($config['image']) {
            Storage::disk(ImageUrl::disk())->delete(ImageUrl::onlyStored([$item->{'image'}]));
        }

        $item->delete();

        return redirect()->route($config['route'].'.index')->with('success', 'Deleted.');
    }

    private function rules(array $config, bool $creating): array
    {
        $rules = [
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0|max:100000',
        ];

        foreach ($config['translated'] as $field => [$label, $type, $max, $required]) {
            $rules += $this->translatedRules($field, $max, $required);
        }

        foreach ($config['plain'] as $field => $spec) {
            $rules[$field] = $spec[1];
        }

        if ($config['image']) {
            $rules['image'] = ($creating ? 'required' : 'nullable').'|image|mimes:jpg,jpeg,png,webp|max:6144';
        }

        return $rules;
    }

    private function fill(Model $item, Request $request, array $config): void
    {
        $this->fillTranslated($item, $request, array_keys($config['translated']));

        foreach (array_keys($config['plain']) as $field) {
            $item->{$field} = $request->input($field);
        }

        $item->sort_order = $request->integer('sort_order');
        $item->is_active = $request->boolean('is_active');
    }

    /** New picture: crop to the size from config(), save as WebP, delete the old uploaded file. */
    private function saveImage(Request $request, Model $item, array $config): void
    {
        if (! $config['image'] || ! $request->hasFile('image')) {
            return;
        }

        [, $width, $height, $dir] = $config['image'];

        $path = $request->image('image')->cover($width, $height)->toWebp()->storePublicly($dir, ImageUrl::disk());

        Storage::disk(ImageUrl::disk())->delete(ImageUrl::onlyStored([$item->image]));

        $item->image = $path;
    }
}

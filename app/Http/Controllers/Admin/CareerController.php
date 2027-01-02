<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CareerController extends Controller
{
    // Display all career records.
    public function index()
    {
        $careers = Career::with('category')
            ->latest()
            ->paginate(10);

        return view('admin.careers.index', compact('careers'));
    }

    // Show the create form.
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.careers.create', compact('categories'));
    }

    // Save a new career.
    public function store(Request $request)
    {
        $data = $this->validateCareer($request);

        $data['slug'] = Str::slug($data['slug']);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request
                ->file('featured_image')
                ->store('careers', 'public');
        }

        Career::create($data);

        return redirect()
            ->route('admin.careers.index')
            ->with('success', 'Career added successfully.');
    }

    // Show one career.
    public function show(Career $career)
    {
        return view('admin.careers.show', compact('career'));
    }

    // Show the edit form.
    public function edit(Career $career)
    {
        $categories = Category::orderBy('name')->get();

        return view(
            'admin.careers.edit',
            compact('career', 'categories')
        );
    }

    // Update an existing career.
    public function update(Request $request, Career $career)
    {
        $data = $this->validateCareer($request, $career);

        $data['slug'] = Str::slug($data['slug']);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('featured_image')) {

            if ($career->featured_image) {
                Storage::disk('public')->delete(
                    $career->featured_image
                );
            }

            $data['featured_image'] = $request
                ->file('featured_image')
                ->store('careers', 'public');
        }

        $career->update($data);

        return redirect()
            ->route('admin.careers.index')
            ->with('success', 'Career updated successfully.');
    }

    // Delete a career.
    public function destroy(Career $career)
    {
        if ($career->featured_image) {
            Storage::disk('public')->delete(
                $career->featured_image
            );
        }

        $career->delete();

        return redirect()
            ->route('admin.careers.index')
            ->with('success', 'Career deleted successfully.');
    }

    // Shared validation for create and update.
    private function validateCareer(
        Request $request,
        ?Career $career = null
    ): array {
        $data = $request->validate([

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('careers', 'slug')
                    ->ignore($career?->id),
            ],

            'category_id' => [
                'nullable',
                'exists:categories,id',
            ],

            'location' => [
                'nullable',
                'string',
                'max:255',
            ],

            'salary' => [
                'nullable',
                'string',
                'max:255',
            ],

            'featured_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'content' => [
                'nullable',
                'string',
            ],

            'meta_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'meta_description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'canonical_url' => [
                'nullable',
                'url',
                'max:2048',
            ],

            'tags' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'schema_json' => [
                'nullable',
                'string',
                'max:50000',
            ],

            'is_published' => [
                'nullable',
                'boolean',
            ],
        ]);

        // Validate JSON-LD if supplied.
        if (!empty($data['schema_json'])) {
            $schema = json_decode($data['schema_json'], true);

            if (
                json_last_error() !== JSON_ERROR_NONE ||
                !is_array($schema)
            ) {
                throw ValidationException::withMessages([
                    'schema_json' => 'Please enter valid JSON-LD.',
                ]);
            }

            $data['schema_json'] = json_encode(
                $schema,
                JSON_UNESCAPED_SLASHES |
                JSON_UNESCAPED_UNICODE |
                JSON_PRETTY_PRINT
            );
        }

        return $data;
    }
    public function uploadEditorImage(Request $request)
{
    $request->validate([
        'file' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:5120',
    ]);

    $path = $request->file('file')->store(
        'careers/editor',
        'public'
    );

    return response()->json([
        'location' => Storage::url($path),
    ]);
}
}

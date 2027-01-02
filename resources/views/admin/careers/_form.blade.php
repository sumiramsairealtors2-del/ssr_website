<div class="card mb-4">
    <div class="card-body">

        <div class="mb-3">
            <label>Job Title *</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $career->title ?? '') }}"
                required>
        </div>

        <div class="mb-3">
            <label>Slug *</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug', $career->slug ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-control">
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $career->category_id ?? '') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Location</label>
            <input type="text" name="location" class="form-control"
                value="{{ old('location', $career->location ?? '') }}">
        </div>

        <div class="mb-3">
            <label>Salary</label>
            <input type="text" name="salary" class="form-control" value="{{ old('salary', $career->salary ?? '') }}">
        </div>

        <div class="mb-3">
            <label>Featured Image</label>
            <input type="file" name="featured_image" class="form-control" accept="image/jpeg,image/png,image/webp">

            @if(isset($career) && $career->featured_image)
                <img src="{{ asset('storage/' . $career->featured_image) }}" width="120" class="mt-2" alt="Current image">
            @endif
        </div>

        <!-- <div class="mb-3">
            <label for="content" class="form-label">Job Description</label>

            <textarea name="content" id="content" rows="8"
                class="form-control js-editor @error('content') is-invalid @enderror">{{ old('content', $career->content ?? '') }}</textarea>

            @error('content')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div> -->
<div class="mb-4">
    <label for="content" class="form-label">
        Job Description *
    </label>

    <textarea
        name="content"
        id="content"
        rows="15"
        class="form-control js-editor @error('content') is-invalid @enderror"
    >{{ old('content', $career->content ?? '') }}</textarea>

    @error('content')
        <div class="invalid-feedback d-block">
            {{ $message }}
        </div>
    @enderror
</div>


    </div>
</div>

<div class="card mb-4">
    <div class="card-header">SEO Settings</div>
    <div class="card-body">

        <div class="mb-3">
            <label>Meta Title</label>
            <input type="text" name="meta_title" class="form-control"
                value="{{ old('meta_title', $career->meta_title ?? '') }}">
        </div>

        <div class="mb-3">  
            <label>Meta Description</label>
            <textarea name="meta_description" rows="3"
                class="form-control">{{ old('meta_description', $career->meta_description ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Canonical URL</label>
            <input type="url" name="canonical_url" class="form-control"
                value="{{ old('canonical_url', $career->canonical_url ?? '') }}">
        </div>

        <div class="mb-3">
            <label>Tags</label>
            <textarea name="tags" rows="2" class="form-control">{{ old('tags', $career->tags ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Schema JSON-LD</label>
            <textarea name="schema_json" rows="6"
                class="form-control">{{ old('schema_json', $career->schema_json ?? '') }}</textarea>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="is_published" value="1" class="form-check-input" id="is_published"
                @checked(old('is_published', $career->is_published ?? false))>

            <label for="is_published" class="form-check-label" style="margin: 10px;">
                Publish Career
            </label>
        </div>

    </div>
</div>
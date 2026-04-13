@php
    $isEdit = isset($post);
    $selectedCategories = old('category_ids', $isEdit ? $post->categories->pluck('id')->all() : []);
    $selectedTags = old('tag_ids', $isEdit ? $post->tags->pluck('id')->all() : []);
    $publishedValue = old('published_at', $isEdit && $post->published_at ? $post->published_at->format('Y-m-d\\TH:i') : '');
@endphp

@if ($errors->any())
    <div class="rounded-base border border-red-300 bg-red-50 p-4 text-sm text-red-700">
        <ul class="list-disc ps-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ $isEdit ? route('admin.posts.update', $post->id) : route('admin.posts.store') }}" method="POST" class="space-y-4">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div class="space-y-2 md:col-span-2">
            <label class="text-sm font-medium" for="title">Title</label>
            <input id="title" type="text" name="title" value="{{ old('title', $post->title ?? '') }}" required class="w-full rounded-md border border-default px-3 py-2">
        </div>

        <div class="space-y-2 md:col-span-2">
            <label class="text-sm font-medium" for="slug">Slug</label>
            <input id="slug" type="text" name="slug" value="{{ old('slug', $post->slug ?? '') }}" class="w-full rounded-md border border-default px-3 py-2">
            <p class="text-xs text-body">Leave blank to auto-generate from title.</p>
        </div>

        <div class="space-y-2 md:col-span-2">
            <label class="text-sm font-medium" for="summary">Summary</label>
            <textarea id="summary" name="summary" rows="2" class="w-full rounded-md border border-default px-3 py-2">{{ old('summary', $post->summary ?? '') }}</textarea>
        </div>

        <div class="space-y-2 md:col-span-2">
            <label class="text-sm font-medium" for="description">Description</label>
            <textarea id="description" name="description" rows="6" required class="w-full rounded-md border border-default px-3 py-2">{{ old('description', $post->description ?? '') }}</textarea>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-medium" for="meta_title">Meta Title</label>
            <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $post->meta_title ?? '') }}" class="w-full rounded-md border border-default px-3 py-2">
        </div>

        <div class="space-y-2">
            <label class="text-sm font-medium" for="meta_description">Meta Description</label>
            <textarea id="meta_description" name="meta_description" rows="2" class="w-full rounded-md border border-default px-3 py-2">{{ old('meta_description', $post->meta_description ?? '') }}</textarea>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-medium" for="category_ids">Categories</label>
            <select id="category_ids" name="category_ids[]" multiple class="w-full rounded-md border border-default px-3 py-2">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ in_array($category->id, (array) $selectedCategories, true) ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-medium" for="tag_ids">Tags</label>
            <select id="tag_ids" name="tag_ids[]" multiple class="w-full rounded-md border border-default px-3 py-2">
                @foreach ($tags as $tag)
                    <option value="{{ $tag->id }}" {{ in_array($tag->id, (array) $selectedTags, true) ? 'selected' : '' }}>
                        {{ $tag->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-medium" for="published_at">Published At</label>
            <input id="published_at" type="datetime-local" name="published_at" value="{{ $publishedValue }}" class="w-full rounded-md border border-default px-3 py-2">
        </div>

        <div class="flex items-center gap-2 pt-6">
            <input id="is_published" type="checkbox" name="is_published" value="1" {{ old('is_published', $post->is_published ?? false) ? 'checked' : '' }} class="h-4 w-4 rounded border-default">
            <label class="text-sm font-medium" for="is_published">Is Published</label>
        </div>
    </div>

    <div class="flex gap-2">
        <button type="submit" class="rounded-md bg-fg-brand px-4 py-2 text-black">
            {{ $isEdit ? 'Update Post' : 'Create Post' }}
        </button>
        <a href="{{ route('admin.posts.index') }}" class="rounded-md border border-default px-4 py-2 text-body">Cancel</a>
    </div>
</form>

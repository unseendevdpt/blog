@php
    $isEdit = isset($category);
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

<form action="{{ $isEdit ? route('admin.categories.update', $category->id) : route('admin.categories.store') }}" method="POST" class="space-y-4">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div class="space-y-2">
            <label class="text-sm font-medium" for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required class="w-full rounded-md border border-default px-3 py-2">
        </div>

        <div class="space-y-2">
            <label class="text-sm font-medium" for="slug">Slug</label>
            <input id="slug" type="text" name="slug" value="{{ old('slug', $category->slug ?? '') }}" class="w-full rounded-md border border-default px-3 py-2">
            <p class="text-xs text-body">Leave blank to auto-generate from name.</p>
        </div>

        <div class="space-y-2 md:col-span-2">
            <label class="text-sm font-medium" for="parent_id">Parent Category</label>
            <select id="parent_id" name="parent_id" class="w-full rounded-md border border-default px-3 py-2">
                <option value="">None</option>
                @foreach ($parents as $parent)
                    <option value="{{ $parent->id }}" {{ (string) old('parent_id', $category->parent_id ?? '') === (string) $parent->id ? 'selected' : '' }}>
                        {{ $parent->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="flex gap-2">
        <button type="submit" class="rounded-md bg-fg-brand px-4 py-2 text-black">
            {{ $isEdit ? 'Update Category' : 'Create Category' }}
        </button>
        <a href="{{ route('admin.categories.index') }}" class="rounded-md border border-default px-4 py-2 text-body">Cancel</a>
    </div>
</form>

@php
    $isEdit = isset($tag);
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

<form action="{{ $isEdit ? route('admin.tags.update', $tag->id) : route('admin.tags.store') }}" method="POST" class="space-y-4">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="space-y-2">
        <label class="text-sm font-medium" for="name">Name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $tag->name ?? '') }}" required class="w-full rounded-md border border-default px-3 py-2">
    </div>

    <div class="flex gap-2">
        <button type="submit" class="rounded-md bg-fg-brand px-4 py-2 text-black">
            {{ $isEdit ? 'Update Tag' : 'Create Tag' }}
        </button>
        <a href="{{ route('admin.tags.index') }}" class="rounded-md border border-default px-4 py-2 text-body">Cancel</a>
    </div>
</form>

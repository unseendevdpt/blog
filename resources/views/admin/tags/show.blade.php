<x-layouts::app :title="__('Tags')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="flex items-center justify-between">
            <h1 class="text-lg font-semibold text-heading">Tag Details</h1>
            <div class="flex gap-2">
                <a href="{{ route('admin.tags.edit', $tag->id) }}" class="rounded-md bg-fg-brand px-4 py-2 text-black">Edit</a>
                <a href="{{ route('admin.tags.index') }}" class="rounded-md border border-default px-4 py-2 text-body">Back</a>
            </div>
        </div>

        <div class="rounded-base border border-default bg-neutral-primary-soft p-4">
            <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <dt class="text-xs uppercase text-body">Name</dt>
                    <dd class="text-sm text-heading">{{ $tag->name }}</dd>
                </div>
            </dl>
        </div>
    </div>
</x-layouts::app>

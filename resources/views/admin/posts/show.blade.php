<x-layouts::app :title="__('Posts')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="flex items-center justify-between">
            <h1 class="text-lg font-semibold text-heading">Post Details</h1>
            <div class="flex gap-2">
                <a href="{{ route('admin.posts.edit', $post->id) }}" class="rounded-md bg-fg-brand px-4 py-2 text-black">Edit</a>
                <a href="{{ route('admin.posts.index') }}" class="rounded-md border border-default px-4 py-2 text-body">Back</a>
            </div>
        </div>

        <div class="rounded-base border border-default bg-neutral-primary-soft p-4 space-y-4">
            <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <dt class="text-xs uppercase text-body">Title</dt>
                    <dd class="text-sm text-heading">{{ $post->title }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-body">Slug</dt>
                    <dd class="text-sm text-heading">{{ $post->slug }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-body">Author</dt>
                    <dd class="text-sm text-heading">{{ $post->author?->name ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-body">Published</dt>
                    <dd class="text-sm text-heading">{{ $post->is_published ? 'Yes' : 'No' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-body">Published At</dt>
                    <dd class="text-sm text-heading">{{ $post->published_at ? $post->published_at->format('Y-m-d H:i') : 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-body">Categories</dt>
                    <dd class="text-sm text-heading">
                        {{ $post->categories->pluck('name')->implode(', ') ?: 'N/A' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-body">Tags</dt>
                    <dd class="text-sm text-heading">
                        {{ $post->tags->pluck('name')->implode(', ') ?: 'N/A' }}
                    </dd>
                </div>
            </dl>

            <div>
                <dt class="text-xs uppercase text-body">Summary</dt>
                <dd class="text-sm text-heading whitespace-pre-line">{{ $post->summary ?: 'N/A' }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase text-body">Description</dt>
                <dd class="text-sm text-heading whitespace-pre-line">{{ $post->description }}</dd>
            </div>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <dt class="text-xs uppercase text-body">Meta Title</dt>
                    <dd class="text-sm text-heading">{{ $post->meta_title ?: 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-body">Meta Description</dt>
                    <dd class="text-sm text-heading whitespace-pre-line">{{ $post->meta_description ?: 'N/A' }}</dd>
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>

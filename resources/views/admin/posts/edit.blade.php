<x-layouts::app :title="__('Posts')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <h1 class="text-lg font-semibold text-heading">Edit Post</h1>
        @include('admin.posts.__form', ['post' => $post, 'categories' => $categories, 'tags' => $tags])
    </div>
</x-layouts::app>

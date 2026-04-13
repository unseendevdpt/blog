<x-layouts::app :title="__('Tags')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <h1 class="text-lg font-semibold text-heading">Edit Tag</h1>
        @include('admin.tags.__form', ['tag' => $tag])
    </div>
</x-layouts::app>

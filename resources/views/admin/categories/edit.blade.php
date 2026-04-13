<x-layouts::app :title="__('Categories')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <h1 class="text-lg font-semibold text-heading">Edit Category</h1>
        @include('admin.categories.__form', ['category' => $category, 'parents' => $parents])
    </div>
</x-layouts::app>

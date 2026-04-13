<x-layouts::app :title="__('Categories')">
    <a href="{{ route('admin.categories.create') }}" class="absolute top-4 right-4 bg-fg-brand text-black px-4 py-2 rounded-md hover:bg-fg-brand-hover focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-fg-brand">
        Create Category
    </a>
    <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
        <table class="w-full text-sm text-left rtl:text-right text-body">
            <thead class="bg-neutral-secondary-soft border-b border-default">
                <tr>
                    <th scope="col" class="px-6 py-3 font-medium">Name</th>
                    <th scope="col" class="px-6 py-3 font-medium">Slug</th>
                    <th scope="col" class="px-6 py-3 font-medium">Parent</th>
                    <th scope="col" class="px-6 py-3 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                        <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                            {{ $category->name }}
                        </th>
                        <td class="px-6 py-4">{{ $category->slug }}</td>
                        <td class="px-6 py-4">{{ $category->parent?->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.categories.show', $category->id) }}" class="font-medium text-fg-brand hover:underline">Show</a>
                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="font-medium text-fg-brand hover:underline">Edit</a>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-medium text-fg-brand hover:underline" onclick="return confirm('Are you sure you want to delete this category?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                        <td colspan="4" class="px-6 py-4 text-center text-body">No categories found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts::app>

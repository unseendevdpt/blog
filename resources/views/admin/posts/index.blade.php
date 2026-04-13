<x-layouts::app :title="__('Posts')">
    <a href="{{ route('admin.posts.create') }}" class="bg-fg-brand text-black px-4 py-2 rounded-md hover:bg-fg-brand-hover focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-fg-brand color-blue-600">
        Create Post
    </a>
    <h1 class="text-3xl font-bold underline text-blue-600">
  Hello world!
</h1>
    <div class="overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
        <table class="w-full text-sm text-left rtl:text-right text-body">
            <thead class="bg-neutral-secondary-soft border-b border-default">
                <tr>
                    <th scope="col" class="px-6 py-3 font-medium">Title</th>
                    <th scope="col" class="px-6 py-3 font-medium">Slug</th>
                    <th scope="col" class="px-6 py-3 font-medium">Author</th>
                    <th scope="col" class="px-6 py-3 font-medium">Published</th>
                    <th scope="col" class="px-6 py-3 font-medium">Categories</th>
                    <th scope="col" class="px-6 py-3 font-medium">Tags</th>
                    <th scope="col" class="px-6 py-3 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posts as $post)
                    <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                        <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                            {{ $post->title }}
                        </th>
                        <td class="px-6 py-4">{{ $post->slug }}</td>
                        <td class="px-6 py-4">{{ $post->author?->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4">
                            {{ $post->is_published ? ($post->published_at ? $post->published_at->format('Y-m-d H:i') : 'Yes') : 'No' }}
                        </td>
                        <td class="px-6 py-4">{{ $post->categories->count() }}</td>
                        <td class="px-6 py-4">{{ $post->tags->count() }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.posts.show', $post->id) }}" class="font-medium text-fg-brand hover:underline">Show</a>
                            <a href="{{ route('admin.posts.edit', $post->id) }}" class="font-medium text-fg-brand hover:underline">Edit</a>
                            <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-medium text-fg-brand hover:underline" onclick="return confirm('Are you sure you want to delete this post?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                        <td colspan="7" class="px-6 py-4 text-center text-body">No posts found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts::app>

<x-layouts::app :title="__('Users')">
    <a href="{{ route('admin.users.create') }}" class="absolute top-4 right-4 bg-fg-brand text-black px-4 py-2 rounded-md hover:bg-fg-brand-hover focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-fg-brand">
        Create User
    </a>
    <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
        
        <table class="w-full text-sm text-left rtl:text-right text-body">
            <thead class="bg-neutral-secondary-soft border-b border-default">
                <tr>
                    <th scope="col" class="px-6 py-3 font-medium">
                        Name
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium">
                        Email
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium">
                        Phone Number
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium">
                        Address
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium">
                        Last Login At
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium">
                        Is Active
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                        {{ $user->name }}
                    </th>
                    <td class="px-6 py-4">
                        {{ $user->email }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $user->phone_number }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $user->address }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $user->last_login_at ? $user->last_login_at->format('Y-m-d H:i') : 'N/A' }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $user->is_active ? 'Yes' : 'No' }}
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.users.show', $user->id) }}" class="font-medium text-fg-brand hover:underline">Show</a>
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="font-medium text-fg-brand hover:underline">Edit</a>
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-medium text-fg-brand hover:underline" onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                    <td colspan="7" class="px-6 py-4 text-center text-body">
                        No users found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts::app>

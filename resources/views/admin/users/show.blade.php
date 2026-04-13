<x-layouts::app :title="__('Users')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="flex items-center justify-between">
            <h1 class="text-lg font-semibold text-heading">User Details</h1>
            <div class="flex gap-2">
                <a href="{{ route('admin.users.edit', $user->id) }}" class="rounded-md bg-fg-brand px-4 py-2 text-black">Edit</a>
                <a href="{{ route('admin.users.index') }}" class="rounded-md border border-default px-4 py-2 text-body">Back</a>
            </div>
        </div>

        <div class="rounded-base border border-default bg-neutral-primary-soft p-4">
            <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <dt class="text-xs uppercase text-body">Name</dt>
                    <dd class="text-sm text-heading">{{ $user->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-body">Email</dt>
                    <dd class="text-sm text-heading">{{ $user->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-body">Phone Number</dt>
                    <dd class="text-sm text-heading">{{ $user->phone_number ?: 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-body">Address</dt>
                    <dd class="text-sm text-heading">{{ $user->address ?: 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-body">Last Login At</dt>
                    <dd class="text-sm text-heading">{{ $user->last_login_at ? $user->last_login_at->format('Y-m-d H:i') : 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-body">Is Active</dt>
                    <dd class="text-sm text-heading">{{ $user->is_active ? 'Yes' : 'No' }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-xs uppercase text-body">Introduction</dt>
                    <dd class="text-sm text-heading whitespace-pre-line">{{ $user->intrduction ?: 'N/A' }}</dd>
                </div>
            </dl>
        </div>
    </div>
</x-layouts::app>

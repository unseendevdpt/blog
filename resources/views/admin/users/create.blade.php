<x-layouts::app :title="__('Users')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <h1 class="text-lg font-semibold text-heading">Create User</h1>
        @include('admin.users.__form')
    </div>
</x-layouts::app>

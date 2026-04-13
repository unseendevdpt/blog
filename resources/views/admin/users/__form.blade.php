@php
    $isEdit = isset($user);
    $lastLoginValue = old('last_login_at', $isEdit && $user->last_login_at ? $user->last_login_at->format('Y-m-d\\TH:i') : '');
@endphp

@if ($errors->any())
    <div class="rounded-base border border-red-300 bg-red-50 p-4 text-sm text-red-700">
        <ul class="list-disc ps-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ $isEdit ? route('admin.users.update', $user->id) : route('admin.users.store') }}" method="POST" class="space-y-4">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div class="space-y-2">
            <label class="text-sm font-medium" for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required class="w-full rounded-md border border-default px-3 py-2">
        </div>

        <div class="space-y-2">
            <label class="text-sm font-medium" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required class="w-full rounded-md border border-default px-3 py-2">
        </div>

        <div class="space-y-2">
            <label class="text-sm font-medium" for="phone_number">Phone Number</label>
            <input id="phone_number" type="text" name="phone_number" value="{{ old('phone_number', $user->phone_number ?? '') }}" class="w-full rounded-md border border-default px-3 py-2">
        </div>

        <div class="space-y-2">
            <label class="text-sm font-medium" for="address">Address</label>
            <input id="address" type="text" name="address" value="{{ old('address', $user->address ?? '') }}" class="w-full rounded-md border border-default px-3 py-2">
        </div>

        <div class="space-y-2">
            <label class="text-sm font-medium" for="last_login_at">Last Login At</label>
            <input id="last_login_at" type="datetime-local" name="last_login_at" value="{{ $lastLoginValue }}" class="w-full rounded-md border border-default px-3 py-2">
        </div>

        <div class="flex items-center gap-2 pt-6">
            <input id="is_active" type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }} class="h-4 w-4 rounded border-default">
            <label class="text-sm font-medium" for="is_active">Is Active</label>
        </div>
    </div>

    <div class="space-y-2">
        <label class="text-sm font-medium" for="intrduction">Introduction</label>
        <textarea id="intrduction" name="intrduction" rows="4" class="w-full rounded-md border border-default px-3 py-2">{{ old('intrduction', $user->intrduction ?? '') }}</textarea>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div class="space-y-2">
            <label class="text-sm font-medium" for="password">Password</label>
            <input id="password" type="password" name="password" {{ $isEdit ? '' : 'required' }} class="w-full rounded-md border border-default px-3 py-2">
        </div>

        <div class="space-y-2">
            <label class="text-sm font-medium" for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" {{ $isEdit ? '' : 'required' }} class="w-full rounded-md border border-default px-3 py-2">
        </div>
    </div>

    @if ($isEdit)
        <p class="text-xs text-body">Leave the password fields blank to keep the current password.</p>
    @endif

    <div class="flex gap-2">
        <button type="submit" class="rounded-md bg-fg-brand px-4 py-2 text-black">
            {{ $isEdit ? 'Update User' : 'Create User' }}
        </button>
        <a href="{{ route('admin.users.index') }}" class="rounded-md border border-default px-4 py-2 text-body">Cancel</a>
    </div>
</form>

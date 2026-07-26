<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div class="flex items-center min-w-0">
                <a href="{{ route('admin.users.index') }}" class="text-secondary-text hover:text-primary transition mr-4 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight truncate">
                    {{ __('Manage User') }}: {{ $user->name }}
                </h2>
            </div>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="mb-4 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-border p-6 max-w-5xl">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('admin.users.partials.edit-form', ['user' => $user])

            <div class="mt-6 flex justify-end gap-3 border-t border-border pt-4">
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-white border border-border rounded-lg text-secondary-text hover:bg-gray-50 transition font-medium">
                    Back to users
                </a>
                <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">
                    Save changes
                </button>
            </div>
        </form>
    </div>
</x-app-layout>

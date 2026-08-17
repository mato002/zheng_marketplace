<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center gap-3">
            <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
                {{ __('User Management') }}
            </h2>
            <button type="button" x-data x-on:click.prevent="$dispatch('open-modal', 'create-user')" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm text-sm sm:text-base whitespace-nowrap">
                + Add User
            </button>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="mb-4 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 bg-danger/10 border border-danger/20 text-danger px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <x-admin.data-toolbar resource="users" :paginator="$users" placeholder="Search users by name or email..." />

    <x-admin.bulk-table resource="users">
    <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden">
        <div class="p-4 border-b border-border bg-gray-50 flex justify-between items-center">
            <h3 class="font-semibold text-primary-text">All Users</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-secondary-text">
                <thead class="text-xs text-primary-text uppercase bg-gray-50 border-b border-border">
                    <tr>
                        <x-admin.bulk-check-all />
                        <th scope="col" class="px-6 py-4">User</th>
                        <th scope="col" class="px-6 py-4">Role</th>
                        <th scope="col" class="px-6 py-4">Status</th>
                        <th scope="col" class="px-6 py-4">Registered</th>
                        <th scope="col" class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr class="bg-white border-b border-border hover:bg-gray-50 transition">
                            <x-admin.bulk-check :id="$user->id" />
                            <td class="px-6 py-4">
                                <div class="font-medium text-primary-text">{{ $user->name }}</div>
                                <div class="text-xs text-secondary-text mt-1">{{ $user->email }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($user->isAdmin())
                                    <span class="bg-primary/10 text-primary px-2.5 py-0.5 rounded-full text-xs font-medium border border-primary/20">Admin</span>
                                @elseif($user->role === 'seller')
                                    <span class="bg-indigo-50 text-indigo-700 px-2.5 py-0.5 rounded-full text-xs font-medium border border-indigo-200">Seller</span>
                                @else
                                    <span class="bg-gray-100 text-secondary-text px-2.5 py-0.5 rounded-full text-xs font-medium border border-border">User</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($user->status === 'active')
                                    <span class="bg-success/10 text-success px-2.5 py-0.5 rounded-full text-xs font-medium border border-success/20">Active</span>
                                @elseif($user->isSuspended())
                                    <span class="bg-warning/10 text-warning px-2.5 py-0.5 rounded-full text-xs font-medium border border-warning/20">Suspended</span>
                                @elseif($user->isBanned())
                                    <span class="bg-danger/10 text-danger px-2.5 py-0.5 rounded-full text-xs font-medium border border-danger/20">Banned</span>
                                @else
                                    <span class="bg-gray-100 text-secondary-text px-2.5 py-0.5 rounded-full text-xs font-medium border border-border">{{ ucfirst($user->status) }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                {{ $user->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button type="button" x-data x-on:click.prevent="$dispatch('open-modal', 'edit-user-{{ $user->id }}')" class="text-primary hover:text-primary-hover font-medium">
                                    Manage
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-secondary-text">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="px-6 py-4 border-t border-border">
                {{ $users->links() }}
            </div>
        @endif
    </div>
    </x-admin.bulk-table>

    <x-modal name="create-user" :show="old('_form_type') === 'create_user'" focusable>
        <form action="{{ route('admin.users.store') }}" method="POST" class="p-6">
            @csrf
            <input type="hidden" name="_form_type" value="create_user">

            <h2 class="text-lg font-medium text-primary-text mb-4">Create User</h2>

            <div class="space-y-4">
                <div>
                    <x-input-label for="create_name" :value="__('Name')" />
                    <x-text-input id="create_name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="create_email" :value="__('Email')" />
                    <x-text-input id="create_email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="create_password" :value="__('Password')" />
                        <x-text-input id="create_password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="create_password_confirmation" :value="__('Confirm Password')" />
                        <x-text-input id="create_password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="create_role" :value="__('Role')" />
                        <select id="create_role" name="role" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text" required>
                            <option value="user" {{ old('role', 'user') === 'user' ? 'selected' : '' }}>Standard User</option>
                            <option value="seller" {{ old('role') === 'seller' ? 'selected' : '' }}>Seller</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                        </select>
                        <x-input-error :messages="$errors->get('role')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="create_status" :value="__('Status')" />
                        <select id="create_status" name="status" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text" required>
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="suspended" {{ old('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                            <option value="banned" {{ old('status') === 'banned' ? 'selected' : '' }}>Banned</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 bg-white border border-border rounded-lg text-secondary-text hover:bg-gray-50 transition font-medium">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">
                    Create User
                </button>
            </div>
        </form>
    </x-modal>

    @foreach($users as $user)
        <x-modal name="edit-user-{{ $user->id }}" maxWidth="6xl" :show="old('_form_type') === 'edit_user_'.$user->id" focusable>
            <div class="p-6 max-h-[90vh] overflow-y-auto">
                <div class="flex items-start justify-between gap-4 mb-6 pb-4 border-b border-border">
                    <div>
                        <h2 class="text-lg font-semibold text-primary-text">Manage user</h2>
                        <p class="text-sm text-secondary-text mt-1">Update profile, security, and access for {{ $user->name }}.</p>
                    </div>
                    @if(auth()->id() !== $user->id)
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="require-confirm shrink-0" data-confirm-title="Delete user?" data-confirm-text="This permanently removes {{ $user->name }}. Users with orders or services cannot be deleted." data-confirm-button="Yes, delete">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-danger hover:text-red-700 font-medium">Delete</button>
                        </form>
                    @endif
                </div>

                <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @include('admin.users.partials.edit-form', ['user' => $user, 'fieldPrefix' => 'edit_'.$user->id.'_'])

                    <div class="mt-6 flex justify-end gap-3 border-t border-border pt-4">
                        <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 bg-white border border-border rounded-lg text-secondary-text hover:bg-gray-50 transition font-medium">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">
                            Save changes
                        </button>
                    </div>
                </form>
            </div>
        </x-modal>
    @endforeach
</x-app-layout>

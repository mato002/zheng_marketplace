@props([
    'user',
    'fieldPrefix' => '',
])

@php
    $id = fn (string $name) => $fieldPrefix.$name;
@endphp

<input type="hidden" name="_form_type" value="edit_user_{{ $user->id }}">

<div class="flex flex-col lg:flex-row lg:items-start gap-6">
    <div class="lg:w-56 shrink-0 rounded-lg border border-border bg-gray-50 p-4 text-center lg:text-left">
        @if($user->avatarUrl())
            <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="w-16 h-16 rounded-full object-cover mx-auto lg:mx-0 border border-border mb-3">
        @else
            <div class="w-16 h-16 rounded-full bg-white border border-border flex items-center justify-center mx-auto lg:mx-0 mb-3 text-xl font-bold text-secondary-text">
                {{ $user->avatarInitial() }}
            </div>
        @endif
        <p class="font-semibold text-primary-text">{{ $user->name }}</p>
        <p class="text-xs text-secondary-text break-all mt-1">#{{ $user->id }} · {{ $user->email }}</p>
        <div class="flex flex-wrap justify-center lg:justify-start gap-1.5 mt-3">
            @if($user->isAdmin())
                <span class="bg-primary/10 text-primary px-2 py-0.5 rounded-full text-[10px] font-medium border border-primary/20">Admin</span>
            @elseif($user->role === 'seller')
                <span class="bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded-full text-[10px] font-medium border border-indigo-200">Seller</span>
            @else
                <span class="bg-gray-100 text-secondary-text px-2 py-0.5 rounded-full text-[10px] font-medium border border-border">User</span>
            @endif
            @if($user->status === 'active')
                <span class="bg-success/10 text-success px-2 py-0.5 rounded-full text-[10px] font-medium border border-success/20">Active</span>
            @elseif($user->isSuspended())
                <span class="bg-warning/10 text-warning px-2 py-0.5 rounded-full text-[10px] font-medium border border-warning/20">Suspended</span>
            @elseif($user->isBanned())
                <span class="bg-danger/10 text-danger px-2 py-0.5 rounded-full text-[10px] font-medium border border-danger/20">Banned</span>
            @endif
        </div>
        <dl class="mt-4 space-y-2 text-xs text-left border-t border-border pt-3">
            <div class="flex justify-between gap-2">
                <dt class="text-secondary-text">Registered</dt>
                <dd class="font-medium text-primary-text">{{ $user->created_at->format('M d, Y') }}</dd>
            </div>
            <div class="flex justify-between gap-2">
                <dt class="text-secondary-text">Orders</dt>
                <dd class="font-medium text-primary-text">{{ $user->orders_count ?? $user->orders()->count() }}</dd>
            </div>
            <div class="flex justify-between gap-2">
                <dt class="text-secondary-text">Tickets</dt>
                <dd class="font-medium text-primary-text">{{ $user->tickets_count ?? $user->tickets()->count() }}</dd>
            </div>
            <div class="flex justify-between gap-2">
                <dt class="text-secondary-text">Wishlist</dt>
                <dd class="font-medium text-primary-text">{{ $user->wishlists_count ?? $user->wishlists()->count() }}</dd>
            </div>
            @if(($user->seller_services_count ?? $user->sellerServices()->count()) > 0)
                <div class="flex justify-between gap-2">
                    <dt class="text-secondary-text">Listings</dt>
                    <dd class="font-medium text-primary-text">{{ $user->seller_services_count ?? $user->sellerServices()->count() }}</dd>
                </div>
            @endif
        </dl>
    </div>

    <div class="flex-1 min-w-0 space-y-5">
        <div>
            <h4 class="text-sm font-semibold text-primary-text uppercase tracking-wide mb-3">Profile</h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <x-input-label :for="$id('name')" :value="__('Full name')" />
                    <x-text-input :id="$id('name')" class="block mt-1 w-full" type="text" name="name" :value="old('name', $user->name)" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
                <div>
                    <x-input-label :for="$id('email')" :value="__('Email address')" />
                    <x-text-input :id="$id('email')" class="block mt-1 w-full" type="email" name="email" :value="old('email', $user->email)" required />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>
                <div>
                    <x-input-label :for="$id('phone')" :value="__('Phone (optional)')" />
                    <x-text-input :id="$id('phone')" class="block mt-1 w-full" type="text" name="phone" :value="old('phone', $user->phone)" placeholder="+1 555 000 0000" />
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>
                <div class="sm:col-span-2">
                    <x-input-label :for="$id('avatar')" :value="__('Profile photo')" />
                    <input :id="$id('avatar')" name="avatar" type="file" accept="image/*" class="block mt-1 w-full text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
                    @if($user->avatar)
                        <label class="mt-2 inline-flex items-center gap-2 text-sm text-secondary-text">
                            <input type="checkbox" name="remove_avatar" value="1" class="rounded border-border text-primary focus:ring-primary">
                            Remove current photo
                        </label>
                    @endif
                    <x-input-error :messages="$errors->get('avatar')" class="mt-2" />
                </div>
            </div>
        </div>

        <div>
            <h4 class="text-sm font-semibold text-primary-text uppercase tracking-wide mb-3">Security</h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label :for="$id('password')" :value="__('New password')" />
                    <x-password-input :id="$id('password')" name="password" autocomplete="new-password" class="block mt-1 w-full" />
                    <p class="text-xs text-secondary-text mt-1">Leave blank to keep current password.</p>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>
                <div>
                    <x-input-label :for="$id('password_confirmation')" :value="__('Confirm new password')" />
                    <x-password-input :id="$id('password_confirmation')" name="password_confirmation" autocomplete="new-password" class="block mt-1 w-full" />
                </div>
                <div class="sm:col-span-2">
                    <label class="inline-flex items-start gap-3 cursor-pointer">
                        <input type="hidden" name="email_verified" value="0">
                        <input type="checkbox" name="email_verified" value="1" class="mt-0.5 rounded border-border text-primary focus:ring-primary w-5 h-5" @checked((bool) old('email_verified', $user->hasVerifiedEmail()))>
                        <span>
                            <span class="block text-sm font-medium text-primary-text">Email verified</span>
                            <span class="block text-xs text-secondary-text">Mark verified if the user confirmed their mailbox.</span>
                        </span>
                    </label>
                    <x-input-error :messages="$errors->get('email_verified')" class="mt-2" />
                </div>
            </div>
        </div>

        <div x-data="{ status: @js(old('status', $user->status)) }">
            <h4 class="text-sm font-semibold text-primary-text uppercase tracking-wide mb-3">Access &amp; status</h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label :for="$id('role')" :value="__('Account role')" />
                    <select :id="$id('role')" name="role" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text" @disabled(auth()->id() === $user->id)>
                        <option value="user" @selected(old('role', $user->role) === 'user')>Standard user</option>
                        <option value="seller" @selected(old('role', $user->role) === 'seller')>Seller</option>
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>Administrator</option>
                    </select>
                    @if(auth()->id() === $user->id)
                        <input type="hidden" name="role" value="{{ $user->role }}">
                    @endif
                    <x-input-error :messages="$errors->get('role')" class="mt-2" />
                </div>
                <div>
                    <x-input-label :for="$id('status')" :value="__('Account status')" />
                    <select :id="$id('status')" name="status" x-model="status" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text" @disabled(auth()->id() === $user->id)>
                        <option value="active">Active</option>
                        <option value="suspended">Suspended</option>
                        <option value="banned">Banned (permanent)</option>
                    </select>
                    @if(auth()->id() === $user->id)
                        <input type="hidden" name="status" value="{{ $user->status }}">
                    @endif
                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                </div>
                <div class="sm:col-span-2" x-show="status === 'suspended'" x-cloak>
                    <x-input-label :for="$id('suspended_until')" :value="__('Suspended until')" />
                    <x-text-input
                        :id="$id('suspended_until')"
                        class="block mt-1 w-full sm:max-w-xs"
                        type="datetime-local"
                        name="suspended_until"
                        :value="old('suspended_until', $user->suspended_until?->format('Y-m-d\TH:i'))"
                    />
                    <x-input-error :messages="$errors->get('suspended_until')" class="mt-2" />
                </div>
            </div>
        </div>
    </div>
</div>

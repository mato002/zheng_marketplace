<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\AdminTable;
use App\Support\StoredUpload;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = AdminTable::query('users', $request)
            ->withCount(['orders', 'tickets', 'wishlists', 'sellerServices'])
            ->latest()
            ->paginate(AdminTable::perPage($request))
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', 'in:admin,user,seller'],
            'status' => ['required', 'in:active,suspended,banned'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'status' => $validated['status'],
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $user->loadCount(['orders', 'tickets', 'wishlists', 'sellerServices']);

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $isSelf = auth()->id() === $user->id;

        if ($isSelf && $request->input('role') !== $user->role) {
            return redirect()->back()->with('error', 'You cannot change your own role.');
        }

        if ($isSelf && in_array($request->input('status'), ['suspended', 'banned'], true)) {
            return redirect()->back()->with('error', 'You cannot suspend or ban your own account.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'role' => ['required', 'in:admin,user,seller'],
            'status' => ['required', 'in:active,suspended,banned'],
            'suspended_until' => [
                Rule::requiredIf($request->input('status') === 'suspended'),
                'nullable',
                'date',
                'after:now',
            ],
            'email_verified' => ['sometimes', 'boolean'],
            'remove_avatar' => ['sometimes', 'boolean'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ]);

        $user->name = $validated['name'];
        $user->email = strtolower($validated['email']);
        $user->phone = $validated['phone'] ?? null;
        $user->role = $validated['role'];
        $user->status = $validated['status'];

        if ($validated['status'] === 'suspended') {
            $user->suspended_until = $validated['suspended_until'];
        } else {
            $user->suspended_until = null;
        }

        if ($request->boolean('email_verified')) {
            $user->email_verified_at ??= now();
        } else {
            $user->email_verified_at = null;
        }

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $oldAvatar = $user->avatar;
        $newAvatar = null;

        if ($request->boolean('remove_avatar')) {
            $user->avatar = null;
        } elseif ($request->hasFile('avatar')) {
            $newAvatar = StoredUpload::storeOrFail(
                $request->file('avatar'),
                'avatars',
                'avatar'
            );
            $user->avatar = $newAvatar;
        }

        try {
            $user->save();
        } catch (\Throwable $exception) {
            StoredUpload::delete($newAvatar);
            throw $exception;
        }

        if (($newAvatar || $request->boolean('remove_avatar')) && $oldAvatar) {
            StoredUpload::delete($oldAvatar);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'You cannot delete your own account from admin.');
        }

        if ($user->isAdmin() && User::query()->where('role', 'admin')->count() <= 1) {
            return redirect()->back()->with('error', 'Cannot delete the last administrator account.');
        }

        if ($user->orders()->exists() || $user->sellerServices()->exists()) {
            return redirect()->back()->with('error', 'This user has orders or services linked to their account. Suspend or ban them instead of deleting.');
        }

        StoredUpload::delete($user->avatar);
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}

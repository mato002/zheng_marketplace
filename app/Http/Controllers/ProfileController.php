<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Support\ProfileContext;
use App\Support\StoredUpload;
use App\Support\UserSessionManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $data = $this->profileViewData($request);

        if (ProfileContext::usesAdminLayout($request)) {
            return view('admin.profile.edit', $data);
        }

        return view('profile.edit', $data);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->safe()->only(['name', 'email', 'phone']);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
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

        return Redirect::route(ProfileContext::editRouteName($request))
            ->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        $avatar = $user->avatar;

        Auth::logout();

        $user->delete();
        StoredUpload::delete($avatar);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * @return array<string, mixed>
     */
    private function profileViewData(Request $request): array
    {
        $user = $request->user();

        return [
            'user' => $user,
            'sessions' => UserSessionManager::forUser($user),
            'databaseSessionsEnabled' => UserSessionManager::usesDatabaseSessions(),
            'profileRoutes' => ProfileContext::routes($request),
        ];
    }
}

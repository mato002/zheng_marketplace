<?php

namespace App\Http\Controllers;

use App\Support\UserSessionManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActiveSessionController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('profile.sessions', [
            'user' => $user,
            'sessions' => UserSessionManager::forUser($user),
            'databaseSessionsEnabled' => UserSessionManager::usesDatabaseSessions(),
        ]);
    }

    public function destroy(Request $request, string $session): RedirectResponse
    {
        $deleted = UserSessionManager::destroy($request->user(), $session);

        if (! $deleted) {
            return back()->withErrors([
                'sessions' => 'That session could not be ended. You cannot end your current session here — use Log out instead.',
            ]);
        }

        return back()->with('status', 'session-revoked');
    }

    public function destroyOthers(Request $request): RedirectResponse
    {
        $count = UserSessionManager::destroyOthers($request->user());

        return back()->with('status', 'other-sessions-revoked')
            ->with('revoked_count', $count);
    }
}

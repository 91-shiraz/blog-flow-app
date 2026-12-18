<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Blog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('admin.profile', [
            'user' => $user,
            'stats' => [
                'blogs' => Blog::where('user_id', $user->id)->count(),
                'published' => Blog::where('user_id', $user->id)->published()->count(),
                'views' => (int) Blog::where('user_id', $user->id)->sum('views'),
            ],
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->validate([
            'avatar' => ['nullable', 'url', 'max:2048'],
            'avatar_file' => ['nullable', 'image', 'max:2048'],
        ]);

        $user = $request->user();
        $user->fill($request->validated());

        if ($request->hasFile('avatar_file')) {
            if (Str::startsWith($user->avatar ?? '', '/storage/')) {
                Storage::disk('public')->delete(Str::after($user->avatar, '/storage/'));
            }

            $avatarPath = $request->file('avatar_file')->store('avatars', 'public');
            $user->avatar = asset('storage/'.$avatarPath);
        } elseif ($request->has('avatar')) {
            $user->avatar = $request->string('avatar')->toString();
        }

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return Redirect::route('profile.edit')->with('status', 'password-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}

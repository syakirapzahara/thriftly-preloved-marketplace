<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
            'bio' => ['nullable', 'string', 'max:250'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'reset_avatar' => ['nullable', 'boolean'],
            'reset_banner' => ['nullable', 'boolean'],
        ]);

        $newFiles = [];
        $oldFilesToDelete = [];

        $avatarPath = $user->avatar;
        if ($request->boolean('reset_avatar')) {
            if ($user->avatar && ! str_starts_with($user->avatar, 'http')) {
                $oldFilesToDelete[] = $user->avatar;
            }
            $avatarPath = null;
        } elseif ($request->hasFile('avatar')) {
            if ($user->avatar && ! str_starts_with($user->avatar, 'http')) {
                $oldFilesToDelete[] = $user->avatar;
            }
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $newFiles[] = $avatarPath;
        }

        $bannerPath = $user->banner;
        if ($request->boolean('reset_banner')) {
            if ($user->banner && ! str_starts_with($user->banner, 'http')) {
                $oldFilesToDelete[] = $user->banner;
            }
            $bannerPath = null;
        } elseif ($request->hasFile('banner')) {
            if ($user->banner && ! str_starts_with($user->banner, 'http')) {
                $oldFilesToDelete[] = $user->banner;
            }
            $bannerPath = $request->file('banner')->store('banners', 'public');
            $newFiles[] = $bannerPath;
        }

        try {
            $user->update([
                'phone' => $validated['phone'],
                'bio' => $validated['bio'] ?? null,
                'avatar' => $avatarPath,
                'banner' => $bannerPath,
            ]);
        } catch (\Throwable $e) {
            foreach ($newFiles as $path) {
                Storage::disk('public')->delete($path);
            }
            throw $e;
        }

        foreach ($oldFilesToDelete as $path) {
            Storage::disk('public')->delete($path);
        }

        $targetRoute = $user->isAdmin() ? 'admin.dashboard' : 'member.dashboard';

        return redirect()->route($targetRoute)
            ->with('success', __('messages.profile_updated'));
    }
}

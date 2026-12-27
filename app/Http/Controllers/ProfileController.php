<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(User $user): View
    {
        if (! $user->isMember()) {
            abort(404);
        }

        $products = Product::with(['category', 'images'])
            ->withCount('images')
            ->where('seller_id', $user->id)
            ->where('status', 'approved')
            ->latest()
            ->paginate(8);

        $reviews = Review::with(['buyer', 'product'])
            ->whereHas('product', fn ($q) => $q->where('seller_id', $user->id))
            ->latest()
            ->get();

        $stats = [
            'active_listings' => Product::where('seller_id', $user->id)->where('status', 'approved')->count(),
            'sold_count' => Product::where('seller_id', $user->id)->where('status', 'sold')->count(),
            'avg_rating' => $reviews->count() > 0 ? round((float) $reviews->avg('rating'), 1) : null,
            'reviews_count' => $reviews->count(),
        ];

        return view('profile.show', compact('user', 'products', 'reviews', 'stats'));
    }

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

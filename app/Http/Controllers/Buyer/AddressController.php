<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AddressController extends Controller
{
    public function index(Request $request): View
    {
        $addresses = $request->user()
            ->addresses()
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        return view('buyer.addresses.index', compact('addresses'));
    }

    public function create(): View
    {
        return view('buyer.addresses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'address_line' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $isDefault = $request->boolean('is_default') || ! $request->user()->addresses()->exists();

            if ($isDefault) {
                $request->user()->addresses()->update(['is_default' => false]);
            }

            $request->user()->addresses()->create([
                'recipient_name' => $validated['recipient_name'],
                'phone' => $validated['phone'],
                'address_line' => $validated['address_line'],
                'city' => $validated['city'],
                'postal_code' => $validated['postal_code'],
                'is_default' => $isDefault,
            ]);
        });

        return redirect()->route('buyer.addresses.index')
            ->with('success', __('messages.address_created'));
    }

    public function edit(Request $request, Address $address): View
    {
        $this->authorizeOwner($request, $address);

        return view('buyer.addresses.edit', compact('address'));
    }

    public function update(Request $request, Address $address): RedirectResponse
    {
        $this->authorizeOwner($request, $address);

        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'address_line' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($request, $address, $validated) {
            $wantsDefault = $request->boolean('is_default');
            $wasDefault = (bool) $address->is_default;

            if ($wantsDefault) {
                $request->user()->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
                $finalDefault = true;
            } elseif ($wasDefault) {
                // Never leave user with zero default addresses
                $fallback = $request->user()->addresses()->where('id', '!=', $address->id)->latest()->first();
                if ($fallback) {
                    $fallback->update(['is_default' => true]);
                    $finalDefault = false;
                } else {
                    $finalDefault = true;
                }
            } else {
                $finalDefault = false;
            }

            $address->update([
                'recipient_name' => $validated['recipient_name'],
                'phone' => $validated['phone'],
                'address_line' => $validated['address_line'],
                'city' => $validated['city'],
                'postal_code' => $validated['postal_code'],
                'is_default' => $finalDefault,
            ]);
        });

        return redirect()->route('buyer.addresses.index')
            ->with('success', __('messages.address_updated'));
    }

    public function destroy(Request $request, Address $address): RedirectResponse
    {
        $this->authorizeOwner($request, $address);

        if ($address->orders()->exists()) {
            return back()->with('error', __('messages.address_in_use'));
        }

        DB::transaction(function () use ($request, $address) {
            $wasDefault = (bool) $address->is_default;
            $address->delete();

            if ($wasDefault) {
                $next = $request->user()->addresses()->latest()->first();
                if ($next) {
                    $next->update(['is_default' => true]);
                }
            }
        });

        return redirect()->route('buyer.addresses.index')
            ->with('success', __('messages.address_deleted'));
    }

    protected function authorizeOwner(Request $request, Address $address): void
    {
        if ($address->user_id !== $request->user()->id) {
            abort(403, __('messages.unauthorized_action'));
        }
    }
}

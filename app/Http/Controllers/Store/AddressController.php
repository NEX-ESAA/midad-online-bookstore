<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AddressController extends Controller
{
    public function index(Request $request): View
    {
        return view('store.addresses.index', ['addresses' => $request->user()->addresses]);
    }

    public function create(): View
    {
        return view('store.addresses.form', ['address' => new Address]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $address = $user->addresses()->create($this->validated($request));
        $this->syncDefault($address, $request->boolean('is_default') || $user->addresses()->count() === 1);

        return redirect()->route('addresses.index')->with('success', __('Address saved.'));
    }

    public function edit(Request $request, Address $address): View
    {
        $this->authorizeOwner($request, $address);

        return view('store.addresses.form', ['address' => $address]);
    }

    public function update(Request $request, Address $address): RedirectResponse
    {
        $this->authorizeOwner($request, $address);
        $address->update($this->validated($request));
        $this->syncDefault($address, $request->boolean('is_default'));

        return redirect()->route('addresses.index')->with('success', __('Address saved.'));
    }

    public function destroy(Request $request, Address $address): RedirectResponse
    {
        $this->authorizeOwner($request, $address);
        $address->delete();

        if ($address->is_default && ($next = $request->user()->addresses()->first())) {
            $next->update(['is_default' => true]);
        }

        return redirect()->route('addresses.index')->with('success', __('Address deleted.'));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'label' => ['nullable', 'string', 'max:50'],
            'recipient' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'street' => ['required', 'string', 'max:255'],
        ]);
    }

    private function syncDefault(Address $address, bool $makeDefault): void
    {
        if ($makeDefault) {
            $address->user->addresses()->whereKeyNot($address->id)->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        }
    }

    private function authorizeOwner(Request $request, Address $address): void
    {
        abort_unless($address->user_id === $request->user()->id, 404);
    }
}

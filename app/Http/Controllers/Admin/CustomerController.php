<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('customers.view');

        return view('admin.customers.index', [
            'users' => User::with('roles')->withCount('orders')->withSum(['orders as spent' => fn ($q) => $q->where('status', '!=', 'cancelled')], 'total')
                ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w
                    ->where('name', 'like', '%'.$request->input('q').'%')
                    ->orWhere('email', 'like', '%'.$request->input('q').'%')))
                ->latest()->paginate(20)->withQueryString(),
        ]);
    }

    public function toggle(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('customers.update');

        if ($user->is($request->user()) || $user->super_admin) {
            return back()->with('error', __('This account cannot be deactivated.'));
        }
        $user->forceFill(['is_active' => ! $user->is_active])->save();

        return back()->with('success', $user->is_active ? __('Account activated.') : __('Account deactivated.'));
    }
}

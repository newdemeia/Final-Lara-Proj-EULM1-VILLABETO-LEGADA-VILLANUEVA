<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OfficerAccountController extends Controller
{
    public function index(): View
    {
        return view('officer-accounts.index', [
            'users' => User::where('role', '!=', 'admin')->orderBy('name')->paginate(20),
            'organizations' => Organization::orderBy('org_name')->get(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 403, 'Administrator accounts cannot be assigned to an organization.');

        $data = $request->validate([
            'org_id' => ['nullable', 'exists:organizations,org_id'],
        ]);

        $user->org_id = $data['org_id'] ?? null;
        $user->save();

        return back()->with('success', "Assignment saved for {$user->name}.");
    }
}

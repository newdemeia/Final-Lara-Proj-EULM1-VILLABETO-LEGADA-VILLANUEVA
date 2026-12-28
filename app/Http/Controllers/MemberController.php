<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $orgId = $user->isAdmin() ? $request->integer('org_id') : null;

        return view('members.index', [
            'members' => Member::visibleTo($user)
                ->with('organization')
                ->when($orgId, fn ($query) => $query->where('org_id', $orgId))
                ->orderBy('full_name')
                ->paginate(20)
                ->withQueryString(),
            'organizations' => $user->isAdmin() ? Organization::orderBy('org_name')->get() : collect(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Officers always add to their own organization, whatever was posted.
        $orgId = $user->isAdmin()
            ? $request->validate(['org_id' => ['required', 'exists:organizations,org_id']])['org_id']
            : $user->org_id;

        $data = $request->validate([
            'student_no' => [
                'required', 'string', 'max:255',
                Rule::unique('members', 'student_no')->where('org_id', $orgId),
            ],
            'full_name' => ['required', 'string', 'max:255'],
        ], ['student_no.unique' => 'This student is already a member of the organization.']);

        Member::create([...$data, 'org_id' => $orgId]);

        return back()->with('success', 'Member added.');
    }

    public function destroy(Request $request, Member $member): RedirectResponse
    {
        abort_unless(
            $request->user()->canAccessOrganization($member->org_id),
            403,
            'You do not have permission to remove this member.'
        );

        $member->delete();

        return back()->with('success', 'Member removed.');
    }
}

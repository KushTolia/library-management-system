<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\StoreMemberRequest;
use App\Http\Requests\UpdateMemberRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;
use App\Http\Requests\MemberRequest;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = User::members()->latest();

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                    ->orWhere('email', 'like', "%{$searchTerm}%");
            });
        }

        $members = $query->paginate(10);
        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(MemberRequest $request) // Use the new request here
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['role_id'] = 3;

        User::create($data);

        return redirect()->route($this->getRedirectRoute())->with('success', 'Member created successfully.');
    }

    public function show(Request $request, User $member)
    {
        $borrowingsQuery = $member->borrowings()->with('book')->latest('created_at');
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $borrowingsQuery->whereHas('book', function ($query) use ($searchTerm) {
                $query->where('title', 'like', "%{$searchTerm}%");
            });
        }
        $borrowings = $borrowingsQuery->paginate(10);
        $borrowings->appends($request->all());

        return view('members.show', compact('member', 'borrowings'));
    }

    public function edit(User $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(MemberRequest $request, User $member)
    {
        $data = $request->validated();

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $member->update($data);

        return redirect()->route($this->getRedirectRoute())->with('success', 'Member updated successfully.');
    }

    public function destroy(User $member)
    {
        if ($member->borrowings()->where('status', 'borrowed')->exists()) {
            return redirect()->route($this->getRedirectRoute())->with('error', 'Cannot delete a member with active borrowings.');
        }

        $member->delete();
        return redirect()->route($this->getRedirectRoute())->with('success', 'Member deleted successfully.');
    }

    /**
     * Helper function to determine the correct redirect route based on user role.
     * This is the key to making the controller reusable.
     */
    private function getRedirectRoute(): string
    {
        return auth()->user()->role_id == 1 ? 'admin.members.index' : 'librarian.members.index';
    }
}
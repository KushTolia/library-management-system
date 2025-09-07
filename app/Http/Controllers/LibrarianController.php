<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\StoreLibrarianRequest;
use App\Http\Requests\UpdateLibrarianRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LibrarianController extends Controller
{
    public function index(Request $request)
    {
        $query = User::librarians()->latest();

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('email', 'like', "%{$searchTerm}%");
            });
        }

        $librarians = $query->paginate(10);
        return view('librarians.index', compact('librarians'));
    }

    public function create()
    {
        return view('librarians.create');
    }

    public function store(StoreLibrarianRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['role_id'] = 2; // Librarian Role

        User::create($data);

        return redirect()->route('admin.librarians.index')->with('success', 'Librarian created successfully.');
    }

    public function edit(User $librarian)
    {
        return view('librarians.edit', compact('librarian'));
    }

    public function update(UpdateLibrarianRequest $request, User $librarian)
    {
        $data = $request->validated();

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $librarian->update($data);

        return redirect()->route('admin.librarians.index')->with('success', 'Librarian updated successfully.');
    }

    public function destroy(User $librarian)
    {
        $librarian->delete();
        return redirect()->route('admin.librarians.index')->with('success', 'Librarian deleted successfully.');
    }
}
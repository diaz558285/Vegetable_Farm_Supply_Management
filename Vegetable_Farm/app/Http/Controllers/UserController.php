<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    private function checkOwner()
    {
        if (auth()->user()->role !== 'owner') {
            abort(403);
        }
    }

    public function index()
    {
        $this->checkOwner();

        $users = User::orderBy('id', 'desc')->paginate(10);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $this->checkOwner();

        return view('users.create');
    }

    public function store(Request $request)
    {
        $this->checkOwner();

        $request->validate([
            'first_name' => 'required',
            'last_name'  => 'required',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:6',
        ]);

        User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => 'assistant',
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Assistant created.');
    }

    public function edit(User $user)
    {
        $this->checkOwner();

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $this->checkOwner();

        $request->validate([
            'first_name' => 'required',
            'last_name'  => 'required',
            'email'      => 'required|email|unique:users,email,' . $user->id,
            'role'       => 'required|in:owner,assistant',
            'password'   => 'nullable|min:6',
        ]);

            $user->first_name = $request->first_name;
            $user->last_name  = $request->last_name;
            $user->email      = $request->email;
            $user->role       = $request->role;


         if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('users.index')
        ->with('success', 'User updated.');
        
    }

    public function destroy(User $user)
    {
        $this->checkOwner();

        if ($user->id == auth()->id()) {
            return back()->with('error', 'Cannot delete yourself.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted.');
    }

    public function promote(User $user)
    {
        $this->checkOwner();

        $user->update([
            'role' => 'owner'
        ]);

        return back()->with('success', 'Promoted to owner.');
    }
}
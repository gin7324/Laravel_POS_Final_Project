<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('users.index', ['users' => User::latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('users.create', ['user' => new User()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }
        User::create($data);

        return redirect()->route('users.index')->with('success', 'User account created.');
    }

    public function show(User $user): View
    {
        return view('users.show', ['user' => $user->loadCount('sales')]);
    }

    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validated($request, $user);
        if ($request->hasFile('avatar')) {
            $oldAvatar = $user->avatar;
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
            $user->update($data);
            if ($oldAvatar) {
                Storage::disk('public')->delete($oldAvatar);
            }
        } else {
            $user->update($data);
        }

        return redirect()->route('users.index')->with('success', 'User account updated.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->is(auth()->user())) {
            return back()->with('error', 'You cannot delete the account you are currently using.');
        }
        if ($user->sales()->exists()) {
            return back()->with('error', 'This user account has sales history and cannot be deleted.');
        }

        try {
            $user->delete();
        } catch (QueryException $exception) {
            report($exception);

            return back()->with('error', 'The user account could not be deleted because it is still in use.');
        }

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        return redirect()->route('users.index')->with('success', 'User account deleted.');
    }

    private function validated(Request $request, ?User $user = null): array
    {
        $isNew = $user === null;
        $data = $request->validate([
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($user?->id)],
            'full_name' => ['required', 'string', 'max:100'],
            'password' => [$isNew ? 'required' : 'nullable', 'string', 'min:8', 'confirmed'],
            'avatar' => ['nullable', 'image', 'max:5120'],
        ]);

        if (! $isNew && blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        return $data;
    }
}

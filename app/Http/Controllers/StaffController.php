<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(): View
    {
        return view('staff.index', ['staff' => User::latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('staff.create', ['member' => new User()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }
        User::create($data);

        return redirect()->route('staff.index')->with('success', 'Staff account created.');
    }

    public function edit(User $staff): View
    {
        return view('staff.edit', ['member' => $staff]);
    }

    public function update(Request $request, User $staff): RedirectResponse
    {
        $data = $this->validated($request, $staff);
        if ($request->hasFile('avatar')) {
            $oldAvatar = $staff->avatar;
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
            $staff->update($data);
            if ($oldAvatar) {
                Storage::disk('public')->delete($oldAvatar);
            }
        } else {
            $staff->update($data);
        }

        return redirect()->route('staff.index')->with('success', 'Staff account updated.');
    }

    public function destroy(User $staff): RedirectResponse
    {
        if ($staff->is(auth()->user())) {
            return back()->with('error', 'You cannot delete the account you are currently using.');
        }
        if ($staff->sales()->exists()) {
            return back()->with('error', 'This staff account has sales history and cannot be deleted.');
        }

        try {
            $staff->delete();
        } catch (QueryException $exception) {
            report($exception);

            return back()->with('error', 'The staff account could not be deleted because it is still in use.');
        }

        if ($staff->avatar) {
            Storage::disk('public')->delete($staff->avatar);
        }

        return redirect()->route('staff.index')->with('success', 'Staff account deleted.');
    }

    private function validated(Request $request, ?User $staff = null): array
    {
        $isNew = $staff === null;

        $data = $request->validate([
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($staff?->id)],
            'full_name' => ['required', 'string', 'max:100'],
            'password' => [$isNew ? 'required' : 'nullable', 'string', 'min:8', 'confirmed'],
            'avatar' => ['nullable', 'image', 'max:5120'],
        ], [
            'password.confirmed' => 'The password confirmation does not match.',
        ]);

        if (! $isNew && blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        return $data;
    }
}

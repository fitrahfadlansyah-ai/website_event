<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\StaffRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(): View
    {
        $staff = User::query()
            ->where('role', UserRole::Petugas->value)
            ->latest()
            ->paginate(15);

        return view('staff.index', compact('staff'));
    }

    public function store(StaffRequest $request): RedirectResponse
    {
        User::query()->create([
            ...$request->validated(),
            'role' => UserRole::Petugas,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        return back()->with('success', 'Akun petugas berhasil dibuat.');
    }

    public function update(StaffRequest $request, User $user): RedirectResponse
    {
        abort_unless($user->role === UserRole::Petugas, 404);

        $data = $request->validated();

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update([...$data, 'role' => UserRole::Petugas]);

        return back()->with('success', 'Akun petugas berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === UserRole::Petugas, 404);

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Akun sendiri tidak dapat dinonaktifkan.');
        }

        $user->update(['is_active' => false]);

        return back()->with('success', 'Akun petugas berhasil dinonaktifkan.');
    }
}

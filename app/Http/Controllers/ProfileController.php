<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')
            ->with('success', 'Profile berhasil diperbarui.')
            ->with('form_type', 'profile');
    }

    public function updateCompany(Request $request, Tenant $tenant): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'delay' => ['required', 'integer', 'in:10,20,30'],
        ], [
            'name.required' => 'Nama perusahaan wajib diisi.',
            'name.max' => 'Nama perusahaan maksimal 255 karakter.',
            'delay.required' => 'Waktu delay wajib diisi.',
            'delay.integer' => 'Waktu delay harus berupa angka.',
            'delay.in' => 'Waktu delay harus 10, 20, atau 30 detik.',
        ]);

        // Verify tenant belongs to current user
        if ($request->user()->tenant_id !== $tenant->id) {
            return Redirect::route('profile.edit')->with('error', 'Anda tidak memiliki akses ke perusahaan ini.');
        }

        $tenant->update($validated);

        return Redirect::route('profile.edit')
            ->with('success', 'Perusahaan berhasil diperbarui.')
            ->with('form_type', 'company');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}

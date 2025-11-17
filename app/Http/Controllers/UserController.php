<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    protected function validationMessages(): array
    {
        return [
            'name.required' => __('Nama user wajib diisi.'),
            'name.max' => __('Nama user tidak boleh lebih dari :max karakter.'),
            'email.required' => __('Email wajib diisi.'),
            'email.email' => __('Format email tidak valid.'),
            'email.unique' => __('Email sudah digunakan oleh user lain.'),
            'phone_number.unique' => __('Nomor telepon sudah digunakan oleh user lain.'),
            'tenant_id.exists' => __('Tenant yang dipilih tidak ditemukan.'),
            'password.min' => __('Password minimal terdiri dari :min karakter.'),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $users = User::query()
                ->select(['id', 'name', 'email', 'phone_number'])
                ->with(['tenant:id,name']);

            return DataTables::of($users)
                ->addIndexColumn()
                ->addColumn('action', function (User $user) {
                    $editButton = '<button type="button" data-id="' . $user->id . '" data-user-name="' . e($user->name ?? '') . '" data-user-email="' . e($user->email ?? '') . '" data-phone-number="' . e($user->phone_number ?? '') . '" class="js-edit-user inline-flex items-center px-3 py-2 font-medium text-center text-white bg-gradient-to-r from-yellow-500 to-yellow-600 rounded hover:from-yellow-600 hover:to-yellow-700 transition-all duration-200"><i class="fi fi-rr-edit flex items-center"></i></button>';

                    return '<div class="flex items-center justify-center">' . $editButton . '</div>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('pages.users.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validateWithBag('editUser', [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone_number' => ['nullable', 'string', 'max:255', Rule::unique('users', 'phone_number')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
        ], $this->validationMessages());

        try {
            DB::transaction(function () use ($user, $validated, $request) {
                $data = collect($validated)
                    ->only(['name', 'email', 'phone_number'])
                    ->toArray();

                if ($request->filled('password')) {
                    $data['password'] = Hash::make($request->password);
                }

                $user->update($data);

                $user->refresh();
                $roleName = $user->tenant_id ? 'user' : 'superadmin';
                $user->syncRoles([$roleName]);
            });

            return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
        } catch (Throwable $exception) {
            return $this->handleFailure(
                $exception,
                'Gagal memperbarui user',
                ['user_id' => $user->id]
            );
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return response()->json([
            'user' => $user->only(['id', 'name', 'email', 'phone_number', 'tenant_id']),
        ]);
    }

    /**
     * Tangani kegagalan operasi dengan logging dan respons standar.
     */
    protected function handleFailure(
        Throwable $exception,
        string $logMessage,
        array $context = []
    ): RedirectResponse {
        Log::error($logMessage, array_merge($context, [
            'exception' => $exception,
        ]));

        return redirect()
            ->back()
            ->withInput()
            ->withErrors([
                'general' => 'Terjadi kesalahan saat memproses data. Silakan coba lagi atau hubungi administrator.',
            ], 'editUser')
            ->with('form_mode', 'edit');
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()->with('role');

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role_id')) {
            $query->where('role_id', $request->integer('role_id'));
        }

        $users = $query->latest()->paginate(15)->withQueryString();
        $roles = Role::query()->orderBy('name')->get();

        return view('admin.master.users.index', compact('users', 'roles'));
    }

    public function create(): View
    {
        $roles = Role::query()->orderBy('name')->get();

        return view('admin.master.users.create', compact('roles'));
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['password'] = Hash::make((string) $data['password']);
        $data['is_active'] = $request->boolean('is_active', true);

        $newPhotoPath = null;

        try {
            if ($request->hasFile('profile_photo')) {
                $newPhotoPath = $request->file('profile_photo')->store('profiles', 'public');
                $data['profile_photo'] = $newPhotoPath;
            }

            User::create($data);

            return redirect()
                ->route('admin.master.users.index')
                ->with('success', 'Pengguna berhasil ditambahkan.');
        } catch (\Throwable $e) {
            if ($newPhotoPath) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            Log::error('Gagal membuat pengguna', ['error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan pengguna.');
        }
    }

    public function edit(User $user): View
    {
        $roles = Role::query()->orderBy('name')->get();

        return view('admin.master.users.edit', compact('user', 'roles'));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        $currentAdmin = $request->user();
        $isActive = $request->boolean('is_active', $user->is_active);

        if ($currentAdmin && $currentAdmin->id === $user->id) {
            if (! $isActive) {
                return back()
                    ->withInput()
                    ->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
            }

            if ((int) $data['role_id'] !== (int) $user->role_id) {
                return back()
                    ->withInput()
                    ->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
            }
        }

        if (! empty($data['password'])) {
            $data['password'] = Hash::make((string) $data['password']);
        } else {
            unset($data['password']);
        }

        $data['is_active'] = $isActive;

        $oldPhoto = $user->profile_photo;
        $newPhotoPath = null;

        try {
            if ($request->hasFile('profile_photo')) {
                $newPhotoPath = $request->file('profile_photo')->store('profiles', 'public');
                $data['profile_photo'] = $newPhotoPath;
            }

            $user->update($data);

            if ($newPhotoPath && $oldPhoto) {
                Storage::disk('public')->delete($oldPhoto);
            }

            return redirect()
                ->route('admin.master.users.index')
                ->with('success', 'Data pengguna berhasil diperbarui.');
        } catch (\Throwable $e) {
            if ($newPhotoPath) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            Log::error('Gagal memperbarui pengguna', ['user_id' => $user->id, 'error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui pengguna.');
        }
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $currentAdmin = $request->user();

        if ($currentAdmin && $currentAdmin->id === $user->id) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan atau menghapus akun Anda sendiri.');
        }

        $hasHistory = $user->orders()->exists()
            || $user->statusHistories()->exists()
            || $user->confirmedPayments()->exists();

        try {
            $user->update(['is_active' => false]);

            $message = $hasHistory
                ? 'Pengguna memiliki riwayat transaksi/status, jadi akun dinonaktifkan.'
                : 'Akun pengguna berhasil dinonaktifkan.';

            return redirect()
                ->route('admin.master.users.index')
                ->with($hasHistory ? 'warning' : 'success', $message);
        } catch (\Throwable $e) {
            Log::error('Gagal menonaktifkan pengguna', ['user_id' => $user->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Terjadi kesalahan saat memproses akun pengguna.');
        }
    }
}
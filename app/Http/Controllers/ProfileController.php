<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Jika user profile belum ada (untuk user lama), buat sekarang
        if (!$user->userProfile) {
            $user->userProfile()->create([]);
            $user->load('userProfile'); // Reload relasi setelah dibuat
        }

        return view('profile.index', [
            'user' => $user,
        ]);
    }

    public function edit(Request $request): View
    {
        $user = $request->user();

        // Jika user profile belum ada (untuk user lama), buat sekarang
        if (!$user->userProfile) {
            $user->userProfile()->create([]);
            $user->load('userProfile'); // Reload relasi setelah dibuat
        }

        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        // Update data di tabel users
        $user->fill($request->only(['name', 'email']));

        // Reset verifikasi email jika email berubah
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }
        $user->save();

        // Muat ulang objek pengguna dari database setelah menyimpan
        $request->user()->refresh();

        // Update data di tabel user_profiles
        $user->userProfile()->update($request->only(['nip', 'phone', 'address', 'education', 'job_title']));

        // Kembali ke halaman profil utama setelah berhasil menyimpan
        return Redirect::route('profile.index')
            ->with('status', 'profile-updated');
    }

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

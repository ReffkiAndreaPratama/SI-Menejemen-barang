<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Helpers\ImageHelper;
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

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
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

    /**
     * Upload user profile photo.
     */
    public function uploadPhoto(Request $request)
    {
        try {
            $validated = $request->validate([
                'foto_profil' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            $user = $request->user();

            // Hapus foto lama jika ada
            if ($user->foto_profil && file_exists(public_path('foto_profil/' . $user->foto_profil))) {
                unlink(public_path('foto_profil/' . $user->foto_profil));
            }

            // Save and resize image
            $filename = ImageHelper::saveResized($request->file('foto_profil'));
            
            if ($filename) {
                $user->update(['foto_profil' => $filename]);

                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Foto profil berhasil diperbarui'
                    ], 200);
                }

                return Redirect::route('profile.edit')->with('success', 'Foto profil berhasil diperbarui');
            } else {
                throw new \Exception('Gagal memproses gambar');
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->errors()['foto_profil'][0] ?? 'File tidak valid',
                    'errors' => $e->errors()
                ], 422);
            }
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengupload foto: ' . $e->getMessage()
                ], 500);
            }
            return back()->with('error', 'Gagal mengupload foto: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Delete user profile photo.
     */
    public function deletePhoto(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Hapus foto jika ada
        if ($user->foto_profil && file_exists(public_path('foto_profil/' . $user->foto_profil))) {
            unlink(public_path('foto_profil/' . $user->foto_profil));
        }

        $user->update(['foto_profil' => null]);

        return Redirect::route('profile.edit')->with('success', 'Foto profil berhasil dihapus');
    }
}

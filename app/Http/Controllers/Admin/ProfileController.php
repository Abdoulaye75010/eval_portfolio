<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProfileRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    /**
     * Affiche le formulaire de modification du profil.
     */
    public function edit()
    {
        return view('admin.profile.edit');
    }

    /**
     * Met à jour les informations du profil de l'utilisateur connecté.
     */
    public function update(ProfileRequest $request)
    {
        $user = auth()->user();

        if (! Hash::check($request->input('current_password'), $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => __('admin.val_current_password_wrong'),
            ]);
        }

        $user->name  = $request->input('name');
        $user->email = $request->input('email');

        if ($request->filled('password')) {
            $user->password = Hash::make($request->input('password'));
        }

        $user->save();

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', __('admin.profile_updated'));
    }
}

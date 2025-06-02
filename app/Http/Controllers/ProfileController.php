<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;


class ProfileController extends Controller
{

    public function updatePreferences(Request $request)
    {
        // VALIDAMOS
        $data = $request->validate([
            'preferences' => 'nullable|string|max:1000',
        ]);
        //GUARDAMOS aunque no venga
        $data['vegetarian'] = $request->has('vegetarian');

        $user = Auth::user();
        $user->preferences = $data['preferences'] ?? null;
        $user->vegetarian = $data['vegetarian'];
        $user->save();

        return redirect()->route('profile.preferences.edit')
            ->with('status', 'Preferencias actualizadas exitosamente.');
    }


    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }
    public function editPreferences()
    {
        $user =  Auth::user();

        return view('profile.preferences', compact('user'));
    }


    public function update(ProfileUpdateRequest $request)
    {
        $user = Auth::user();

        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated');
    }

    public function destroy(Request $request)
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = Auth::user();

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}

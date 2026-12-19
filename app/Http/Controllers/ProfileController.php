<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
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
        // Validate user input against form rules
        $validated = $request->validated();

        // Require email re-verification if the email address changed
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        if (! empty($validated['avatar']) && Storage::disk('public')->exists($validated['avatar'])) {
            if (! empty($request->user()->avatar)) {
                Storage::disk('public')->delete($request->user()->avatar);
            }

            $newFileName = Str::after($validated['avatar'], 'tmp/');

            Storage::disk('public')->move($validated['avatar'], "img/$newFileName");

            $validated['avatar'] = "img/$newFileName";
        } else {
            unset($validated['avatar']);
        }

        $request->user()->update($validated);

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated');
    }

    public function upload(Request $request): Response
    {
        $file = $request->file('avatar');
        if (is_array($file)) {
            $file = $file[0] ?? null;
        }

        $validator = Validator::make(['avatar' => $file], [
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        if ($validator->fails()) {
            return response($validator->errors()->first('avatar'), 422);
        }

        $path = $file->store('tmp', 'public');

        return response($path, 200);
    }

    public function revert(Request $request): Response
    {
        $path = trim($request->getContent());

        if ($path !== '' && Str::startsWith($path, 'tmp/') && ! Str::contains($path, '..')) {
            Storage::disk('public')->delete($path);
        }

        return response('', 200);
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

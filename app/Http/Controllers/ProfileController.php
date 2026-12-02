<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Traits\ImageSaveTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;

class ProfileController extends Controller
{
    use ImageSaveTrait;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('backend.profile.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function destroy(Request $request, User $profile): RedirectResponse
    {
        abort_unless($profile->is($request->user()), 403);

        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $profile;

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $profile)
    {
        abort_unless($profile->is($request->user()), 403);

        $user = $profile;

        // Validate the request
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'image' => 'nullable|image|max:8048',
        ]);

        if ($request->hasFile('image')) {
            if (! empty($user->image)) {
                $this->deleteImage(public_path($user->image));
            }

            $image_name = $this->saveImage('profile', $request->file('image'), 400, 400);
        }

        // Update user details
        User::where('id', $user->id)->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'nid' => $request->nid,
            'image' => $image_name ?? $user->image,
        ]);

        return redirect()->route('admin.profile.index')->with('success', 'Profile Updated Successfully');
    }

    public function profile_password(Request $request, User $profile)
    {
        abort_unless($profile->is($request->user()), 403);

        // Validate the request
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|confirmed',
        ]);

        // Get the user (profile)
        $user = $profile;

        // Check if the current password matches
        if (! Hash::check($request->current_password, $user->password)) {
            return redirect()->route('admin.profile.index')->with('error', 'Current Password does not match');
        }

        // Update the password
        $user->password = Hash::make($request->password);
        $user->save();

        // Redirect with success message
        return redirect()->route('admin.profile.index')->with('success', 'Password Updated Successfully');
    }
}
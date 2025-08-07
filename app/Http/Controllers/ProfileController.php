<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    //

    // User profile

    public function edit()
    {

        // $user = Auth::user();
        // $user->profile->phone;
        // $user->profile->address;


        $user = User::with('user_profile')->find(Auth::id());


        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string',
            'bio' => 'nullable|string',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();

        $user->update(['name' => $request->name]);

        $data = $request->only(['phone', 'address', 'bio']);
        // mdckmkckkcmkilmciklmvlkcmpdmlvm;l'mvpdmvp;mdvpomommklmvl;kmvklv.jpg
        // djdidjhdjdh.jpg
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $filename = time() . '.' . $file->getClientOriginalExtension();

            if ($user->profile && $user->profile->profile_picture && file_exists(public_path('profile/' . $user->profile->profile_picture))) {
                unlink(public_path('profile/' . $user->profile->profile_picture));
            }

            $file->move(public_path('profile'), $filename);

            $data['profile_picture'] = $filename;
        }

        UserProfile::updateOrCreate(
            ['user_id' => $user->id],
            $data
        );
        return back()->with('success', 'Profile updated successfully');
    }

    public function updatePassword(Request $request)
    {
        //input validation
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:5|confirmed',
        ]);

        $user = Auth::user();
        //check if current password is correct
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->with('error', 'Current password is incorrect');
        }

        //update password
        $user->password = Hash::make($request->new_password);
        $user->save();
        return back()->with('success', 'Password updated successfully');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;


class ProfileController extends Controller
{
    public function ProfielUpdate(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'FirstName' => 'nullable|string|max:255|regex:/^[a-zA-Z]+$/', // Validate first name
            'LastName' => 'nullable|string|max:255|regex:/^[a-zA-Z]+$/', // Validate last name
            'PhoneNumber' => 'nullable|string|max:10|unique:users,PhoneNumber,' . Auth::id(), // Validate phone number
            'Latitude' => 'nullable|numeric|between:-90,90', // Validate latitude
            'Longitude' => 'nullable|numeric|between:-180,180', // Validate longitude
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate profile picture
        ]);

        // Get the authenticated user
        $user = Auth::user();

        // Update the user's profile data
        $user->fill([
            'FirstName' => $validatedData['FirstName'] ?? $user->FirstName, // Update first name if provided
            'LastName' => $validatedData['LastName'] ?? $user->LastName, // Update last name if provided
            'PhoneNumber' => $validatedData['PhoneNumber'] ?? $user->PhoneNumber, // Update phone number if provided
            'Latitude' => $validatedData['Latitude'] ?? $user->Latitude, // Update latitude if provided
            'Longitude' => $validatedData['Longitude'] ?? $user->Longitude, // Update longitude if provided
        ]);

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if it exists
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            // Store the new profile picture
            $file = $request->file('profile_picture');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('profile_pictures', $filename, 'public');

            // Save the new profile picture path
            $user->profile_picture = $path;
        }

        // Save the updated user data to the database
        $user->save();

        // Return a JSON response with the updated user data
        return response()->json([
            'status' => true, // Indicate the update was successful
            'status_code' => 200, // HTTP status code
            'message' => 'Profile updated successfully', // Success message
            'data' => [
                'id' => $user->id, // User ID
                'FirstName' => $user->FirstName, // Updated first name
                'LastName' => $user->LastName, // Updated last name
                'PhoneNumber' => $user->PhoneNumber, // Updated phone number
                'Latitude' => $user->Latitude, // Updated latitude
                'Longitude' => $user->Longitude, // Updated longitude
                'profile_picture' => $user->profile_picture ? url('storage/' . $user->profile_picture) : null, // Profile picture URL
            ],
        ], 200);
    }




public function deleteProfilePicture()
{
    $user = Auth::user(); // get user information

    // check if user has photo in db
    if ($user->profile_picture) {
        // get profile picture path
        $filePath = $user->profile_picture;

        // check if photo exists in storage
        if (Storage::disk('public')->exists($filePath)) {
            // delete photo from storage
            Storage::disk('public')->delete($filePath);

            // delete photo from database
            $user->profile_picture = null;
            $user->save(); // save in database

            return response()->json([
                'status' => true,
                'message' => 'Profile picture deleted successfully',
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Image not found in storage',
            ], 404);
        }
    }

    return response()->json([
        'status' => false,
        'message' => 'No profile picture to delete',
    ], 404);
}





public function changepassword(Request $request){
    $request->validate([
        'current_password' => 'required|string|min:8',
        'new_password' => 'required|string|min:8|confirmed',
    ]);


    $user = Auth::user();

    // verify password
    if (!Hash::check($request->current_password, $user->password)) {
        return response()->json([
            'status_code' => 400,
            'error' => 'The current password is incorrect.',
        ], 400);
    }

    // update password
    $user->password = Hash::make($request->new_password); // save new password after hashing
    $user->save();

    return response()->json([
        'status_code' => 200,
        'message' => 'Password changed successfully!',
    ], 200);
}




public function getUserInfo()
{

    $user = Auth::user();

    if ($user) {
        return response()->json([
            'status_code' => 200,
            'message'=>'this is user information',
            'user' => $user
        ]);
    } else {
        return response()->json([ 'status_code' => 401,'message' => 'User not authenticated'], 401);
    }
}


}

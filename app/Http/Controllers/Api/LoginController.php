<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\User;


class LoginController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email|max:255|exists:users,email',
            'PhoneNumber' => 'required|regex:/^[0-9]{10}$/|exists:users,PhoneNumber',
            'password' => 'required|string|min:8|max:255',
        ], [
            'email.required' => 'You must enter your email.',
            'email.email' => 'Please enter a valid email address.',
            'email.exists' => 'The provided email does not exist.',
            'PhoneNumber.required' => 'You must enter your phone number.',
            'PhoneNumber.regex' => 'Phone number must be 10 digits.',
            'PhoneNumber.exists' => 'The provided phone number does not exist.',
            'password.required' => 'The password is required.',
            'password.min' => 'The password must be at least 8 characters long.',
            'password.max' => 'The password must not exceed 255 characters.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'status_code' => 422,
                'errors' => $validator->errors(),
            ], 422);
        }

  // Validate credentials
$credentials = $request->only('email', 'PhoneNumber', 'password');
$user = User::where('email', $credentials['email'])
    ->where('PhoneNumber', $credentials['PhoneNumber'])
    ->first();

if ($user && Hash::check($credentials['password'], $user->password)) {
    // Check if the user is an admin

    if ($user->role == 'admin') {
        // Generate admin-specific token
        $token = $user->createToken('auth_token', ['admin'])->plainTextToken;

        return response()->json([
            'success' => true,
            'status_code' => 200,
            'message' => 'Admin login successful.',
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 200);

    }
    else {



    // Generate token for regular user
    $token = $user->createToken('auth_token', ['user'])->plainTextToken;

    return response()->json([
        'success' => true,
        'status_code' => 200,
        'message' => 'Login successful.',
        'user' => $user,
        'access_token' => $token,
        'token_type' => 'Bearer',
    ], 200);
}

}

return response()->json([
    'success' => false,
    'status_code' => 401,
    'message' => 'Password is incorrect.',
], 401);



}


public function logout(Request $request)
{
    if ($request->user()) {
        // delete all tokens
        $request->user()->tokens()->delete();


        return response()->json([
            'success' => true,
            'status_code' => 200,
            'message' => 'Logged out from all devices successfully.',
        ], 200);
    }


    return response()->json([
        'success' => false,
        'status_code' => 401,
        'message' => 'Unable to logout user.',
    ], 401);
}











}


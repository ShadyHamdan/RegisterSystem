<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Illuminate\Support\Str;



use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;


class RegisterController extends Controller
{
   public function register(Request $request)
     {

        $validator =validator::make($request->all(),[

                'FirstName' => 'required|string|max:255|regex:/^[a-zA-Z]+$/',
                'LastName'=>'required|string|max:255|regex:/^[a-zA-Z]+$/',
                'PhoneNumber' => 'required|unique:users|string|regex:/^[0-9]{10}$/',
                'email'=>'required|max:255|unique:users|string',
                'Location' => 'nullable|string|max:255',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
               'password' => 'required|string|min:8|max:255|regex:/^[^\s]*$/',


        ],['FirstName.required' => 'The first name is required.',
                    'FirstName.string'   => 'The first name must be a valid string.',
                    'FirstName.max'      => 'The first name must not exceed 255 characters.',

                    'LastName.required' => 'The Last name is required.',
                    'LastName.string'   => 'The Last name must be a valid string.',
                    'LastName.max'      => 'The Last name must not exceed 255 characters.',

                    'PhoneNumber.required' => 'you must enter your phone number',
                    'PhoneNumber.regex' => 'phone number must be 10 numbers ',
                    'PhoneNumber.unique' => 'phone number alredy exsists',

                    'password.regex'    => 'The password cannot contain spaces "the spaces are ignored".',

                    'email.required' => 'The email address is required.',
                    'email.email'    => 'Please enter a valid email address.',
                    'email.max'      => 'The email address must not exceed 255 characters.',
                    'email.unique'   => 'This email address is already in use.',

                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'success' => false,
                        'status_code' => 422,
                        'message' => 'Validation failed. Please check the errors for more details.',
                        'errors' => $validator->errors(),
                    ], 422);
                }


                // CREATE USER
                $user = User::create([
                    'FirstName' => $request->FirstName,
                    'LastName' => $request->LastName,
                    'PhoneNumber' => $request->PhoneNumber,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),


                ]);

                // CREATE TOKEN
                $token = $user->createToken('auth_token')->plainTextToken;

                return response()->json([
                    'status' => true,
                    'status_code' => 201,
                    'message' => 'Your account has been created successfully',
                    'data' => [
                        'user' => $user,
                        'access_token' => $token,
                        'token_type' => 'Bearer',
                    ],
                ], 201);

}



public function send(Request $request)
{
    $to = $request->email;

    // Validate the email input
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return response()->json(['error' => 'Invalid email address'], 400);
    }

    $code = Str::random(5);

    $subject = "Verification";
    $message = "Verification code = " . $code;

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP(); // Use SMTP
        $mail->SMTPAuth = true;
        $mail->IsHTML(true);

        $mail->Host = 'mail.abghafromusa.com';
        $mail->Username = 'catchy@abghafromusa.com';
        $mail->Password = 'Jfn}#Hiv{H)v';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        $mail->setFrom(config('mail.from.address'), config('mail.from.name'));

        $mail->addAddress($to);
        $mail->Subject = $subject;
        $mail->Body = $message;
        $mail->send();

        // Store the code in the database for later verification
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $to],
            ['token' => $code, 'created_at' => now()]
        );

        return response()->json(['code' => $code, 'message' => 'Verification email sent successfully']);

    } catch (Exception $e) {
        return response()->json(['error' => 'Email sending failed', 'details' => $e->getMessage()], 500);
    }
}

public function resetPassword(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'token' => 'required',
        'password' => 'required|confirmed|min:8',
    ]);

    $resetRecord = DB::table('password_reset_tokens')
                    ->where('email', $request->email)
                    ->where('token', $request->token)
                    ->first();

    if (!$resetRecord) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid or expired reset token.',
        ], 400);
    }

    $tokenExpiration = now()->subMinutes(60);
    if ($resetRecord->created_at < $tokenExpiration) {
        return response()->json([
            'success' => false,
            'message' => 'Reset token has expired.',
        ], 400);
    }

    $user = User::where('email', $request->email)->first();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'User not found.',
        ], 404);
    }

    $user->password = Hash::make($request->password);
    $user->save();

    DB::table('password_reset_tokens')->where('email', $request->email)->delete();

    return response()->json([
        'success' => true,
        'message' => 'Password reset successfully.',
    ], 200);
}

}

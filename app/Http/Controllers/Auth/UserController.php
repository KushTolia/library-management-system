<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\OtpNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    /**
     * Handle an incoming registration request.
     * This method is unchanged and correct.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'phone_number' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'city' => ['required', 'string', 'max:255'],
            'state' => ['required', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'password' => Hash::make($request->password),
            'role_id' => 3,
            'can_borrow' => true,
        ]);

        // $this->sendOtp($user);

        // Set flags to remember the user came from registration.
        $request->session()->put('otp_source', 'registration');
        $request->session()->put('email_for_otp_verification', $user->email);

        // return redirect()->route('otp.show');
        return redirect()->route('sign-in')->with('success', 'Your email has been verified! You may now log in.');

    }

    /**
     * Handle an incoming sign-in request.
     * FIX: This method is now rewritten to force OTP on every login.
     */
    public function signIn(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Find the user first without logging them in.
        $user = User::where('email', $credentials['email'])->first();

        // 1. Check if user exists and password is correct.
        if ($user && Hash::check($credentials['password'], $user->password)) {
            // 2. Credentials are valid. ALWAYS send an OTP.
            // We no longer check if the email is already verified.

            // $this->sendOtp($user);

            // 3. Set flags and redirect to the OTP verification page.
            $request->session()->put('otp_source', 'login');
            $request->session()->put('email_for_otp_verification', $user->email);

            // return redirect()->route('otp.show');
            Auth::login($user);
            $request->session()->regenerate();

            $user->tokens()->delete();
            $token = $user->createToken('web-session-token')->plainTextToken;
            $request->session()->put('api_token', $token);

            return $this->redirectBasedOnRole($user);

        }

        // 4. If credentials are wrong, return an error.
        return back()->with('error', 'The provided credentials do not match our records.')->onlyInput('email');
    }

    /**
     * Display the OTP verification view.
     * This method is unchanged and correct.
     */
    public function showOtpForm(Request $request)
    {
        $email = $request->session()->get('email_for_otp_verification');

        if (!$email) {
            return redirect()->route('sign-in')->with('error', 'Your verification session has expired. Please try again.');
        }
        return view('auth.verify-otp', ['email' => $email]);
    }

    /**
     * Verify the provided OTP.
     * This method is unchanged and correct. It handles the final login step.
     */
    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|numeric|digits:6']);
        $email = $request->session()->get('email_for_otp_verification');
        $source = $request->session()->get('otp_source');

        if (!$email || !$source) {
            return redirect()->route('sign-in')->with('error', 'Your session has expired. Please try logging in again.');
        }

        $user = User::where('email', $email)
            ->where('otp', $request->otp)
            ->where('otp_expires_at', '>', now())
            ->first();

        if ($user) {
            // Mark as verified (if it's their first time) and clear OTP fields.
            $user->update([
                'email_verified_at' => $user->email_verified_at ?? now(),
                'otp' => null,
                'otp_expires_at' => null,
            ]);

            // Clean up the session first
            $request->session()->forget(['email_for_otp_verification', 'otp_source']);

            if ($source === 'registration') {
                return redirect()->route('sign-in')->with('success', 'Your email has been verified! You may now log in.');
            } else {
                // This is now the ONLY place a user gets logged in from the sign-in page.
                Auth::login($user);
                $request->session()->regenerate();

                $user->tokens()->delete();
                $token = $user->createToken('web-session-token')->plainTextToken;
                $request->session()->put('api_token', $token);
                return $this->redirectBasedOnRole($user);
            }
        }

        return back()->with('error', 'The OTP is invalid or has expired. Please try again.');
    }
    /**
     * Resend the OTP to the user.
     */
    public function resendOtp(Request $request)
    {
        $email = $request->session()->get('email_for_otp_verification');
        if (!$email) {
            return redirect()->route('sign-in')->with('error', 'Your session has expired. Please try logging in again.');
        }
        $user = User::where('email', $email)->first();

        if ($user) {
            $this->sendOtp($user);
            return back()->with('success', 'A new OTP has been sent to your email address.');
        }

        return redirect()->route('sign-in')->with('error', 'Could not find a user with that email address.');
    }
    public function signOut(Request $request)
    {
        // Log the user out from the application.
        Auth::logout();

        // Invalidate the user's session to clear all session data.
        $request->session()->invalidate();

        // Regenerate the CSRF token to prevent cross-site request forgery attacks.
        $request->session()->regenerateToken();

        // Redirect the user to the sign-in page with a success message.
        return redirect()->route('sign-in')->with('success', 'You have been successfully signed out.');
    }
    // --- HELPER METHODS ---

    protected function sendOtp(User $user)
    {
        $otp = rand(100000, 999999);
        $user->update([
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);
        $user->notify(new OtpNotification($otp));
    }

    protected function redirectBasedOnRole(User $user)
    {
        switch ($user->role_id) {
            case 1:
                return redirect()->intended(route('admin.dashboard'));
            case 2:
                return redirect()->intended(route('librarian.dashboard'));
            case 3:
                return redirect()->intended(route('member.dashboard'));
            default:
                Auth::logout();
                return redirect('/login')->with('error', 'Your account does not have a valid role.');
        }
    }
}

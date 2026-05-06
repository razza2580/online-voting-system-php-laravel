<?php

namespace App\Livewire;

use App\Jobs\SendOtpEmail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Filament\Notifications\Notification;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Rules\VoterMatch;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.auth')]
class Authentication extends Component
{
    public $name;
    public $email;
    public $password;
    public $student_id;
    public $password_confirmation;
    public $otp;
    public $loginEmail;
    public $loginPassword;
    public $remember;

    public $activeTab = 'login';

    public function mount()
    {
        $currentPath = URL::current(); // Gets full URL: http://example.com/login
        $pathOnly = parse_url($currentPath, PHP_URL_PATH);

        if ($pathOnly == '/register') {
            $this->activeTab = 'register';
        } elseif ($pathOnly == '/verify-otp') {
            $this->activeTab = 'verify-otp';
        } else {
            $this->activeTab = 'login';
        }

    }

    public function register()
    {
        $this->validate([
            'name' => [
                'required',
                'string',
                new VoterMatch($this->email, $this->student_id),
            ],
            'email' => [
                'required',
                'email',
                'unique:users',
                'ends_with:@ncit.edu.np',
            ],
            'student_id' => [
                'required',
                'string',
                'unique:users,student_id',
                'min:5',
                'max:7',
            ],
            'password' => 'required|string|confirmed|min:6',
        ], [
            'name.required' => 'Please enter your name.',
            'name.string' => 'Name must be a valid string.',

            'email.required' => 'Please enter your email address.',
            'email.email' => 'Enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'email.ends_with' => 'Email must end with @ncit.edu.np.',

            'student_id.required' => 'Student ID is required.',
            'student_id.string' => 'Student ID must be a string.',
            'student_id.unique' => 'This student ID is already registered.',
            'student_id.min' => 'Student ID must be at least 5 characters.',
            'student_id.max' => 'Student ID cannot be more than 7 characters.',

            'password.required' => 'Please enter a password.',
            'password.string' => 'Password must be a valid string.',
            'password.confirmed' => 'Passwords do not match.',
            'password.min' => 'Password must be at least 6 characters.',
        ]);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'student_id' => $this->student_id,
            'password' => Hash::make($this->password),
        ]);

        Auth::login($user);

        $this->generateAndSendOtp();

        $this->reset(['name', 'email', 'student_id', 'password', 'passwordConfirmation']);

        if (Auth::user()->hasVerifiedEmail()) {
            session()->flash('success', 'Account created successfully.');
            return redirect()->route('home');
        } else {
            session()->flash('info', 'Please verify your account with the OTP sent to your email.');
            return redirect()->route('otp.verify');
        }
    }

    public function verifyOtp()
    {
        $this->validate([
            'otp' => 'required',
        ]);

        $user = Auth::user();

        if ($user->otp === $this->otp && now()->lessThan($user->otp_expires_at)) {
            $user->update([
                'email_verified_at' => now(),
                'otp' => null,
                'otp_expires_at' => null,
            ]);

            return redirect()->route('home')->with('success', 'Account verified successfully.');
        }

        $this->dispatch('showAlert', ['type' => 'error', 'message' => 'Invalid or expired OTP. Please try again.']);

        $this->reset('otp');
    }

    public function login()
    {
        $this->validate([
            'loginEmail' => 'required|email',
            'loginPassword' => 'required',
        ], [
            'loginEmail.required' => 'Please enter your email address.',
            'loginEmail.email' => 'Enter a valid email address.',
            'loginPassword.required' => 'Please enter a password.',
        ]);

        if (Auth::attempt(['email' => $this->loginEmail, 'password' => $this->loginPassword], $this->remember)) {
            if (is_null(Auth::user()->email_verified_at)) {
                $this->generateAndSendOtp();
                session()->flash('info', 'Please verify your account with the OTP sent to your email.');
                return redirect()->route('otp.verify')->with('info', 'Please verify your email.');
            }

            return redirect()->route('home')->with('success', 'Logged in successfully.');
        }
    }

    protected function generateAndSendOtp()
    {
        $otp = rand(100000, 999999);
        Auth::user()->update([
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);
        SendOtpEmail::dispatch(Auth::user()->email, $otp);
    }


    public function sendOtp()
    {
        $key = 'send-otp:' . Auth::user()->id;

        $maxAttempts = 1;
        $decayMinutes = 1; // The time window in minutes

        // Use RateLimiter::attempt to try and execute the OTP sending logic
        $executed = RateLimiter::attempt(
            $key,
            $maxAttempts,
            function () {
                $this->generateAndSendOtp(); // Call your actual OTP generation and sending logic
                return true; // Indicate that the callback was successfully executed
            },
            $decayMinutes * 60 // Decay seconds (1 minute = 60 seconds)
        );

        if (!$executed) {
            // If the callback was NOT executed, it means the user was throttled
            $secondsRemaining = RateLimiter::availableIn($key);
            $message = 'Please wait ' . $secondsRemaining . ' seconds before requesting again.';
            $this->dispatch('showAlert', ['type' => 'warning', 'message' => $message]);

        } else {
            $this->dispatch('showAlert', ['type' => 'success', 'message' => 'OTP sent successfully. Please check your email.']);
        }
    }

    public function render()
    {
        return view('livewire.authentication');
    }
}


<div>

    <div class="flex w-full flex-col text-center">
        <h1 class="text-2xl font-bold">
            {{ $activeTab == 'register' ? 'Register' : ($activeTab == 'verify-otp' ? 'Verify OTP' : 'Log In') }}
        </h1>
        <p class="text-stone-600 mt-1">
            @if ($activeTab == 'register')
                Create an account to start voting.
            @elseif ($activeTab == 'verify-otp')
                We've sent a verification code to your email. Please enter it below.
            @else
                Log in to your account to start voting.
            @endif
        </p>
    </div>

    <div class="mt-8 space-y-6">
        @if ($activeTab == 'register')
            <div>
                <label for="name" class="default-label">
                    Name
                </label>
                <input type="text" id="name" name="name" wire:model="name" class="default-input" autofocus
                    placeholder="Enter your name" />
                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="email" class="default-label">
                    Email
                </label>
                <input type="email" id="email" name="email" wire:model="email" class="default-input"
                    placeholder="Enter your email" />
                @error('email')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="student_id" class="default-label">
                    Student ID
                </label>
                <input type="text" id="student_id" name="student_id" wire:model="student_id" class="default-input"
                    placeholder="Enter your student ID" />
                @error('student_id')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="default-label">
                    Password
                </label>
                <div class="relative" x-data="{ showPassword: false }">
                    <input :type="showPassword ? 'text' : 'password'" id="password" name="password"
                        wire:model="password" class="default-input-password pl-4 pr-10"
                        placeholder="Enter your password" />
                    <button type="button"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-700"
                        @click="showPassword = !showPassword" aria-label="Show Password">
                        <x-heroicon-o-eye-slash x-show="!showPassword" class="w-5 h-5" />
                        <x-heroicon-o-eye class="w-5 h-5" x-cloak x-show="showPassword" />
                    </button>
                </div>
                @error('password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="default-label">
                    Confirm Password
                </label>
                <div class="relative" x-data="{ showPassword: false }">
                    <input :type="showPassword ? 'text' : 'password'" id="password_confirmation"
                        name="password_confirmation" wire:model="password_confirmation"
                        class="default-input-password pl-4 pr-10" placeholder="Confirm your password" />
                    <button type="button"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-700"
                        @click="showPassword = !showPassword" aria-label="Show Password">
                        <x-heroicon-o-eye-slash x-show="!showPassword" class="w-5 h-5" />
                        <x-heroicon-o-eye class="w-5 h-5" x-cloak x-show="showPassword" />
                    </button>
                </div>
            </div>
        @elseif ($activeTab == 'verify-otp')
            <div>
                <label for="otp" class="default-label">
                    OTP
                </label>
                <input type="text" id="otp" name="otp" wire:model="otp" class="default-input"
                    placeholder="Enter your OTP" />
                @error('otp')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        @else
            <div>
                <label for="loginEmail" class="default-label">
                    Email
                </label>
                <input type="email" id="loginEmail" name="loginEmail" wire:model="loginEmail" class="default-input"
                    placeholder="Enter your email" />
                @error('loginEmail')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="loginPassword" class="default-label">
                    Password
                </label>
                <div class="relative" x-data="{ showPassword: false }">
                    <input :type="showPassword ? 'text' : 'password'" id="loginPassword" name="loginPassword"
                        wire:model="loginPassword" class="default-input-password pl-4 pr-10"
                        placeholder="Enter your password" />
                    <button type="button"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-700"
                        @click="showPassword = !showPassword" aria-label="Show Password">
                        <x-heroicon-o-eye-slash x-show="!showPassword" class="w-5 h-5" />
                        <x-heroicon-o-eye class="w-5 h-5" x-cloak x-show="showPassword" />
                    </button>
                </div>
                @error('loginPassword')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        @endif

        @php
            if ($activeTab == 'register') {
                $buttonText = 'Register';
                $buttonClick = 'register';
            } elseif ($activeTab == 'verify-otp') {
                $buttonText = 'Verify OTP';
                $buttonClick = 'verifyOtp';
            } else {
                $buttonText = 'Log in';
                $buttonClick = 'login';
            }
        @endphp

        <button wire:loading.attr="disabled" wire:loading.class="opacity-70 cursor-wait"
            wire:loading.remove.class="cursor-pointer" wire:target="{{ $buttonClick }}"
            wire:click="{{ $buttonClick }}" class="default-button cursor-pointer">
            <span wire:loading.remove>
                @if ($activeTab == 'register')
                    Register
                @elseif ($activeTab == 'verify-otp')
                    Verify OTP
                @else
                    Log in
                @endif
            </span>
            <span wire:loading class="inline-flex items-center">
                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
            </span>

        </button>
    </div>

    @if ($activeTab == 'register' || $activeTab == 'login')
        <p class="text-stone-600 mt-8 text-center">
            @if ($activeTab == 'register')
                Already have an account? <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Log in
                    here</a>
            @else
                Don't have an account? <a href="{{ route('register') }}"
                    class="text-blue-600 hover:underline">Register
                    here</a>
            @endif
        </p>
    @elseif ($activeTab == 'verify-otp')
        <p class="text-blue-600 hover:underline cursor-pointer mt-6 text-center" wire:click="sendOtp">Resend OTP</p>
    @endif
</div>

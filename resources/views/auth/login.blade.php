<x-guest-layout>
    <!-- Gunakan bg-background agar ikut tema -->
    <div class="min-h-screen bg-background flex items-center justify-center p-4">
        <div class="w-full max-w-md">
            
            <!-- Header -->
            <div class="text-center mb-12">
                <!-- Gunakan text-primary -->
                <h1 class="text-3xl font-bold text-primary mb-2">Student Wellness Portal</h1>
                <p class="text-muted-foreground text-lg">Your mental health matters</p>
            </div>

            <!-- Login Card: Gunakan bg-card dan border-border -->
            <div class="bg-card rounded-lg shadow-lg border border-border p-8 text-card-foreground">
                <div class="mb-8">
                    <h2 class="text-2xl font-semibold text-primary mb-1">Welcome Back</h2>
                    <p class="text-muted-foreground">Sign in to access your dashboard</p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email Field -->
                    <div class="space-y-2">
                        <label for="email" class="text-foreground font-medium">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="student@university.edu"
                            class="w-full h-12 bg-background border-input rounded-md focus:border-primary focus:ring-primary text-foreground placeholder:text-muted-foreground"
                        />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password Field -->
                    <div class="space-y-2">
                        <label for="password" class="text-foreground font-medium">Password</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                            class="w-full h-12 bg-background border-input rounded-md focus:border-primary focus:ring-primary text-foreground placeholder:text-muted-foreground"
                        />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>
                    
                    <!-- Remember Me -->
                    <div class="flex items-center justify-between">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox" class="rounded border-input text-primary shadow-sm focus:ring-primary" name="remember">
                            <span class="ms-2 text-sm text-muted-foreground">{{ __('Remember me') }}</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm text-primary hover:underline">
                                Forgot your password?
                            </a>
                        @endif
                    </div>

                    <!-- Login Button -->
                    <button
                        type="submit"
                        class="w-full h-12 bg-primary hover:bg-primary/90 text-primary-foreground rounded-md mt-8 font-semibold transition-colors"
                    >
                        Login
                    </button>
                </form>
            </div>

            <!-- Bottom Text -->
            <div class="mt-8 text-center">
                <p class="text-muted-foreground">
                    Crisis support available 24/7
                </p>
                <p class="text-primary mt-1 font-semibold">
                    1-800-WELLNESS
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>
<x-guest-layout>
    <div class="card shadow-lg border-0 rounded-lg">
        <div class="card-body p-5">
            <h3 class="text-center font-weight-light my-4">Login</h3>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4 text-danger small" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div class="form-floating mb-3">
                    <input class="form-control" id="email" type="email" name="email" :value="old('email')" required
                        autofocus />
                    <label for="email">Email address</label>
                    <x-input-error :messages="$errors->get('email')" class="text-danger small mt-1" />
                </div>

                <!-- Password -->
                <div class="form-floating mb-3">
                    <input class="form-control" id="password" type="password" name="password" required
                        autocomplete="current-password" />
                    <label for="password">Password</label>
                    <x-input-error :messages="$errors->get('password')" class="text-danger small mt-1" />
                </div>

                <!-- Remember Me -->
                <div class="form-check mb-3">
                    <input class="form-check-input" id="remember_me" type="checkbox" name="remember" />
                    <label class="form-check-label" for="remember_me">Remember Password</label>
                </div>

                <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                    @if (Route::has('password.request'))
                        <a class="small text-decoration-none" href="{{ route('password.request') }}">Forgot Password?</a>
                    @endif
                    <button type="submit" class="btn btn-primary">Login</button>
                </div>
            </form>
        </div>
        <div class="card-footer text-center py-3">
            <div class="small"><a href="{{ route('register') }}" class="text-decoration-none">Need an account? Sign
                    up!</a></div>
        </div>
    </div>
</x-guest-layout>
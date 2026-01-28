<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="card shadow-lg border-0 rounded-lg">
            <div class="card-body p-5">
                <h3 class="text-center font-weight-light my-4">Create Account</h3>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Name -->
                    <div class="form-floating mb-3">
                        <input class="form-control" id="name" type="text" name="name" :value="old('name')" required
                            autofocus />
                        <label for="name">Full Name</label>
                        <x-input-error :messages="$errors->get('name')" class="text-danger small mt-1" />
                    </div>

                    <!-- Email Address -->
                    <div class="form-floating mb-3">
                        <input class="form-control" id="email" type="email" name="email" :value="old('email')"
                            required />
                        <label for="email">Email address</label>
                        <x-input-error :messages="$errors->get('email')" class="text-danger small mt-1" />
                    </div>

                    <!-- Password -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-floating mb-3 mb-md-0">
                                <input class="form-control" id="password" type="password" name="password" required
                                    autocomplete="new-password" />
                                <label for="password">Password</label>
                                <x-input-error :messages="$errors->get('password')" class="text-danger small mt-1" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3 mb-md-0">
                                <input class="form-control" id="password_confirmation" type="password"
                                    name="password_confirmation" required />
                                <label for="password_confirmation">Confirm Password</label>
                                <x-input-error :messages="$errors->get('password_confirmation')"
                                    class="text-danger small mt-1" />
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 mb-0">
                        <div class="d-grid"><button type="submit" class="btn btn-primary btn-block">Create
                                Account</button></div>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center py-3">
                <div class="small"><a href="{{ route('login') }}" class="text-decoration-none">Have an account? Go to
                        login</a></div>
            </div>
        </div>
</x-guest-layout>
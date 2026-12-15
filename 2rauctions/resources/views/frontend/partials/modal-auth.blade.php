<!-- Modal Sign In (Muncul saat ikon orang di kanan atas diklik) -->
<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-8">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-bold text-gray-900" id="userModalLabel">Sign In</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-x text-gray-700"
                        width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M18 6l-12 12" />
                        <path d="M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="modal-body p-0">
                <form action="{{ route('login') }}" method="POST" class="needs-validation" novalidate>
                    @csrf
                    <div class="mb-4">
                        <label for="signInEmail" class="mb-2 block text-sm font-medium text-gray-800">Email or
                            Username</label>
                        <input type="text" name="login" value="{{ old('login') }}"
                            class="form-control border {{ $errors->has('login') ? 'border-red-500' : 'border-gray-300' }} text-gray-900 rounded-lg focus:shadow-[0_0_0_.25rem_rgba(10,173,10,.25)] focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-base"
                            id="signInEmail" placeholder="Enter your email or username" required />
                        <div class="invalid-feedback">Please enter your email or username.</div>
                    </div>
                    <div class="mb-4">
                        <label for="signInPassword"
                            class="mb-2 block text-sm font-medium text-gray-800">Password</label>
                        <div class="relative">
                            <input type="password" name="password"
                                class="form-control border {{ $errors->has('login') || $errors->has('password') ? 'border-red-500' : 'border-gray-300' }} text-gray-900 rounded-lg focus:shadow-[0_0_0_.25rem_rgba(10,173,10,.25)] focus:ring-green-600 focus:border-green-600 block p-2.5 pr-14 w-full text-base"
                                id="signInPassword" placeholder="Enter your password" required />
                            <button type="button"
                                onclick="const p = document.getElementById('signInPassword'); p.type = p.type === 'password' ? 'text' : 'password'; this.textContent = p.type === 'password' ? 'Show' : 'Hide';"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-green-600 text-sm font-medium cursor-pointer">
                                Show
                            </button>
                        </div>
                        <div class="invalid-feedback">Please enter your password.</div>

                        @if ($errors->has('login') || ($errors->has('password') && !old('email')) || session('login_error'))
                            <div class="mt-2 px-3 py-2 rounded-lg bg-red-50 border border-red-200 text-red-600 text-xs font-medium flex items-center gap-1.5"
                                role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="shrink-0">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                </svg>
                                <span>
                                    {{ session('login_error') ?? ($errors->first('login') ?: $errors->first('password')) }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <div class="flex justify-between items-center mb-5 text-sm">
                        <div class="flex items-center gap-2">
                            <input type="checkbox" id="rememberMe" name="remember"
                                class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-600">
                            <label for="rememberMe" class="text-gray-600">Remember Me</label>
                        </div>
                    </div>

                    <button type="submit"
                        class="btn w-full inline-flex items-center justify-center bg-green-600 text-white border-green-600 hover:bg-green-700 py-2.5 font-medium">
                        Sign In
                    </button>
                </form>
            </div>
            <div class="modal-footer flex border-0 justify-center mt-4 p-0 text-sm text-gray-600">
                Don't have an account?
                <a href="#!" class="text-green-600 font-medium ml-1" data-bs-toggle="modal"
                    data-bs-target="#signUpModal">Sign Up</a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Sign Up (Muncul saat klik "Sign Up" di bagian bawah modal Sign In) -->
<div class="modal fade" id="signUpModal" tabindex="-1" aria-labelledby="signUpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-8">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-bold text-gray-900" id="signUpModalLabel">Sign Up</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-x text-gray-700"
                        width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M18 6l-12 12" />
                        <path d="M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="modal-body p-0">
                <form action="{{ route('register') }}" method="POST" class="needs-validation" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="fullName" class="mb-2 block text-sm font-medium text-gray-800">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="form-control border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-base"
                            id="fullName" placeholder="Enter Your Name" required />
                    </div>
                    <div class="mb-3">
                        <label for="signUpUsername"
                            class="mb-2 block text-sm font-medium text-gray-800">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}"
                            class="form-control border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-base"
                            id="signUpUsername" placeholder="Choose a Username" required />
                    </div>
                    <div class="mb-3">
                        <label for="signUpEmail" class="mb-2 block text-sm font-medium text-gray-800">Email
                            Address</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="form-control border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-base"
                            id="signUpEmail" placeholder="Enter Email Address" required />
                    </div>
                    <div class="mb-3">
                        <label for="signUpPassword" class="mb-2 block text-sm font-medium text-gray-800">Password
                            (min. 8 chars)</label>
                        <input type="password" name="password"
                            class="form-control border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-base"
                            id="signUpPassword" placeholder="Enter Password" required />
                    </div>
                    <div class="mb-5">
                        <label for="signUpPasswordConfirm"
                            class="mb-2 block text-sm font-medium text-gray-800">Confirm Password</label>
                        <input type="password" name="password_confirmation"
                            class="form-control border border-gray-300 text-gray-900 rounded-lg focus:ring-green-600 focus:border-green-600 block p-2.5 w-full text-base"
                            id="signUpPasswordConfirm" placeholder="Confirm Password" required />
                    </div>
                    <button type="submit"
                        class="btn w-full inline-flex items-center justify-center bg-green-600 text-white border-green-600 hover:bg-green-700 py-2.5 font-medium">
                        Sign Up
                    </button>
                </form>
            </div>
            <div class="modal-footer flex border-0 justify-center mt-4 p-0 text-sm text-gray-600">
                Already have an account?
                <a href="#!" class="text-green-600 font-medium ml-1" data-bs-toggle="modal"
                    data-bs-target="#userModal">Sign in</a>
            </div>
        </div>
    </div>
</div>

@if ($errors->has('login') || ($errors->has('password') && !old('email')) || session('login_error'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const userModalEl = document.getElementById('userModal');
            if (userModalEl && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(userModalEl).show();
            }
        });
    </script>
@endif

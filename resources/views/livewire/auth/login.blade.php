<div class="gm-auth-shell container py-4 py-sm-5 px-3 d-flex align-items-center justify-content-center">
    <div class="row justify-content-center g-0">
        <div class="col-12 col-sm-10 col-md-6 col-lg-5">
            <div class="gm-auth-card card shadow-lg border border-secondary-subtle rounded-4 bg-body mx-auto w-100">
                <div class="card-body p-3 p-sm-4">
                    <x-application-logo class="d-block mx-auto mb-3"
                        style="height: 5rem; width: auto; max-width: 100%;" />
                    <h4 class="fw-bold text-center mb-3">Login</h4>

                    <button type="button" id="google-login-btn"
                        class="gm-google-btn btn btn-outline-secondary w-100 mb-3 d-flex align-items-center justify-content-center gap-2 touch-target">
                        <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" width="18"
                            alt="Google">
                        Continue with Google
                    </button>

                    <div class="text-center text-body-secondary small mb-3">— OR —</div>

                    <form wire:submit="login">
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" wire:model="email"
                                class="form-control @error('email') is-invalid @enderror">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" wire:model="password"
                                class="form-control @error('password') is-invalid @enderror">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" wire:model="remember" class="form-check-input" id="remember">
                            <label class="form-check-label small" for="remember">Remember me</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 touch-target" wire:loading.attr="disabled"
                            wire:target="login">
                            <span wire:loading.remove wire:target="login">Login</span>
                            <span wire:loading wire:target="login">
                                <span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>
                                Logging in...
                            </span>
                        </button>
                    </form>

                    <p class="text-center small mt-3 mb-0">
                        Don't have an account? <a href="{{ route('register') }}" class="fw-semibold">Register</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

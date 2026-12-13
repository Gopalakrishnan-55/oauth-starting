<div class="auth-wrapper d-flex align-items-center justify-content-center min-vh-100">
    <div class="card shadow-lg auth-card border-0">
        <div class="card-body p-4 p-md-5">

            <!-- Tabs -->
            <ul class="nav nav-pills nav-justified mb-4" id="authTabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" id="login-tab" data-bs-toggle="pill" data-bs-target="#login" type="button">
                        Login
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="signup-tab" data-bs-toggle="pill" data-bs-target="#signup" type="button">
                        Sign Up
                    </button>
                </li>
            </ul>

            <div class="tab-content">

                <!-- ================= LOGIN ================= -->
                <div class="tab-pane fade show active" id="login">
                    <h4 class="text-center mb-4 fw-bold">Welcome Back 👋</h4>

                    <form id="loginForm">
                        <div class="mb-3">
                            <label class="form-label">Email address</label>
                            <input type="email" class="form-control" placeholder="you@example.com" required />
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" placeholder="Enter password" required />
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="remember" />
                                <label class="form-check-label" for="remember">Remember me</label>
                            </div>
                            <a href="#" class="text-decoration-none small">Forgot password?</a>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>
                    </form>

                    <div class="text-center text-muted mb-3">— or continue with —</div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-danger w-100 social-btn" onclick="loginWithGoogle()">
                            <i class="bi bi-google"></i> Google
                        </button>
                        <button class="btn btn-outline-dark w-100 social-btn" onclick="loginWithGithub()">
                            <i class="bi bi-github"></i> GitHub
                        </button>
                    </div>
                </div>

                <!-- ================= SIGNUP ================= -->
                <div class="tab-pane fade" id="signup">
                    <h4 class="text-center mb-4 fw-bold">Create Account 🚀</h4>

                    <form id="signupForm">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" placeholder="John Doe" required />
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email address</label>
                            <input type="email" class="form-control" placeholder="you@example.com" required />
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" placeholder="Create password" required />
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" placeholder="Confirm password" required />
                        </div>

                        <button type="submit" class="btn btn-success w-100 mb-3">Sign Up</button>
                    </form>

                    <div class="text-center text-muted mb-3">— or sign up with —</div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-danger w-100 social-btn" onclick="loginWithGoogle()">
                            <i class="bi bi-google"></i> Google
                        </button>
                        <button class="btn btn-outline-dark w-100 social-btn" onclick="loginWithGithub()">
                            <i class="bi bi-github"></i> GitHub
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
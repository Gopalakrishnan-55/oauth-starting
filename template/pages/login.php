<?php

use MyApp\User;

if (User::isLoggedIn()) {
    header("Location: /");
}
?>
<div class="container vh-100 d-flex align-items-center justify-content-center">
    <div class="card shadow-lg rounded-9 py-9" style="max-width: 450px; width: 100%;">
        <div class="card-header border-0 bg-transparent">
            <h4 class="card-title fw-bold text-center">Welcome back</h4>
            <div class="theme-secondary small text-center d-block">Enter your email and password to log in</div>
        </div>
        <div class="card-body">
            <form hx-post="/api/auth/login"
                hx-trigger="submit"
                hx-swap="none"
                hx-on::after-request="
                    const response = JSON.parse(event.detail.xhr.responseText || '{}');
                    if (event.detail.successful) {
                    console.log('Login successful');
                       window.location.href = '/';
                    } else {
                        Notification.notify('Notice', 'now', 'Login failed: ' + (response.error || 'Invalid credentials'), 'theme-danger');
                    }
                "
                class="row row-cols-1 gap-5"
                data-bs-validate
                novalidate>

                <div class="row gap-5">
                    <div class="form-field md:g-col-12">
                        <label for="loginEmail" class="form-label fs-sm">Email</label>
                        <input type="email" class="form-control fs-sm" name="email" id="loginEmail" placeholder="m@example.com" required aria-describedby="loginEmailFeedback">
                        <div id="loginEmailFeedback" class="invalid-feedback">Email is required</div>

                    </div>

                    <div>
                        <label for="loginPassword" class="form-label fs-sm">Password</label>
                        <input type="password" class="form-control fs-sm" name="password" id="loginPassword" required aria-describedby="loginPasswordFeedback">
                        <div id="loginPasswordFeedback" class="invalid-feedback">Password is required</div>
                    </div>
                    <div>
                        <button class="btn-solid theme-primary justify-self-start hover-lift w-100" type="submit">Login</button>
                        <div class="text-center theme-secondary fs-sm pt-6">
                            Don't have an account?
                            <a href="/signup" class="fs-sm text-decoration-underline theme-primary">Create account</a>
                        </div>
                    </div>
                </div>



            </form>
        </div>
    </div>
</div>
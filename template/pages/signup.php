<?php

use MyApp\User;

if (User::isLoggedIn()) {
    header("Location: /");
}
?>
<div class="container  vh-100 d-flex align-items-center justify-content-center">
    <div class="card shadow-lg rounded-9 py-9" style="max-width: 450px; width: 100%;">
        <div class="card-header border-0 bg-transparent">
            <h4 class="card-title fw-bold text-center">Create your account
            </h4>
            <div class="theme-secondary small text-center d-block">Enter your email below to create your account</div>
        </div>
        <div class="card-body">
            <form hx-post="/api/auth/signup"
                hx-trigger="submit"
                hx-swap="none"
                hx-on::after-request="
    const response = JSON.parse(event.detail.xhr.responseText);
    if(event.detail.successful) {
        window.location.href = '/login';
    } else {
        Notification.notify('Notice','now','Signup failed: ' + response.error,'theme-danger');
    }
    " class=" row row-cols-1 gap-5" data-bs-validate novalidate>
                <div class="row gap-5">
                    <div class="form-field md:g-col-12">
                        <label for="validationCustom01" class="form-label fs-sm">Full Name</label>
                        <input type="text" class="form-control fs-sm" name="name" id="validationCustom01" placeholder="Jon Doe" required aria-describedby="validationCustom01Feedback">
                        <div id="validationCustom01Feedback" class="invalid-feedback">Full name is required</div>
                    </div>
                    <div class="form-field md:g-col-12">
                        <label for="validationCustom02" class="form-label fs-sm">Email</label>
                        <input type="email" class="form-control fs-sm" name="email" id="validationCustom02" placeholder="m@example.com" required aria-describedby="validationCustom02Feedback">
                        <div id="validationCustom02Feedback" class="invalid-feedback">Email is required</div>
                    </div>
                    <!-- <div class="form-field md:g-col-12">
                        <label for="validationCustom03" class="form-label">Password</label>
                        <input type="password" class="form-control" id="validationCustom03" required aria-describedby="validationCustom03Feedback">
                        <div id="validationCustom03Feedback" class="invalid-feedback">Password is required</div>
                    </div> -->
                    <div>
                        <label for="validationCustom03" class="form-label fs-sm">Password</label>
                        <input type="password" class="form-control" name="password" id="validationCustom03" required aria-describedby="validationCustom03Feedback">
                        <div class="strength" data-bs-strength>
                            <div class="strength-segment"></div>
                            <div class="strength-segment"></div>
                            <div class="strength-segment"></div>
                            <div class="strength-segment"></div>
                        </div>
                        <span class="strength-text"></span>
                        <div id="validationCustom03Feedback" class="invalid-feedback">Password is required</div>


                    </div>

                    <!-- <div class="form-field md:g-col-12">
                        <label for="validationCustom04" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="validationCustom04" required aria-describedby="validationCustom04Feedback">
                        <div id="validationCustom04Feedback" class="invalid-feedback">Confirm password is required</div>
                    </div> -->
                    <div class="form-text">Must be at least 8 characters long.</div>
                    <div>
                        <button class="btn-solid theme-primary justify-self-start hover-lift w-100" type="submit">Sign up</button>
                    </div>

                    <div class="text-center theme-secondary fs-sm ">
                        Already have an account?
                        <a href="/login" class="fs-sm text-decoration-underline theme-primary">Log in</a>
                    </div>
                </div>
                <!-- <script>
                    $("#validationCustom01").val("John Doe");
                    $("#validationCustom02").val("john.doe@example.com");
                    $("#validationCustom03").val("Password123!");
                </script> -->
                <!-- <div class="form-field">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="invalidCheck" required aria-describedby="invalidCheckFeedback">
                        <label class="form-check-label" for="invalidCheck">Agree to terms and conditions</label>
                        <div id="invalidCheckFeedback" class="invalid-feedback">You must agree before submitting.</div>
                    </div>
                </div> -->


            </form>


        </div>
    </div>
</div>
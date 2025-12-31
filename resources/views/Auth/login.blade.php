@extends('layouts.backend')

@section('content')
    <!-- login__section__start -->
    <div class="loginarea sp_top_100 sp_bottom_100">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-md-8 offset-md-2" data-aos="fade-up">
                    <ul class="nav  tab__button__wrap text-center" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="single__tab__link active" data-bs-toggle="tab" data-bs-target="#login"
                                type="button">Login</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="single__tab__link" data-bs-toggle="tab" data-bs-target="#signup"
                                type="button">Sing up</button>
                        </li>
                    </ul>
                </div>

                <div class="tab-content tab__content__wrapper" id="myTabContent" data-aos="fade-up">
                    <div class="tab-pane fade active show" id="login" role="tabpanel" aria-labelledby="login">
                        <div class="col-xl-8 col-md-8 offset-md-2">
                            <div class="loginarea__wraper">
                                <div class="login__heading">
                                    <h5 class="login__title">Login</h5>
                                </div>

                                <div id="login-message"></div>

                                <form id="loginForm" method="POST">
                                    @csrf
                                    <div class="login__form">
                                        <label class="form__label">Email</label>
                                        <input class="common__login__input" type="email" name="email"
                                            placeholder="Your email">
                                        <span class="text-danger error-text email_error"></span>
                                    </div>
                                    <div class="login__form">
                                        <label class="form__label">Password</label>
                                        <input class="common__login__input" type="password" name="password"
                                            placeholder="Password">
                                        <span class="text-danger error-text password_error"></span>
                                    </div>

                                    <div class="login__form">
                                        <label class="form__label">Captcha</label>
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="captcha-image">{!! captcha_img() !!}</span>
                                            <button type="button" class="btn btn-sm btn-secondary ms-2"
                                                id="reloadCaptcha">↻</button>
                                        </div>
                                        <input class="common__login__input" type="text" name="captcha"
                                            placeholder="Enter Captcha">
                                        <span class="text-danger error-text captcha_error"></span>
                                    </div>

                                    <div class="login__form d-flex justify-content-between flex-wrap gap-2">
                                        <div class="form__check">
                                            <input id="remember" type="checkbox" name="remember">
                                            <label for="remember"> Remember me</label>
                                        </div>
                                        <div class="text-end login__form__link">
                                            <a href="#">Forgot your password?</a>
                                        </div>
                                    </div>
                                    <div class="login__button">
                                        <button type="submit" class="default__button">Log In</button>
                                    </div>
                                </form>

                                <div class="login__social__option">
                                    <p>or Log-in with</p>
                                    <ul class="login__social__btn">
                                        <li><a class="default__button login__button__1" href="#"><i
                                                    class="icofont-facebook"></i> Gacebook</a></li>
                                        <li><a class="default__button" href="#"><i class="icofont-google-plus"></i>
                                                Google</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="signup" role="tabpanel" aria-labelledby="signup">
                        <div class="col-xl-8 offset-md-2">
                            <div class="loginarea__wraper">
                                <div class="login__heading">
                                    <h5 class="login__title">Sing Up</h5>
                                </div>

                                <div id="signup-message"></div>

                                <form id="signupForm" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-xl-6">
                                            <div class="login__form">
                                                <label class="form__label">First Name</label>
                                                <input class="common__login__input" type="text" name="first_name"
                                                    placeholder="First Name">
                                                <span class="text-danger error-text first_name_error"></span>
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="login__form">
                                                <label class="form__label">Last Name</label>
                                                <input class="common__login__input" type="text" name="last_name"
                                                    placeholder="Last Name">
                                                <span class="text-danger error-text last_name_error"></span>
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="login__form">
                                                <label class="form__label">Username</label>
                                                <input class="common__login__input" type="text" name="user_name"
                                                    placeholder="Username">
                                                <span class="text-danger error-text user_name_error"></span>
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="login__form">
                                                <label class="form__label">Email</label>
                                                <input class="common__login__input" type="email" name="email"
                                                    placeholder="Your Email">
                                                <span class="text-danger error-text email_error"></span>
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="login__form">
                                                <label class="form__label">Password</label>
                                                <input class="common__login__input" type="password" name="password"
                                                    placeholder="Password">
                                                <span class="text-danger error-text password_error"></span>
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="login__form">
                                                <label class="form__label">Re-Enter Password</label>
                                                <input class="common__login__input" type="password"
                                                    name="password_confirmation" placeholder="Re-Enter Password">
                                                <span class="text-danger error-text password_confirmation_error"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="login__form">
                                        <label class="form__label">Captcha</label>
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="captcha-image">{!! captcha_img() !!}</span>
                                            <button type="button" class="btn btn-sm btn-secondary ms-2"
                                                id="reloadSignupCaptcha">↻</button>
                                        </div>
                                        <input class="common__login__input" type="text" name="captcha"
                                            placeholder="Enter Captcha">
                                        <span class="text-danger error-text captcha_error"></span>
                                    </div>

                                    <div class="login__form d-flex justify-content-between flex-wrap gap-2">
                                        <div class="form__check">
                                            <input id="accept_pp" type="checkbox" name="terms"> <label
                                                for="accept_pp">Accept the Terms and Privacy Policy</label>
                                            <span class="text-danger error-text terms_error"></span>
                                        </div>
                                    </div>
                                    <div class="login__button">
                                        <button type="submit" class="default__button">Sign Up</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        $(document).ready(function() {
            // Configure Toastr
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "timeOut": "5000"
            };

            @if (Session::has('success'))
                toastr.success("{{ session('success') }}");
            @endif

            @if (Session::has('error'))
                toastr.error("{{ session('error') }}");
            @endif

            // Reload Captcha for both forms
            function reloadCaptcha() {
                $.ajax({
                    type: 'GET',
                    url: "{{ route('reload.captcha') }}",
                    success: function(data) {
                        $(".captcha-image").html(data.captcha);
                    }
                });
            }

            $('#reloadCaptcha').click(function() {
                reloadCaptcha();
            });
            $('#reloadSignupCaptcha').click(function() {
                reloadCaptcha();
            });

            // Login Form Submission
            $('#loginForm').submit(function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                $('#login-message').html('');
                $('#loginForm .error-text').text(''); // Clear previous errors

                $.ajax({
                    type: 'POST',
                    url: "{{ route('user.login') }}",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.status == 'error') {
                            reloadCaptcha(); // Reload captcha on failure
                            if (response.errors) {
                                $.each(response.errors, function(key, val) {
                                    $('#loginForm .' + key + '_error').text(val[0]);
                                });
                            } else {
                                toastr.error(response.message, 'Error');
                            }
                        } else {
                            toastr.success('Login Successful. Redirecting...', 'Success');
                            window.location.href = response.redirect_url;
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                        reloadCaptcha();
                        toastr.error('Something went wrong. Please try again.', 'Error');
                    }
                });
            });

            // Signup Form Submission
            $('#signupForm').submit(function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                // $('#signup-message').html('');
                $('#signupForm .error-text').text('');

                $.ajax({
                    type: 'POST',
                    url: "{{ route('user.register') }}",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.status == 'error') {
                            reloadCaptcha();
                            if (response.errors) {
                                $.each(response.errors, function(key, val) {
                                    $('#signupForm .' + key + '_error').text(val[0]);
                                });
                                toastr.error('Please check the form for errors.',
                                    'Validation Error');
                            } else {
                                toastr.error(response.message, 'Error');
                            }
                        } else {
                            toastr.success(response.message, 'Success');
                            $('#signupForm')[0].reset(); // Clear form
                            reloadCaptcha(); // Reset captcha

                            // Switch to Login Tab
                            var triggerEl = document.querySelector(
                                'button[data-bs-target="#login"]')
                            var tab = new bootstrap.Tab(triggerEl)
                            tab.show()
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                        reloadCaptcha();
                        toastr.error('Something went wrong. Please try again.', 'Error');
                    }
                });
            });
        });
    </script>
@endsection

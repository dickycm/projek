@extends('layouts.auth')

{{-- set title --}}
@section('title', 'Log In')

@section('content')

<!-- ========== HEADER ========== -->
<header class="position-absolute top-0 left-0 right-0 mt-3 mx-3">
    <div class="d-flex d-lg-none justify-content-between">
        <a href="{{ url('/') }}">
            <img class="w-100 bg-dark" src="{{ asset('/back-design/assets/img/client/logo.png') }}" alt="Image Description" style="min-width: 7rem; max-width: 7rem;">
        </a>
    </div>
</header>
<!-- ========== END HEADER ========== -->

<!-- ========== MAIN CONTENT ========== -->
<main id="content" role="main" class="main pt-0">
    <!-- Content -->
    <div class="container-fluid px-3">
        <div class="row">
            <!-- Cover -->
            <div class="col-lg-6 d-none d-lg-flex justify-content-center align-items-center min-vh-lg-100 position-relative bg-light px-0">
                <div style="max-width: 23rem;">
                    <div class="text-center mb-5">
                        <img class="img-fluid" src="{{ asset('/back-design/assets/svg/illustrations/chat.svg') }}" alt="Image Description" style="width: 12rem;">
                    </div>

                    <div class="mb-5">
                        <h2 class="display-4 text-center">CMS Center</h2>
                    </div>

                    <!-- List Checked -->
                    <ul class="list-checked list-checked-lg list-checked-primary list-unstyled-py-4">
                        <li class="list-checked-item">
                            <span class="d-block font-weight-bold mb-1">All-in-one tool</span>
                            Manage all content for guide applications
                        </li>

                        <li class="list-checked-item">
                            <span class="d-block font-weight-bold mb-1">Easily add &amp; manage your services</span>
                            It brings together report, feedback and more
                        </li>
                    </ul>
                    <!-- End List Checked -->

                    <div class="row justify-content-between mt-5 gx-2">
                        <div class="col">
                            <img class="img-fluid" src="{{ asset('/back-design/assets/svg/brands/gitlab-gray.svg') }}" alt="Image Description">
                        </div>
                        <div class="col">
                            <img class="img-fluid" src="{{ asset('/back-design/assets/svg/brands/fitbit-gray.svg') }}" alt="Image Description">
                        </div>
                        <div class="col">
                            <img class="img-fluid" src="{{ asset('/back-design/assets/svg/brands/flow-xo-gray.svg') }}" alt="Image Description">
                        </div>
                        <div class="col">
                            <img class="img-fluid" src="{{ asset('/back-design/assets/svg/brands/layar-gray.svg') }}" alt="Image Description">
                        </div>
                    </div>
                    <!-- End Row -->
                </div>
            </div>
            <!-- End Cover -->

            <div class="col-lg-6 d-flex justify-content-center align-items-center min-vh-lg-100">
                <div class="w-100 pt-10 pt-lg-7 pb-7" style="max-width: 25rem;">
                    <!-- Form -->
                    <form class="js-validate" method="POST" action="{{ route('login') }}">
                        
                        @csrf

                        <div class="text-center mb-5">
                            <h1 class="display-4">Sign in</h1>
                            {{-- <p>Don't have an account yet? <a href="authentication-signup-cover.html">Sign up here</a></p> --}}
                        </div>

                        {{-- <div class="mb-4">
                            <a class="btn btn-lg btn-white btn-block" href="#">
                                <span class="d-flex justify-content-center align-items-center">
                                    <img class="avatar avatar-xss mr-2" src="/back-design/assets/svg/brands/google.svg" alt="Image Description">
                                    Sign up with Google
                                </span>
                            </a>
                        </div> --}}

                        <div class="text-center mb-4">
                            <span class="divider text-muted">CMS Center</span>
                        </div>

                        <!-- Form Group -->
                        <div class="js-form-message form-group">
                            <label class="input-label" for="signupSrEmail">Your email</label>

                            <input type="email" class="form-control form-control-lg" name="email" id="signupSrEmail" placeholder="Markwilliams@example.com" aria-label="Markwilliams@example.com" required data-msg="Please enter a valid email address.">
                        </div>
                        <!-- End Form Group -->

                        <!-- Form Group -->
                        <div class="js-form-message form-group">
                            <label class="input-label" for="signupSrPassword" tabindex="0">
                                <span class="d-flex justify-content-between align-items-center">
                                    Password
                                    {{-- <a class="input-label-secondary" href="authentication-reset-password-cover.html">Forgot Password?</a> --}}
                                </span>
                            </label>

                            <div class="input-group input-group-merge">
                                <input type="password" class="js-toggle-password form-control form-control-lg" name="password" id="signupSrPassword" placeholder="8+ characters required" aria-label="8+ characters required" required
                                        data-msg="Your password is invalid. Please try again."
                                        data-hs-toggle-password-options='{
                                        "target": "#changePassTarget",
                                        "defaultClass": "tio-hidden-outlined",
                                        "showClass": "tio-visible-outlined",
                                        "classChangeTarget": "#changePassIcon"
                                        }'>
                                <div id="changePassTarget" class="input-group-append">
                                    <a class="input-group-text" href="javascript:;">
                                        <i id="changePassIcon" class="tio-visible-outlined"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <!-- End Form Group -->

                        <!-- Checkbox -->
                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="termsCheckbox" name="termsCheckbox">
                                <label class="custom-control-label font-size-sm text-muted" for="termsCheckbox"> Remember me</label>
                            </div>
                        </div>
                        <!-- End Checkbox -->

                        <button type="submit" class="btn btn-lg btn-block btn-primary">Sign in</button>
                    </form>
                    <!-- End Form -->
                </div>
            </div>
        </div>
    </div>
    <!-- End Content -->
</main>
<!-- ========== END MAIN CONTENT ========== -->

@endsection

@push('after-script')
    <!-- JS Plugins Init. -->
    <script>
        $(document).on('ready', function () {
            // initialization of slick carousel
            $('.js-slick-carousel').each(function() {
                var slickCarousel = $.HSCore.components.HSSlickCarousel.init($(this));
            });

            // initialization of form validation
            $('.js-validate').each(function () {
                var validation = $.HSCore.components.HSValidation.init($(this));
            });
        });
    </script>
@endpush

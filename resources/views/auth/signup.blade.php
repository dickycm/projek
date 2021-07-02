@extends('layouts.app')

{{-- set title --}}
@section('title', ' Register Member')

@section('content')

<!-- ========== MAIN ========== -->
<main id="content" role="main">
    <!-- Login Form -->
    <div class="container pt-10 mt-10">
        <form class="js-validate w-md-75 w-lg-50 mx-md-auto" method="POST" action="{{ route('registers.store') }}">

            @csrf

            <!-- Title -->
            <div class="mb-5 mb-md-7">
                <h1 class="h2 mb-0">Pendaftaran Peradi</h1>
                <p>Untuk Member PERADI</p>
            </div>
            <!-- End Title -->

            <!-- Form Group -->
            <div class="js-form-message form-group">
                <label class="input-label" for="signinSrName">Name</label>
                <input type="text" class="form-control" name="name" id="name" placeholder="Full Name" aria-label="Full Name" required
                        data-msg="Please enter a your name.">
            </div>
            <!-- End Form Group -->

            <!-- Form Group -->
            <div class="js-form-message form-group">
                <label class="input-label" for="signinSrEmail">Email address</label>
                <input type="email" class="form-control" name="email" id="signinSrEmail" placeholder="Email address" aria-label="Email address" required
                        data-msg="Please enter a valid email address.">
            </div>
            <!-- End Form Group -->

            <!-- Form Group -->
            <div class="js-form-message form-group">
                <label class="input-label" for="signinSrPassword">Password</label>
                <input type="password" class="form-control" name="password" id="signinSrPassword" placeholder="********" aria-label="********" required
                        data-msg="Your password is invalid. Please try again.">
            </div>
            <!-- End Form Group -->

            <!-- Form Group -->
            <div class="js-form-message form-group">
                <label class="input-label" for="signinSrConfirmPassword">Confirm password</label>
                <input type="password" class="form-control" name="confirmPassword" id="signinSrConfirmPassword" placeholder="********" aria-label="********" required
                        data-msg="Password does not match the confirm password.">
            </div>
            <!-- End Form Group -->

            <!-- Button -->
            <div class="row align-items-center mb-5">
                <div class="col-sm-6 mb-3 mb-sm-0">
                    <span class="font-size-1 text-muted">Already have an account?</span>
                    <a class="font-size-1 font-weight-bold" href="{{ route('login') }}">Login</a>
                </div>

                <div class="col-sm-6 text-sm-right">
                    <button type="submit" style="width:150px" class="btn btn-primary transition-3d-hover">Submit</button>
                </div>
            </div>
            <!-- End Button -->
        </form>
    </div>
    <!-- End Login Form -->
</main>
<!-- ========== END MAIN ========== -->

@endsection
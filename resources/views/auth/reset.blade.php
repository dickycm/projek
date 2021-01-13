@extends('layouts.app')

{{-- set title --}}
@section('title', ' Reset Password')

@section('content')

<!-- ========== MAIN ========== -->
<main id="content" role="main">
    <!-- Login Form -->
    <div class="container pt-10 mt-10">
        <form class="js-validate w-md-75 w-lg-50 mx-md-auto" method="POST" action="{{ route('forgot_password.update', $id) }}">

            @method('PUT')
            @csrf

            <!-- Title -->
            <div class="mb-5 mb-md-7">
                <h1 class="h2 mb-0">Perubahan Password Akun Peradi</h1>
                <p>Masukan Password baru Anda</p>
            </div>
            <!-- End Title -->

            <!-- Form Group -->
            <div class="js-form-message form-group">
                <label class="input-label" for="password">New Password</label>
                <input type="password" class="form-control" name="password" id="password" placeholder="Password" aria-label="Password" required
                        data-msg="Please enter a valid email address.">

                @if($errors->has('password'))
                    <p style="font-style: bold; color: red;">{{ $errors->first('password') }}</p>
                @endif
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
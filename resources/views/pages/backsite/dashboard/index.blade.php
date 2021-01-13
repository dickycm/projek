@extends('layouts.default')

{{-- set title --}}
@section('title', ' Dashboard')

@section('content')

<!-- ========== MAIN CONTENT ========== -->
<main id="content" role="main" class="main">
    <!-- Content -->
    <div class="content container-fluid">
        <div class="row justify-content-sm-center text-center py-10">
            <div class="col-sm-7 col-md-5">
                <img class="img-fluid mb-5" src="{{ asset('/back-design/assets/svg/illustrations/graphs.svg') }}" alt="Welcome CMS Center" style="max-width: 21rem;">

                <h1>Hello, nice to see you!</h1>
                <p>You are now minutes away from creativity than ever before. Enjoy!</p>
            </div>
        </div>
        <!-- End Row -->
    </div>
    <!-- End Content -->
</main>
<!-- ========== END MAIN CONTENT ========== -->

@endsection
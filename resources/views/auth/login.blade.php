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
                    </div>
                    <!-- End Row -->
                </div>
            </div>
            <!-- End Cover -->

            <div class="col-lg-6 d-flex justify-content-center align-items-center min-vh-lg-100">
                <div class="w-100 pt-10 pt-lg-7 pb-7" style="max-width: 25rem;">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="nav-center-sm" data-toggle="tab" href="#center-sm" role="tab" aria-controls="home" aria-selected="true">CMS CENTER SM</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="nav-center-mkks" data-toggle="tab" href="#center-mkks" role="tab" aria-controls="profile" aria-selected="false">CMS CENTER MKKS</a>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="center-sm" role="tabpanel" aria-labelledby="sm-tab">
                            @include('auth.form')
                        </div>
                        <div class="tab-pane fade" id="center-mkks" role="tabpanel" aria-labelledby="mkks-tab">
                            @include('auth.form')
                        </div>
                    </div>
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

            $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
                var target = $(e.target).attr("href");
                if (target == '#center-sm') {
                    $('.canvas-hidden').html(``)
                    $('.txt-type').text("SM")
                } else {
                    $('.canvas-hidden').html(`<input type="hidden" name="mkks" value="true">`)
                    $('.txt-type').text("MKKS")
                }
            });
        });
    </script>
@endpush

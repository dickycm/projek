@extends('layouts.default')

{{-- set title --}}
@section('title', ' Dashboard')

@section('content')

<!-- ========== MAIN CONTENT ========== -->
<main id="content" role="main" class="main">

    {{-- Content --}}
    <div class="content container">
        {{-- Page --}}
        <div class="page-header">

            {{-- breadcump --}}
            <div class="row align-items-end pt-lg-5 pt-xl-10">
                <div class="col-sm mb-2 mb-sm-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                        </ol>
                    </nav>

                    <h3 class="page-title">Activity</h3>
                </div>
            </div>

            <hr class="mb-5">

            <div class="carousel">
                <div>
                    <iframe class="iframe-dashboard" src="https://sman1wakorut.sch.id?iframe=true" frameborder="0">
                    </iframe>
                </div>
                <div>
                    <iframe class="iframe-dashboard" src="https://sman1kontukowuna.sch.id?iframe=true" frameborder="0">
                    </iframe>
                </div>
                <div>
                    <iframe class="iframe-dashboard" src="https://smakristenkapan.sch.id?iframe=true" frameborder="0">
                    </iframe>
                </div>
            </div>

            <!-- 
            <iframe class="iframe-dashboard" src="https://sman1bukitbm.sch.id?iframe=true" frameborder="0">
            </iframe> -->

        </div>
        {{-- End Page --}}
    </div>

</main>
<!-- ========== END MAIN CONTENT ========== -->

@endsection

@push('after-script')

<script>
    $(document).ready(function() {
        $('.carousel').slick({
            centerMode: true,
            autoplay: true,
            dots: true,
            slidesToShow: 1,
            slideToScroll: 3,
            responsive: [{
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 3,
                        infinite: true,
                        dots: true,
                        centerMode: true,
                        centerPadding: '30px'
                    }
                },
                {
                    breakpoint: 600,
                    settings: {
                        arrows: false,
                        slidesToShow: 1,
                        slideToScroll: 3,
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        arrows: false,
                        slidesToShow: 1,
                        SlideToScroll: 3,
                        variableWidth: true,
                    }
                }
            ]
            // autoplaySpeed: 500,
        });
    });
</script>

@endpush
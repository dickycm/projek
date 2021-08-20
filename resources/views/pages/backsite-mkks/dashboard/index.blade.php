@extends('layouts.default')

{{-- set title --}}
@section('title', 'Profile')

@section('content')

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
                                {{-- <li class="breadcrumb-item"><a class="breadcrumb-link" href="#">Referensi</a></li> --}}
                                <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                            </ol>
                        </nav>

                        <h3 class="page-title">Dashboard</h3>
                    </div>
                </div>

                <div class="content">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="carousel1"></div>
                                    <div class="carousel2"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

@endsection

@push('after-script')
    {{-- JS Implementing Plugins --}}
    <script>
        $(document).ready(function() {
            $.ajax({
                url: "{{ route('backsite-mkks.dashboard.get-slide') }}",
                type: 'GET',
                dataType: 'json',
            })
            .done(function(data) {
                // get Domain
                $.ajax({
                    url: "{{ route('backsite-mkks.dashboard.get-domain-slide') }}",
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        per_page: 60,
                        status: 'paginate',
                        website: data.website
                    },
                })
                .done(function(data) {
                    let data1 = ''
                    let data2 = ''
                    for (let index = 0; index < data.data.length; index++) {
                        if (index % 2 === 0) {
                            data1 += '<iframe  data-website="' + data.data[index].website + '" style="height: 300px" src="https://' + data.data[index].website + '?iframe=true" frameborder="0"></iframe>'
                        } else {
                            data2 += '<iframe  data-website="' + data.data[index].website + '" style="height: 300px" src="https://' + data.data[index].website + '?iframe=true" frameborder="0"></iframe>'
                        }
                    }
                    $('.carousel1').slick('slickAdd', data1);
                    $('.carousel2').slick('slickAdd', data2);
                })
                .fail(function() {
                    // console.log("error");
                })
                .always(function() {
                    // console.log("complete");
                });

            })
            .fail(function() {
                // console.log("error");
            })
            .always(function() {
                // console.log("complete");
            });

            var slider = $('.carousel1');
            var slider2 = $('.carousel2');
            slider.on('afterChange', function(event, slick, currentSlide, nextSlide) {
                var i = (currentSlide ? currentSlide : 0) + 1;
                window.clear

                if (i == 2) {
                    localStorage.setItem('total', 58);
                }
                if (i == localStorage.getItem('total')) {
                    localStorage.setItem('total', parseInt(localStorage.getItem('total')) + 58);
                    data([parseInt(localStorage.getItem('page')) + 1, 'paginate', slick.$slides[i].dataset.website]);
                }
                if (slick.$slides[i].dataset.website != null) {
                    $.ajax({
                        url: "{{ route('backsite-mkks.dashboard.slide') }}",
                        type: 'POST',
                        dataType: 'json',
                        data: {
                        website: slick.$slides[i].dataset.website,
                        _token: '{{ csrf_token() }}'
                        },
                    })
                    .done(function() {
                        // console.log("success");
                    })
                    .fail(function() {
                        // console.log("error");
                    })
                    .always(function() {
                        // console.log("complete");
                    });
                }
            });

            slider.slick({
                rows: 2,
                slidesPerRow: 1,
                dots: false,
                infinite: false,
                speed: 200,
                slidesToShow: 2,
                slidesToScroll: 1,
                lazyLoad: 'progressive',
                autoplay: true,

                customPaging: function(slider, count) {

                },
                responsive: [
                    {
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 3,
                            infinite: true,
                            dots: true
                        }
                    },
                    {
                        breakpoint: 600,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 2
                        }
                    },
                    { 
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }
                ]
            });

            slider2.slick({
                rows: 2,
                slidesPerRow: 1,
                dots: false,
                infinite: false,
                speed: 200,
                slidesToShow: 2,
                slidesToScroll: 1,
                lazyLoad: 'progressive',
                autoplay: true,
                customPaging: function(slider, count) {

                },
                responsive: [
                    {
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 3,
                            infinite: true,
                            dots: true
                        }
                    },
                    {
                        breakpoint: 600,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 2
                        }
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }
                ]
            });
        })
    </script>
@endpush
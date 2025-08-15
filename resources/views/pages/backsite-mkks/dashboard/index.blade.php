@extends('layouts.default')

{{-- Set the page title --}}
@section('title', 'Dashboard')

@section('content')
<main id="content" role="main" class="main">
    <div class="content container">
        {{-- Page Header --}}
        <div class="page-header">
            <div class="row align-items-end pt-lg-5 pt-xl-10">
                <div class="col-sm mb-2 mb-sm-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                        </ol>
                    </nav>
                    <h3 class="page-title">Dashboard Sekolah Binaan</h3>
                </div>
            </div>
            
            {{-- Combined Filter Controls --}}
            <div class="d-flex flex-wrap align-items-center mb-4 mt-3">
                {{-- Filter by City/Regency --}}
                <div class="form-group mr-3 mb-2 mb-md-0">
                    <label for="cityFilter" class="mr-2">Kabupaten / Kota:</label>
                    <select id="cityFilter" name="kabupaten_name" class="form-select" style="width: auto; display: inline-block;">
                        <option value="">Semua Kabupaten/Kota</option>
                        {{-- Assuming $data is passed from the controller with city/regency list --}}
                        @isset($data)
                            @foreach($data as $item)
                                <option value="{{ $item['text'] }}">{{ $item['text'] }}</option>
                            @endforeach
                        @endisset
                    </select>
                </div>

                {{-- Select Number of iFrames --}}
                <div class="form-group mb-2 mb-md-0">
                    <label for="iframeCount" class="mr-2">Tampilan iframe sekaligus:</label>
                    <select id="iframeCount" class="form-select" style="width: auto; display: inline-block;">
                        <option value="1">1</option>
                        <option value="3" selected>3</option>
                        <option value="5">5</option>
                        <option value="7">7</option>
                    </select>
                </div>
            </div>

            {{-- Card for Carousel Content --}}
            <div class="card">
                <div class="card-body p-0">
                    {{-- Loading Indicator --}}
                    <div id="loadingIndicator" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2">Memuat data sekolah binaan...</p>
                    </div>

                    {{-- Carousel Container --}}
                    <div class="carousel-container" style="display: none;">
                        <div class="carousel1"></div>
                        <div class="carousel2"></div>
                    </div>
                    
                    {{-- No Data Message --}}
                    <div id="noDataMessage" class="text-center py-5" style="display: none;">
                        <p>Tidak ada data sekolah binaan yang tersedia untuk filter yang dipilih.</p>
                    </div>
                    
                    {{-- Error Message --}}
                    <div id="errorMessage" class="text-center py-5 text-danger" style="display: none;">
                        <p>Gagal memuat data sekolah binaan. Silakan coba lagi nanti.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

{{-- Custom CSS for Carousels --}}
<style>
    /* Remove default margins and paddings for carousels */
    .carousel1, .carousel2 {
        width: 100%;
        margin: 0;
        padding: 0;
    }

    /* Remove padding and margins from individual slides */
    .carousel1 .slick-slide, 
    .carousel2 .slick-slide {
        padding: 0 !important;
        margin: 0 !important;
    }

    /* Make iframes fill the entire slide space */
    .carousel1 .slick-slide iframe,
    .carousel2 .slick-slide iframe,
    .error-placeholder {
        width: 100%;
        height: 250px; /* Increased height for better visibility */
        border: none;
        display: block;
    }
    
    .error-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f8f9fa;
        color: #6c757d;
        font-size: 0.9rem;
    }

    /* Remove gaps between slides */
    .slick-list {
        overflow: hidden;
        margin: 0;
        padding: 0;
    }
    .slick-track {
        display: flex;
        margin: 0;
        padding: 0;
    }
    
    /* Custom Slick arrow styles for better visibility */
    .slick-prev, .slick-next {
        z-index: 1;
        width: 40px;
        height: 40px;
    }
    .slick-prev:before, .slick-next:before {
        font-size: 40px;
        color: #333; /* Darker color for arrows */
        opacity: 0.5;
    }
    .slick-prev { left: 15px; }
    .slick-next { right: 15px; }
</style>


@push('after-script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">

<script>
$(document).ready(function() {
    
    /**
     * Initializes a Slick Carousel on a given jQuery element.
     * It handles destruction of existing carousels before re-initialization.
     */
    function initCarousel($element, slidesToShow) {
        // If no slides, hide the carousel and do nothing
        if ($element.children().length === 0) {
            $element.hide();
            return;
        }
        $element.show();

        // Destroy any existing instance to avoid conflicts
        if ($element.hasClass('slick-initialized')) {
            $element.slick('unslick');
        }

        // Initialize the carousel with settings
        $element.slick({
            slidesToShow: slidesToShow,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 3000,
            dots: false,
            arrows: true,
            infinite: true,
            speed: 800,
            pauseOnHover: true,
            pauseOnFocus: true,
            lazyLoad: 'progressive',
            responsive: [
                {
                    breakpoint: 1200, // For large desktops
                    settings: {
                        slidesToShow: Math.min(3, slidesToShow),
                    }
                },
                {
                    breakpoint: 992, // For tablets
                    settings: {
                        slidesToShow: Math.min(2, slidesToShow),
                    }
                },
                {
                    breakpoint: 768, // For mobile
                    settings: {
                        slidesToShow: 1,
                    }
                }
            ]
        });
    }

    /**
     * Main function to fetch school data based on filters and update the carousels.
     */
    function fetchAndUpdateView() {
        const selectedCity = $('#cityFilter').val();
        const slidesToShow = parseInt($('#iframeCount').val());

        // Show loading state and hide other elements
        $('#loadingIndicator').show();
        $('.carousel-container, #noDataMessage, #errorMessage').hide();

        $.ajax({
            url: "{{ route('backsite-mkks.dashboard.get-domain-slide') }}",
            type: 'GET',
            dataType: 'json',
            data: {
                kabupaten_name: selectedCity,
                per_page: 100, // Fetch a sufficient number of items
                status: 'paginate'
            },
            success: function(response) {
                $('#loadingIndicator').hide();
                const schoolData = response.data;

                // Check if data is valid and not empty
                if (schoolData && schoolData.length > 0) {
                    $('.carousel1, .carousel2').empty();
                    
                    // Filter out items without a valid website URL
                    const validData = schoolData.filter(item => item.website && item.website.trim() !== '');
                    
                    if (validData.length === 0) {
                        $('#noDataMessage').show();
                        return;
                    }

                    // Populate carousels by splitting data (even/odd)
                    validData.forEach((item, idx) => {
                        let url = item.website.trim();
                        if (!url.startsWith('http')) url = 'https://' + url;

                        // Create the slide with an iframe
                        let iframeSlide = `<div>
                            <iframe src="${url}" 
                                loading="lazy" 
                                title="${item.name || 'School Website'}"
                                onerror="this.outerHTML = '<div class=\\'error-placeholder\\'>Website tidak dapat dimuat.</div>';">
                            </iframe>
                        </div>`;
                        
                        if (idx % 2 === 0) {
                            $('.carousel1').append(iframeSlide);
                        } else {
                            $('.carousel2').append(iframeSlide);
                        }
                    });

                    // Show container and initialize carousels
                    $('.carousel-container').show();
                    initCarousel($('.carousel1'), slidesToShow);
                    initCarousel($('.carousel2'), slidesToShow);

                } else {
                    $('#noDataMessage').show();
                }
            },
            error: function(xhr, status, error) {
                $('#loadingIndicator').hide();
                console.error('Error loading school data:', error);
                $('#errorMessage').show();
            }
        });
    }

    // Event handlers for both filters
    $('#cityFilter, #iframeCount').change(function() {
        fetchAndUpdateView();
    });

    // Initial data load on page ready
    fetchAndUpdateView();
});
</script>
@endpush

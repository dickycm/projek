@extends('layouts.default')

{{-- Atur judul halaman --}}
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
            
            
            {{-- Kontrol Filter Gabungan --}}
            <div class="d-flex flex-wrap align-items-center mb-4 mt-3">
                {{-- Filter berdasarkan Kabupaten/Kota --}}
                <div class="form-group mr-3 mb-2 mb-md-0">
                    <label for="cityFilter" class="mr-2">Kabupaten / Kota:</label>
                    <select id="cityFilter" name="kabupaten_name" class="form-select" style="width: auto; display: inline-block;">
                        <option value="">Semua Kabupaten/Kota</option>
                        {{-- Asumsi $data dikirim dari controller berisi daftar kota/kabupaten --}}
                        @isset($data)
                            @foreach($data as $item)
                                <option value="{{ $item['text'] }}">{{ $item['text'] }}</option>
                            @endforeach
                        @endisset
                    </select>
                </div>

                {{-- BARU: Filter Pencarian Berdasarkan Nama Sekolah --}}
                <div class="form-group mr-3 mb-2 mb-md-0">
                    <label for="searchFilter" class="mr-2">Cari Sekolah:</label>
                    <input type="text" id="searchFilter" class="form-control" placeholder="Ketik nama sekolah..." style="width: auto; display: inline-block;">
                </div>

                {{-- Pilih Jumlah iFrame --}}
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

            {{-- Card untuk Konten Carousel --}}
            <div class="card">
                <div class="card-body p-0">
                    {{-- Indikator Loading --}}
                    <div id="loadingIndicator" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2">Memuat data sekolah binaan...</p>
                    </div>

                    {{-- Kontainer Carousel --}}
                    <div class="carousel-container" style="display: none;">
                        <div class="carousel1"></div>
                        <div class="carousel2"></div>
                    </div>
                    
                    
                    
                    {{-- Pesan Error --}}
                    <div id="errorMessage" class="text-center py-5 text-danger" style="display: none;">
                        <p>Gagal memuat data sekolah binaan. Silakan coba lagi nanti.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

{{-- CSS Kustom untuk Carousel --}}
<style>
    /* Hapus margin dan padding default dari carousel */
    .carousel1, .carousel2 {
        width: 100%;
        margin: 0;
        padding: 0;
    }

    /* Hapus padding dan margin dari setiap slide */
    .carousel1 .slick-slide, 
    .carousel2 .slick-slide {
        padding: 0 !important;
        margin: 0 !important;
    }

    /* Buat iframe mengisi seluruh area slide */
    .carousel1 .slick-slide iframe,
    .carousel2 .slick-slide iframe,
    .error-placeholder {
        width: 100%;
        height: 250px; /* Tinggi ditambah untuk visibilitas yang lebih baik */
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

    /* Hapus jarak antar slide */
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
    
    /* Kustomisasi style panah Slick agar lebih terlihat */
    .slick-prev, .slick-next {
        z-index: 1;
        width: 40px;
        height: 40px;
    }
    .slick-prev:before, .slick-next:before {
        font-size: 40px;
        color: #333; /* Warna panah lebih gelap */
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
    let allSchoolData = []; // Untuk menyimpan semua data sekolah
    let searchTimeout; // Untuk debounce pencarian

    /**
     * Inisialisasi Slick Carousel
     */
    function initCarousel($element, slidesToShow) {
        if ($element.children().length === 0) {
            $element.hide();
            return;
        }
        
        $element.show();
        
        if ($element.hasClass('slick-initialized')) {
            $element.slick('unslick');
        }

        $element.slick({
            slidesToShow: slidesToShow,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 3000,
            dots: false,
            arrows: true,
            infinite: true,
            responsive: [
                {
                    breakpoint: 1200,
                    settings: { slidesToShow: Math.min(3, slidesToShow) }
                },
                {
                    breakpoint: 992,
                    settings: { slidesToShow: Math.min(2, slidesToShow) }
                },
                {
                    breakpoint: 768,
                    settings: { slidesToShow: 1 }
                }
            ]
        });
    }

    /**
     * Memuat data sekolah dari server
     */
    function loadSchoolData(callback) {
        $('#loadingIndicator').show();
        $('.carousel-container, #noDataMessage, #errorMessage').hide();

        $.ajax({
            url: "{{ route('backsite-mkks.dashboard.get-domain-slide') }}",
            type: 'GET',
            dataType: 'json',
            data: {
                per_page: 1000, // Ambil lebih banyak data untuk client-side filtering
                status: 'paginate'
            },
            success: function(response) {
                allSchoolData = response.data || [];
                callback();
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                $('#loadingIndicator').hide();
                $('#errorMessage').show();
            }
        });
    }

    /**
     * Mapping manual domain → nama sekolah
     */
    const schoolNameMapping = {
        "www.sdsiapkerja.com": "SD Siap Kerja",
        "sdnbesuk2bantaran.sch.id": "SDN Besuk 2 Bantaran",
        "smanurulislamkunir.sch.id": "SMA Nurul Islam Kunir",
        "sd.smaalmursyidiyah.sch.id": "SD Al-Mursyidiyah",
        "sdnkejayan1.sch.id": "SDN Kejayan 1",
        "sdnklenangkidul2.sch.id": "SDN Klenang Kidul 2",
        // tambahkan sesuai kebutuhan
    };

    /**
     * Memfilter dan menampilkan data berdasarkan kriteria
     */
    function filterAndDisplayData() {
        const city = $('#cityFilter').val();
        const search = $('#searchFilter').val().trim().toLowerCase();
        const slidesToShow = parseInt($('#iframeCount').val());

        // Filter data
const filteredData = allSchoolData.filter(item => {
    const schoolName = schoolNameMapping[item.website] || item.website;
    const matchCity = !city || (item.kabupaten && item.kabupaten === city);

    const matchSearch = !search || 
        (schoolName && schoolName.toLowerCase().includes(search)) ||
        (item.kabupaten && item.kabupaten.toLowerCase().includes(search));

    return matchCity && matchSearch && item.website && item.website.trim() !== '';
});


        // Kosongkan carousel
        $('.carousel1, .carousel2').empty();

        if (filteredData.length === 0) {
            $('#noDataMessage').show();
            $('#loadingIndicator').hide();
            return;
        }

        // Isi carousel dengan data yang difilter
        filteredData.forEach((item, idx) => {
            let url = item.website.trim();
            if (!url.startsWith('http')) url = 'https://' + url;

            const schoolName = schoolNameMapping[item.website] || item.website;

            const slide = `
                <div>
                    <iframe src="${url}" 
                        loading="lazy" 
                        title="${schoolName}"
                        onerror="this.outerHTML = '<div class=\\'error-placeholder\\'>Gagal memuat website</div>'">
                    </iframe>
                    <div class="text-center p-2 bg-light">
                        <small>${schoolName}</small>
                        ${item.kabupaten ? '<br><small class="text-muted">' + item.kabupaten + '</small>' : ''}
                    </div>
                </div>
            `;

            if (idx % 2 === 0) {
                $('.carousel1').append(slide);
            } else {
                $('.carousel2').append(slide);
            }
        });

        // Inisialisasi carousel
        $('.carousel-container').show();
        initCarousel($('.carousel1'), slidesToShow);
        initCarousel($('.carousel2'), slidesToShow);
        $('#loadingIndicator').hide();
    }

    // Event handler untuk semua filter
    $('#cityFilter, #iframeCount').change(filterAndDisplayData);
    
    // Event handler untuk pencarian dengan debounce
    // Event handler untuk pencarian dengan debounce


$('#searchFilter').on('input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        filterAndDisplayData();
    }, 200); // 120ms, cukup cepat biar terasa "langsung"
});




    // Muat data awal saat halaman dimuat
    loadSchoolData(filterAndDisplayData);
});
</script>
@endpush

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
                    <div class="cccccc"></div>
                    <select class="select">
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                    </select>
                </div>
            </div>

            <hr class="mb-5">

            <div class="carouselccc">
                
               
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
            var count = [];



             

                $.ajax({
                  url: "{{ url('backsite/slide-domain') }}",
                  type: 'GET',
                  dataType: 'json',
                  
                })
                .done(function(data) {

                 
                  $.ajax({
                      url: "{{ url('backsite/slide-view') }}",
                      type: 'GET',
                      dataType: 'json',
                      data: {per_page: 60,status:'paginate', website:data.website},
                  })
                  .done(function(data) {
                      
                      var datac = '';

                      console.log(data.current_page);
                                     

                      $.each(data.data, function(index, val) {
                         
                          
                          datac += '<iframe  data-website="'+val.website+'" src="https://'+val.website+'?iframe=true" frameborder="0"></iframe>';
                          
                          
                      });

                      $('.carouselccc').slick('slickAdd', datac);
                      console.log("success");
                  })
                  .fail(function() {
                      console.log("error");
                  })
                  .always(function() {
                      console.log("complete");
                  });

                 
                })
                .fail(function() {
                  console.log("error");
                })
                .always(function() {
                  console.log("complete");
                });

             



               
                console.log(localStorage.getItem('page'));

                var slider = $('.carouselccc');
          
                slider.on('afterChange',  function(event, slick, currentSlide, nextSlide) {              

                 if(!slick.$dots){
                    return;
                  }
                  var i = (currentSlide ? currentSlide: 0) + 1;

                  console.log(slick.$slides[i].dataset.website);
                  
                  console.log(i);

                  window.clear

                  if (i == 2) {
                    localStorage.setItem('total', 58);
                  }
                  console.log(localStorage.getItem('total'));
                  if (i == localStorage.getItem('total')) {
                   
                   
                    
                    localStorage.setItem('total', parseInt(localStorage.getItem('total'))+58);

                    data([parseInt(localStorage.getItem('page'))+1,'paginate',slick.$slides[i].dataset.website]);
                  }
                  if (slick.$slides[i].dataset.website != null) {


                   $.ajax({
                      url: "{{ url('backsite/slide') }}",
                      type: 'POST',
                      dataType: 'json',
                      data: {website: slick.$slides[i].dataset.website, _token: '{{ csrf_token() }}'},
                    })
                    .done(function() {
                      console.log("success");
                    })
                    .fail(function() {
                      console.log("error");
                    })
                    .always(function() {
                      console.log("complete");
                    });

                  }
          });

               

           
           


            slider.slick({
                      dots: true,
                      infinite: false,
                      speed: 100,
                      slidesToShow: 3,
                      slidesToScroll: 1,
                      lazyLoad: 'progressive',
                      autoplay: true,
                      
                      customPaging:function(slider, count){
                                 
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
                        // You can unslick at a given breakpoint now by adding:
                        // settings: "unslick"
                        // instead of a settings object
                      ]
                    });

      

   

   



    

        function data(dataccc){

         

          

            $.ajax({
                url: 'http://127.0.0.1:8001/api/publik/v1/cms/center/domain',
                type: 'GET',
                dataType: 'json',
                data: {per_page: 60, page:dataccc[0], status:dataccc[1], website:dataccc[2]},
            })
            .done(function(data) {
                
                var datac = '';

                console.log(data.current_page);
                               

                $.each(data.data, function(index, val) {
                   
                    
                    datac += '<iframe loading="lazy" data-website="'+val.website+'" src="https://'+val.website+'?iframe=true" frameborder="0"></iframe>';
                    
                    
                });

                $('.carouselccc').slick('slickAdd', datac);
                console.log("success");
            })
            .fail(function() {
                console.log("error");
            })
            .always(function() {
                console.log("complete");
            });
           
        }

       
        
       
    });
</script>

@endpush
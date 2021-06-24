<!-- JS Global Compulsory  -->
<script src="{{ asset('/back-design/assets/vendor/jquery/dist/jquery.min.js') }}"></script>
<script src="{{ asset('/back-design/assets/vendor/jquery-migrate/dist/jquery-migrate.min.js') }}"></script>
<script src="{{ asset('/back-design/assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

<!-- JS Implementing Plugins -->
<script src="{{ asset('/back-design/assets/vendor/hs-unfold/dist/hs-unfold.min.js') }}"></script>
<script src="{{ asset('/back-design/assets/vendor/hs-form-search/dist/hs-form-search.min.js') }}"></script>
<script src="{{ asset('/back-design/assets/vendor/hs-mega-menu/dist/hs-mega-menu.min.js') }}"></script>
<script src="{{ asset('/back-design/assets/vendor/hs-go-to/dist/hs-go-to.min.js') }}"></script>
<script src="{{ asset('/back-design/assets/vendor/select2/dist/js/select2.full.min.js') }}"></script>
<script src="{{ asset('/back-design/assets/vendor/slick/slick/slick.min.js') }}"></script>
<script src="{{ asset('/back-design/assets/vendor/bootstrap-toggle/js/bootstrap-toggle.min.js') }}"></script>
{{-- <script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script> --}}

<!-- JS Front -->
<script src="{{ asset('/back-design/assets/js/theme.min.js') }}"></script>
<script src="{{ asset('/back-design/assets/vendor/datatables/media/js/jquery.dataTables.min.js') }}"></script>

{{-- third party --}}

{{-- inputmask --}}
<script src="{{ asset('/back-design/assets/Inputmask/dist/jquery.inputmask.js') }}"></script>
<script src="{{ asset('/back-design/assets/Inputmask/dist/inputmask.js') }}"></script>
<script src="{{ asset('/back-design/assets/Inputmask/dist/bindings/inputmask.binding.js') }}"></script>

{{-- formater --}}
<script src="{{ asset('/back-design/assets/formatter/dist/jquery.formatter.min.js') }}"></script>
<script src="{{ asset('/back-design/assets/formatter/dist/formatter.min.js') }}"></script>

{{-- datetimepicker --}}
<script src="{{ asset('/back-design/assets/vendor/datetimepicker-master/build/jquery.datetimepicker.full.js') }}">
</script>

{{-- sweet alert --}}
<script src="{{ asset('/back-design/assets/vendor/sweetalert/sweetalert.min.js') }}"></script>

{{-- ordering datatable --}}
<script>
    $(function() {
        $(":input").inputmask();
    });
</script>

<!-- JS Plugins Init. -->
<script>
    $(document).on('ready', function() {
        // initialization of unfold
        $('.js-hs-unfold-invoker').each(function() {
            var unfold = new HSUnfold($(this)).init();
        });

        // initialization of go to
        $('.js-go-to').each(function() {
            var goTo = new HSGoTo($(this)).init();
        });

        // initialization of mega menu
        var megaMenu = new HSMegaMenu($('.js-mega-menu'), {
            // eventType: 'click',
            desktop: {
                position: 'left'
            }
        }).init();
    });
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
</script>

<!-- IE Support -->
<script>
    if (/MSIE \d|Trident.*rv:/.test(navigator.userAgent)) document.write(
        '<script src="../assets/vendor/babel-polyfill/polyfill.min.js"><\/script>');
</script>

{{-- Ck Editor --}}
<script src="{{ asset('plugins/ckeditor/ckeditor.js') }}"></script>
{{-- Sweetalert cdn --}}
<!-- <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->

 <!-- <script src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script> -->
 <!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> -->

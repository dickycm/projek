<!-- JS Global Compulsory -->
<script src="{{ asset('/back-design/assets/vendor/jquery/dist/jquery.min.js') }}"></script>
<script src="{{ asset('/back-design/assets/vendor/jquery-migrate/dist/jquery-migrate.min.js') }}"></script>
<script src="{{ asset('/back-design/assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

<!-- JS Implementing Plugins -->
<script src="{{ asset('/back-design/assets/vendor/hs-toggle-password/dist/js/hs-toggle-password.js') }}"></script>
<script src="{{ asset('/back-design/assets/vendor/jquery-validation/dist/jquery.validate.min.js') }}"></script>
<script src="{{ asset('/back-design/assets/vendor/select2/dist/js/select2.full.min.js') }}"></script>

<!-- JS Front -->
<script src="{{ asset('/back-design/assets/js/theme.min.js') }}"></script>

<!-- JS Plugins Init. -->
<script>
    $(document).on('ready', function () {
        // initialization of Show Password
        $('.js-toggle-password').each(function () {
            new HSTogglePassword(this).init()
        });

        // initialization of form validation
        $('.js-validate').each(function() {
            $.HSCore.components.HSValidation.init($(this));
        });

        // initialization of select2
        $('.js-select2-custom').each(function () {
            var select2 = $.HSCore.components.HSSelect2.init($(this));
        });
    });
</script>

<!-- IE Support -->
<script>
    if (/MSIE \d|Trident.*rv:/.test(navigator.userAgent)) document.write('<script src="./assets/vendor/babel-polyfill/polyfill.min.js"><\/script>');
</script>
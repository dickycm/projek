<!-- Footer -->
    <!-- Go to -->
    <a class="js-go-to go-to position-fixed" href="javascript:;" style="visibility: hidden;"
        data-hs-go-to-options='{
            "offsetTop": 700,
            "position": {
                "init": {
                    "right": 12,
                    "top":500
                },
                "show": {
                    "bottom": 32
                },
                "hide": {
                    "bottom": -32
                }
            }
        }'>
        <i class="tio-chevron-up"></i>
    </a>
    <!-- End Go to -->

<div class="footer container">
    <div class="row justify-content-between align-items-center">
        <div class="col">
            <p class="font-size-sm mb-0">&copy; Schoolmedia. <span class="d-none d-sm-inline-block">{{ Date('Y') }}</span></p>
        </div>
        <div class="col-auto">
            <div class="d-flex justify-content-end">
                <!-- List Dot -->
                <ul class="list-inline list-separator">
                    <li class="list-inline-item">
                        <a class="list-separator-link" href="{{ route('backsite.dashboard.index') }}">Help</a>
                    </li>
                </ul>
                <!-- End List Dot -->
            </div>
        </div>
    </div>
</div>
<!-- End Footer -->
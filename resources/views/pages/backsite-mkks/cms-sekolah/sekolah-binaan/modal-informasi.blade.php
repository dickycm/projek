<!-- ========== MODAL Informasi  ========== -->
<div class="modal fade" id="modal-informasi">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-body">
                <div class="profile-cover">
                    <div class="profile-cover-img-wrapper">
                        <img class="profile-cover-img profile-sampul" src="{{ asset('/back-design/assets/img/1920x400/img1.jpg') }}" alt="Image Description">
                    </div>
                </div>
                <div class="text-center mb-5">
                    <!-- Avatar -->
                    <div class="avatar avatar-xxl avatar-circle avatar-border-lg profile-cover-avatar">
                        <img class="avatar-img profile-logo" style="width: 100% !important" src="{{ asset('/back-design/assets/img/client/user-profile.svg') }}" alt="Image Description">
                    </div>
                    <!-- End Avatar -->
                    
                    <h1 class="page-title info_nama_institusi">-</h1>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="js-sticky-block card mb-3 mb-lg-5">
                            <!-- Body -->
                            <div class="card-body">
                                <ul class="list-unstyled list-unstyled-py-3 text-dark mb-3">
                                    <li class="py-0">
                                        <small class="card-subtitle">Tentang</small>
                                    </li>
                
                                    <li>
                                        <i class="tio-user-outlined nav-icon"></i>
                                        <span class="info_nama_institusi">-</span>
                                    </li>
                                    <li>
                                        <i class="tio-briefcase-outlined nav-icon"></i>
                                        <span class="info_npsn">-</span>
                                    </li>
                                    <li>
                                        <i class="tio-city nav-icon"></i>
                                        <span class="info_jenjang">-</span>
                                    </li>
                                    <li>
                                        <i class="tio-home nav-icon"></i>
                                        <span class="info_status">-</span>
                                    </li>
                
                                    <li class="pt-2 pb-0">
                                        <small class="card-subtitle">Kontak</small>
                                    </li>
                
                                    <li>
                                        <i class="tio-online nav-icon"></i>
                                        <span class="info_email">-</span>
                                    </li>
                                    <li>
                                        <i class="tio-android-phone-vs nav-icon"></i>
                                        <span class="info_telp_institusi">-</span>
                                    </li>
                                </ul>
                            </div>
                        <!-- End Body -->
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="js-sticky-block card mb-3 mb-lg-5">
                            <!-- Body -->
                            <div class="card-body">
                                <ul class="list-unstyled list-unstyled-py-3 text-dark mb-3">
                                    <li class="py-0">
                                        <small class="card-subtitle">Alamat</small>
                                    </li>
                
                                    <li>
                                        <i class="tio-circle nav-icon"></i>
                                        <span class="info_provinsi">-</span>
                                    </li>
                                    <li>
                                        <i class="tio-circle nav-icon"></i>
                                        <span class="info_kabupaten">-</span>
                                    </li>
                                    <li>
                                        <i class="tio-circle nav-icon"></i>
                                        <span class="info_kecamatan">-</span>
                                    </li>
                                    <li>
                                        <i class="tio-circle nav-icon"></i>
                                        <span class="info_kelurahan">-</span>
                                    </li>
                                    <li>
                                        <i class="tio-circle nav-icon"></i>
                                        <span class="info_alamat_1">-</span>
                                    </li>
                                </ul>
                            </div>
                        <!-- End Body -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- ========== END MODAL Informasi ========== -->


@push('after-script')
<script>
    function informationShow(data) {
        if (data.logo != null) 
            $(".profile-logo").attr("src","https://static.schoolmedia.id/assets/socmed/NI/photo/"+data.logo)
        if (data.cover != null) 
            $(".profile-sampul").attr("src","https://static.schoolmedia.id/assets/socmed/NI/cover/"+data.cover)
        for (index in data) {
            var elmn = ".info_"+index;
            if ($(elmn).length > 0) {
                $(elmn).html(data[index]);
            }
        }
    }
</script>
@endpush

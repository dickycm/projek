<div class="card-body">
    <div class="tab-pane fade show" id="view-sumber" role="tabpanel" aria-labelledby="view-list-tab">
        
            <form action="{{ url('backsite/export/cms') }}" method="post">
               <input type="hidden" name="_token" value="{{ csrf_token() }}"> 
               <input type="text" name="status" value="{{ request()->segment(count(request()->segments())) }}">
            <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="form-group row">
                    <label for="" class="col-sm-4 col-form-label input-label">Dari</label>
                    <div class="col-sm-8">
                        <input id="startdate" name="mulai" type="text" class="form-control date" placeholder="Pilih Tanggal">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="" class="col-sm-4 col-form-label input-label">Sampai</label>
                    <div class="col-sm-8">
                        <input id="enddate" type="text" name="sampai" class="form-control date" placeholder="Pilih Tanggal">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="" class="col-sm-4 col-form-label input-label">Jenjang</label>
                    <div class="col-sm-8">
                        <select name="jenjang" id="jenjang" class="form-control select2">
                            <option value="">Pilih Jenjang</option>
                            <option value="PAUD">PAUD</option>
                            <option value="SD/MI">SD/MI</option>
                            <option value="SMP/MTS">SMP/MTS</option>
                            <option value="SMA/MA">SMA/MA</option>
                            <option value="SMK/MAK">SMK/MAK</option>
                        </select>
                    </div>
                </div>

            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group row">
                    <label for="" class="col-sm-4 col-form-label input-label">Provinsi</label>
                    <div class="col-sm-8">
                        <select name="provinsi" id="selectProvinsi" class="form-control select2">
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="" class="col-sm-4 col-form-label input-label">Kab/Kota</label>
                    <div class="col-sm-8">
                        <select name="kab_kota" id="kab-kota" class="form-control select2">
                            <option value=""></option>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="" class="col-sm-4 col-form-label input-label">Kecamatan</label>
                    <div class="col-sm-8">
                        <select name="kecamatan" id="kecamatan" class="form-control select2">
                            <option value=""></option>
                        </select>
                    </div>
                </div>
                <div class="float-right">
                    <button type="button" class="btn btn-sm btn-outline-success mr-1" id="btn-filter"><i class="tio-search"></i> Filter
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" id="btn-filter-reset"><i class="tio-refresh"></i> Reset
                    </button>
                   
                        <button type="" class="btn btn-sm btn-outline-success mr-1" id="btn-filter"><i class="tio-search"></i> Export
                        </button>
                   
                   
                </div>
            </div>
        
        </div>
        </form>
    </div>
</div>



@push('after-script')
<script>
    $(document).on('ready', function(e) {

        // select2 jenjang
        $('#jenjang').select2({
            theme: 'bootstrap4'
            , placeholder: 'Pilih Jenjang'
        });

        $('#selectProvinsi').select2({
            theme: 'bootstrap4'
            , allowClear: true
            , placeholder: 'Pilih Provinsi'
            , ajax: {
                url: '/api/wilayah/provinsi'
                , data: function(params) {
                    let query = {
                        term: params.term
                        , page: params.page || 1
                        , page_limit: 10
                        , kode_negara: 1
                    }

                    // Query parameters will be ?search=[term]&page=[page]
                    return query;
                }
            }
        })

        $('#kab-kota').select2({
            theme: 'bootstrap4'
            , allowClear: true
            , placeholder: 'Pilih Kabupatan/Kota'
            , ajax: {
                url: '/api/wilayah/kota'
                , data: function(params) {
                    let query = {
                        term: params.term
                        , page: params.page || 1
                        , page_limit: 10
                        , kode_provinsi: $('#selectProvinsi').val()
                    }
                    // Query parameters will be ?search=[term]&page=[page]
                    return query;
                }
            }
        })

        $('#kecamatan').select2({
            theme: 'bootstrap4'
            , allowClear: true
            , placeholder: 'Pilih Kecamatan'
            , ajax: {
                url: '/api/wilayah/kecamatan'
                , data: function(params) {
                    let query = {
                        term: params.term
                        , page: params.page || 1
                        , page_limit: 10
                        , kode_kabupaten: $('#kab-kota').val()
                    }
                    // Query parameters will be ?search=[term]&page=[page]
                    return query;
                }
            }
        })

        //datetimepicker
        $('.date').datetimepicker({
            locale: 'id'
            , timepicker: false
            , format: 'Y-m-d'
        });
        // Filter
        window.dataFilter = {}
        window.btnFilter = $('#btn-filter').on('click', function() {
            window.dataFilter = {}
            // set filter
            if ($('#startdate').val()) dataFilter.mulai = $('#startdate').val()
            if ($('#enddate').val()) dataFilter.sampai = $('#enddate').val()
            if ($('#jenjang').val()) dataFilter.jenjang = $('#jenjang').val()
            if ($('#selectProvinsi').val()) dataFilter.provinsi = $('#selectProvinsi').select2('data')[0].kode_provinsi
            if ($('#kab-kota').val()) dataFilter.kab_kota = $('#kab-kota').select2('data')[0].kode_kabupaten
            if ($('#kecamatan').val()) dataFilter.kecamatan = $('#kecamatan').select2('data')[0].kode_kecamatan

        })
        window.btnFilterReset = $('#btn-filter-reset').on('click', function() {
            window.dataFilter = {}
            $('.select2').val(null).trigger('change')
        })


    });

</script>
@endpush

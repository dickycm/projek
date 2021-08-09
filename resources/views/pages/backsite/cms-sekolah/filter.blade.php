<div class="card-body">
    <div class="tab-pane fade show" id="view-sumber" role="tabpanel" aria-labelledby="view-list-tab">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="form-group row">
                    <label for="" class="col-sm-4 col-form-label input-label">Dari</label>
                    <div class="col-sm-8">
                        <input id="startdate" type="text" class="form-control date">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="" class="col-sm-4 col-form-label input-label">Sampai</label>
                    <div class="col-sm-8">
                        <input id="enddate" type="text" class="form-control date">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="" class="col-sm-4 col-form-label input-label">Jenjang</label>
                    <div class="col-sm-8">
                        <select name="jenjang" id="jenjang" class="form-control select2">
                            <option value="">Pilih Jenjang</option>
                        </select>
                    </div>
                </div>

            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group row">
                    <label for="" class="col-sm-4 col-form-label input-label">Provinsi</label>
                    <div class="col-sm-8">
                        <select name="provinsi" id="selectProvinsi" class="form-control select2">
                            <option value="">Pilih Provinsi</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="" class="col-sm-4 col-form-label input-label">Kab/Kota</label>
                    <div class="col-sm-8">
                        <select name="kab_kota" id="kab-kota" class="form-control select2">
                            <option value="">Pilih Kab/Kota</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="" class="col-sm-4 col-form-label input-label">Kecamatan</label>
                    <div class="col-sm-8">
                        <select name="kecamatan" id="kecamatan" class="form-control select2">
                            <option value="">Pilih Kecamatan</option>
                        </select>
                    </div>
                </div>
                <div class="float-right">
                    <button type="button" class="btn btn-sm btn-outline-success mr-1" id="btn-filter"><i class="tio-search"></i> Filter
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" id="btn-filter-reset"><i class="tio-refresh"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>



@push('after-script')
<script>
    $(document).on('ready', function(e) {

        // // select2 bulan
        // $('.select2').select2({
        //     theme: 'bootstrap4'
        // });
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

        //datetimepicker
        $('.date').datetimepicker({
            locale: 'id'
            , timepicker: false
            , format: 'd/m/Y'
        });
    });

</script>
@endpush

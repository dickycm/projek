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
                                <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('backsite.dashboard.index') }}" onclick="return confirm('Are you sure close this page ? , any changes you make will not be saved.')">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Profile & Account</li>
                            </ol>
                        </nav>

                        <h3 class="page-title">Home</h3>
                    </div>
                </div>

                <hr>

                <div class="content">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3>Struktur Kurikulum</h3>
                                </div>
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <select class="form-control select2" id="sel-jenjang">
                                                <option></option>
                                            </select>
                                        </div>
                                        <div class="col-md-3" id="canvas-jurusan" style="display:none;">
                                            <select class="form-control select2" id="sel-jurusan" style="width:100% !important;">
                                                <option></option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body table-responsive">
                                    <div id="canvas-table">
                                        <table class="table table-bordered table-stripped table-hover" id="spektrum-table">
                                            <thead>
                                                <tr>
                                                    {{-- <th>No</th> --}}
                                                    <th>Program Peminatan</th>
                                                    <th>Kode</th>
                                                    <th>Masa Studi</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal -->
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Daftar Mata Pelajaran</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>

                    </button>
                </div>
                <div class="modal-body">
                    <div role="tabpanel">
                        <!-- Nav tabs -->
                        <ul class="nav nav-pills tab-detail" role="tablist">
                            {{-- <li role="presentation" class="active nav-item"><a class="nav-link active" href="#uploadTab" aria-controls="uploadTab" role="tab" data-toggle="tab">Upload</a>

                            </li>
                            <li role="presentation" class="nav-item"><a class="nav-link" href="#browseTab" aria-controls="browseTab" role="tab" data-toggle="tab">Browse</a>

                            </li> --}}
                        </ul>
                        <!-- Tab panes -->
                        <div class="tab-content">
                            {{-- <div role="tabpanel" class="tab-pane active" id="uploadTab">upload Tab</div>
                            <div role="tabpanel" class="tab-pane" id="browseTab">browseTab</div> --}}
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('after-script')
    {{-- JS Implementing Plugins --}}
    <script>
        $(document).ready(function() {
            
            dtable();
            $('#sel-jenjang').select2({
                placeholder: 'Pilih Jenjang',
                ajax: {
                    url: 'https://mau.schoolmedia.id/api/referensi/filter/jenjang',
                    dataType: 'json',
                    type: "GET",
                    quietMillis: 50,
                    processResults: function (data) {
                        let res = data.data
                        return {
                            results: $.map(res, function (item) {
                                return {
                                    text: item.text,
                                    id: item.id,
                                }
                            })
                        };
                    }
                }
            }).change(function(e) {
                let v = $(this).val()
                let html = ``
                if (v == 5) {
                    html = `<table class="table table-bordered table-stripped table-hover" id="spektrum-table" width="100%">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Program Keahlian</th>
                                    <th>Kode</th>
                                    <th>Kompetensi</th>
                                    <th>No Spektrum</th>
                                    <th>Lama Belajar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    `
                } else {
                    html = `
                        <table class="table table-bordered table-stripped table-hover" id="spektrum-table">
                            <thead>
                                <tr>
                                    {{-- <th>No</th> --}}
                                    <th>Program Peminatan</th>
                                    <th>Kode</th>
                                    <th>Masa Studi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    `
                }
                $('#canvas-table').html(html)
                //$('#spektrum-table').DataTable().clear().draw()
                dtable(v)

                if (v != 5) {
                    $('#canvas-jurusan').hide()
                    $('#spektrum-table').DataTable().ajax.reload();
                } else {
                    $('#canvas-jurusan').show()
                }
            });
        })

        $('#sel-jurusan').select2({
            placeholder: 'Bidang Keahlian',
            ajax: {
                url: 'https://mau.schoolmedia.id/api/referensi/filter/jenjang',
                dataType: 'json',
                type: "GET",
                quietMillis: 50,
                processResults: function (data) {
                    let res = data.data
                    return {
                        results: $.map(res, function (item) {
                            return {
                                text: item.text,
                                id: item.id,
                            }
                        })
                    };
                }
            }
        })

        $(document).on('click', '.btn-detail', function(e) {
            let html = ``
            let kode = $(this).data('kode')
            $.ajax({
                url: '{{ route("backsite-mkks.referensi.struktur-kurikulum.show") }}',
                type: 'POST',
                dataType: 'json',
                data: { kode: kode },
                success:function(data){
                    console.log('ok',data);
                },
                onerror:function(XMLHttpRequest, textStatus, errorThrown) {
            
                }
            });
            $(myModal).modal('show')
        })

        function dtable(jenjang = 4) {
            let el = $('#spektrum-table')
            let info = 1
            let cols = [
                { data: 'nama_spektrum', name: 'nama_spektrum' },
                { data: 'kode_spektrum', name: 'kode_spektrum' },
                { data: 'lama_belajar', name: 'lama_belajar' },
                { 
                    data: 'action', name: 'action', render: function (data, type, row) {
                        let kode = $('#sel-jenjang').val()
                        return `<button class="btn btn-primary btn-detail" data-kode="${kode}">Detail</button>`
                    } 
                },
            ]
            if ($('#sel-jenjang').val() == '5') {
                el.DataTable().destroy()
                cols = [
                    { data: 'program_kode', name: 'program_kode' },
                    { data: 'program_nama', name: 'program_nama' },
                    { data: 'kompetensi_kode', name: 'kompetensi_kode' },
                    { data: 'kompetensi_nama', name: 'kompetensi_nama' },
                    { data: 'kompetensi_no', name: 'kompetensi_no' },
                    { data: 'lama_belajar', name: 'lama_belajar' },
                    { 
                        data: 'action', name: 'action', render:function(row) {
                            return `<button class="btn btn-primary btn-detail">Detail</button>`
                        } 
                    },
                ]
            }

            if (!$.fn.DataTable.isDataTable(el)) {
                el.DataTable({
                    processing: true,
                    bFilter: false,
                    serverSide: true,
                    "bLengthChange": false,
                    "ajax": {
                        url: '{{ route("backsite-mkks.referensi.struktur-kurikulum.datatable") }}',
                        data: function(data) {
                            info = el.DataTable().page.info().page + 1
                            data.jenjang = $('#sel-jenjang').val()
                            data.page = info
                        }
                    },
                    columns: cols,
                    "drawCallback": function( settings ) {
                        
                    }
                });
            }
        }
    </script>
@endpush
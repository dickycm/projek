@extends('layouts.default')

{{-- set title --}}
@section('title', 'Visi Misi')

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
                                <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('backsite.dashboard.index') }}" onclick="return confirm('Are you sure close this page ? , any changes you make will not be saved.')">Konten</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Visi Misi</li>
                            </ol>
                        </nav>

                        <h3 class="page-title">Visi Misi</h3>
                    </div>
                </div>

                <hr>

                <div class="content">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3>Visi Misi</h3>
                                </div>
                                {{-- <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-12">
                                            Filter:
                                        </div>
                                    </div>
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
                                        <div class="col-md-3" id="canvas-program-keahlian" style="display:none;">
                                            <select class="form-control select2" id="sel-program-keahlian" style="width:100% !important;">
                                                <option></option>
                                            </select>
                                        </div>
                                        <div class="col-md-3" id="canvas-kompetensi-keahlian" style="display:none;">
                                            <select class="form-control select2" id="sel-kompetensi-keahlian" style="width:100% !important;">
                                                <option></option>
                                            </select>
                                        </div>
                                    </div>
                                </div> --}}
                                <div class="card-body">
                                    <div id="canvas-table" class="table-responsive">
                                        <table class="table table-bordered table-stripped table-hover" id="visi-misi-table">
                                            <thead>
                                                <tr>
                                                    {{-- <th>No</th> --}}
                                                    <th>Nama MKKS</th>
                                                    <th>Domain</th>
                                                    <th>Visi</th>
                                                    <th>Misi</th>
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
@endsection
@include('pages.backsite-mkks.program-kerja.visi-misi.modal-form')

@push('after-script')
    <script>
        let el = $('#visi-misi-table')

        $(document).ready(function(e) {

            $(document).on('click', '.btn-detail', function(e) {
                e.preventDefault();
                isPreview = true
                let id = $(this).data('id')
                let url = "{{ route('backsite-mkks.program-kerja.visi-misi.show') }}"
                let res = getData(url, id)

                $('#detailVisi').html(res.data.visi);
                $('#detailMisi').html(res.data.misi);

                $('#modal-lg').modal('show')
            })

            dtable(el);
        })

        function getData(url, id) {
            var json = []
            $.ajax({
                url: url,
                async: false,
                type: 'POST',
                dataType: 'json',
                data: {id: id},
                success:function(data){
                    json = data
                },
                onerror:function(XMLHttpRequest, textStatus, errorThrown) {
            
                }
            });

            return json
        }

        function postData(url = null, data = []) {
            $.ajax({
                url: url,
                type: 'POST',
                dataType: 'json',
                data: data,
                processData: false,
                contentType: false,
                success: function(res) {
                    $('#form-visi-misi')[0].reset()
                    $('#modal-lg').modal('hide');
                    CKEDITOR.instances['deskripsi'].setData('');
                    el.DataTable().ajax.reload(null, false)
                    swal('Success !', res.data, 'success');
                },
                error: function(xhr) {
                    console.log(xhr);
                    swal('Ups!', xhr.responseText.data, 'warning');
                }
            })
        }

        function dtable(el = null) {
            let info = 1
            let cols = [
                { data: 'nama_mkks', name: 'nama_mkks' },
                { data: 'domain', name: 'domain' },
                { data: 'visi_singkat', name: 'visi_singkat' },
                { data: 'misi_singkat', name: 'misi_singkat' },
                { data: 'action', name: 'action' },
            ]

            if (!$.fn.DataTable.isDataTable(el)) {
                el.DataTable({
                    processing: true,
                    bFilter: true,
                    serverSide: true,
                    "bLengthChange": true,
                    "ajax": {
                        url: '{{ route("backsite-mkks.program-kerja.visi-misi.datatable") }}',
                        data: function(data) {
                           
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
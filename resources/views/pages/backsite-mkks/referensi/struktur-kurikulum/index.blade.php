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
                                <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('backsite.dashboard.index') }}" onclick="return confirm('Are you sure close this page ? , any changes you make will not be saved.')">Referensi</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Struktur Kurikulum</li>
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
    <div class="modal fade bd-example-modal-lg" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Daftar Mata Pelajaran</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>

                    </button>
                </div>
                <div class="modal-body">
                    @include('includes.backsite.loading')
                    <div role="tabpanel">
                        <!-- Nav tabs -->
                        <ul class="nav nav-pills tab-kelas" role="tablist">
                            {{-- <li role="presentation" class="active nav-item"><a class="nav-link active" href="#uploadTab" aria-controls="uploadTab" role="tab" data-toggle="tab">Upload</a>

                            </li>
                            <li role="presentation" class="nav-item"><a class="nav-link" href="#browseTab" aria-controls="browseTab" role="tab" data-toggle="tab">Browse</a>

                            </li> --}}
                        </ul>
                        <!-- Tab panes -->
                        <div class="tab-content" id="body-tab">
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
        let arrJenjang = {
            "2": ["I","II","III","IV","V","VI"],
            "3": ["VII","VIII","IX"],
            "4": ["X","XI","XII"],
            "5": ["X","XI","XII","XIII"]
        }
        let idSpektrum = null
        $(document).ready(function() {
            
            dtable();
            var $newOption = $("<option selected='selected'></option>").val(4).text("SMA/MA")
            $("#sel-jenjang").append($newOption)

            $('#sel-jenjang').select2({
                placeholder: 'Pilih Jenjang',
                ajax: {
                    url: '{{ route("global.select2.select-jenjang") }}',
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
                    $('#canvas-program-keahlian').hide()
                    $('#canvas-kompetensi-keahlian').hide()
                    $('#spektrum-table').DataTable().ajax.reload();
                } else {
                    $('#canvas-jurusan').show()
                }
            });
        })

        $('#sel-jurusan').select2({
            placeholder: 'Bidang Keahlian',
            ajax: {
                url: '{{ route("global.select2.select-jurusan") }}',
                dataType: 'json',
                type: "GET",
                quietMillis: 50,
                processResults: function (data) {
                    let res = data.data
                    return {
                        results: $.map(res, function (item) {
                            return {
                                text: item.label,
                                id: item.value,
                            }
                        })
                    };
                }
            }
        }).change(function(e) {
            let v = $(this).val()
            dtable($('#sel-jenjang').val(), v)
            $('#canvas-program-keahlian').show()
        })

        $('#sel-program-keahlian').select2({
            placeholder: 'Program Keahlian',
            ajax: {
                url: '{{ route("global.select2.select-program-keahlian") }}',
                dataType: 'json',
                type: "GET",
                quietMillis: 50,
                data: function (params) {
                    var query = {
                        parent: $('#sel-jurusan').val(),
                    }

                    return query;
                },
                processResults: function (data) {
                    let res = data.data
                    return {
                        results: $.map(res, function (item) {
                            return {
                                text: item.label,
                                id: item.value,
                            }
                        })
                    };
                }
            }
        }).change(function(e) {
            let v = $(this).val()
            dtable($('#sel-jenjang').val(), $('#sel-jurusan').val(), v)
            $('#canvas-kompetensi-keahlian').show()
        })

        $('#sel-kompetensi-keahlian').select2({
            placeholder: 'Program Keahlian',
            ajax: {
                url: '{{ route("global.select2.select-kompetensi-keahlian") }}',
                dataType: 'json',
                type: "GET",
                quietMillis: 50,
                data: function (params) {
                    var query = {
                        parent: $('#sel-program-keahlian').val(),
                    }

                    return query;
                },
                processResults: function (data) {
                    let res = data.data
                    return {
                        results: $.map(res, function (item) {
                            return {
                                text: item.label,
                                id: item.value,
                            }
                        })
                    };
                }
            }
        }).change(function(e) {
            let v = $(this).val()
            dtable($('#sel-jenjang').val(), $('#sel-jurusan').val(), $('#sel-program-keahlian').val(), v)
            //$('#canvas-kompetensi-keahlian').show()
        })

        $(document).on('click', '.btn-kelas', function(e) {
            let kelas = $(this).data('kelas')
            getDetail(idSpektrum, kelas)
        })

        $(document).on('click', '.btn-detail', function(e) {
            idSpektrum = $(this).data('id')
            let html = ``
            let jenjang = $('#sel-jenjang').val()

            $.each(arrJenjang[jenjang], function(i, v) {
                let isactive = ""
                if (i == 0) {
                    isactive = 'active'
                }

                html += `
                    <li role="presentation" class="${isactive} nav-item">
                        <a class="nav-link ${isactive} btn-kelas" href="#${v}" role="tab" data-toggle="tab" data-kelas=${v}>
                            ${v}
                        </a>
                    </li>
                `
            })
            $('.tab-kelas').html(html)
            $(myModal).modal('show')

            let kelas = $('#myModal > div > div > div.modal-body > div > ul').find('li a.active').data('kelas')
            getDetail(idSpektrum, kelas)
        })

        function dtable(jenjang = 4, bidangId = null, programId = null, kompetensiId = null) {
            let el = $('#spektrum-table')
            let info = 1
            let cols = [
                { data: 'nama_spektrum', name: 'nama_spektrum' },
                { data: 'kode_spektrum', name: 'kode_spektrum' },
                { data: 'lama_belajar', name: 'lama_belajar' },
                { 
                    data: 'action', name: 'action', render: function (data, type, row) {
                        let kode = $('#sel-jenjang').val()
                        return `<button class="btn btn-primary btn-detail" data-id="${row.id}">Detail</button>`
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

                            if (bidangId != null )
                                data.bidang_id = bidangId
                            if (programId != null)
                                data.program_id = programId
                            if (kompetensiId != null)
                                data.kompetensi_id = kompetensiId
                        }
                    },
                    columns: cols,
                    "drawCallback": function( settings ) {
                        
                    }
                });
            }
        }

        function getDetail(idSpektrum = null, kelas = null) {
            $.ajax({
                url: '{{ route("backsite-mkks.referensi.struktur-kurikulum.show") }}',
                type: 'POST',
                dataType: 'json',
                data: { id_spektrum: idSpektrum, kelas: kelas },
                beforeSend: function(){
                    $('.loading-modal').show();
                },
                complete: function(){
                    $(".loading-modal").hide();
                },
                success:function(data) {
                    let tr = ``
                    let tbody = ``
                    let res = data.data
                    res = JSON.parse(res)
                    let title = ""
                    $.each(res, function(i, v) {
                        $.each(res[i], function(n, vv) {
                            tr += `
                            <tr>
                                <td>${vv.kode_kmp}</td>
                                <td>${vv.kmp}</td>
                                <td>${vv.kode_kmp}</td>
                                <td>${vv.kode_mp}</td>
                                <td>${vv.mp}</td>
                                <td>${vv.indeks_mpk}</td>
                                <td>${vv.semester_1}</td>
                                <td>${vv.semester_2}</td>
                            </tr>`
                        });

                        title = toTitleCase(i)
                        if (i == 'peminatan1') {
                            title = 'Lintas Minat 1'
                        }
                        if (i == 'peminatan2') {
                            title = 'Lintas Minat 2'
                        }
                        tbody += `
                        <h3>${title}</h3>
                        <table class="table table-bordered table-stripped table-hover">
                            <thead>
                                <th>KODE</th>
                                <th>KMP	KODE</th>
                                <th>JKMP</th>
                                <th>KODE</th>
                                <th>MATA PELAJARAN</th>
                                <th>INDEKS MPK</th>
                                <th>KUOTA SEMESTER 1</th>
                                <th>KUOTA SEMESTER </th>
                            </thead>

                            <tbody>
                                ${tr}
                            </tbody>
                        </table>`
                        
                    })
                    $('#body-tab').html(tbody)
                },
                onerror:function(XMLHttpRequest, textStatus, errorThrown) {
            
                }
            });
        }

        function toTitleCase(str) {
            return str.replace(
                /\w\S*/g,
                function(txt) {
                return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
                }
            );
        }
    </script>
@endpush
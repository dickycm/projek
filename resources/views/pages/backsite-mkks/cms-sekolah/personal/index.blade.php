@extends('layouts.default')

{{-- set title --}}
@section('title', 'Personal')

@section('content')
    <main id="content" role="main" class="main">
        {{-- content --}}
        <div class="content container">
            <div class="page-header">
                {{-- breadcrump --}}
                <div class="row align-items-end pt-lg-5 pt-xl-10">
                    <div class="col-sm mb-2 mb-sm-0">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-no-gutter">
                                <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('backsite.dashboard.index') }}">Dashboard</a></li>
                                <li class="breadcrumb-item">CMS</li>
                                <li class="breadcrumb-item active" aria-current="page">Personal</li>
                            </ol>
                        </nav>
                        <h3 class="page-title">Personal</h3>
                    </div>
                </div>

                <hr class="mb-5">
                    {{-- Table --}}
                    <div class="card">
                        @include('pages.backsite-mkks.cms-sekolah.filter')
                        {{-- Header table --}}
                        <div class="card-header">
                            <div class="row justify-content-between align-items-center flex-grow-1">
                                <div class="col-12 col-md">
                                    {{-- title table --}}
                                    <div class="progress" style="margin-bottom: 0px;display: none;">
                                        <div class="progress-bar progress-bar-primary progress-bar-striped active" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width:0%;">

                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h3 class="card-header-title">Personal</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- End Header table --}}

                        {{-- Table --}}
                        <div class="card-body">
                            <table class="table table-striped table-bordered display nowrap w-100" id="personal-table">
                            <thead class="text-center">
                                <tr>
                                    <th class="align-middle" rowspan="2">No</th>
                                    <th class="align-middle" rowspan="2">Negara</th>
                                    <th class="align-middle" rowspan="2">Prov</th>
                                    <th class="align-middle" rowspan="2">Kab/kota</th>
                                    <th class="align-middle" rowspan="2">Kec</th>
                                    <th class="align-middle" rowspan="2">Kel</th>
                                    <th class="align-middle" rowspan="2">Jenjang</th>
                                    {{-- <th class="align-middle" rowspan="2">NPSN</th> --}}
                                    <th class="align-middle" rowspan="2">Nama MKKS</th>
                                    <th class="align-middle" colspan="3">Pengurus</th>
                                    <th class="align-middle">Anggota MKKS</th>
                                    <th class="align-middle">MGMP</th>
                                    <th class="align-middle" colspan="2">Total</th>
                                </tr>
                                <tr>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">View</th>
                                    <th class="align-middle">Klik</th>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle"></th>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">View</th>
                                </tr>
                            </thead>
                            </table>
                        </div>
                        {{-- End Table --}}

                    </div>
            </div>
        </div>
        {{--End content --}}
    </main>
@endsection

@include('pages.backsite-mkks.cms-sekolah.personal.modal-form')
@include('pages.backsite-mkks.cms-sekolah.modal-anggota')
@push('after-script')
    <script>
        const el = $('#personal-table')
        const jabatan = [
            "KETUA",
            "WAKIL KETUA",
            "SEKRETARIS",
            "WAKIL SEKRETARIS",
            "BENDAHARA",
            "WAKIL BENDAHARA",
            "BIDANG KESKRETARIATAN",
            "BIDANG MGMP",
            "BIDANG AKADEMIS PENINGKATAN SDM",
            "BIDANG HUMAS & PERLENGKAPAN"
        ]

        $(document).ready(function(){
            dtable(el)
        });

        $('#btn-filter').on('click', function() {
            el.DataTable().draw()
        });

        $(document).on('click', '.btn-mgmp', function() {
            let id = $(this).data('id')

            $.ajax({
                type: "POST",
                url: "{{ route('backsite-mkks.cms-sekolah.personal.get-mgmp') }}",
                data: {id: id},
                dataType: "json",
                success: function (data) {
                    let res = data.data
                    let html = ``
                    let n = 1
                    $.each(res, function(i, v) {
                        html += `
                        <tr>
                            <td>${n}</td>
                            <td>${v?.jenjang}</td>
                            <td>${v?.mapel}</td>
                            <td>${v?.kode_mapel}</td>
                            <td>${v?.mgmp_anggotas_count}</td>
                        </tr>
                        `
                        n++
                    });
                    $('#tbody-mgmp').html(html)
                    $('#modal-mgmp').modal('show')
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.log(textStatus);
                    console.log(errorThrown);
                }
            });
        });

        $(document).on('click', '#tbody-mgmp > tr > td:nth-child(5) > a', function() {
            let id = $(this).data('id')
            alert(id)
        })

        $(document).on('click', '.btn-anggota-mkks', function() {
            let id = $(this).data('id')

            dtableAnggota(null, false)
            dtableAnggota(id, true)
            $('#modal-anggota').modal('show')
        });

        $(document).on('click', '.btn-pengurus', function() {
            let id = $(this).data('id')
            $.ajax({
                type: "POST",
                url: "{{ route('backsite-mkks.cms-sekolah.personal.get-pengurus') }}",
                data: { id: id },
                dataType: "json",
                success: function (data) {
                    let res = data.data
                    let html = ``
                    let f = []
                    $.each(res, function(i, v) {
                        for (let n = 0; n < jabatan.length; n++) {
                            f.push(filter(res, 'status_jabatan', jabatan[n]))
                        }
                    });

                    $.each(jabatan, function(i, v) {
                        let x = String(v).trim().replace(/[^A-Z0-9]/ig, "")
                        $('#'+x).text(f[i]?.[0]?.['nama'])
                    });
                    $('#modal-pengurus').modal('show')
                },
                error: function(requestObject, error, errorThrown) {
                    console.log(error);
                    console.log(errorThrown);
               }
            });
        });
        
        //--------------------------------------------------------------------------------------//
        //                                   Function Section                                   //
        //--------------------------------------------------------------------------------------//
        function dtable(el = null) {
            let info = 1
            let cols = [
                { data: 'DT_RowIndex', name: 'id', orderable: false, searchable: false },
                { data: 'negara', name: 'negara' },
                { data: 'provinsi', name: 'provinsi' },
                { data: 'kab_kota', name: 'kab_kota' },
                { data: 'kecamatan', name: 'kecamatan' },
                { data: 'desa_kel', name: 'desa_kel' },
                { data: 'jenjang', name: 'jenjang' },
                { 
                    data: 'm_user.nama', render: function(data, type, row) {
                        let ret = `<a target="_blank" href="http://${row.domain}">${row.m_user.nama}</a>`
                        if (row.domain == "" || row.domain == null)
                            ret = `${row.m_user.nama}`
                        return ret;
                    }
                },
                { 
                    data: 'pengurus_count', render: function(data, type, row) {
                        return `<a class="btn-pengurus" href="javascript:;" data-id="${row.id}">${row.pengurus_count}</a>`
                    },
                    searchable: false
                },
                { data: 'pengurus_view_count', name: 'pengurus_view_count' , searchable: false },
                { data: 'pengurus_klik_count', name: 'pengurus_klik_count', searchable: false },
                { 
                    data: 'anggota_sekolah_count', render: function(data, type, row) {
                        return `<a class="btn-anggota-mkks" href="javascript:;" data-id="${row.id}">${row.anggota_sekolah_count}</a>`
                    }
                },
                { 
                    data: null, render: function(data, type, row) {
                        return `<button class="btn btn-sm btn-primary btn-mgmp" data-id="${row.id}">Lihat MGMP</button>`;
                    }, 
                    searchable: false 
                },
                { 
                    data: null, render: function(data, type, row) {
                        return row.pengurus_count + row.anggota_sekolah_count
                    }, 
                    searchable: false 
                },
                {
                    data: null, searchable: false, render: function(data, type, row) {
                    return row.pengurus_view_count;
                }}
            ]

            if (!$.fn.DataTable.isDataTable(el)) {
                el.DataTable({
                    processing: true,
                    autoWidth: true,
                    scrollX: true,
                    bFilter: true,
                    "columnDefs": [
                        {"className": "text-center", "targets": "_all"}
                    ],
                    serverSide: true,
                    "bLengthChange": true,
                    "ajax": {
                        url: '{{ route("backsite-mkks.cms-sekolah.personal.datatable") }}',
                        data: function(data) {
                            return $.extend({}, data, dataFilter)
                        }
                    },
                    columns: cols,
                    "drawCallback": function( settings ) {
                        
                    }
                });
            }
        }

        function filter(arr, col, find) {
            let data = arr.filter(function (item) {
                //console.log('test', String(item[col]).toLowerCase())
                //console.log('find', String(find).toLowerCase())
                return String(item[col]).trim().toLowerCase() == String(find).trim().toLowerCase()
            })
            return data
        }
    </script>
@endpush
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
                                <li class="breadcrumb-item"><a class="breadcrumb-link" href="#">Referensi</a></li>
                                <li class="breadcrumb-item active" aria-current="page">KI & KD</li>
                            </ol>
                        </nav>

                        <h3 class="page-title">KI & KD</h3>
                    </div>
                </div>

                <hr>

                <div class="content">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h3>Filter</h3>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-3 col-sm-12">
                                            <div class="form-group">
                                                <label for="select_jenjang">Jenjang</label>
                                                <select class="form-control" id="select-jenjang" name="select_jenjang">
                                                    {{--  Select 2  --}}
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-3 col-sm-12">
                                            <div class="form-group">
                                                <label for="select_kelompok_mapel">Kelompok Mapel</label>
                                                <select class="form-control" id="select-kelompok-mapel" name="select_kelompok_mapel">
                                                    {{--  Select 2  --}}
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-3 col-sm-12">
                                            <div class="form-group">
                                                <label for="select_jenis_kelompok_mapel">Jenis Kelompok Mapel</label>
                                                <select class="form-control" id="select-jenis-kelompok-mapel" name="select_jenis_kelompok_mapel">
                                                    {{--  Select 2  --}}
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-3 col-sm-12">
                                            <div class="form-group">
                                                <label for="select_mata_pelajaran">Mata Pelajaran</label>
                                                <select class="form-control" id="select-mata-pelajaran" name="select_mata_pelajaran">
                                                    {{--  Select 2  --}}
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-3 col-sm-12">
                                            <div class="form-group">
                                                <label for="select_kelas">Kelas</label>
                                                <select class="form-control" id="select-kelas" name="select_kelas">
                                                    {{--  Select 2  --}}
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-sm-12">
                                            <div class="form-group">
                                                <label for="select_ki">KI</label>
                                                <select class="form-control" id="select-ki" name="select_ki">
                                                    {{--  Select 2  --}}
                                                </select>
                                            </div>
                                        </div>

                                        {{-- <div class="col-lg-3 col-sm-12">
                                            <div class="form-group">
                                                <label for="select_kd">KD</label>
                                                <select class="form-control" id="select-kd" name="select_kd">

                                                </select>
                                            </div>
                                        </div> --}}
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 text-right d-flex justify-content-between">
                                            <p class="mb-0"><b>Note :</b> Pilih Filter Secara Urut</p>
                                            <div>
                                                <button class="btn btn-primary btn-filter mb-2"><i class="fa fa-filter mr-2"></i> Set Filter</button>
                                                <button class="btn btn-secondary btn-reset mb-2"><i class="fa fa-recycle mr-2"></i> Reset Filter</button>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="col-md-12 py-5 text-center notice-filter" style="background-color: #f8f8f8">
                                        <p class="mb-0">Select Filter Terlebih Dahulu</p>
                                        <small>(Pilih semua filter terlebih dahulu sebelum melakukan penilaian)</small>
                                    </div>
                                    <div class="col-md-12 main-table d-none table-responsive">
                                        <table class="table table-bordered table-stripped table-hover" id="table-master">
                                            <thead>
                                                <tr>
                                                    <th>J</th>
                                                    <th>KMP</th>
                                                    <th>JKMP</th>
                                                    <th>MP</th>
                                                    <th>KLS</th>
                                                    {{-- <th>KI</th>
                                                    <th>KD</th> --}}
                                                    <th>Rincian Kompetisi Dasar</th>
                                                    <th>Indeks KD</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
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

@push('after-script')
    {{-- JS Implementing Plugins --}}
    <script>
        $(document).ready(function() {
            var table = null;

            function dTable(show, ki = null) {
                console.log(ki)
                console.log(show)
                if (show === true) {
                    table = $('#table-master').DataTable({
                        processing: true,
                        "scrollX": true,
                        "bAutoWidth": false,
                        serverSide: true,
                        ajax: {
                            url: '{{ env("MAU_API") }}referensi/ki-kd/datatable?m_struktur_ki_terapan_id='+ki,
                            type: "GET",
                            data: { m_struktur_ki_terapan_id: ki}
                        },
                        columns: [
                            { data: 'id', name: 'id', orderable: false, bSearchable: false },
                            { data: 'kmp', name: 'kmp' },
                            { data: 'jkmp', name: 'jkmp' },
                            { data: 'mp', name: 'mp' },
                            { data: 'jenjang', name: 'jenjang' },
                            // { data: 'kode_ki', name: 'kode_ki' },
                            // { data: 'kode_kd', name: 'kode_kd' },
                            { data: 'kd', name: 'kd' },
                            { data: 'indeks_kd', name: 'indeks_kd' },
                        ]
                    });
                    table.draw();
                } else {
                    table.destroy();
                }
            }

            $("#select-jenjang").select2({
                placeholder: 'Pilih Jenjang',
                ajax: {
                    url: '{{route("global.select2.select-jenjang")}}',
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: $.map(data.data, function(item) {
                                return {
                                    text: item.text,
                                    id: item.id
                                }
                            })
                        };
                    },
                    cache: true
                }
            });
            
            $("#select-kelompok-mapel").select2({
                placeholder: 'Pilih Kelompok Mapel',
                ajax: {
                    url: '{{route("global.select2.select-kelompok-mapel")}}',
                    dataType: 'json',
                    delay: 250,
                    data: function (term) {
                        return {
                            m_struktur_jenjang_id : $('#select-jenjang').val(),
                            search: term.term,
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: $.map(data.data, function(item) {
                                return {
                                    text: item.text,
                                    id: item.id
                                }
                            })
                        };
                    },
                    cache: true
                }
            });

            $("#select-jenis-kelompok-mapel").select2({
                placeholder: 'Pilih Jenis Kelompok Mapel',
                ajax: {
                    url: '{{route("global.select2.select-jenis-kelompok-mapel")}}',
                    dataType: 'json',
                    delay: 250,
                    data: function (term) {
                        return {
                            m_struktur_kmp_id : $('#select-kelompok-mapel').val(),
                            search: term.term,
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: $.map(data.data, function(item) {
                                return {
                                    text: item.text,
                                    id: item.id
                                }
                            })
                        };
                    },
                    cache: true
                }
            });

            $("#select-mata-pelajaran").select2({
                placeholder: 'Pilih Mata Pelajaran',
                ajax: {
                    url: '{{route("global.select2.select-mata-pelajaran")}}',
                    dataType: 'json',
                    delay: 250,
                    data: function (term) {
                        return {
                            m_struktur_jkmp_id : $('#select-jenis-kelompok-mapel').val(),
                            search: term.term,
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: $.map(data.data, function(item) {
                                return {
                                    text: item.text,
                                    id: item.id
                                }
                            })
                        };
                    },
                    cache: true
                }
            });

            $("#select-kelas").select2({
                placeholder: 'Pilih Kelas',
                ajax: {
                    url: '{{route("global.select2.select-kelas")}}',
                    dataType: 'json',
                    delay: 250,
                    data: function (term) {
                        return {
                            m_struktur_mp_id : $('#select-mata-pelajaran').val(),
                            search: term.term,
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: $.map(data.data, function(item) {
                                return {
                                    text: item.text,
                                    id: item.id
                                }
                            })
                        };
                    },
                    cache: true
                }
            });

            $("#select-ki").select2({
                placeholder: 'Pilih KI',
                ajax: {
                    url: '{{route("global.select2.select-ki")}}',
                    dataType: 'json',
                    delay: 250,
                    data: function (term) {
                        return {
                            m_struktur_mpk_terapan_id : $('#select-kelas').val(),
                            search: term.term,
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: $.map(data.data, function(item) {
                                return {
                                    text: item.text,
                                    id: item.id
                                }
                            })
                        };
                    },
                    cache: true
                }
            });

            // $("#select-kd").select2({
            //     placeholder: 'Pilih KD',
            //     ajax: {
            //         url: '{{route("global.select2.select-kd")}}',
            //         dataType: 'json',
            //         delay: 250,
            //         data: function (term) {
            //             return {
            //                 m_struktur_ki_terapan_id : $('#select-ki').val(),
            //                 search: term.term,
            //             };
            //         },
            //         processResults: function(data) {
            //             return {
            //                 results: $.map(data.data, function(item) {
            //                     return {
            //                         text: item.text,
            //                         id: item.id
            //                     }
            //                 })
            //             };
            //         },
            //         cache: true
            //     }
            // });

            $(".btn-filter").on('click', function(e) {
                e.preventDefault();
                if ($('#select-ki').val() !== null) {
                    $('.btn-filter').prop('disabled', true);
                    $('.notice-filter').addClass('d-none');
                    $('.main-table').removeClass('d-none');

                    dTable(true, $('#select-ki').val());

                    // select handler
                    $("#select-jenjang").attr("disabled", true);
                    $("#select-kelompok-mapel").attr("disabled", true);
                    $("#select-jenis-kelompok-mapel").attr("disabled", true);
                    $("#select-mata-pelajaran").attr("disabled", true);
                    $("#select-kelas").attr("disabled", true);
                    $("#select-ki").attr("disabled", true);
                } else {
                    swal.fire('Warning', "Pilih semua filter terlebih dahulu.", 'warning');
                }
            });

            $(".btn-reset").on('click', function() {
                $('.btn-filter').prop('disabled', false);
                $('.main-table').addClass('d-none');
                $('.notice-filter').removeClass('d-none');

                dTable(false);

                // select handler
                $("#select-jenjang").select2("val", "All");
                $("#select-jenjang").removeAttr("disabled", true);
                $("#select-kelompok-mapel").select2("val", "All");
                $("#select-kelompok-mapel").removeAttr("disabled", true);
                $("#select-jenis-kelompok-mapel").select2("val", "All");
                $("#select-jenis-kelompok-mapel").removeAttr("disabled", true);
                $("#select-mata-pelajaran").select2("val", "All");
                $("#select-mata-pelajaran").removeAttr("disabled", true);
                $("#select-kelas").select2("val", "All");
                $("#select-kelas").removeAttr("disabled", true);
                $("#select-ki").select2("val", "All");
                $("#select-ki").removeAttr("disabled", true);
            });
        })
    </script>
@endpush
@extends('layouts.default')

{{-- set title --}}
@section('title', 'Berita')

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
                                <li class="breadcrumb-item active" aria-current="page">Berita</li>
                            </ol>
                        </nav>

                        <h3 class="page-title">Berita</h3>
                    </div>
                </div>

                <hr>

                <div class="content">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3>Berita</h3>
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
                                    <button type="button" class="btn btn-sm btn-primary float-right mb-3"
                                        data-toggle="modal" data-target="#modal-lg" id="btn-tambah">
                                        <i class="fas fa-plus-circle"></i>
                                        Tambah Berita
                                    </button>
                                    <div id="canvas-table" class="table-responsive">
                                        <table class="table table-bordered table-stripped table-hover" id="berita-table">
                                            <thead>
                                                <tr>
                                                    {{-- <th>No</th> --}}
                                                    <th>Judul</th>
                                                    <th>Konten</th>
                                                    <th>Status</th>
                                                    <th>Type Blast</th>
                                                    <th>Tayang</th>
                                                    <th>Komentar</th>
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
@include('pages.backsite-mkks.konten.berita.modal-form')
@include('pages.backsite-mkks.konten.berita.modal-log')

@push('after-script')
    <script>
        let el = $('#berita-table')

        $('#txt-jadwal-tayang').datetimepicker({
            format: 'Y-m-d H:i:s'
        });
        
        $('#sel-type-domain').change(function() {
            let v = $(this).val()

            if (v == 0) {
                $('#canvas-domain').show()
            } else {
                $('#canvas-domain').hide()
            }
        })

        $('#sel-type-schedule').change(function() {
            let v = $(this).val()
            
            if (v == 1) {
                $('#canvas-jadwal').show()
            } else {
                $('#canvas-jadwal').hide()
            }
        })

        $('#sel-domain').select2({
            placeholder: 'Pilih Domain',
            ajax: {
                url: "{{ route('global.select2.select-domain') }}",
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
        })

        $('#btn-draf').click(function(e) {
            e.preventDefault();
            let idBerita = $('#id-berita').val()
            let url = '{{ route("backsite-mkks.konten.berita.store") }}'

            if (idBerita != "") {
                //update   
                url = '{{ route("backsite-mkks.konten.berita.update") }}'
            }
            let data = new FormData($('#form-berita')[0]);
            data.append('deskripsi', CKEDITOR.instances['deskripsi'].getData());
            data.append('status_konten', 0);

            postData(url, data)
        })

        // $('#form-berita').submit(function(e) {
        //     e.preventDefault()
        //     let idBerita = $('#id-berita').val()
        //     let url = '{{ route("backsite-mkks.konten.berita.store") }}'

        //     if (idBerita != "") {
        //         //update   
        //         url = '{{ route("backsite-mkks.konten.berita.update") }}'
        //     }
        //     let data = new FormData(this);
        //     data.append('deskripsi', CKEDITOR.instances['deskripsi'].getData());
        //     data.append('status_konten', 1);
        //     postData(url, data)
        // })

        // Simpan dan Update berita
        $('#form-berita').submit(function(e) {
            e.preventDefault();

            let idBerita = $('#id-berita').val();
            let url = '{{ route("backsite-mkks.konten.berita.store") }}';

            if (idBerita != "") {
                // update
                url = '{{ route("backsite-mkks.konten.berita.update") }}';
            }

            let data = new FormData(this);
            data.append('deskripsi', CKEDITOR.instances['deskripsi'].getData());
            data.append('status_konten', 1);

            $.ajax({
                url: url,
                method: 'POST', 
                data: data,
                contentType: false,
                processData: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') 
                },
                success: function(response) {
                    swal(response.message, {
                        icon: 'success'
                    }).then(() => {
                        $('#modal-lg').modal('hide');
                        $('#berita-table').DataTable().ajax.reload(null, false);
                    });
                },
                error: function(xhr) {
                    console.log('Error:', xhr.responseJSON);
                    alert('Terjadi kesalahan saat menyimpan berita.');
                }
            });
        });


        $(document).ready(function(e) {
            var instance = CKEDITOR.instances['deskripsi'];
            if (instance) 
                instance.destroy(true);
            
            CKEDITOR.replace( $('#deskripsi')[0], {
                filebrowserUploadUrl : '/ckeditor/store-image?_token='+"{{ csrf_token() }}",
                filebrowserUploadMethod : 'form'
            });

            $('#modal-lg').on('hidden.bs.modal', function () {
                $('.btn-control').show()
                CKEDITOR.instances.deskripsi.setReadOnly(false);
                $('#id-berita').val("")
                $("#sel-domain").html('')
                $('#canvas-jadwal').hide()
                $('#canvas-domain').hide()
                CKEDITOR.instances['deskripsi'].setData("")
                $('#form-berita')[0].reset()
                $('#form-berita input').attr('readonly', false);
            })

            $(document).on('click', '.btn-detail', function(e) {
                e.preventDefault();
                isPreview = true
                let id = $(this).data('id')
                let url = "{{ route('backsite-mkks.konten.berita.show') }}"
                let res = getData(url, id)
                $('#txt-title').val(res.data.judul)
                
                $('#canvas-jadwal').hide()

                let type = 0
                if (res.data.type == "urgent")
                    type = 1
                $('#sel-type').val(type)
                $("#sel-type-schedule").val(0);

                let typeDomain = 0
                $('#canvas-domain').show()
                if (res.data.is_all_domain) {
                    typeDomain = 1
                    $('#canvas-domain').hide()
                }
                $('#sel-type-domain').val(typeDomain)
                $('.btn-control').hide()

                if (res.data.jadwal_tayang != null) {
                    $('#canvas-jadwal').show()
                    $("#sel-type-schedule").val(1);
                }
                $('#txt-jadwal-tayang').val(res.data.jadwal_tayang)
                $("#sel-domain").html('').trigger('change');
                $.each(res.data.blast, function(i, v) {
                    var $option = $("<option selected></option>").val(v.domain_id).text(v.domain.domain);
                    $("#sel-domain").append($option).trigger('change');
                })

                $('#form-berita input').attr('readonly', true);
                CKEDITOR.instances.deskripsi.setReadOnly(true);
                CKEDITOR.instances['deskripsi'].setData(res.data.deskripsi);
                $('#modal-lg').modal('show')
            })

            $(document).on('click', '.btn-publish', function(e) {
                e.preventDefault();
                let id = $(this).data('id')
                let url = "{{ route('backsite-mkks.konten.berita.publish') }}"
                let data = new FormData($('#form-berita')[0]);
                data.append('id', id)
                postData(url, data)
            })

            $(document).on('click', '.btn-log', function(e) {
                let id = $(this).data('id')
                $('#id-berita').val(id)
                elLog = $('#dtable-pending')
                dtableLog(id, 'pending')
                $('#modal-log').modal('show')
            });

            $(document).on('click', '.btn-edit', function() {
                let id = $(this).attr('id')
                let url = "{{ route('backsite-mkks.konten.berita.show') }}"
                $('#id-berita').val(id)

                let res = getData(url, id)
                $('#txt-title').val(res.data.judul)
                
                $('#canvas-jadwal').hide()

                let type = 0
                if (res.data.type == "urgent")
                    type = 1
                $('#sel-type').val(type)
                $("#sel-type-schedule").val(0);

                let typeDomain = 0
                $('#canvas-domain').show()
                if (res.data.is_all_domain) {
                    typeDomain = 1
                    $('#canvas-domain').hide()
                }
                $('#sel-type-domain').val(typeDomain)

                if (res.data.jadwal_tayang != null) {
                    $('#canvas-jadwal').show()
                    $("#sel-type-schedule").val(1);
                }
                $('#txt-jadwal-tayang').val(res.data.jadwal_tayang)
                $("#sel-domain").html('').trigger('change');
                $.each(res.data.blast, function(i, v) {
                    var $option = $("<option selected></option>").val(v.domain_id).text(v.domain.domain);
                    $("#sel-domain").append($option).trigger('change');
                })
                
                CKEDITOR.instances['deskripsi'].setData(res.data.deskripsi);
                $('#modal-lg').modal('show')
            })

            $(document).on('click', ".btn-del", function(event) {
                event.preventDefault();
                var id = $(this).data('id');
                swal({
                        title: "Yakin ?",
                        text: "Data Akan dihapus !",
                        icon: "warning",
                        buttons: true,
                        dangerMode: true,
                    })
                    .then((willDelete) => {
                        if (willDelete) {
                            $.ajax({
                                    url: "{{ route('backsite-mkks.konten.berita.destroy') }}",
                                    type: 'POST',
                                    data: {
                                        id: id,
                                    }
                                })
                                .done(function(res) {
                                    el.DataTable().ajax.reload()
                                    swal("Data berhasil dihapus !", {
                                        icon: 'success'
                                    });
                                })
                                .fail(function() {
                                    swal("Data gagal dihapus !", {
                                        icon: 'error'
                                    });
                                })
                        }
                    });
            });

            $(document).on('change', '.cbx-moderator, .cbx-tayang', function() {
                let id = $(this).val()
                let $class = $(this).attr('class').split(' ')[0]

                let url = "{{ route('backsite-mkks.konten.berita.moderator') }}"
                if ($class == "cbx-tayang")
                    url = "{{ route('backsite-mkks.konten.berita.tayang') }}"
                
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        id: id,
                    },
                    success: function(res) {
                        swal("Success!", res.data, "success");
                        el.DataTable().ajax.reload(null, false)
                    },
                    error: function(xhr) {
                        console.log(xhr);
                        swal('Gagal !', xhr.responseJSON.data, 'warning');
                    }
                })
            })

            $('.tab-log').click(function() {
                let id = $('#id-berita').val()
                let type = $(this).attr('href').replace('#', '')

                elLog = $('#dtable-pending')
                if (type == 'diterima')
                    elLog = $('#dtable-approved')
                if (type == 'ditolak')
                    elLog = $('#dtable-rejected')

                dtableLog(id, type)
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
                beforeSend: function() {
                    swal({
                        title:"", 
                        text:"Loading...",
                        icon: "https://www.boasnotas.com/img/loading2.gif",
                        buttons: false,      
                        closeOnClickOutside: false,
                        //icon: "success"
                    });
                },
                success: function(res) {
                    swal.close();
                    $('#form-berita')[0].reset()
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
                { data: 'judul', name: 'judul' },
                { data: 'deskripsi_singkat', name: 'deskripsi' },
                { 
                    data: 'status_konten', render: function(data, type, row, meta) {
                        let text = "Terkirim"
                        let $class = "badge-success"

                        if (row.status_konten == '0') {
                            text = "Draf"
                            $class = "badge-secondary"
                        }
                            
                        let html = `<span class="badge ${$class}">${text}</span>`
                        return  html;
                    }  
                },
                { data: 'type', name: 'type' },
                { 
                    data: null, 
                    render: function(data, type, row, meta) {
                        let checked = ""
                        if (row.tayang == 1) {
                            checked = "checked"
                        }
                        let btn = `
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="cbx-tayang custom-control-input" id="tayang-${row.id}" value="${row.id}" ${checked}>
                            <label class="custom-control-label" for="tayang-${row.id}"></label>
                        </div>`

                        return btn
                    },
                    "searchable": false 
                },
                { 
                    data: null, 
                    render: function(data, type, row, meta) {
                        let checked = ""
                        if (row.moderator == 1) {
                            checked = "checked"
                        }
                        let btn = `
                         <div class="custom-control custom-switch">
                            <input type="checkbox" class="cbx-moderator custom-control-input" id="moderator-${row.id}" value="${row.id}" ${checked}>
                            <label class="custom-control-label" for="moderator-${row.id}"></label>
                        </div>`

                        return btn
                    }
                    , "searchable": false 
                },
                { data: 'action', name: 'action' },
            ]

            if (!$.fn.DataTable.isDataTable(el)) {
                el.DataTable({
                    processing: true,
                    bFilter: true,
                    serverSide: true,
                    "bLengthChange": true,
                    "ajax": {
                        url: '{{ route("backsite-mkks.konten.berita.datatable") }}',
                        data: function(data) {
                           
                        }
                    },
                    columns: cols,
                    "drawCallback": function( settings ) {
                        
                    }
                });
            }
        }

        function dtableLog(id, type = 'pending') {
            let info = 1
            let cols = [
                { data: 'domain.domain', name: 'domain.domain' },
                { data: 'status', name: 'status' }
            ]

            if (!$.fn.DataTable.isDataTable(elLog)) {
                elLog.DataTable({
                    processing: true,
                    bFilter: true,
                    serverSide: true,
                    "bLengthChange": true,
                    "ajax": {
                        url: '{{ route("backsite-mkks.konten.berita.datatable-log") }}',
                        data: function(data) {
                           data.id = id
                           data.type = type
                        }
                    },
                    columns: cols,
                    "drawCallback": function( settings ) {
                        
                    }
                });
            }
            elLog.DataTable().ajax.reload()
        }
    </script>
@endpush
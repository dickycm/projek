@extends('layouts.default')

{{-- set title --}}
@section('title', 'Video')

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
                                <li class="breadcrumb-item active" aria-current="page">Video</li>
                            </ol>
                        </nav>

                        <h3 class="page-title">Video</h3>
                    </div>
                </div>

                <hr>

                <div class="content">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3>Video</h3>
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
                                        Tambah Video
                                    </button>
                                    <div id="canvas-table" class="table-responsive">
                                        <table class="table table-bordered table-stripped table-hover" id="video-table" width="100%">
                                            <thead>
                                                <tr>
                                                    {{-- <th>No</th> --}}
                                                     <!-- <th class="text-center">No</th> -->
                                                    <th class="text-center">Cover</th>
                                                    <th class="text-center">Title</th>
                                                    <th class="text-center">Video Caption</th>
                                                    <th class="text-center">Status</th>
                                                    <th class="text-center">Waktu Upload</th>
                                                    <th class="text-center">Jadwal Tayang</th>
                                                    <th class="text-center">Type Blast</th>
                                                    <th class="text-center">Tayang</th>
                                                    <th class="text-center">Moderator</th>
                                                    <!-- <th class="text-center">Kirim</th> -->
                                                    <th>Action</th>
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
@include('pages.backsite-mkks.konten.video.modal-form')
@include('pages.backsite-mkks.konten.video.modal-log')

@push('after-script')
    <script>
        let el = $('#video-table')
        let elLog = ""
        let isPreview = false
    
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

        $('#txt-jadwal-tayang').datetimepicker({
            format: 'd-M-Y H:i:s'
        });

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

        $(document).on('click', '.btn-detail', function(e) {
            e.preventDefault();
            isPreview = true
            let id = $(this).data('id')
            let url = "{{ route('backsite-mkks.konten.video.show') }}"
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

            $('#form-video input').attr('readonly', true);

            $('#PreviewVideo').html(`
                <video controls="controls" id="IdVideo" style="width: 100%; height: 300px;">
                    <source id="SourceId" src="/storage/video/${res.data.video}">
                </video>
            `)
            $('#form-video > div:nth-child(4) > div.custom-file.mt-3 > label').hide()
            $('#thumbnail-src').show()
            $('#thumbnail-src').attr('src', '/storage/cover/'+res.data.cover)
            CKEDITOR.instances['deskripsi'].setData(res.data.deskripsi);
            $('#modal-lg').modal('show')
        })

        $(document).on('click', '.btn-publish', function(e) {
            e.preventDefault();
            let id = $(this).data('id')
            let url = "{{ route('backsite-mkks.konten.video.publish') }}"
            let data = new FormData($('#form-video')[0]);
            data.append('id', id)
            postData(url, data)
        })

        $(document).on('click', '.btn-log', function(e) {
            let id = $(this).data('id')
            $('#id-video').val(id)
            elLog = $('#dtable-pending')
            dtableLog(id, 'pending')
            $('#modal-log').modal('show')
        });

        $('#btn-draf').click(function(e) {
            e.preventDefault();
            let idVideo = $('#id-video').val()
            let url = '{{ route("backsite-mkks.konten.video.store") }}'

            if (idVideo != "") {
                //update   
                url = '{{ route("backsite-mkks.konten.video.update") }}'
            }
            let data = new FormData($('#form-video')[0]);
            data.append('deskripsi', CKEDITOR.instances['deskripsi'].getData());
            data.append('status_konten', 0);

            postData(url, data)
        })

        $('#form-video').submit(function(e) {
            e.preventDefault()
            let idVideo = $('#id-video').val()
            let url = '{{ route("backsite-mkks.konten.video.store") }}'

            if (idVideo != "") {
                //update   
                url = '{{ route("backsite-mkks.konten.video.update") }}'
            }
            let data = new FormData(this);
            data.append('deskripsi', CKEDITOR.instances['deskripsi'].getData());
            data.append('status_konten', 1);
            postData(url, data)
        })

        $(document).ready(function(e) {
            var instance = CKEDITOR.instances['deskripsi'];
            if (instance) 
                instance.destroy(true);
            
            CKEDITOR.replace( $('#deskripsi')[0], {
                toolbar: [
                    [ 'Cut', 'Copy', 'Paste', 'PasteText', '-', 'Undo', 'Redo' ],			// Defines toolbar group without name.
                    '/',																					// Line break - next group will be placed in new line.
                    { name: 'basicstyles', items: [ 'Bold', 'Italic' ] }
                ],
                filebrowserUploadUrl : '/ckeditor/store-image?_token='+"{{ csrf_token() }}",
                filebrowserUploadMethod : 'form'
            });

            $('#modal-lg').on('hidden.bs.modal', function () {
                $('.btn-control').show()
                $('#id-video').val("")
                $("#sel-domain").html('')
                $("#PreviewVideo").html('')
                $('#thumbnail-src').hide()
                $('#thumbnail-src').attr("src", "");
                $('#canvas-jadwal').hide()
                $('#canvas-domain').hide()
                CKEDITOR.instances['deskripsi'].setData("")
                $('#form-video input').attr('readonly', false);
                $('#form-video > div:nth-child(4) > div.custom-file.mt-3 > label').show()
                $('#form-video')[0].reset()
                $('#form-video input').attr('readonly', false);
            })

            $('#modal-log').on('hidden.bs.modal', function () {
                $(elLog).DataTable().destroy()
            })

            $(document).on('click', '.btn-edit', function() {
                let id = $(this).attr('id')
                let url = "{{ route('backsite-mkks.konten.video.show') }}"
                $('#id-video').val(id)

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

                $('#PreviewVideo').html(`
                    <video controls="controls" id="IdVideo" style="width: 100%; height: 300px;">
                        <source id="SourceId" src="/storage/video/${res.data.video}">
                    </video>
                `)
                $('#form-video > div:nth-child(4) > div.custom-file.mt-3 > label').hide()
                $('#thumbnail-src').show()
                $('#thumbnail-src').attr('src', '/storage/cover/'+res.data.cover)
                toDataUrl('/storage/cover/'+res.data.cover, function(myBase64) {
                    $('#thumbnail').val(myBase64)
                });
                //$('#thumbnail').val()
                CKEDITOR.instances['deskripsi'].setData(res.data.deskripsi);

                $('#modal-lg').modal('show')
                $('#form-video > div:nth-child(4) > div.custom-file.mt-3 > label').show()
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
                                    url: "{{ route('backsite-mkks.konten.video.destroy') }}",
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

                let url = "{{ route('backsite-mkks.konten.video.moderator') }}"
                if ($class == "cbx-tayang")
                    url = "{{ route('backsite-mkks.konten.video.tayang') }}"
                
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
                let id = $('#id-video').val()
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

        // Preview Video
        $(document).on("change", ".file_multi_video", function(evt) {
            document.getElementById('btnCreateThumb').style.display = "";
            var source = document.createElement('video');
            $(source).attr('controls', '');
            source.id = 'IdVideo';
            source.style.cssText = 'width:100%;height: 300px;';

            var sourceChild = document.createElement('source');
            sourceChild.id = "SourceId";
            sourceChild.src = "";
            // sourceChild.type = type;

            source.appendChild(sourceChild);
            $("#PreviewVideo").html(source);

            var source = $('#SourceId');
            source[0].src = URL.createObjectURL(this.files[0]);
            source.parent()[0].load();
        });

        //--------------------------------------------------------------------------------------//
        //                                    Function Section                                     //
        //--------------------------------------------------------------------------------------//
       function toDataUrl(url, callback) {
            var xhr = new XMLHttpRequest();
            xhr.onload = function() {
                var reader = new FileReader();
                reader.onloadend = function() {
                    callback(reader.result);
                }
                reader.readAsDataURL(xhr.response);
            };
            xhr.open('GET', url);
            xhr.responseType = 'blob';
            xhr.send();
        }
        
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

        //Mengambil Thumbnail
        function getThumb() {
            var video = document.getElementById('IdVideo');
            var canvas = document.createElement('CANVAS');
            var context = canvas.getContext('2d');
            canvas.width = 640;
            canvas.height = 480;
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            var dataURI = canvas.toDataURL('image/jpeg');
            $('#thumbnail-src').show()
            $('#thumbnail-src').attr("src", dataURI);
            $('#thumbnail').attr('value', dataURI);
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
                    $('#form-video')[0].reset()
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
                { 
                    data: 'cover', render: function(data, type, row, meta) {
                        let img = row.cover
                        if (row.cover == null || row.cover == "")
                            img = "https://nicolasmelis.com/wp-content/themes/panama/assets/img/empty/600x600.png"
                        
                        return `<img src="/storage/cover/${img}" width="100px">`
                    }
                    , "searchable": false 
                },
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
                //{ data: 'type', name: 'type' },
                { data: 'dibuat_tgl', name: 'dibuat_tgl' },
                { 
                    data: 'jadwal_tayang', render: function(data, type, row, meta) {
                        let jadwalTayang = row.jadwal_tayang
                        if (row.jadwal_tayang == "" || row.jadwal_tayang == null) {
                            jadwalTayang = 'Now'
                        }
                        return  jadwalTayang;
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
                        url: '{{ route("backsite-mkks.konten.video.datatable") }}',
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
                        url: '{{ route("backsite-mkks.konten.video.datatable-log") }}',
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
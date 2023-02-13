@extends('layouts.default')

{{-- set title --}}
@section('title', ' News')

@section('content')



    <!-- ========== MAIN CONTENT ========== -->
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
                                <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                                <li class="breadcrumb-item active" aria-current="page">Content</li>
                                <li class="breadcrumb-item active" aria-current="page">Tag</li>
                            </ol>
                        </nav>

                        <h3 class="page-title">Tag</h3>
                    </div>
                </div>

                <hr class="mb-5">

                {{-- Content --}}
                <div class="container">
                    <div class="col-lg-12 col-md-12">

                        <div class="row">
                            <div class="col-md-12 col-lg-12">
                                <div class="card card-success shadow">
                                    {{-- Header table --}}
                                    <div class="card-header">
                                        <div class="row justify-content-between align-items-center flex-grow-1">
                                            <div class="col-12 col-md">
                                                {{-- title table --}}
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h3 class="card-header-title">Daftar Tag</h3>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- End Header table --}}

                                    {{-- Table --}}
                                    <div class="card-body">
                                        <button type="button" class="btn btn-sm btn-primary float-right mb-3"
                                            data-toggle="modal" data-target="#create-modal-tags">
                                            <i class="fas fa-plus-circle"></i>
                                            Buat Tag
                                        </button>

                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hovered shadow"
                                                id="datatable" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>Tag</th>
                                                        <th class="text-center">Actions</th>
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
                {{-- End Content --}}
            </div>
            {{-- End Page --}}
        </div>
    </main>
    <!-- ========== END MAIN CONTENT ========== -->

    @include('pages.backsite.content.tags.create')
    @include('pages.backsite.content.tags.edit')
    @include('pages.backsite.content.tags.preview')

@endsection
@push('after-script')
    <script type="text/javascript">
        $(document).ready(function() {
            //datatable
            let table = $('#datatable').DataTable({
                serverSide: true,
                processing: true,
                ajax: {
                    url: "{{ route('backsite.tags.datatable') }}"
                },
                columns: [{
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                    },
                ]
            })

            table.on('click', '.btn_destroy', function(e) {
                e.preventDefault();

                let id = $(this).attr('id')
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
                                    type: "POST",
                                    url: "{{ route('backsite.tags.destroy', '') }}" + "/" + id,
                                    data: {
                                        _method: "DELETE",
                                        _token: "{{ csrf_token() }}",
                                    },
                                })
                                .done(function(res) {
                                    table.ajax.reload()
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

            $('#create-modal-tags').on('show.bs.modal', function(event) {
                getDataDomain('#create-modal-tags', '.select');
            });

            $('#form-create-tags').submit(function(e) {
                e.preventDefault();
                var form = $('#form-create-tags');

                $.ajax({
                        method: 'POST',
                        dataType: 'json',
                        url: form.attr('action'),
                        data: form.serialize()
                    })
                    .done(function(response) {
                        form.find('.message').html(response.message);

                        if (response.status == true) {
                            location.reload(true);
                        }
                    })
                    .fail(function(response) {
                        form.find('.message').html(
                            '<div class="alert alert-warning" role="alert">Ada yang salah, silahkan muat ulang laman ini</div>'
                        );
                    });
            });

            $('#btn-cancel-save-tags').click(function(e) {
                var form = $('#form-create-tags');
                form.find('.message').html('');
                form.trigger('reset');
            });

            $('#edit-modal-tags').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');
                var modal = $(this);

                $.ajax({
                    url: "{{ route('backsite.tags.edit') }}?id=" + id,
                    success: function(response) {
                        modal.find('.modal-body').empty();
                        if (response.status == true) {
                            modal.find('.modal-body').append(response.data);
                            getDataDomain('#edit-modal-tags', '.select');
                        } else {
                            modal.find('.modal-body').append(response.message);
                        }
                    },
                    dataType: 'json'
                });
            });

            $('#edit-modal-tags').on('hidden.bs.modal', function(e) {
                var modal = $(this);
                modal.find('.modal-body').empty();
            });

            $('#btn-update-tags').click(function(e) {
                e.preventDefault();
                var form = $('#form-edit-tags');

                $.ajax({
                        method: 'POST',
                        dataType: 'json',
                        url: form.attr('action'),
                        data: form.serialize()
                    })
                    .done(function(response) {
                        form.find('.message').html(response.message);

                        if (response.status == true) {
                            location.reload(true);
                        }
                    })
                    .fail(function(response) {
                        form.find('.message').html(
                            '<div class="alert alert-warning" role="alert">Ada yang salah, silakan muat ulang laman ini :(</div>'
                        );
                    });
            });

            $('#btn-cancel-update-tags').click(function(e) {
                var form = $('#form-edit-tags');
                form.find('.message').html('');
                form.trigger('reset');
                $(".select").empty().trigger('change');
            });

            $('#modal-preview').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');
                var modal = $(this);

                $('.table_preview').DataTable({
                    serverSide: true,
                    processing: true,
                    ajax: {
                        url: "{{ route('backsite.tags.datatable_preview') }}/?id=" + id
                    },
                    columns: [{
                        data: 'tag_id',
                        name: 'tag_id'
                    }, ]
                })
            });

            $('#modal-preview').on('hidden.bs.modal', function(e) {
                var modal = $(this);
                modal.find('.modal-body').empty();
            });


            function getDataDomain(id_modal, class_select) {
                $(class_select).select2({
                    dropdownParent: $(id_modal),
                    language: 'id',
                    allowClear: true,
                    ajax: {
                        url: "{{ route('backsite.berita.domain') }}",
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
            }
        });
    </script>
@endpush

@extends('layouts.default')

{{-- set title --}}
@section('title', 'Sekolah Binaan')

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
                                <li class="breadcrumb-item"><a class="breadcrumb-link"
                                        href="{{ route('backsite.dashboard.index') }}">Dashboard</a></li>
                                <li class="breadcrumb-item">CMS</li>
                                <li class="breadcrumb-item active" aria-current="page">Sekolah Binaan</li>
                            </ol>
                        </nav>
                        <h3 class="page-title">Sekolah Binaan</h3>
                    </div>
                </div>

                <hr class="mb-5">
                {{-- Table --}}
                <div class="card">
                    {{-- @include('pages.backsite-mkks.cms-sekolah.filter') --}}
                    {{-- Header table --}}
                    <div class="card-header">
                        <div class="row justify-content-between align-items-center flex-grow-1">
                            <div class="col-12 col-md">
                                {{-- title table --}}
                                <div class="progress" style="margin-bottom: 0px;display: none;">
                                    <div class="progress-bar progress-bar-primary progress-bar-striped active"
                                        role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                                        style="width:0%;">

                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <h3 class="card-header-title">Sekolah Binaan</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- End Header table --}}

                    {{-- Table --}}
                    <div class="card-body">
                        <a href="{{ route('backsite-mkks.daftar-sekolah-binaan.create') }}">
                            <button type="button" class="btn btn-sm btn-primary float-right mb-3">
                                <i class="fas fa-plus-circle"></i>
                                Tambah Sub CMS
                            </button>
                        </a>

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered display nowrap w-100" id="mkks-table">
                                <thead class="text-center">
                                    <tr>
                                        <th class="text-center">Jenjang</th>
                                        <th class="text-center">Provinsi</th>
                                        <th class="text-center">Kab / Kota</th>
                                        <th class="text-center">NPSN</th>
                                        <th class="text-center">Nama Sekolah</th>
                                        <th class="text-center">Nama Website Sekolah</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                    {{-- End Table --}}

                </div>
            </div>
        </div>
        {{-- End content --}}
    </main>

@endsection

@push('after-script')
    <script>
        const el = $('#mkks-table')

        $(document).ready(function() {
            CKEDITOR.timestamp = 'something_random';
            //Hide select2 domain
            let id = "{{ $data }}";

            //datatable
            el.DataTable({
                serverSide: true,
                processing: true,
                ajax: {
                    url: "{{ route('backsite-mkks.daftar-sekolah-binaan.datatable', '') }}?id=" + id
                },
                columns: [{
                        data: 'jenjang_id',
                        name: 'jenjang_id'
                    },
                    {
                        data: 'provinsi_id',
                        name: 'provinsi_id'
                    },
                    {
                        data: 'kabupaten_id',
                        name: 'kabupaten_id',
                    },
                    {
                        data: 'npsn',
                        name: 'npsn'
                    },
                    {
                        data: 'nama_sekolah',
                        name: 'nama_sekolah'
                    },
                    {
                        data: 'website',
                        name: 'website'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                    },
                ]
            })
        });

        // Hapus
        $(document).on('click', ".btn_destroy", function(event) {
            event.preventDefault();
            var id = $(this).attr('id');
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
                                url: "{{ route('backsite-mkks.daftar-sekolah-binaan.delete') }}",
                                type: 'post',
                                data: {
                                    id: id,
                                    _token: "{{ csrf_token() }}"
                                }
                            })
                            .done(function(res) {
                                $('#mkks-table').DataTable().ajax.reload()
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
    </script>
@endpush

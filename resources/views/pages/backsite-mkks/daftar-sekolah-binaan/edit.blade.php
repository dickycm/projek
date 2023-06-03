@extends('layouts.default')

{{-- set title --}}
@section('title', ' Edit Sekolah Binaan')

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
                                <li class="breadcrumb-item active" aria-current="page">Sekolah Binaan</li>
                            </ol>
                        </nav>

                        <h3 class="page-title">Edit Sekolah Binaan</h3>
                    </div>
                </div>

                <hr class="mb-5">
                {{-- Content --}}
                <div class="container">
                    <div class="col-lg-12 col-md-12">

                        <div class="row">
                            <div class="col-md-12 col-lg-12">
                                <div class="card card-success shadow">
                                    <div class="card-body">

                                        <select class="form-control choice_type">
                                            <option>-- Pilih Tipe --</option>
                                            <option value="berlangganan" {{ $data->status_berlangganan == 'berlangganan' ? 'selected' : '' }}>Berlangganan</option>
                                            <option value="tidak_berlangganan" {{ $data->status_berlangganan == 'tidak_berlangganan' ? 'selected' : '' }}>Tidak Berlangganan</option>
                                        </select>

                                        <div class="form_tidak_berlangganan mt-3">

                                            <form
                                                action="{{ route('backsite-mkks.daftar-sekolah-binaan.update', ['id' => $data->id]) }}"
                                                method="post">
                                                @csrf

                                                <input type="hidden" name="status_berlangganan" class="status_berlangganan">
                                                <div class="form-row">
                                                    <div class="form-group col-md-6">
                                                        <label for="name">Nama Sekolah <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text"
                                                            class="form-control @error('nama') is-invalid @enderror"
                                                            id="name" name="nama_sekolah"
                                                            placeholder="Nama Sub Sekolah Binaan"
                                                            value="{{ $data->nama_sekolah }}">
                                                        @error('nama')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label for="npsn">NPSN <span
                                                                class="text-danger">*</span></label>
                                                        <input type="number"
                                                            class="form-control @error('npsn') is-invalid @enderror"
                                                            name="npsn" id="npsn" placeholder="NPSN"
                                                            value="{{ $data->npsn }}">
                                                        @error('npsn')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group col-md-6">
                                                        <label for="nama_kepala_sekolah">Nama Kepala Sekolah <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text"
                                                            class="form-control @error('nama_kepala_sekolah') is-invalid @enderror"
                                                            id="nama_kepala_sekolah" name="nama_kepala_sekolah"
                                                            placeholder="Nama Kepala Sekolah"
                                                            value="{{ $data->nama_kepala_sekolah }}">
                                                        @error('nama_kepala_sekolah')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label for="jabatan">Jabatan <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text"
                                                            class="form-control @error('jabatan') is-invalid @enderror"
                                                            id="jabatan" name="jabatan" placeholder="Jabatan"
                                                            value="{{ $data->jabatan }}">
                                                        @error('jabatan')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group col-md-6">
                                                        <label for="jenis_kelamin">Jenis Kelamin <span
                                                                class="text-danger">*</span></label>
                                                        <select
                                                            class="form-control @error('jenis_kelamin') is-invalid @enderror"
                                                            id="jenis_kelamin" name="jenis_kelamin">
                                                            <option value="laki-laki"
                                                                {{ $data->jenis_kelamin == 'laki-laki' ? 'selected' : '' }}>
                                                                Laki - Laki</option>
                                                            <option value="perempuan"
                                                                {{ $data->jenis_kelamin == 'perempuan' ? 'selected' : '' }}>
                                                                Perempuan</option>
                                                        </select>
                                                        @error('jenis_kelamin')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group col-md-6">
                                                        <label for="guru">Jumlah Guru <span
                                                                class="text-danger">*</span></label>
                                                        <input type="number"
                                                            class="form-control @error('guru') is-invalid @enderror"
                                                            name="guru" id="guru" placeholder="Jumlah Guru"
                                                            value="{{ $data->guru }}">
                                                        @error('guru')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label for="siswa">Jumlah Siswa <span
                                                                class="text-danger">*</span></label>
                                                        <input type="number"
                                                            class="form-control @error('siswa') is-invalid @enderror"
                                                            name="siswa" id="siswa" placeholder="Jumlah Siswa"
                                                            value="{{ $data->siswa }}">
                                                        @error('siswa')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group col-md-6">
                                                        <label for="provinsi">Provinsi <span
                                                                class="text-danger">*</span></label>
                                                        <select
                                                            class="form-control @error('provinsi') is-invalid @enderror"
                                                            id="province" name="provinsi_id">
                                                            @foreach ($provinsi as $item)
                                                                <option value="{{ $item['id'] }}"
                                                                    {{ $data->provinsi_id == $item['id'] ? 'selected' : '' }}>
                                                                    {{ '(' . $item['kode_provinsi'] . ') ' . $item['text'] }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('provinsi')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label for="city">Kabupaten / Kota <span
                                                                class="text-danger">*</span></label>
                                                        <select
                                                            class="form-control @error('kab_kota') is-invalid @enderror"
                                                            id="city" name="kabupaten_id">
                                                            <option disabled>Pilih Provinsi Terlebih Dahulu</option>
                                                        </select>
                                                        @error('kab_kota')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group col-md-6">
                                                        <label for="domain">Domain <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" name="website" id="domain"
                                                            class="form-control @error('domain') is-invalid @enderror"
                                                            placeholder="Domain" value="{{ $data->website }}">
                                                        @error('domain')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="form-group col-md-12">
                                                        <label for="alamat">Alamat <span
                                                                class="text-danger">*</span></label>
                                                        <textarea name="alamat" id="alamat" placeholder="Alamat Lengkap"
                                                            class="form-control @error('alamat') is-invalid @enderror" cols="20" rows="5">{{ $data->alamat }}</textarea>
                                                        @error('alamat')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                </div>
                                                <button type="submit" class="btn btn-primary">Submit</button>
                                            </form>
                                        </div>

                                        <div class="form_berlangganan mt-3">
                                            <form
                                                action="{{ route('backsite-mkks.daftar-sekolah-binaan.update', ['id' => $data->id]) }}"
                                                method="post">
                                                @csrf

                                                <input type="hidden" name="status_berlangganan" class="status_berlangganan">
                                                <div class="form-row">
                                                    <div class="form-group col-md-6">
                                                        <label for="name">Nama Sekolah <span
                                                                class="text-danger">*</span></label>
                                                        <select
                                                            class="form-control select2 @error('nama_sekolah') is-invalid @enderror"
                                                            id="nama_sekolah_select" name="nama_sekolah">
                                                            @foreach ($data_sekolah as $key => $item)
                                                                <option value="{{ $item['id_institusi'] }}" {{ $data->website == $item['website'] ? 'selected' : '' }}>
                                                                    {{ $item['website'] }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('nama_sekolah')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    {{-- <div class="form-group col-md-6">
                                                        <label for="nama_kepala_sekolah">Nama Kepala Sekolah <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text"
                                                            class="form-control @error('nama_kepala_sekolah') is-invalid @enderror"
                                                            id="nama_kepala_sekolah" name="nama_kepala_sekolah"
                                                            placeholder="Nama Kepala Sekolah" value="{{ $data->nama_kepala_sekolah }}">
                                                        @error('nama_kepala_sekolah')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label for="jabatan">Jabatan <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text"
                                                            class="form-control @error('jabatan') is-invalid @enderror"
                                                            id="jabatan" name="jabatan" placeholder="Jabatan" value="{{ $data->jabatan }}">
                                                        @error('jabatan')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group col-md-6">
                                                        <label for="jenis_kelamin">Jenis Kelamin <span
                                                                class="text-danger">*</span></label>
                                                        <select
                                                            class="form-control @error('jenis_kelamin') is-invalid @enderror"
                                                            id="jenis_kelamin" name="jenis_kelamin">
                                                            <option value="laki-laki" {{ $data->jenis_kelamin == "laki-laki" ? 'selected' : '' }}>Laki - Laki</option>
                                                            <option value="perempuan" {{ $data->jenis_kelamin == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                                                        </select>
                                                        @error('jenis_kelamin')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group col-md-6">
                                                        <label for="guru">Jumlah Guru <span
                                                                class="text-danger">*</span></label>
                                                        <input type="number"
                                                            class="form-control @error('guru') is-invalid @enderror"
                                                            name="guru" id="guru" placeholder="Jumlah Guru" value="{{ $data->guru }}">
                                                        @error('guru')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label for="siswa">Jumlah Siswa <span
                                                                class="text-danger">*</span></label>
                                                        <input type="number"
                                                            class="form-control @error('siswa') is-invalid @enderror"
                                                            name="siswa" id="siswa" placeholder="Jumlah Siswa" value="{{ $data->siswa }}">
                                                        @error('siswa')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div> --}}

                                                </div>
                                                <button type="submit" class="btn btn-primary">Submit</button>
                                            </form>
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

@endsection

@push('after-script')
    <script>
        $('.form_tidak_berlangganan').hide()
        $('.form_berlangganan').hide()

        let data = "{{ $data->status_berlangganan }}"
        if(data == 'berlangganan'){
            $('.form_berlangganan').show()
            $('.status_berlangganan').val('berlangganan')
        }else{
            $('.form_tidak_berlangganan').show()
                    $('.status_berlangganan').val('tidak_berlangganan')
        }

        $(document).ready(function() {

            $('#nama_sekolah_select').select2({
                placeholder: 'Pilih Nama Sekolah',
                allowClear: true
            });
            
            $('.choice_type').change(function(e) {
                e.preventDefault();
                let val = $(this).val()
                if (val == "berlangganan") {
                    $('.form_berlangganan').show()
                    $('.status_berlangganan').val('berlangganan')
                    $('.form_tidak_berlangganan').hide()
                } else {
                    $('.form_berlangganan').hide()
                    $('.status_berlangganan').val('tidak_berlangganan')
                    $('.form_tidak_berlangganan').show()
                }

            });

            $('#province').on('change', function() {
                id = $(this).val()
                let data = "{{ $data->kabupaten_id }}"
                $.ajax({
                    url: "{{ route('global.select2.select-kab-kota') }}",
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        id: id
                    },
                    success: function(data) {
                        //console.log(data)
                        $('#city').empty();
                        $.each(data, function(key, value) {
                            $.each(value, function(index, item) {
                                $('#city').append(
                                    `<option value="${item.id}" ${item.id == data ? 'selected' : ''}>(${item.kode_kabupaten}) ${item.text}</option>`
                                );
                            });
                        });
                    }
                });
            })

        });
    </script>
@endpush

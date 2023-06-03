<?php

namespace App\Http\Controllers\MKKS\Backsite\DaftarSekolahBinaan;

use App\Http\Controllers\Controller;
use App\Models\CMSMkks\AnggotaSekolah;
use App\Models\CMSMkks\MDomain;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class DaftarSekolahBinaanController extends Controller
{
    public function index(){

        $getHost = request()->getHost();
        $data = MDomain::where('domain', $getHost)->first();
        return view('pages.backsite-mkks.daftar-sekolah-binaan.index', ['data' => $data->id]);
    }

    public function datatable(Request $request)
    {
        if ($request->ajax()) {
            $data = AnggotaSekolah::where('domain_id', $request->id)->orderBy('id', 'desc');

            return datatables()->of($data)
                ->addColumn('action', function ($data) {
                    $button = ' <div class="dropdown">
                        <button class="btn btn-raised btn-flat btn-primary ripple-effect btn-sm dropdown-toggle btn-circle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon">Actions</i></button>
                        <ul class="dropdown-menu dropdown-menu-right">
                            <li>
                            <a href="'.route('backsite-mkks.daftar-sekolah-binaan.edit', ['id' => $data->id]).'" type="button" data-id="' . $data->id . '" class="btn btn-sm mr-1 text-primary"><i class="fas fa-edit nav-icon mr-1"></i> Edit</a>
                            </li>
                            <li>
                            <button class="btn_destroy btn btn-sm" id="' . $data->id . '"><i class="fas fa-trash nav-icon mr-2 text-danger"></i> Hapus</button>
                            </li>
                        </ul>
                    </div>';
                    return $button;
                })
                ->editColumn('website', function ($data) {
                    $button = '<button class="btn_preview btn btn-sm btn-primary" data-id="' . $data->id . '">'.$data->website.'</button>';
                    return $button;
                })
                ->editColumn('provinsi_id', function ($data) {
                    if( $data->provinsi_id != NULL ){
                        $provinsi = Http::get('https://umapi.schoolmedia.id/api/v1/referensi/wilayah/detail', [
                            'provinsi_id' => $data->provinsi_id,
                        ]);
                        $decode = json_decode($provinsi->getBody());
                        return $decode->data[0]->provinsi;
                    }else{
                        return $data->provinsi;
                    }
                })
                ->editColumn('kabupaten_id', function ($data) {
                    if( $data->kabupaten_id != NULL ){
                        $kabupaten = Http::get('https://umapi.schoolmedia.id/api/v1/referensi/wilayah/detail', [
                            'kabupaten_id' => $data->kabupaten_id,
                        ]);
                        $decode = json_decode($kabupaten->getBody());
                        return $decode->data[0]->kab_kota;
                    }else{
                        return $data->kabupaten;
                    }
                })
                ->rawColumns(['action', 'website', 'provinsi_id', 'kabupaten_id'])
                ->make(true);
        }
    }


    public function create()
    {

        $getHost = request()->getHost();
        $data = MDomain::where('domain', $getHost)->first();
        $provinsi = Http::get('https://umapi.schoolmedia.id/api/publik/v1/wilayah/provinsi?kode_negara=1');
        $data_sekolah = Http::get('https://umapi.schoolmedia.id/api/publik/v1/mkks/user/institusi');
        $datasekolah = json_decode($data_sekolah->body(), true);

        $province = substr($data->provinsi, 5);
        $jenjang = json_decode($data->jenjang);

        if( $jenjang == TRUE ){
            $jenjang = json_decode($data->jenjang);
        }else{
            $jenjang = $data->jenjang;
        }

        $result = [];
        foreach($datasekolah as $item){
            if( !is_array($jenjang) ){
                if( $item['provinsi'] == $province && $item['jenjang'] == $jenjang ){
                    $result[] = $item;
                }
            }else{
                if( $item['provinsi'] == $province && in_array($item['jenjang'], $jenjang )){
                    $result[] = $item;
                }
            }
        }

        $dataNew = MDomain::where('domain', $getHost)->first();

        return view('pages.backsite-mkks.daftar-sekolah-binaan.create', [
            'data' => $dataNew,
            'provinsi' => $provinsi['results'],
            'data_sekolah' => $result,
        ]);
    }

    public function store(Request $request)
    {

        if( $request->status_berlangganan == 'tidak_berlangganan' ){
            $rules = [
                'nama_sekolah' => ['required', 'string'],
                'nama_kepala_sekolah' => ['required', 'string'],
                'jabatan' => ['required', 'string'],
                'jenis_kelamin' => ['required', 'string'],
                'npsn' => ['required'],
                'guru' => ['required'],
                'siswa' => ['required'],
                'website' => ['required'],
                'provinsi_id' => ['required'],
                'kabupaten_id' => ['required'],
                'alamat' => ['required'],
            ];

            $attributes = [
                'nama_sekolah' => 'Nama Sekolah Dinas',
                'nama_kepala_sekolah' => 'Nama Kepala Sekolah',
                'jabatan' => 'Jabatan',
                'jenis_kelamin' => 'Jenis Kelamin',
                'npsn' => 'NPSN',
                'guru' => 'Jumlah Guru',
                'siswa' => 'Jumlah Siswa',
                'website' => 'Website',
                'provinsi_id' => 'Provinsi',
                'kabupaten_id' => 'Kabupaten / Kota',
                'alamat' => 'Alamat Sekolah',
            ];
        }else{
            $rules = [
                // 'nama_kepala_sekolah' => ['required', 'string'],
                // 'jabatan' => ['required', 'string'],
                // 'jenis_kelamin' => ['required', 'string'],
                // 'guru' => ['required'],
                // 'siswa' => ['required'],
            ];

            $attributes = [
                // 'nama_kepala_sekolah' => 'Nama Kepala Sekolah',
                // 'jabatan' => 'Jabatan',
                // 'jenis_kelamin' => 'Jenis Kelamin',
                // 'guru' => 'Jumlah Guru',
                // 'siswa' => 'Jumlah Siswa',
            ];
        }

        $validator = Validator::make($request->all(), $rules, $attributes);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        if( $request->status_berlangganan == 'berlangganan' ){
            $data_sekolah = Http::get('https://umapi.schoolmedia.id/api/publik/v1/mkks/user/institusi');
            $datasekolah = json_decode($data_sekolah->body(), true);

            foreach($datasekolah as $key => $item){
                if( $item['id_institusi'] == $request->nama_sekolah ){
                    $results[] = $item;
                }
            }
        }

        DB::beginTransaction();
        try{

            $getHost = request()->getHost();
            $data = MDomain::where('domain', $getHost)->first();

            if($request->status_berlangganan == 'berlangganan'){
                foreach( $results as $item ){
                    AnggotaSekolah::create([
                        'domain_id' => $data->id,
                        'nama_sekolah' => $item['nama_institusi'],
                        'nama_kepala_sekolah' => "nama",
                        'jabatan' => "Kepsek",
                        'jenis_kelamin' => "laki-laki",
                        'npsn' => $item['npsn'],
                        'guru' => 0,
                        'siswa' => 0,
                        'website' => $item['website'],
                        'provinsi' => $item['provinsi'],
                        'kabupaten' => $item['kabupaten'],
                        'alamat' => $item['alamat_1'],
                        'status_berlangganan' => $request->status_berlangganan,
                    ]);
                }
            }else{
                AnggotaSekolah::create([
                    'domain_id' => $data->id,
                    'nama_sekolah' => $request->nama_sekolah,
                    'nama_kepala_sekolah' => $request->nama_kepala_sekolah,
                    'jabatan' => $request->jabatan,
                    'jenis_kelamin' => $request->jenis_kelamin,
                    'npsn' => $request->npsn,
                    'guru' => $request->guru,
                    'siswa' => $request->siswa,
                    'website' => $request->website,
                    'provinsi_id' => $request->provinsi_id,
                    'kabupaten_id' => $request->kabupaten_id,
                    'alamat' => $request->alamat,
                    'status_berlangganan' => $request->status_berlangganan,
                ]);
            }

            DB::commit();

            return redirect()->route('backsite-mkks.daftar-sekolah-binaan.index')->withSuccess('Data berhasil disimpan');
        }catch(Exception $e){
            DB::rollBack();
            dd($e->getMessage());
            return back()->withErrors('Data gagal disimpan');
        }

    }

    public function edit(Request $request)
    {
        $data = AnggotaSekolah::find($request->id);
        $provinsi = Http::get('https://umapi.schoolmedia.id/api/publik/v1/wilayah/provinsi?kode_negara=1');
        $data_sekolah = Http::get('https://umapi.schoolmedia.id/api/publik/v1/mkks/user/institusi');
        $datasekolah = json_decode($data_sekolah->body(), true);

        $dataJenjang = MDomain::findOrFail($data->domain_id);
        $province = substr($dataJenjang->provinsi, 5);
        $jenjang = json_decode($dataJenjang->jenjang);

        if( $jenjang == TRUE ){
            $jenjang = json_decode($dataJenjang->jenjang);
        }else{
            $jenjang = $dataJenjang->jenjang;
        }

        $result = [];
        foreach($datasekolah as $item){
            if( !is_array($jenjang) ){
                if( $item['provinsi'] == $province && $item['jenjang'] == $jenjang ){
                    $result[] = $item;
                }
            }else{
                if( $item['provinsi'] == $province && in_array($item['jenjang'], $jenjang )){
                    $result[] = $item;
                }
            }
        }

        return view('pages.backsite-mkks.daftar-sekolah-binaan.edit', [
            'data' => $data,
            'provinsi' => $provinsi['results'],
            'data_sekolah' => $result,
        ]);
    }

    public function update(Request $request)
    {
        if( $request->status_berlangganan == 'tidak_berlangganan' ){
            $rules = [
                'nama_sekolah' => ['required', 'string'],
                'nama_kepala_sekolah' => ['required', 'string'],
                'jabatan' => ['required', 'string'],
                'jenis_kelamin' => ['required', 'string'],
                'npsn' => ['required'],
                'guru' => ['required'],
                'siswa' => ['required'],
                'website' => ['required'],
                'provinsi_id' => ['required'],
                'kabupaten_id' => ['required'],
                'alamat' => ['required'],
            ];

            $attributes = [
                'nama_sekolah' => 'Nama Sekolah Dinas',
                'nama_kepala_sekolah' => 'Nama Kepala Sekolah',
                'jabatan' => 'Jabatan',
                'jenis_kelamin' => 'Jenis Kelamin',
                'npsn' => 'NPSN',
                'guru' => 'Jumlah Guru',
                'siswa' => 'Jumlah Siswa',
                'website' => 'Website',
                'provinsi_id' => 'Provinsi',
                'kabupaten_id' => 'Kabupaten / Kota',
                'alamat' => 'Alamat Sekolah',
            ];
        }else{
            $rules = [
                // 'nama_kepala_sekolah' => ['required', 'string'],
                // 'jabatan' => ['required', 'string'],
                // 'jenis_kelamin' => ['required', 'string'],
                // 'guru' => ['required'],
                // 'siswa' => ['required'],
            ];

            $attributes = [
                // 'nama_kepala_sekolah' => 'Nama Kepala Sekolah',
                // 'jabatan' => 'Jabatan',
                // 'jenis_kelamin' => 'Jenis Kelamin',
                // 'guru' => 'Jumlah Guru',
                // 'siswa' => 'Jumlah Siswa',
            ];
        }

        $validator = Validator::make($request->all(), $rules, $attributes);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        if( $request->status_berlangganan == 'berlangganan' ){
            $data_sekolah = Http::get('https://umapi.schoolmedia.id/api/publik/v1/mkks/user/institusi');
            $datasekolah = json_decode($data_sekolah->body(), true);

            foreach($datasekolah as $key => $item){
                if( $item['id_institusi'] == $request->nama_sekolah ){
                    $results[] = $item;
                }
            }
        }

        DB::beginTransaction();
        try{

            $anggota = AnggotaSekolah::find($request->id);

            if($request->status_berlangganan == 'berlangganan'){
                foreach( $results as $item ){
                    $anggota->update([
                        'domain_id' => $anggota->domain_id,
                        'nama_sekolah' => $item['nama_institusi'],
                        'nama_kepala_sekolah' => "nama",
                        'jabatan' => "Kepsek",
                        'jenis_kelamin' => "laki-laki",
                        'npsn' => $item['npsn'],
                        'guru' => 0,
                        'siswa' => 0,
                        'website' => $item['website'],
                        'provinsi' => $item['provinsi'],
                        'kabupaten' => $item['kabupaten'],
                        'alamat' => $item['alamat_1'],
                        'status_berlangganan' => $request->status_berlangganan,
                    ]);
                }
            }else{
                $anggota->update([
                    'domain_id' => $anggota->domain_id,
                    'nama_sekolah' => $request->nama_sekolah,
                    'nama_kepala_sekolah' => $request->nama_kepala_sekolah,
                    'jabatan' => $request->jabatan,
                    'jenis_kelamin' => $request->jenis_kelamin,
                    'npsn' => $request->npsn,
                    'guru' => $request->guru,
                    'siswa' => $request->siswa,
                    'website' => $request->website,
                    'provinsi_id' => $request->provinsi_id,
                    'kabupaten_id' => $request->kabupaten_id ?? $anggota->kabupaten_id,
                    'alamat' => $request->alamat,
                    'status_berlangganan' => $request->status_berlangganan,
                ]);
            }

            DB::commit();

            return redirect()->route('backsite-mkks.daftar-sekolah-binaan.index')->withSuccess('Data berhasil disimpan');
        }catch(Exception $e){
            DB::rollBack();
            dd($e->getMessage());
            return back()->withErrors('Data gagal disimpan');
        }
    }

    public function delete(Request $request)
    {
        DB::beginTransaction();
        try{

            $data = AnggotaSekolah::where('id', $request->id);
            if($data){
                $data->delete();
            }
            DB::commit();
            return response()->json([
                'status' => 'success',
            ]);
        }catch(Exception $e){
            DB::rollBack();
            return response()->json([
                'status' => 'error',
            ]);
        }
    }
}

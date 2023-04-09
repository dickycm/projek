<?php

namespace App\Http\Controllers\SM\Backsite\DaftarSekolahBinaan;

use App\Http\Controllers\Controller;
use App\Models\CenterMkks\MDomain;
use App\Models\CMSMkks\AnggotaSekolah;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class DaftarSekolahBinaanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.backsite.daftar-sekolah-binaan.index');
    }

    public function indexAnggota($id)
    {
        return view('pages.backsite.daftar-sekolah-binaan.index-anggota', ['data' => $id]);
    }

    public function datatable(Request $request)
    {
        if ($request->ajax()) {
            $data = MDomain::orderBy('id', 'desc');

            return datatables()->of($data)
                ->addColumn('action', function ($data) {
                    $button = ' <div class="dropdown">
                        <button class="btn btn-raised btn-flat btn-primary ripple-effect btn-sm dropdown-toggle btn-circle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon">Actions</i></button>
                        <ul class="dropdown-menu dropdown-menu-right">
                            <li>
                            <a href="'.route('backsite.daftar-sekolah-binaan.setting', ['id' => $data->id]).'" type="button" data-id="' . $data->id . '" class="btn btn-sm mr-1 text-primary"><i class="fas fa-setting nav-icon mr-1"></i> Setting</a>
                            </li>
                            <li>
                            <button class="btn_destroy btn btn-sm " id="' . $data->id . '"><i class="fas fa-trash nav-icon mr-2 text-danger"></i> Hapus</button>
                            </li>
                        </ul>
                    </div>';
                    return $button;
                })
                ->editColumn('domain', function ($data) {
                    $button = '<button class="btn_preview btn btn-sm btn-primary" data-id="' . $data->id . '" data-toggle="modal" data-target="#modal-preview">'.$data->domain.'</button>';
                    return $button;
                })
                ->editColumn('daftar', function ($data) {
                    $button = '<a href="'.route('backsite.daftar-sekolah-binaan.index-anggota', ['id' => $data->id]).'" class="btn_preview btn btn-sm btn-primary">Daftar</a>';
                    return $button;
                })
                ->editColumn('status', function ($data) {
                    if( $data->status == "Active" ){
                        $text = '<span class="badge badge-success">Aktif</span>';
                    }else{
                        $text = '<span class="badge badge-danger">Tidak Aktif</span>';
                    }
                    return $text;
                })
                ->rawColumns(['action', 'domain', 'status', 'daftar'])
                ->make(true);
        }
    }

    public function datatableAnggota(Request $request)
    {
        if ($request->ajax()) {
            $data = AnggotaSekolah::where('domain_id', $request->id)->orderBy('id', 'desc');

            return datatables()->of($data)
                ->addColumn('action', function ($data) {
                    $button = ' <div class="dropdown">
                        <button class="btn btn-raised btn-flat btn-primary ripple-effect btn-sm dropdown-toggle btn-circle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon">Actions</i></button>
                        <ul class="dropdown-menu dropdown-menu-right">
                            <li>
                            <a href="'.route('backsite.daftar-sekolah-binaan.edit-anggota', ['id' => $data->id]).'" type="button" data-id="' . $data->id . '" class="btn btn-sm mr-1 text-primary"><i class="fas fa-edit nav-icon mr-1"></i> Edit</a>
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
                    $provinsi = Http::get('https://umapi.schoolmedia.id/api/v1/referensi/wilayah/detail', [
                        'provinsi_id' => $data->provinsi_id,
                    ]);
                    $decode = json_decode($provinsi->getBody());
                    return $decode->data[0]->provinsi;
                })
                ->editColumn('kabupaten_id', function ($data) {
                    $kabupaten = Http::get('https://umapi.schoolmedia.id/api/v1/referensi/wilayah/detail', [
                        'kabupaten_id' => $data->kabupaten_id,
                    ]);
                    $decode = json_decode($kabupaten->getBody());
                    return $decode->data[0]->kab_kota;
                })
                ->rawColumns(['action', 'website', 'provinsi_id', 'kabupaten_id'])
                ->make(true);
        }
    }

    public function datatablePreview(Request $request)
    {
        if ($request->ajax()) {
            $data = AnggotaSekolah::where('domain_id', $request->id)->orderBy('id', 'desc');

            return datatables()->of($data)
                ->addColumn('website', function ($data) {
                    $emptyText = $data->website ?? '-';
                    $button = '<span>'.$emptyText.'</span>';
                    return $button;
                })
                ->rawColumns(['website'])
                ->make(true);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = Http::get('https://umapi.schoolmedia.id/api/publik/v1/wilayah/provinsi?kode_negara=1');
        return view('pages.backsite.daftar-sekolah-binaan.create', ['data' => $data['results']]);
    }

    public function createAnggota($id)
    {
        $data = MDomain::findOrFail($id);
        $provinsi = Http::get('https://umapi.schoolmedia.id/api/publik/v1/wilayah/provinsi?kode_negara=1');
        return view('pages.backsite.daftar-sekolah-binaan.create-anggota', [
            'data' => $data,
            'provinsi' => $provinsi['results']
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules = [
            'nama' => ['required', 'string'],
            'npsn' => ['required'],
            'tagline' => ['required'],
            'telepon' => ['required'],
            'jenis_institusi' => ['required'],
            'jenjang' => ['required'],
            'provinsi' => ['required'],
            'kab_kota' => ['required'],
            'kecamatan' => ['required'],
            'desa_kel' => ['required'],
            'domain' => ['required'],
            'client_id' => ['required'],
            'client_secret' => ['required'],
            'alamat' => ['required'],
        ];

        $attributes = [
            'nama' => 'Nama Sekolah Dinas',
            'npsn' => 'NPSN',
            'tagline' => 'Tagline',
            'telepon' => 'Telephone',
            'jenis_institusi' => 'Jenis Institusi',
            'jenjang' => 'Jenjang',
            'provinsi' => 'Provinsi',
            'kab_kota' => 'Kabupaten / Kota',
            'kecamatan' => 'Kecamatan',
            'desa_kel' => 'Desa',
            'domain' => 'Domain',
            'client_id' => 'Client ID',
            'client_secret' => 'Client Secret',
            'alamat' => 'Alamat Sekolah',
        ];

        $validator = Validator::make($request->all(), $rules, $attributes);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try{
            MDomain::create([
                'nama' => $request->nama,
                'npsn' => $request->npsn,
                'tagline' => $request->tagline,
                'telepon' => $request->telepon,
                'jenis_institusi' => $request->jenis_institusi,
                'jenjang' => $request->jenjang,
                'provinsi' => $request->provinsi,
                'kab_kota' => $request->kab_kota,
                'kecamatan' => $request->kecamatan,
                'desa_kel' => $request->desa_kel,
                'domain' => $request->domain,
                'cient_id' => $request->cient_id,
                'client_secret' => $request->client_secret,
                'alamat' => $request->alamat,
            ]);

            DB::commit();

            return redirect()->route('backsite.daftar-sekolah-binaan.index')->withSuccess('Data berhasil disimpan');
        }catch(Exception $e){
            DB::rollBack();
            return back()->withErrors('Data gagal disimpan');
        }

    }

    public function storeAnggota(Request $request, $id)
    {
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

        $validator = Validator::make($request->all(), $rules, $attributes);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try{
            AnggotaSekolah::create([
                'domain_id' => $id,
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
            ]);

            DB::commit();

            return redirect()->route('backsite.daftar-sekolah-binaan.index-anggota', ['id' => $id])->withSuccess('Data berhasil disimpan');
        }catch(Exception $e){
            DB::rollBack();
            return back()->withErrors('Data gagal disimpan');
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    public function editAnggota($id)
    {
        $data = AnggotaSekolah::find($id);
        $provinsi = Http::get('https://umapi.schoolmedia.id/api/publik/v1/wilayah/provinsi?kode_negara=1');
        return view('pages.backsite.daftar-sekolah-binaan.edit-anggota', ['data' => $data, 'provinsi' => $provinsi['results']]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

    }

    public function updateAnggota(Request $request, $id)
    {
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
            'alamat' => 'Alamat Sekolah',
        ];

        $validator = Validator::make($request->all(), $rules, $attributes);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try{

            $anggota = AnggotaSekolah::find($id);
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
            ]);

            DB::commit();

            return redirect()->route('backsite.daftar-sekolah-binaan.index-anggota', ['id' => $anggota->domain_id])->withSuccess('Data berhasil disimpan');
        }catch(Exception $e){
            DB::rollBack();
            return back()->withErrors('Data gagal disimpan');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        DB::beginTransaction();
        try{

            $data = MDomain::find($request->id);
            $anggota = AnggotaSekolah::where('domain_id', $request->id)->get();
            if($anggota !== null){
                foreach($anggota as $item){
                    $item->delete();
                }
            }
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

    public function deleteAnggota(Request $request)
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

    public function setting($id){

        $data = MDomain::find($id);
        return view('pages.backsite.daftar-sekolah-binaan.setting', ['data' => $data]);
    }

    public function settingStore(Request $request, $id){
        $rules = [
            'logo' => ['required', 'mimes:jpg,jpeg,png,bmp', 'max:4096'],
        ];

        $attributes = [
            'logo' => 'Logo Sekolah Dinas',
        ];

        $validator = Validator::make($request->all(), $rules, $attributes);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try{

            $data = MDomain::find($id);
            if($request->file('logo')){
                $file= $request->file('logo');
                $filename= time().'-'.$file->getClientOriginalName();
                $file->move(public_path('logo/'.$data->domain.'/logo'), $filename);
            }

            MDomain::updateOrCreate([
                'id' => $id,
            ], [
                'logo' => $data->domain.'/logo/'.$filename
            ]);
            DB::commit();
            return redirect()->route('backsite.daftar-sekolah-binaan.setting', ['id' => $id])->withSuccess('Data berhasil disimpan');
        }catch(Exception $e){
            DB::rollBack();
            return back()->withErrors('Data gagal disimpan');
        }
    }
}

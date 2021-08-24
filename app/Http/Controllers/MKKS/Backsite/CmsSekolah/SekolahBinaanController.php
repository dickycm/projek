<?php

namespace App\Http\Controllers\MKKS\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CMSMkks\AnggotaSekolah;

class SekolahBinaanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.backsite-mkks.cms-sekolah.sekolah-binaan.index');
    }

    public function datatable(Request $request)
    {
        $id = $request->id;
        $data = AnggotaSekolah::orderBy('created_at', 'DESC');
        if (!empty($id))
            $data->where('domain_id', $id);

        $dTable = DataTables()::of($data)
            ->addIndexColumn()
            ->addColumn('nama_sekolah_link', function($data) use ($request) {
                $btn = '<a target="_blank" href="http://'.$data->website.'">'.$data->nama_sekolah.'</a>';
                return $btn;
            })
            ->addColumn('website', function($data) use ($request) {
                $btn = '<a target="_blank" href="http://'.$data->website.'">'.$data->website.'</a>';
                return $btn;
            })
            ->addColumn('sarpras', function($data) use ($request) {
                $btn = '-';
                if (!empty($data->sapras_id)) {
                    $btn = '<button type="button" class="btn btn-sm btn-primary float-right mb-3 btn-sapras" data-sapras="'.$data->sarpras_id.'">
                                Detail Sarpras
                            </button>';
                }
                return $btn;
            })
            ->addColumn('siswa', function($data) use ($request) {
                $btn = '0';
                if (!empty($data->siswa)) {
                    $btn = '<a href="#" class="btn-user" data-type="siswa" data-npsn="'.$data->npsn.'">'.$data->siswa.'</a>';
                }
                return $btn;
            })
            ->addColumn('guru', function($data) use ($request) {
                $btn = '0';
                if (!empty($data->guru)) {
                    $btn = '<a href="#" class="btn-user" data-type="guru" data-npsn="'.$data->npsn.'">'.$data->guru.'</a>';
                }
                return $btn;
            })
            ->addColumn('lainnya', function($data) use ($request) {
                $btn = '0';
                if (!empty($data->lainnya)) {
                    $btn = '<a href="#" class="btn-user" data-type="lainnya" data-npsn="'.$data->npsn.'">'.$data->lainnya.'</a>';
                }
                return $btn;
            })
            ->addColumn('informasi_sekolah', function($data) use ($request) {
                $btn = '-';
                if (!empty($data->npsn)) {
                    $btn = '<button type="button" class="btn btn-sm btn-primary float-right mb-3 btn-informasi" data-npsn="'.$data->npsn.'">
                                Informasi Sekolah
                            </button>';
                }
                return $btn;
            })
            ->addColumn('kepala_sekolah', function($data) use ($request) {
                return $data->nama_kepala_sekolah ?? "-";
            })
            ->addColumn('jenis_kelamin', function($data) use ($request) {
                $jenisKelamin = $data->jenis_kelamin ?? 0;
                return AnggotaSekolah::JENIS_KELAMIN[$jenisKelamin] ?? '-';
            })
            ->addColumn('jabatan', function($data) use ($request) {
                $jabatan = $data->jabatan ?? 0;
                return AnggotaSekolah::JABATAN[$jabatan] ?? '-';
            })
            ->rawColumns(['nama_sekolah_link', 'siswa', 'guru', 'lainnya', 'sarpras', 'website', 'informasi_sekolah'])
            ->make(true);

        return $dTable;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}

<?php

namespace App\Http\Controllers\MKKS\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CMSMkks\AnggotaSekolah;

class AnggotaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    public function datatable(Request $request)
    {
        $id = $request->id;
        $data = AnggotaSekolah::where('domain_id', $id);

        $dTable = DataTables()::of($data)
            ->addIndexColumn()
            ->addColumn('nama_sekolah', function($data) use ($request) {
                $btn = '<a target="_blank" href="http://'.$data->website.'">'.$data->nama_sekolah.'</a>';
                return $btn;
            })
            ->addColumn('kepala_sekolah', function($data) use ($request) {
                return $data->nama_kepala_sekolah;
            })
            ->addColumn('jenis_kelamin', function($data) use ($request) {
                $jenisKelamin = $data->jenis_kelamin ?? 0;
                return AnggotaSekolah::JENIS_KELAMIN[$jenisKelamin] ?? '-';
            })
            ->addColumn('jabatan', function($data) use ($request) {
                $jabatan = $data->jabatan ?? 0;
                return AnggotaSekolah::JABATAN[$jabatan] ?? '-';
            })
            ->rawColumns(['nama_sekolah'])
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

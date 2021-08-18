<?php

namespace App\Http\Controllers\MKKS\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use App\Services\CmsMkksService;
use Illuminate\Http\Request;

class ProgramKerjaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.backsite-mkks.cms-sekolah.program-kerja.index');
    }

    public function datatable(Request $request)
    {
        $data = CmsMkksService::getDomains($request)
        ->withCount([
            'menu' => function ($menu) {
                $menu->where('tayang', 1);
            },
            'visi_misi as visimisi_count',
            'log_viewer as visimisi_view_count' => function ($q) {
                $q->whereHas('menu', function ($menu) {
                    $menu->where('nama_menu', 'Visi dan Misi');
                });
            },
            'agenda as agenda_count',
            'log_viewer as agenda_view_count' => function ($q) {
                $q->whereHas('menu', function ($menu) {
                    $menu->where('nama_menu', 'Beranda');
                });
            },
            'users as user_admin_count' => function ($q) {
                $q->where('group_code', 'NI');
            },
            'users as user_operator_count' => function ($q) {
                $q->where('group_code', '!=', 'NI');
            }
        ])->with([
            'template.mTemplate:id,nama,main_color,second_color'
        ]);
        $dTable = DataTables()::of($data)->addIndexColumn()->make(true);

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

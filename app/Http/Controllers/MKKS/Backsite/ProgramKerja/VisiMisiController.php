<?php

namespace App\Http\Controllers\MKKS\Backsite\ProgramKerja;

use App\Http\Controllers\Controller;
use App\Http\Requests\BacksiteMkks\ProgramKerja\VisiMisiRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Traits\AjaxTrait;

use App\Models\CMSMkks\VisiMisi as CMSMkksVisiMisi;
use App\Models\CenterMkks\Blast;
use App\Models\CMSMkks\MDomain;

class VisiMisiController extends Controller
{
    use AjaxTrait;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.backsite-mkks.program-kerja.visi-misi.index');
    }

    public function datatable()
    {
        $model = CMSMkksVisiMisi::with('domain.m_user')->with([
            'domain.m_user' => function ($q) {
                $q->select(['id', 'domain_id', 'nama'])->where('group_code', 'NI');
            }
        ])->orderBy('dibuat_tgl', 'desc')
        ->get();

        $dTable = DataTables()->of($model)
            ->addIndexColumn()
            ->addColumn('domain', function ($data) {
                $domain = $data->domain->domain;
                return $domain;
            })
            ->addColumn('nama_mkks', function ($data) {
                $mkks = $data->domain->m_user->nama;
                return $mkks;
            })
            ->addColumn('action', function ($data) {
                $btn = "";
                $btn .= <<<BTN
                    <div class="dropdown">
                        <button class="btn btn-raised btn-flat btn-primary ripple-effect btn-sm dropdown-toggle btn-circle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon">Actions</i></button>
                        <ul class="dropdown-menu dropdown-menu-right">
                            <button class="btn-detail btn btn-sm" data-id="$data->id" name="preview" ><i class="fas fa-eye nav-icon mr-1"></i> Preview</button>
                            </li>
                        </ul>
                    </div>
                BTN;
                return $btn;
            })
            ->rawColumns(['action']);

        return $dTable->toJson();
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
    public function store(VisiMisiRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(VisiMisiRequest $request)
    {
        $id = $request->id;
        $centerVisiMisi = CMSMkksVisiMisi::find($id);
        
        $this->code = \Illuminate\Http\Response::HTTP_OK;
        $this->status = true;
        $this->data = $centerVisiMisi;

        return $this->json();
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
    public function update(VisiMisiRequest $request)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(VisiMisiRequest $request)
    {
        //
    }
}

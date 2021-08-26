<?php

namespace App\Http\Controllers\MKKS\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use App\Http\Requests\BacksiteMkks\Personal\PersonalRequest;
use App\Models\CMSMkks\Mgmp;
use App\Models\CMSMkks\Organisasi;
use App\Services\CmsMkksService;
use App\Traits\AjaxTrait;
use Illuminate\Http\Request;

class PersonalController extends Controller
{
    use AjaxTrait;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.backsite-mkks.cms-sekolah.personal.index');
    }

    public function datatable(Request $request)
    {
        /* $subquery = [
            'kalender_count' => MTanggalUser::selectRaw('COUNT(*)')
               ->whereColumn((new MDomain)->getTable().".id", (new MTanggalUser)->getTable().".domain_id")
        ]; */
        $data = CmsMkksService::getDomains($request, null, null)
        ->withCount([
            'organisasi as pengurus_count',
            'log_viewer as pengurus_view_count' => function ($q) {
                $q->whereHas('menu', function ($menu) {
                    $menu->where('nama_menu', 'Organisasi');
                });
            },
            'log_viewer as pengurus_klik_count' => function ($q) {
                $q->whereHas('menu', function ($qq) {
                    $qq->where('nama_menu', 'Organisasi');
                });
                $q->where('konten_id', '!=', 0);
            },
            'anggota_sekolah as anggota_sekolah_count',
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
            'log_viewer as kalender_view_count' => function ($q) {
                $q->whereHas('menu', function ($menu) {
                    $menu->where('nama_menu', 'Tanggal');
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
        // dd($data->first()->toArray());
        // ->join((new MTanggalUser)->getTable(), 'm_domain.id', 'domain_id')
        // ->where('m_domain.id', 5);
        // ->dd();
        // dd($data->first()->toArray());
        $dTable = DataTables()::of($data)->addIndexColumn()->make(true);

        return $dTable;
    }

    /**
     * getPengurus
     * ! untuk ambil pengurus
     * @param  mixed $request
     * @return void
     */
    public function getPengurus(PersonalRequest $request)
    {
        $id = $request->id;
        $org = Organisasi::where('domain_id', $id)->get();

        $this->code = \Illuminate\Http\Response::HTTP_OK;
        $this->success = true;
        $this->data = $org;
        return $this->json();
    }
    
    /**
     * getMgmp
     *
     * @param  mixed $request
     * @return void
     */
    public function getMgmp(PersonalRequest $request)
    {
        $id = $request->id;
        $mgmp = Mgmp::withCount('mgmp_anggotas')->where('domain_id', $id)->get();
        
        $this->code = \Illuminate\Http\Response::HTTP_OK;
        $this->success = true;
        $this->data = $mgmp;
        return $this->json();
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

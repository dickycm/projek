<?php

namespace App\Http\Controllers\MKKS\Backsite\ProgramKerja;

use App\Http\Controllers\Controller;
use App\Http\Requests\BacksiteMkks\ProgramKerja\AgendaRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\CenterMkks\Agenda;
use App\Models\CenterMkks\Blast;
use App\Models\CMSMkks\MDomain;
use App\Models\CMSMkks\Agenda as CMSMkksAgenda;
use App\Traits\AjaxTrait;

class AgendaController extends Controller
{
    use AjaxTrait;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        \Session::forget('images_ckeditor');
        return view('pages.backsite-mkks.program-kerja.agenda.index');
    }

    public function datatable()
    {
        $model = Agenda::orderBy('dibuat_tgl', 'desc');

        $dTable = DataTables()->of($model)
            ->addIndexColumn()
            ->addColumn('action', function ($data) {
                $btn = "";
                $btnPublish = "";
                if (empty($data->status_konten))
                    $btnPublish = <<<BTNPUBLISH
                        <li>
                        <button class="btn-publish btn btn-sm mr-1" data-id="$data->id"><i class="fas fa-paper-plane nav-icon mr-1"></i> Kirim</button>
                        </li>
                    BTNPUBLISH;
                
                $btn .= <<<BTN
                    <div class="dropdown">
                        <button class="btn btn-raised btn-flat btn-primary ripple-effect btn-sm dropdown-toggle btn-circle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon">Actions</i></button>
                        <ul class="dropdown-menu dropdown-menu-right">
                            <li>
                            <button class="btn-edit btn btn-sm mr-1" id="$data->id" name="edit" ><i class="fas fa-edit nav-icon mr-1"></i> Edit</button>
                            </li>
                            <li>
                            <button class="btn-del btn btn-sm " data-id="$data->id" name="hapus"><i class="fas fa-trash nav-icon mr-2"></i> Delete</button>
                            </li>
                            <li>
                            <button class="btn-log btn btn-sm " data-id=$data->id id="$data->id" name="log"><i class="fas fa-history nav-icon"></i> Log</button>
                            </li>
                            <li>
                            <button class="btn-detail btn btn-sm" data-id="$data->id" name="preview" ><i class="fas fa-eye nav-icon mr-1"></i> Preview</button>
                            </li>
                            $btnPublish
                        </ul>
                    </div>
                BTN;
                return $btn;
            })
            ->rawColumns(['action']);

        return $dTable->toJson();
    }

    /**
     * datatableLog
     *
     * @param  mixed $request
     * @return void
     */
    public function datatableLog(AgendaRequest $request)
    {
        $id = $request->id;
        $status = CMSMkksAgenda::STATUS[$request->type ?? 'pending'];
        // dd(CMSMkksVideo::with('domain')->where(['external_id' => $id, 'video.status' => $request->type])->first()->toArray());
        $blast = CMSMkksAgenda::with('domain')->where(['external_id' => $id, 'agenda.status' => $status])
            ->select('agenda.*');

        $dTable = DataTables()->of($blast)
            ->addIndexColumn();

        return $dTable->toJson();
    }

    /**
     * moderator
     *
     * @param  mixed $request
     * @return void
     */
    public function moderator(AgendaRequest $request)
    {
        $id = $request->id;
        try {
            $centerAgenda = Agenda::find($id);

            $moderator = Agenda::TRUE;
            if ($centerAgenda->moderator == "1")
                $moderator = Agenda::FALSE;

            $centerAgenda->moderator = $moderator;
            $centerAgenda->save();

            $blast = Blast::where(['parent_id' => $id, 'table_source' => (new CMSMkksAgenda)->getTable()])->get();
            
            //rubah di masing2 domain di cms mkks
            foreach ($blast as $key => $v) {
                $cmsAgenda = CMSMkksAgenda::whereId($v->external_id)
                    ->where([
                        'domain_id' => $v->domain_id
                    ])
                    ->first();
                if (!empty($cmsAgenda)) {
                    $cmsAgenda->moderator = $moderator;
                    $cmsAgenda->save();
                }
            }

            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Agenda berhasil dirubah !";
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Agenda gagal dirubah !";

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            \Log::error($e->getMessage());
        }

        return $this->json();
    }
    
    /**
     * tayang
     *
     * @param  mixed $request
     * @return void
     */
    public function tayang(AgendaRequest $request)
    {
        $id = $request->id;
        try {
            $centerAgenda = Agenda::find($id);

            $tayang = Agenda::TRUE;
            if ($centerAgenda->tayang == "1")
                $tayang = Agenda::FALSE;

            $centerAgenda->tayang = $tayang;
            $centerAgenda->save();

            $blast = Blast::where(['parent_id' => $id, 'table_source' => (new CMSMkksAgenda)->getTable()])->get();
            
            //rubah di masing2 domain di cms mkks
            foreach ($blast as $key => $v) {
                $cmsAgenda = CMSMkksAgenda::whereId($v->external_id)
                    ->where([
                        'domain_id' => $v->domain_id
                    ])
                    ->first();
                if (!empty($cmsAgenda)) {
                    $cmsAgenda->tayang = $tayang;
                    $cmsAgenda->save();
                }
            }

            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Agenda berhasil dirubah !";
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Agenda gagal dirubah !";

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            \Log::error($e->getMessage());
        }

        return $this->json();
    }

    public function publish(AgendaRequest $request)
    {
        $id = $request->id;
        $centerAgenda = Agenda::find($id);
        $centerAgenda->status_konten = Agenda::TRUE;
        $centerAgenda->save();

        $blast = Blast::where(['parent_id' => $id])->get();

        DB::beginTransaction();
        try {
            foreach ($blast as $bl) {
                $cmsAgenda = new CMSMkksAgenda;
                $cmsAgenda->domain_id = $bl->domain_id;
                $cmsAgenda->external_id = $centerAgenda->id;
                $cmsAgenda->judul = $centerAgenda->judul;
                $cmsAgenda->deskripsi = $centerAgenda->deskripsi;
                $cmsAgenda->tayang = $centerAgenda->tayang;
                $cmsAgenda->moderator = $centerAgenda->moderator;
                $cmsAgenda->by_cms_center = CMSMkksAgenda::TRUE;
                $cmsAgenda->type = $centerAgenda->type;
                $cmsAgenda->jadwal_tayang = $centerAgenda->jadwal_tayang;
                $cmsAgenda->status = $centerAgenda->status;
                $cmsAgenda->save();

                $blastModel = Blast::find($bl->id);
                $blastModel->external_id = $cmsAgenda->id;
                $blastModel->save();
            }

            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Agenda berhasil dipublish !";
            DB::commit();

        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Agenda gagal dipublish !";

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            \Log::error($e->getMessage());
            DB::rollBack();
        }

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
    public function store(AgendaRequest $request)
    {
        $domain = $request->domain;
        $type = $request->type;
        $statusKonten = $request->status_konten ?? 1; //0 = draf, 1 = terkirim
        $title = $request->title;
        $desc = $request->deskripsi;
        $jadwalTayang = $request->jadwal_tayang;
        $waktuAgenda = $request->waktu_agenda;

        DB::beginTransaction();
        try {
            if ($request->type_domain == '1') {
                $domain = MDomain::whereId(2)->get(); //ketika test dev
                // $domain = MDomain::all();
            } else {
                $domain = MDomain::whereIn('id', $domain)->get();
            }

            $tayang = 1;
            $moderator = CMSMkksAgenda::FALSE;
            if ($type == 0) {
                $tayang = 0;
                $moderator = CMSMkksAgenda::TRUE;
            }
            $arrImages = \Session::get('images_ckeditor');
            $jadwal = \Carbon\Carbon::now()->toDateTimeString();
            if (!empty($jadwalTayang)) {
                $jadwal = $jadwalTayang;
            }

            $status = 'approve';
            if ($type == 0)//jika approval maka diset pending ke cms mkks
                $status = 'pending';

            $centerAgenda = new Agenda;
            $centerAgenda->judul = $title;
            $centerAgenda->images = !empty($arrImages) ? implode(',', $arrImages) : null;
            $centerAgenda->deskripsi = $desc;
            $centerAgenda->tayang = $tayang;
            $centerAgenda->moderator = $moderator;
            $centerAgenda->status_konten = $statusKonten;
            $centerAgenda->type = CMSMkksAgenda::TYPES[$type];
            $centerAgenda->jadwal_tayang = $jadwal;
            $centerAgenda->waktu_agenda = $waktuAgenda;
            $centerAgenda->save();
            
            foreach ($domain as $key => $d) {
                if ($statusKonten != 0) { //jika bukan draf
                    $cmsAgenda = new CMSMkksAgenda;
                    $cmsAgenda->domain_id = $d->id;
                    $cmsAgenda->external_id = $centerAgenda->id;
                    $cmsAgenda->judul = $title;
                    $cmsAgenda->deskripsi = $desc;
                    $cmsAgenda->tayang = $tayang;
                    $cmsAgenda->moderator = $moderator;
                    $cmsAgenda->by_cms_center = CMSMkksAgenda::TRUE;
                    $cmsAgenda->type = CMSMkksAgenda::TYPES[$type];
                    $cmsAgenda->jadwal_tayang = $jadwal;
                    $cmsAgenda->status = $status;
                    $cmsAgenda->waktu_agenda = $waktuAgenda;
                    $cmsAgenda->save();

                    $blast = new Blast;
                    $blast->domain_id = $d->id;
                    $blast->parent_id = $centerAgenda->id;
                    $blast->external_id = $cmsAgenda->id;
                    $blast->table_source = (new Agenda)->getTable();
                    $blast->save();
                }
            }
            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Agenda berhasil disimpan !";
            \Session::forget('images_ckeditor');
            DB::commit();
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Agenda gagal disimpan !";

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            \Log::error($e->getMessage());

            DB::rollback();
        }
        
        return $this->json();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(AgendaRequest $request)
    {
        $id = $request->id;
        $centerBerita = Agenda::with(['blast:id,parent_id,domain_id', 'blast.domain:id,domain'])->find($id);
        $blast = Blast::where(['parent_id' => $id, 'table_source' => Blast::BERITA])->count();
        $domain = MDomain::count();

        $centerBerita->is_all_domain = $blast == $domain;
        $this->code = \Illuminate\Http\Response::HTTP_OK;
        $this->status = true;
        $this->data = $centerBerita;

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
    public function update(AgendaRequest $request)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(AgendaRequest $request)
    {
        $id = $request->id;
        try {
            $centerAgenda = Agenda::find($id);
            $exp = explode(',', str_replace(['["', '"]'], "", $centerAgenda->images));
            $this->clearImage($exp, $id, (new Agenda), true);
            $centerAgenda->delete();
            $blast = Blast::where(['parent_id' => $id])->get();
            
            foreach ($blast as $key => $v) {
                CMSMkksAgenda::where(['id' => $v->external_id, 'domain_id' => $v->domain_id])->delete();
            }

            $modelBlast = Blast::where(['parent_id' => $id])->delete();
            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Agenda berhasil dihapus !";
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Agenda gagal dihapus !";

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            \Log::error($e->getMessage());
        }
        return $this->json();
    }
}

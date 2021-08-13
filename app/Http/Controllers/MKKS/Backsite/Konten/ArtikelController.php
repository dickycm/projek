<?php

namespace App\Http\Controllers\MKKS\Backsite\Konten;

use App\Http\Controllers\Controller;
use App\Http\Requests\BacksiteMkks\Konten\ArtikelRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Traits\AjaxTrait;

use App\Models\CMSMkks\Artikel as CMSMkksArtikel;
use App\Models\CenterMkks\Artikel;
use App\Models\CenterMkks\Blast;
use App\Models\CMSMkks\MDomain;

class ArtikelController extends Controller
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
        return view('pages.backsite-mkks.konten.artikel.index');
    }

    public function datatable()
    {
        $model = Artikel::orderBy('dibuat_tgl', 'desc');

        $dTable = DataTables()->of($model)
            ->addIndexColumn()
            ->addColumn('action', function ($data) {
                $btn = "";
                $btnPublish = "";
                if (empty($data->status_konten))
                    $btnPublish = <<<BTNPUBLISH
                        <li>
                        <button class="btn-publish btn btn-sm mr-1" data-id="$data->id" name="edit" ><i class="fas fa-paper-plane nav-icon mr-1"></i> Kirim</button>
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
    public function datatableLog(ArtikelRequest $request)
    {
        $id = $request->id;
        $status = CMSMkksArtikel::STATUS[$request->type ?? 'pending'];
        // dd(CMSMkksArtikel::with('domain')->where(['external_id' => $id, 'video.status' => $request->type])->first()->toArray());
        $blast = CMSMkksArtikel::with('domain')->where(['external_id' => $id, 'artikel.status' => $status])
            ->select('artikel.*');

        $dTable = DataTables()->of($blast)
            ->addIndexColumn();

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
    public function store(ArtikelRequest $request)
    {
        $domain = $request->domain;
        $type = $request->type;
        $statusKonten = $request->status_konten ?? 1; //0 = draf, 1 = terkirim
        $title = $request->title;
        $desc = $request->deskripsi;
        $jadwalTayang = $request->jadwal_tayang;

        DB::beginTransaction();
        try {
            if ($request->type_domain == '1') {
                $domain = MDomain::whereId(2)->get(); //ketika test dev
                // $domain = MDomain::all();
            } else {
                $domain = MDomain::whereIn('id', $domain)->get();
            }

            $tayang = 1;
            $moderator = CMSMkksArtikel::FALSE;
            if ($type == 0) {
                $tayang = 0;
                $moderator = CMSMkksArtikel::TRUE;
            }
            $arrImages = \Session::get('images_ckeditor');
            $jadwal = \Carbon\Carbon::now()->toDateTimeString();
            if (!empty($jadwalTayang)) {
                $jadwal = $jadwalTayang;
            }

            $status = 'approve';
            if ($type == 0)//jika approval maka diset pending ke cms mkks
                $status = 'pending';

            $centerArtikel = new Artikel;
            $centerArtikel->judul = $title;
            $centerArtikel->images = !empty($arrImages) ? implode(',', $arrImages) : null;
            $centerArtikel->deskripsi = $desc;
            $centerArtikel->tayang = $tayang;
            $centerArtikel->moderator = $moderator;
            $centerArtikel->status_konten = $statusKonten;
            $centerArtikel->type = CMSMkksArtikel::TYPES[$type];
            $centerArtikel->jadwal_tayang = $jadwal;
            $centerArtikel->save();
            
            foreach ($domain as $key => $d) {
                if ($statusKonten != 0) { //jika bukan draf
                    $cmsArtikel = new CMSMkksArtikel;
                    $cmsArtikel->domain_id = $d->id;
                    $cmsArtikel->external_id = $centerArtikel->id;
                    $cmsArtikel->judul = $title;
                    $cmsArtikel->deskripsi = $desc;
                    $cmsArtikel->tayang = $tayang;
                    $cmsArtikel->moderator = $moderator;
                    $cmsArtikel->by_cms_center = CMSMkksArtikel::TRUE;
                    $cmsArtikel->type = CMSMkksArtikel::TYPES[$type];
                    $cmsArtikel->jadwal_tayang = $jadwal;
                    $cmsArtikel->status = $status;
                    $cmsArtikel->save();
                }

                $blast = new Blast;
                $blast->domain_id = $d->id;
                $blast->parent_id = $centerArtikel->id;
                $blast->external_id = $cmsArtikel->id ?? null;
                $blast->table_source = (new Artikel)->getTable();
                $blast->save();
            }
            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Artikel Berhasil disimpan !";
            \Session::forget('images_ckeditor');
            DB::commit();
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Artikel gagal disimpan !";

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
    public function show(ArtikelRequest $request)
    {
        // dd($request->all());
        $id = $request->id;
        $centerArtikel = Artikel::with(['blast:id,parent_id,domain_id', 'blast.domain:id,domain'])->find($id);
        $blast = Blast::where(['parent_id' => $id, 'table_source' => (new Artikel)->getTable()])->count();
        $domain = MDomain::count();

        $centerArtikel->is_all_domain = $blast == $domain;
        $this->code = \Illuminate\Http\Response::HTTP_OK;
        $this->status = true;
        $this->data = $centerArtikel;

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
    public function update(ArtikelRequest $request)
    {
        $id = $request->id;
        $domain = $request->domain;
        $type = $request->type;
        $statusKonten = $request->status_konten ?? 1; //0 = draf, 1 = terkirim
        $title = $request->title;
        $desc = $request->deskripsi;
        $jadwalTayang = $request->jadwal_tayang;

        DB::beginTransaction();
        try {
            $centerArticle = Artikel::find($id);
            $imagePost = $this->iterateImage($desc);
            $this->clearImage($imagePost, $id, (new Artikel));
            $oldDomain = Blast::where('parent_id', $id)->get();
            //hapus row di yang mana data tersebut tidak ada di domain yg sebelum nya sudah diblast
            $arrTerubah = array_diff($oldDomain->pluck('domain_id')->toArray(), $request->domain);
            foreach ($arrTerubah as $key => $value) {
                $blast = Blast::where(['domain_id' => $value, 'parent_id' => $id])->first();
                CMSMkksArtikel::where([
                    'id' => $blast->external_id,
                    'domain_id' => $value
                ])->delete();

                Blast::where(['domain_id' => $value, 'parent_id' => $id])->delete();
            }

            if ($request->type_domain == '1') {
                $domain = MDomain::whereId(2)->get(); //ketika test dev
                // $domain = MDomain::all();
            } else {
                $domain = MDomain::whereIn('id', $domain)->get();
            }

            $tayang = 1;
            $moderator = CMSMkksArtikel::FALSE;
            if ($type == 0) {
                $tayang = 0;
                $moderator = CMSMkksArtikel::TRUE;
            }
            $arrImages = \Session::get('images_ckeditor');

            $centerArticle = Artikel::find($id);
            $centerArticle->judul = $title;
            $centerArticle->images = !empty($arrImages) ? implode(',', $arrImages) : null;
            $centerArticle->deskripsi = $desc;
            $centerArticle->tayang = $tayang;
            $centerArticle->moderator = $moderator;
            $centerArticle->status_konten = $statusKonten;
            $centerArticle->type = CMSMkksArtikel::TYPES[$type];
            $centerArticle->jadwal_tayang = $jadwalTayang;
            $centerArticle->save();

            //update col-col dari domain yg lama
            foreach ($domain as $key => $d) {
                $blast = Blast::where(['parent_id' => $id, 'domain_id' => $d->id])->first();
                // if ($statusKonten != 0) { //jika bukan draf
                    if (!empty($blast)) {
                        $cmsArticle = CMSMkksArtikel::find($blast->external_id);
                        if (empty($cmsArticle))
                            $cmsArticle = new CMSMkksArtikel;

                        $cmsArticle->domain_id = $d->id;
                        $cmsArticle->judul = $title;
                        $cmsArticle->deskripsi = $desc;
                        $cmsArticle->tayang = $tayang;
                        $cmsArticle->moderator = $moderator;
                        $cmsArticle->by_cms_center = CMSMkksArtikel::TRUE;
                        $cmsArticle->type = CMSMkksArtikel::TYPES[$type];
                        $cmsArticle->save();
                    }
                // }
            }
            $blast = Blast::where(['parent_id' => $id])->get();
            
            //insert row baru ke domain yang baru saja dipilih
            $arr = array_values(array_diff($request->domain, $blast->pluck('domain_id')->toArray()));
            foreach ($arr as $key => $v) {
                if ($statusKonten != 0) { //jika bukan draf
                    $cmsArticle = new CMSMkksArtikel;
                    $cmsArticle->domain_id = $v;
                    $cmsArticle->external_id = $centerArticle->id;
                    $cmsArticle->judul = $title;
                    $cmsArticle->deskripsi = $desc;
                    $cmsArticle->tayang = $tayang;
                    $cmsArticle->moderator = $moderator;
                    $cmsArticle->by_cms_center = CMSMkksArtikel::TRUE;
                    $cmsArticle->type = CMSMkksArtikel::TYPES[$type];
                    $cmsArticle->save();
                }

                $blast = new Blast;
                $blast->domain_id = $v;
                $blast->parent_id = $centerArticle->id;
                $blast->external_id = $cmsArticle->id;
                $blast->table_source = (new Artikel)->getTable();
                $blast->save(); 
            }
            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Artikel berhasil dirubah !";
            \Session::forget('images_ckeditor');
            DB::commit();
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Artikel gagal dirubah !";

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            \Log::error($e->getMessage());

            DB::rollback();
        }

        return $this->json();
    }

    /**
     * moderator
     *
     * @param  mixed $request
     * @return void
     */
    public function moderator(ArtikelRequest $request)
    {
        $id = $request->id;
        try {
            $centerArtikel = Artikel::find($id);

            $moderator = Artikel::TRUE;
            if ($centerArtikel->moderator == "1")
                $moderator = Artikel::FALSE;

            $centerArtikel->moderator = $moderator;
            $centerArtikel->save();

            $blast = Blast::where(['parent_id' => $id, 'table_source' => (new Artikel)->getTable()])->get();
            
            //rubah di masing2 domain di cms mkks
            foreach ($blast as $key => $v) {
                $cmsArtikel = CMSMkksArtikel::whereId($v->external_id)
                    ->where([
                        'domain_id' => $v->domain_id
                    ])
                    ->first();
                if (!empty($cmsArtikel)) {
                    $cmsArtikel->moderator = $moderator;
                    $cmsArtikel->save();
                }
            }

            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Artikel berhasil dirubah !";
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Artikel gagal dirubah !";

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
    public function tayang(ArtikelRequest $request)
    {
        $id = $request->id;
        try {
            $centerArtikel = Artikel::find($id);

            $tayang = Artikel::TRUE;
            if ($centerArtikel->tayang == "1")
                $tayang = Artikel::FALSE;

            $centerArtikel->tayang = $tayang;
            $centerArtikel->save();

            $blast = Blast::where(['parent_id' => $id, 'table_source' => (new CMSMkksArtikel)->getTable()])->get();
            
            //rubah di masing2 domain di cms mkks
            foreach ($blast as $key => $v) {
                $cmsArtikel = CMSMkksArtikel::whereId($v->external_id)
                    ->where([
                        'domain_id' => $v->domain_id
                    ])
                    ->first();
                if (!empty($cmsArtikel)) {
                    $cmsArtikel->tayang = $tayang;
                    $cmsArtikel->save();
                }
            }

            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Artikel Berhasil dirubah !";
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Artikel gagal dirubah !";

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            \Log::error($e->getMessage());
        }

        return $this->json();
    }

    /**
     * publish
     *
     * @param  mixed $request
     * @return void
     */
    public function publish(ArtikelRequest $request)
    {
        $id = $request->id;
        $centerArtikel = Artikel::find($id);
        $centerArtikel->status_konten = Artikel::TRUE;
        $centerArtikel->save();

        $blast = Blast::where(['parent_id' => $id])->get();

        DB::beginTransaction();
        try {
            foreach ($blast as $bl) {
                $cmsArtikel = new CMSMkksArtikel;
                $cmsArtikel->domain_id = $bl->domain_id;
                $cmsArtikel->external_id = $centerArtikel->id;
                $cmsArtikel->judul = $centerArtikel->judul;
                $cmsArtikel->deskripsi = $centerArtikel->deskripsi;
                $cmsArtikel->tayang = $centerArtikel->tayang;
                $cmsArtikel->moderator = $centerArtikel->moderator;
                $cmsArtikel->by_cms_center = CMSMkksArtikel::TRUE;
                $cmsArtikel->type = $centerArtikel->type;
                $cmsArtikel->jadwal_tayang = $centerArtikel->jadwal_tayang;
                $cmsArtikel->status = $centerArtikel->status;
                $cmsArtikel->save();

                $blastModel = Blast::find($bl->id);
                $blastModel->external_id = $cmsArtikel->id;
                $blastModel->save();
            }

            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Artikel berhasil dipublish !";
            DB::commit();

        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Artikel gagal dipublish !";

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            \Log::error($e->getMessage());
            DB::rollBack();
        }

        return $this->json();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(ArtikelRequest $request)
    {
        $id = $request->id;
        try {
            $centerArtikel = Artikel::find($id);
            $exp = explode(',', str_replace(['["', '"]'], "", $centerArtikel->images));
            $this->clearImage($exp, $id, (new Artikel), true);
            $centerArtikel->delete();
            $blast = Blast::where(['parent_id' => $id])->get();
            
            foreach ($blast as $key => $v) {
                CMSMkksArtikel::where(['id' => $v->external_id, 'domain_id' => $v->domain_id])->delete();
            }

            $modelBlast = Blast::where(['parent_id' => $id])->delete();
            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Artikel berhasil dihapus !";
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Artikel gagal dihapus !";

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            \Log::error($e->getMessage());
        }
        return $this->json();
    }
}

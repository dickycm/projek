<?php

namespace App\Http\Controllers\MKKS\Backsite\Konten;

use App\Helper\Helper;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\Http\Requests\BacksiteMkks\Konten\BeritaRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Traits\AjaxTrait;
use Illuminate\Http\Request;

use App\Models\CenterMkks\Berita;
use App\Models\CenterMkks\Blast;
use App\Models\CenterMkks\AnggotaSekolah;
use App\Models\CenterMkks\MDomain;
use App\Models\Content\Berita as CMSMkksBerita;
use App\Models\Content\KontenBerita;
use App\Models\Content\MDomain as DomainSekolah;;
use App\Models\Content\TagDetail;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class BeritaController extends Controller
{
    use AjaxTrait;

    public function index()
    {
        Session::forget('images_ckeditor');
        return view('pages.backsite-mkks.konten.berita.index');
    }

    public function datatable()
    {
        $model = Berita::orderBy('dibuat_tgl', 'desc');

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
    public function datatableLog(BeritaRequest $request)
    {
        $id = $request->id;
        $status = CMSMkksBerita::STATUS[$request->type ?? 'pending'];
        // dd(CMSMkksVideo::with('domain')->where(['external_id' => $id, 'video.status' => $request->type])->first()->toArray());
        $blast = CMSMkksBerita::with('domain')->where(['external_id' => $id, 'berita.status' => $status])
            ->select('berita.*');

        $dTable = DataTables()->of($blast)
            ->addIndexColumn();

        return $dTable->toJson();
    }

    public function create()
    {
        return view('pages.backsite-mkks.konten.berita.create');
    }

    public function store(BeritaRequest $request)
    {
        $getHost = request()->getHost();
        $jadwal = Carbon::now()->toDateTimeString();
        $statusKonten = $request->status_konten ?? 1; //0 = draf, 1 = terkirim

        DB::beginTransaction();
        try {
            // dd($request->all());
            // if ($request->type_domain == '1') {
            //     $getSubDomain = MDomain::where('domain', $getHost)->first();
            //     $domainSub = AnggotaSekolah::where('domain_id', $getSubDomain->id)->get();
            // } else {
            //     $domain = AnggotaSekolah::whereIn('id', $request->domain)->get();
            // }

            // Set tayang
            $tayang = 1;
            $moderator = CMSMkksBerita::FALSE;
            if ($request->type == 0) {
                $tayang = 0;
                $moderator = CMSMkksBerita::TRUE;
            }

            // Set images ckeditor
            $arrImages = Session::get('images_ckeditor');

            $status = 'approve';
            if ($request->type == 0)//jika approval maka diset pending ke cms mkks
                $status = 'pending';

            // $dataDomain = [];
            // foreach($domain as $new){
            //     $dataDomain[] = $new->id;
            // }

            if ($request->type_domain == 0) {
                $domainSub = AnggotaSekolah::whereIn('id', $request->domain)->get();

                foreach ($domainSub as $key => $d) {
                    $centerBerita = new Berita();
                    $centerBerita->domain_id = $d->domain_id;
                    $centerBerita->judul = $request->title;
                    $centerBerita->deskripsi = $request->deskripsi;
                    $centerBerita->tayang = $tayang;
                    $centerBerita->moderator = $moderator;
                    $centerBerita->slug;
                    $centerBerita->anggota_sekolah_id = $request->domain[0];
                    $centerBerita->images = !empty($arrImages) ? implode(',', $arrImages) : null;
                    $centerBerita->status_konten = $statusKonten;
                    $centerBerita->type = CMSMkksBerita::TYPES[$request->type];
                    $centerBerita->jadwal_tayang = $jadwal;
                    $centerBerita->save();

                    $domainSekolah = DomainSekolah::where('domain', $d->website)->first();

                    if (empty($domainSekolah)) {
                        return response()->json([
                            'success' => false,
                            'data' => 'Domain tidak ditemukan di CMS Sekolah.'
                        ], 404);
                    }

                    $cmsBerita = new CMSMkksBerita();
                    $cmsBerita->domain_id = $domainSekolah->id;
                    $cmsBerita->judul = $request->title;
                    $cmsBerita->deskripsi = $request->deskripsi;
                    $cmsBerita->tayang = $tayang;
                    $cmsBerita->moderator = $moderator;
                    $cmsBerita->slug = $centerBerita->slug;
                    $cmsBerita->dibuat_oleh = Auth::user()->id;
                    $cmsBerita->dibuat_tgl = date('Y-m-d H:i:s');
                    $cmsBerita->anggota_sekolah_id = $d->id;
                    $cmsBerita->save();
    
                    $blast = new Blast;
                    $blast->domain_id = $d->domain_id;
                    $blast->parent_id = $centerBerita->id;
                    $blast->external_id = $cmsBerita->id ?? null;
                    $blast->table_source = Blast::BERITA;
                    $blast->save();
                }
            }

            // $centerBerita->anggota_sekolah_id = $d->id;
            

            DB::commit();
            Session::forget('images_ckeditor');
            
            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->success = true;
            $this->data = "Berita berhasil disimpan !";
        } catch(Exception $e) {
            DB::rollback();
            Log::error('Terjadi kesalahan saat menyimpan berita:', $e->getMessage());

            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->success = false;
            $this->data = "Berita gagal disimpan !";
        }

        return $this->json();
    }

    // public function store(BeritaRequest $request)
    // {
    //     $domain = $request->domain;
    //     $type = $request->type;
    //     $statusKonten = $request->status_konten ?? 1; //0 = draf, 1 = terkirim
    //     $title = $request->title;
    //     $desc = $request->deskripsi;
    //     $jadwalTayang = $request->jadwal_tayang;
    //     $getHost = request()->getHost();

    //     DB::beginTransaction();
    //     try {
    //         $getMainDomain = MDomain::where('domain', $getHost)->first();
    //         if ($request->type_domain == '1') {
    //             $domain = AnggotaSekolah::where('domain_id', $getMainDomain->id)->get();
    //         } else {
    //             $domain = AnggotaSekolah::whereIn('id', $domain)->get();
    //         }

    //         $tayang = 1;
    //         $moderator = CMSMkksBerita::FALSE;
    //         if ($type == 0) {
    //             $tayang = 0;
    //             $moderator = CMSMkksBerita::TRUE;
    //         }
    //         $arrImages = Session::get('images_ckeditor');
    //         $jadwal = \Carbon\Carbon::now()->toDateTimeString();
    //         if (!empty($jadwalTayang)) {
    //             $jadwal = $jadwalTayang;
    //         }

    //         $status = 'approve';
    //         if ($type == 0)//jika approval maka diset pending ke cms mkks
    //             $status = 'pending';

    //         $dataDomain = [];
    //         foreach($domain as $new){
    //             $dataDomain[] = $new->id;
    //         }

    //         $centerBerita = new Berita();
    //         $centerBerita->judul = $title;
    //         $centerBerita->domain_id = $getMainDomain->id;
    //         $centerBerita->anggota_sekolah_id = $request->domain[0];
    //         $centerBerita->images = !empty($arrImages) ? implode(',', $arrImages) : null;
    //         $centerBerita->deskripsi = $desc;
    //         $centerBerita->tayang = $tayang;
    //         $centerBerita->moderator = $moderator;
    //         $centerBerita->status_konten = $statusKonten;
    //         $centerBerita->type = CMSMkksBerita::TYPES[$type];
    //         $centerBerita->jadwal_tayang = $jadwal;
    //         $centerBerita->save();

    //         foreach ($domain as $key => $d) {

    //             if ($statusKonten != 0) { //jika bukan draf
    //                 $cmsBerita = new CMSMkksBerita;
    //                 $cmsBerita->domain_id = $d->id;
    //                 $cmsBerita->external_id = $centerBerita->id;
    //                 $cmsBerita->judul = $title;
    //                 $cmsBerita->deskripsi = $desc;
    //                 $cmsBerita->tayang = $tayang;
    //                 $cmsBerita->moderator = $moderator;
    //                 $cmsBerita->by_cms_center = CMSMkksBerita::TRUE;
    //                 $cmsBerita->type = CMSMkksBerita::TYPES[$type];
    //                 $cmsBerita->jadwal_tayang = $jadwal;
    //                 $cmsBerita->status = $status;
    //                 $cmsBerita->save();
    //             }

    //             $blast = new Blast;
    //             $blast->domain_id = $d->id;
    //             $blast->parent_id = $centerBerita->id;
    //             $blast->external_id = $cmsBerita->id ?? null;
    //             $blast->table_source = Blast::BERITA;
    //             $blast->save();
    //         }
    //         $this->code = \Illuminate\Http\Response::HTTP_OK;
    //         $this->status = true;
    //         $this->data = "Berita berhasil disimpan !";
    //         Session::forget('images_ckeditor');
    //         DB::commit();
    //     } catch (\Exception $e) {
    //         $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
    //         $this->status = false;
    //         $this->data = "Berita gagal disimpan !";

    //         if (env('CATCH_DEBUG'))
    //             dd($e->getMessage());
    //         Log::error($e->getMessage());

    //         DB::rollback();
    //     }

    //     return $this->json();
    // }

    public function update(BeritaRequest $request)
    {
        $id = $request->id;
        $domain = $request->domain;
        $type = $request->type;
        $statusKonten = $request->status_konten ?? 1; //0 = draf, 1 = terkirim
        $title = $request->title;
        $desc = $request->deskripsi;
        $jadwalTayang = $request->jadwal_tayang;
        $getHost = request()->getHost();

        DB::beginTransaction();
        try {
            $centerBerita = Berita::find($id);
            $imagePost = $this->iterateImage($desc);
            $this->clearImage($imagePost, $id, (new Berita));
            $oldDomain = Blast::where('parent_id', $id)->get();
            //hapus row di yang mana data tersebut tidak ada di domain yg sebelum nya sudah diblast
            $arrTerubah = array_diff($oldDomain->pluck('domain_id')->toArray(), $request->domain);
            foreach ($arrTerubah as $key => $value) {
                $blast = Blast::where(['domain_id' => $value, 'parent_id' => $id])->first();
                CMSMkksBerita::where([
                    'id' => $blast->external_id,
                    'domain_id' => $value
                ])->delete();

                Blast::where(['domain_id' => $value, 'parent_id' => $id])->delete();
            }

            if ($request->type_domain == '1') {
                // $domain = MDomain::whereId(2)->get(); //ketika test dev
                // $domain = MDomain::all();
                $getMainDomain = MDomain::where('domain', $getHost)->first();
                $domain = AnggotaSekolah::where('domain_id', $getMainDomain->id)->get();
            } else {
                // $domain = MDomain::whereIn('id', $domain)->get();
                $domain = AnggotaSekolah::whereIn('id', $domain)->get();
            }

            $tayang = 1;
            $moderator = CMSMkksBerita::FALSE;
            if ($type == 0) {
                $tayang = 0;
                $moderator = CMSMkksBerita::TRUE;
            }
            $arrImages = Session::get('images_ckeditor');

            $centerBerita = Berita::find($id);
            $centerBerita->anggota_sekolah_id = $request->domain[0];
            $centerBerita->judul = $title;
            $centerBerita->images = !empty($arrImages) ? implode(',', $arrImages) : null;
            $centerBerita->deskripsi = $desc;
            $centerBerita->tayang = $tayang;
            $centerBerita->moderator = $moderator;
            $centerBerita->status_konten = $statusKonten;
            $centerBerita->type = CMSMkksBerita::TYPES[$type];
            $centerBerita->jadwal_tayang = $jadwalTayang;
            $centerBerita->save();

            //update col-col dari domain yg lama
            foreach ($domain as $key => $d) {
                $blast = Blast::where(['parent_id' => $id, 'domain_id' => $d->id])->first();
                // if ($statusKonten != 0) { //jika bukan draf
                    if (!empty($blast)) {
                        $cmsBerita = CMSMkksBerita::find($blast->external_id);

                        if (empty($cmsBerita))
                            $cmsBerita = new CMSMkksBerita;

                        $cmsBerita->domain_id = $d->id;
                        $cmsBerita->judul = $title;
                        $cmsBerita->deskripsi = $desc;
                        $cmsBerita->tayang = $tayang;
                        $cmsBerita->moderator = $moderator;
                        $cmsBerita->by_cms_center = CMSMkksBerita::TRUE;
                        $cmsBerita->type = CMSMkksBerita::TYPES[$type];
                        $cmsBerita->save();
                    }
                // }
            }
            $blast = Blast::where(['parent_id' => $id])->get();

            //insert row baru ke domain yang baru saja dipilih
            $arr = array_values(array_diff($request->domain, $blast->pluck('domain_id')->toArray()));
            foreach ($arr as $key => $v) {
                if ($statusKonten != 0) { //jika bukan draf
                    $cmsBerita = new CMSMkksBerita;
                    $cmsBerita->domain_id = $v;
                    $cmsBerita->external_id = $centerBerita->id;
                    $cmsBerita->judul = $title;
                    $cmsBerita->deskripsi = $desc;
                    $cmsBerita->tayang = $tayang;
                    $cmsBerita->moderator = $moderator;
                    $cmsBerita->by_cms_center = CMSMkksBerita::TRUE;
                    $cmsBerita->type = CMSMkksBerita::TYPES[$type];
                    $cmsBerita->save();
                }

                $blast = new Blast;
                $blast->domain_id = $v;
                $blast->parent_id = $centerBerita->id;
                $blast->external_id = $cmsBerita->id;
                $blast->table_source = Blast::BERITA;
                $blast->save();
            }
            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Berita berhasil dirubah !";
            Session::forget('images_ckeditor');
            DB::commit();
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Berita gagal dirubah !";

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            Log::error($e->getMessage());

            DB::rollback();
        }

        return $this->json();
    }

    /**
     * publish
     *
     * @param  mixed $request
     * @return void
     */
    public function publish(BeritaRequest $request)
    {
        $id = $request->id;
        $centerBerita = Berita::find($id);
        $centerBerita->status_konten = Berita::TRUE;
        $centerBerita->save();

        $blast = Blast::where(['parent_id' => $id])->get();

        DB::beginTransaction();
        try {
            foreach ($blast as $bl) {
                $cmsBerita = new CMSMkksBerita;
                $cmsBerita->domain_id = $bl->domain_id;
                $cmsBerita->external_id = $centerBerita->id;
                $cmsBerita->judul = $centerBerita->judul;
                $cmsBerita->deskripsi = $centerBerita->deskripsi;
                $cmsBerita->tayang = $centerBerita->tayang;
                $cmsBerita->moderator = $centerBerita->moderator;
                $cmsBerita->by_cms_center = CMSMkksBerita::TRUE;
                $cmsBerita->type = $centerBerita->type;
                $cmsBerita->jadwal_tayang = $centerBerita->jadwal_tayang;
                $cmsBerita->status = $centerBerita->status;
                $cmsBerita->save();

                $blastModel = Blast::find($bl->id);
                $blastModel->external_id = $cmsBerita->id;
                $blastModel->save();
            }

            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Berita berhasil dipublish !";
            DB::commit();

        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Berita gagal dipublish !";

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            Log::error($e->getMessage());
            DB::rollBack();
        }

        return $this->json();
    }

    /**
     * moderator
     *
     * @param  mixed $request
     * @return void
     */
    public function moderator(BeritaRequest $request)
    {
        $id = $request->id;
        try {
            $centerBerita = Berita::find($id);

            $moderator = Berita::TRUE;
            if ($centerBerita->moderator == "1")
                $moderator = Berita::FALSE;

            $centerBerita->moderator = $moderator;
            $centerBerita->save();

            $blast = Blast::where(['parent_id' => $id, 'table_source' => (new CMSMkksBerita)->getTable()])->get();

            //rubah di masing2 domain di cms mkks
            foreach ($blast as $key => $v) {
                $cmsBerita = CMSMkksBerita::whereId($v->external_id)
                    ->where([
                        'domain_id' => $v->domain_id
                    ])
                    ->first();
                if (!empty($cmsBerita)) {
                    $cmsBerita->moderator = $moderator;
                    $cmsBerita->save();
                }
            }

            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Berita berhasil dirubah !";
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Berita gagal dirubah !";

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            Log::error($e->getMessage());
        }

        return $this->json();
    }

    /**
     * tayang
     *
     * @param  mixed $request
     * @return void
     */
    public function tayang(BeritaRequest $request)
    {
        $id = $request->id;
        try {
            $centerBerita = Berita::find($id);

            $tayang = Berita::TRUE;
            if ($centerBerita->tayang == "1")
                $tayang = Berita::FALSE;

            $centerBerita->tayang = $tayang;
            $centerBerita->save();

            $blast = Blast::where(['parent_id' => $id, 'table_source' => (new CMSMkksBerita)->getTable()])->get();

            //rubah di masing2 domain di cms mkks
            foreach ($blast as $key => $v) {
                $cmsBerita = CMSMkksBerita::whereId($v->external_id)
                    ->where([
                        'domain_id' => $v->domain_id
                    ])
                    ->first();
                if (!empty($cmsBerita)) {
                    $cmsBerita->tayang = $tayang;
                    $cmsBerita->save();
                }
            }

            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Berita berhasil dirubah !";
        } catch (Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Berita gagal dirubah !";

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            Log::error($e->getMessage());
        }

        return $this->json();
    }

    public function show(BeritaRequest $request)
    {
        $id = $request->id;
        $centerBerita = Berita::with(['blast:id,parent_id,domain_id', 'blast.domain:id,domain'])->find($id);
        $blast = Blast::where(['parent_id' => $id, 'table_source' => Blast::BERITA])->count();
        $domain = MDomain::count();

        $centerBerita->is_all_domain = $blast == $domain;
        $this->code = \Illuminate\Http\Response::HTTP_OK;
        $this->status = true;
        $this->data = $centerBerita;

        return $this->json();
    }

    public function destroy(BeritaRequest $request)
    {
        $id = $request->id;
        DB::beginTransaction();
        try {
            // Hapus di table berita CMS Sub Center
            $centerBerita = Berita::find($id);
            $exp = explode(',', str_replace(['["', '"]'], "", $centerBerita->images));
            $this->clearImage($exp, $id, (new Berita), true);
            $centerBerita->delete();


            $blast = Blast::where(['parent_id' => $id])->get();
            foreach ($blast as $key => $v) {
                CMSMkksBerita::where('id', $v->external_id)->delete();
            }
            Blast::where(['parent_id' => $id])->delete();

            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Berita berhasil dihapus !";
            DB::commit();
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Berita gagal dihapus !";
            DB::rollback();

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            Log::error($e->getMessage());
        }
        return $this->json();
    }
}

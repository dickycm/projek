<?php

namespace App\Http\Controllers\MKKS\Backsite\Konten;

use App\Http\Controllers\Controller;
use App\Http\Requests\BacksiteMkks\Konten\VideoRequest;
use App\Models\CenterMkks\Blast;
use App\Models\CenterMkks\Video;
use App\Models\CMSMkks\AnggotaSekolah;
use App\Models\CMSMkks\MDomain;
use App\Models\CMSMkks\Video as CMSMkksVideo;

use App\Traits\AjaxTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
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
        return view('pages.backsite-mkks.konten.video.index');
    }

    public function datatable(Request $request)
    {
        $model = Video::orderBy('dibuat_tgl', 'desc');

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
               /*  $btn .= '
                        <a class="btn btn-warning btn-edit" id="'. $data->id . '">
                            <i class="fa fa-pencil-alt"></i>
                        </a>
                        <button class="btn btn-primary btn-detail" data-id="'. $data->id . '">
                            <i class="fa fa-eye"></i>
                        </button>
                        <form action="' . route('backsite-mkks.konten.berita.destroy', $data->id) . '" method="POST" style="display:inline-block !important;" class="del-form-'.$data->id.'">
                            <input type="hidden" name="_method" value="delete" />
                            ' . csrf_field() . '
                            <button type="button" class="btn btn-danger btn-del" data-id="'.$data->id.'">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                        <button class="btn btn-info btn-log" data-id="'. $data->id . '">
                            <i class="fa fa-history"></i>
                        </button>
                        '; */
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
    public function store(VideoRequest $request)
    {
        $domain = $request->domain;
        $type = $request->type;
        $statusKonten = $request->status_konten ?? 1; //0 = draf, 1 = terkirim
        $title = $request->title;
        $desc = $request->deskripsi;
        $jadwalTayang = $request->jadwal_tayang;
        // dd($statusKonten, CMSMkksVideo::orderBy('id', 'desc')->first());
        $getHost = request()->getHost();

        DB::beginTransaction();
        try {
            $video = new Video;

            //upload thumbnail
            $imageBase64 = $request->thumbnail;
            $extension = explode('/', explode(':', substr($imageBase64, 0, strpos($imageBase64, ';')))[1])[1];   // .jpg .png .pdf
            $replace = substr($imageBase64, 0, strpos($imageBase64, ',') + 1);
            $image = str_replace($replace, '', $imageBase64);
            $image = str_replace(' ', '+', $image);
            $imageName = 'cover_' . time() . '.' . $extension;
            Storage::disk('thumbnail')->put($imageName, base64_decode($image));
            $video->cover = $imageName;

            // upload video
            $upload_video = $request->video->store('/video', 'public');
            $fixVideo = pathinfo($upload_video)['basename'];
            $video->video = $fixVideo;

            //Set Jadwal Tayang
            $jadwal = \Carbon\Carbon::now()->toDateTimeString();
            if (!empty($jadwalTayang)) {
                $jadwal = $jadwalTayang;
            }

            $tayang = 1;
            $moderator = CMSMkksVideo::FALSE;
            if ($type == 0) {
                $tayang = 0;
                $moderator = CMSMkksVideo::TRUE;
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

            $status = 'approve';
            if ($type == 0)//jika approval maka diset pending ke cms mkks
                $status = 'pending';

            foreach ($domain as $key => $d) {

                $video->anggota_sekolah_id = $d->id;
                $video->judul = $request->title;
                $video->deskripsi = $request->deskripsi;
                $video->status = $statusKonten;
                $video->type =  Video::TYPES[$type];
                $video->tayang = $tayang;
                $video->moderator = $moderator;
                $video->jadwal_tayang = $jadwal;
                $video->save();

                if ($statusKonten != 0) { //jika bukan draf
                    $cmsVideo = new CMSMkksVideo;
                    $cmsVideo->domain_id = $d->id;
                    $cmsVideo->external_id = $video->id;
                    $cmsVideo->judul = $title;
                    $cmsVideo->deskripsi = $desc;
                    $cmsVideo->tayang = $tayang;
                    $cmsVideo->video = $fixVideo;
                    $cmsVideo->cover = $imageName;
                    $cmsVideo->moderator = $moderator;
                    $cmsVideo->by_cms_center = CMSMkksVideo::TRUE;
                    $cmsVideo->type = CMSMkksVideo::TYPES[$type];
                    $cmsVideo->jadwal_tayang = $jadwal;
                    $cmsVideo->status = $status;
                    $cmsVideo->save();
                }

                $blast = new Blast;
                $blast->domain_id = $d->id;
                $blast->parent_id = $video->id;
                $blast->external_id = $cmsVideo->id ?? null;
                $blast->table_source = (new Video)->getTable();
                $blast->save();
            }
            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Video berhasil disimpan !";

            DB::commit();
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Video gagal disimpan !";

            if (env('CATCH_DEBUG'))
                // dd($e->getMessage());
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
    public function show(VideoRequest $request)
    {
        // dd($request->all());
        $id = $request->id;
        $centerVideo = Video::with(['blast:id,parent_id,domain_id', 'blast.domain:id,domain'])->find($id);
        $blast = Blast::where(['parent_id' => $id, 'table_source' => (new Video)->getTable()])->count();
        $domain = MDomain::count();

        $centerVideo->is_all_domain = $blast == $domain;
        $this->code = \Illuminate\Http\Response::HTTP_OK;
        $this->status = true;
        $this->data = $centerVideo;

        return $this->json();
    }

    /**
     * datatableLog
     *
     * @param  mixed $request
     * @return void
     */
    public function datatableLog(VideoRequest $request)
    {
        $id = $request->id;
        $status = CMSMkksVideo::STATUS[$request->type ?? 'pending'];
        // dd(CMSMkksVideo::with('domain')->where(['external_id' => $id, 'video.status' => $request->type])->first()->toArray());
        $blast = CMSMkksVideo::with('domain')->where(['external_id' => $id, 'video.status' => $status])
            ->select('video.*');

        $dTable = DataTables()->of($blast)
            ->addIndexColumn();

        return $dTable->toJson();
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
    public function update(VideoRequest $request)
    {
        // dd($request->all());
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
         /*    $imagePost = $this->iterateImage($desc);
            $this->clearImage($imagePost, $id, (new Video)); */
            $oldDomain = Blast::where('parent_id', $id)->get();
            //hapus row di yang mana data tersebut tidak ada di domain yg sebelum nya sudah diblast
            $arrTerubah = array_diff($oldDomain->pluck('domain_id')->toArray(), $domain);
            foreach ($arrTerubah as $key => $value) {
                $blast = Blast::where(['domain_id' => $value, 'parent_id' => $id])->first();
                CMSMkksVideo::where([
                    'id' => $blast->external_id,
                    'domain_id' => $value
                ])->delete();

                Blast::where(['domain_id' => $value, 'parent_id' => $id])->delete();
            }

            $video = Video::find($id);

            if (is_file(storage_path("app/public/cover/" . $video->cover)))
                Storage::disk('public')->delete("cover/$video->cover");

            //upload thumbnail
            $imageBase64 = $request->thumbnail;
            $extension = explode('/', explode(':', substr($imageBase64, 0, strpos($imageBase64, ';')))[1])[1];   // .jpg .png .pdf
            $replace = substr($imageBase64, 0, strpos($imageBase64, ',') + 1);
            $image = str_replace($replace, '', $imageBase64);
            $image = str_replace(' ', '+', $image);
            $imageName = 'cover_' . time() . '.' . $extension;
            Storage::disk('thumbnail')->put($imageName, base64_decode($image));
            $video->cover = $imageName;

            // upload video
            $fixVideo = $video->video;
            if ($request->hasFile('video')) {
                if (is_file(storage_path("app/public/video/" . $video->video)))
                    Storage::disk('public')->delete("video/$video->video");
                $uploadVideo = $request->video->store('/video', 'public');
                $fixVideo = pathinfo($uploadVideo)['basename'];
                $video->video = $fixVideo;
            }

            //Set Jadwal Tayang
            $jadwal = \Carbon\Carbon::now()->toDateTimeString();
            if (!empty($jadwalTayang)) {
                $jadwal = $jadwalTayang;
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
            $moderator = CMSMkksVideo::FALSE;
            if ($type == 0) {
                $tayang = 0;
                $moderator = CMSMkksVideo::TRUE;
            }

            $status = 'approve';
            if ($type == 0)//jika approval maka diset pending ke cms mkks
                $status = 'pending';

            $video->judul = $request->title;
            $video->deskripsi = $request->deskripsi;
            $video->status_konten = $statusKonten;
            $video->type =  Video::TYPES[$type];
            $video->tayang = $tayang;
            $video->moderator = $moderator;
            $video->jadwal_tayang = $jadwal;
            $video->save();

            //update col-col dari domain yg lama
            foreach ($domain as $key => $d) {
                $blast = Blast::where(['parent_id' => $id, 'domain_id' => $d->id])->first();
                // if ($statusKonten != 0) { //jika bukan draf
                    if (!empty($blast)) {
                        $cmsVideo = CMSMkksVideo::find($blast->external_id);

                        if (empty($cmsVideo))
                            $cmsVideo = new CMSMkksVideo;

                        $cmsVideo->domain_id = $d->id;
                        $cmsVideo->judul = $title;
                        $cmsVideo->deskripsi = $desc;
                        $cmsVideo->tayang = $tayang;
                        $cmsVideo->moderator = $moderator;
                        $cmsVideo->by_cms_center = CMSMkksVideo::TRUE;
                        $cmsVideo->type = CMSMkksVideo::TYPES[$type];
                        $cmsVideo->save();
                    }
                // }
            }
            $blast = Blast::where(['parent_id' => $id])->get();

            //insert row baru ke domain yang baru saja dipilih
            $arr = array_values(array_diff($request->domain, $blast->pluck('domain_id')->toArray()));
            foreach ($arr as $key => $v) {
                if ($statusKonten != 0) { //jika bukan draf
                    $cmsVideo = new CMSMkksVideo;
                    $cmsVideo->domain_id = $v;
                    $cmsVideo->external_id = $video->id;
                    $cmsVideo->judul = $title;
                    $cmsVideo->deskripsi = $desc;
                    $cmsVideo->tayang = $tayang;
                    $cmsVideo->video = $fixVideo;
                    $cmsVideo->cover = $imageName;
                    $cmsVideo->moderator = $moderator;
                    $cmsVideo->by_cms_center = CMSMkksVideo::TRUE;
                    $cmsVideo->type = CMSMkksVideo::TYPES[$type];
                    $cmsVideo->jadwal_tayang = $jadwal;
                    $cmsVideo->status = $status;
                    $cmsVideo->save();
                }

                $blast = new Blast;
                $blast->domain_id = $v;
                $blast->parent_id = $video->id;
                $blast->external_id = $cmsVideo->id;
                $blast->table_source = (new Video)->getTable();
                $blast->save();
            }
            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Video berhasil dirubah !";
            DB::commit();
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Video gagal dirubah !";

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
    public function moderator(VideoRequest $request)
    {
        $id = $request->id;
        try {
            $centerVideo = Video::find($id);

            $moderator = Video::TRUE;
            if ($centerVideo->moderator == "1")
                $moderator = Video::FALSE;

            $centerVideo->moderator = $moderator;
            $centerVideo->save();

            $blast = Blast::where(['parent_id' => $id, 'table_source' => (new CMSMkksVideo)->getTable()])->get();

            //rubah di masing2 domain di cms mkks
            foreach ($blast as $key => $v) {
                $cmsVideo = CMSMkksVideo::whereId($v->external_id)
                    ->where([
                        'domain_id' => $v->domain_id
                    ])
                    ->first();
                if (!empty($cmsVideo)) {
                    $cmsVideo->moderator = $moderator;
                    $cmsVideo->save();
                }
            }

            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Video berhasil dirubah !";
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Video gagal dirubah !";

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
    public function tayang(VideoRequest $request)
    {
        $id = $request->id;
        try {
            $centerVideo = Video::find($id);

            $tayang = Video::TRUE;
            if ($centerVideo->tayang == "1")
                $tayang = Video::FALSE;

            $centerVideo->tayang = $tayang;
            $centerVideo->save();

            $blast = Blast::where(['parent_id' => $id, 'table_source' => (new CMSMkksVideo)->getTable()])->get();
            //rubah di masing2 domain di cms mkks
            foreach ($blast as $key => $v) {
                $cmsVideo = CMSMkksVideo::whereId($v->external_id)
                    ->where([
                        'domain_id' => $v->domain_id
                    ])
                    ->first();
                if (!empty($cmsVideo)) {
                    $cmsVideo->tayang = $tayang;
                    $cmsVideo->save();
                }
            }

            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Video berhasil dirubah !";
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Video gagal dirubah !";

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
    public function publish(VideoRequest $request)
    {
        $id = $request->id;
        $centerVideo = Video::find($id);
        $centerVideo->status_konten = Video::TRUE;
        $centerVideo->save();

        $blast = Blast::where(['parent_id' => $id])->get();

        DB::beginTransaction();
        try {
            foreach ($blast as $bl) {
                $cmsVideo = new CMSMkksVideo;
                $cmsVideo->domain_id = $bl->domain_id;
                $cmsVideo->external_id = $centerVideo->id;
                $cmsVideo->judul = $centerVideo->judul;
                $cmsVideo->deskripsi = $centerVideo->deskripsi;
                $cmsVideo->tayang = $centerVideo->tayang;
                $cmsVideo->moderator = $centerVideo->moderator;
                $cmsVideo->by_cms_center = CMSMkksVideo::TRUE;
                $cmsVideo->type = $centerVideo->type;
                $cmsVideo->jadwal_tayang = $centerVideo->jadwal_tayang;
                $cmsVideo->status = $centerVideo->status;
                $cmsVideo->save();

                $blastModel = Blast::find($bl->id);
                $blastModel->external_id = $cmsVideo->id;
                $blastModel->save();
            }

            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Video berhasil dipublish !";
            DB::commit();

        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Video gagal dipublish !";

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
    public function destroy(VideoRequest $request)
    {
        $id = $request->id;
        try {
            $centerVideo = Video::find($id);
            // $exp = explode(',', str_replace(['["', '"]'], "", $centerVideo->images));
            if (is_file(storage_path("app/public/cover/$centerVideo->cover")))
                Storage::disk('public')->delete("cover/$centerVideo->cover");

            if (is_file(storage_path("app/public/video/$centerVideo->video")))
                Storage::disk('public')->delete("video/$centerVideo->video");

            $centerVideo->delete();
            $blast = Blast::where(['parent_id' => $id])->get();

            foreach ($blast as $key => $v) {
                CMSMkksVideo::where(['id' => $v->external_id, 'domain_id' => $v->domain_id])->delete();
            }

            $modelBlast = Blast::where(['parent_id' => $id])->delete();
            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Video berhasil dihapus !";
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Video gagal dihapus !";

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            \Log::error($e->getMessage());
        }
        return $this->json();
    }
}

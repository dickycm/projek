<?php

namespace App\Http\Controllers\MKKS\Backsite\Konten;

use App\Http\Controllers\Controller;
use App\Http\Requests\BacksiteMkks\Konten\VideoRequest;
use App\Models\CenterMkks\Blast;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Traits\AjaxTrait;
use Illuminate\Support\Facades\Auth;

use App\Models\CenterMkks\Video;
use App\Models\CMSMkks\MDomain;
use App\Models\CMSMkks\Video as CMSMkksVideo;
use Illuminate\Support\Facades\DB;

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
                $btn .= '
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
                        ';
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
                $domain = MDomain::whereId(2)->get(); //ketika test dev
                // $domain = MDomain::all();
            } else {
                $domain = MDomain::whereIn('id', $domain)->get();
            }

            $video->judul = $request->title;
            $video->deskripsi = $request->deskripsi;
            $video->status_konten = 2;
            $video->dibuat_oleh = Auth::user()->id;
            $video->dibuat_tgl = date('d-m-Y H:i:s');
            $video->type =  Video::TYPES[$type];
            $video->diubah_tgl = null;
            $video->diubah_oleh = null;
            $video->tayang = 1;
            $video->moderator = 1;
            $video->jadwal_tayang = $jadwal;
            $video->save();

            foreach ($domain as $key => $d) {

                if ($statusKonten != 0) { //jika bukan draf
                    $cmsVideo = new CMSMkksVideo;
                    $cmsVideo->domain_id = $d->id;
                    $cmsVideo->judul = $title;
                    $cmsVideo->deskripsi = $desc;
                    $cmsVideo->tayang = $tayang;
                    $cmsVideo->video = $fixVideo;
                    $cmsVideo->cover = $imageName;
                    $cmsVideo->moderator = $moderator;
                    $cmsVideo->by_cms_center = CMSMkksVideo::TRUE;
                    $cmsVideo->type = CMSMkksVideo::TYPES[$type];
                    $cmsVideo->jadwal_tayang = $jadwal;
                    $cmsVideo->save();

                    $blast = new Blast;
                    $blast->domain_id = $d->id;
                    $blast->parent_id = $video->id;
                    $blast->external_id = $cmsVideo->id;
                    $blast->table_source = (new Video)->getTable();
                    $blast->save();
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Berita gagal disimpan !";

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
    public function show(VideoRequest $request)
    {
        // dd($request->all());
        $id = $request->id;
        $centerBerita = Video::with(['blast:id,parent_id,domain_id', 'blast.domain:id,domain'])->find($id);
        $blast = Blast::where(['parent_id' => $id, 'table_source' => (new Video)->getTable()])->count();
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
    public function update(VideoRequest $request)
    {
        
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

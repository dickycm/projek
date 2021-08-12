<?php

namespace App\Http\Controllers\MKKS\Backsite\Konten;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Content\Galeri;
use Carbon\Carbon;
use Ixudra\Curl\Facades\Curl;
use App\Traits\AjaxTrait;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\BacksiteMkks\Konten\GaleriRequest;
use App\Models\Report\Mdomain;
use App\Models\CenterMkks\Blast;
use App\Models\CenterMkks\GaleriDetail;
use App\Models\CenterMkks\GaleriAlbum;
use App\Models\CMSMkks\GaleriAlbum as CMSMkksGaleriAlbum;
use App\Models\CMSMkks\GaleriDetail as CMSMkksGaleriDetail;
use App\Models\CMSMkks\MDomain as CMSMkksMDomain;

use DataTables;
use Validator;
use Auth;
use Helper;

class GaleriController extends Controller
{
    use AjaxTrait;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.backsite-mkks.konten.galeri.index');
    }

    public function datatable() {
        $galeri = GaleriAlbum::with(['galeriDetail' => function ($query) {
                $query->select('id', 'galeri_album_id', 'gambar')
                    ->where([
                        'tayang' => 1,
                        'cover' => 1
                    ]);
            }])
            ->orderBy('dibuat_tgl', 'desc')
            ->get();

        return DataTables::of($galeri)->addIndexColumn()
            ->editColumn('status_konten', function ($data) {
                return GaleriAlbum::STATUS_KONTEN[$data->status_konten];
            })
            ->make(true);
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
    // kirim ke draft
    public function store(GaleriRequest $request)
    {
        $jadwalTayang = $request->jadwal_tayang;
        $judul = $request->judul;
        $deskripsi = $request->deskripsi;
        $moderator = $request->moderator;
        $tayang = $request->tayang;
        $domain = $request->domain;
        $custom_domain = $request->custom_domain;
        $statusKonten = $request->status_konten;
        $type = $request->type;
        $jadwalTayang = $request->jadwal_tayang;

        if (empty($jadwalTayang)) 
            $jadwalTayang = Carbon::now();

        DB::beginTransaction();
        try {
            $centerAlbum = new GaleriAlbum;
            $centerAlbum->judul = $judul;
            $centerAlbum->deskripsi = $deskripsi;
            $centerAlbum->dibuat_oleh = Auth::user()->id;
            $centerAlbum->tayang = $tayang;
            $centerAlbum->moderator = 1;
            $centerAlbum->status_konten = $statusKonten;
            $centerAlbum->type = $type;
            $centerAlbum->jadwal_tayang = $jadwalTayang;
            $centerAlbum->save();

            foreach ($request->foto as $key => $value) {
                $gambar = $value['file']->store('/galery-mkks', 'public');
                $cover = 0;
                if ($key == $request->cover) 
                    $cover = 1;

                $centerFoto = new GaleriDetail;
                $centerFoto->judul = $value['judul'];
                $centerFoto->galeri_album_id = $centerAlbum->id;
                $centerFoto->deskripsi = $value['deskripsi'];
                // $centerFoto->moderator = $value['moderator'] ?? null;
                $centerFoto->gambar = pathinfo($gambar)['basename'];
                $centerFoto->cover = $cover;
                $centerFoto->tayang = 1;
                $centerFoto->dibuat_oleh = Auth::user()->id;
                $centerFoto->save();
            }

            $fotoAll = GaleriDetail::where('galeri_album_id', $centerAlbum->id)
                ->get();

            if ($custom_domain == "1") {
                $domain = CMSMkksMDomain::whereIn('id', $domain)->get();
            } else {
                $domain = CMSMkksMDomain::all();
            }

            foreach ($domain as $key => $d) {
                if ($statusKonten != 0) { //jika bukan draf
                    $cmsAlbum = new CMSMkksGaleriAlbum;
                    $cmsAlbum->domain_id = $d->id;
                    $cmsAlbum->judul = $centerAlbum->judul;
                    $cmsAlbum->deskripsi = $centerAlbum->deskripsi;
                    $cmsAlbum->tayang = $tayang;
                    $cmsAlbum->moderator = 1;
                    $cmsAlbum->by_cms_center = CMSMkksGaleriAlbum::TRUE;
                    $cmsAlbum->type = $type;
                    $cmsAlbum->save();

                    $blast = new Blast;
                    $blast->domain_id = $d->id;
                    $blast->parent_id = $centerAlbum->id;
                    $blast->external_id = $cmsAlbum->id;
                    $blast->table_source = Blast::GALERI_ALBUM;
                    $blast->save();

                    foreach($fotoAll as $index => $item) {
                        $cmsFoto = new CMSMkksGaleriDetail;
                        $cmsFoto->domain_id = $d->id;
                        $cmsFoto->galeri_album_id = $cmsAlbum->id;
                        $cmsFoto->judul = $item->judul;
                        $cmsFoto->deskripsi = $item->deskripsi;
                        $cmsFoto->tayang = $item->tayang;
                        $cmsFoto->gambar = $item->gambar;
                        // $cmsFoto->moderator = $item->moderator;
                        $cmsFoto->by_cms_center = CMSMkksGaleriDetail::TRUE;
                        $cmsFoto->type = $type;
                        $cmsFoto->save();
    
                        $blast = new Blast;
                        $blast->domain_id = $d->id;
                        $blast->parent_id = $item->id;
                        $blast->external_id = $cmsFoto->id;
                        $blast->table_source = Blast::GALERI_DETAIL;
                        $blast->save();
                    }
                }
            }

            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Galeri berhasil disimpan !";

            DB::commit();
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Galeri gagal disimpan !";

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
    public function show($slug)
    {
        $galeri = GaleriAlbum::where('slug', $slug)->firstOrFail();
        return view('pages.backsite-mkks.konten.galeri.show', compact('galeri'));
    }
    
    public function datatableDetail($slug) {
        $galeri = GaleriAlbum::where('slug', $slug)->first();
        $data = GaleriDetail::where('galeri_album_id', $galeri->id)->orderBy('dibuat_tgl', 'desc')->get();

        return DataTables::of($data)
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $galery = GaleriAlbum::findOrFail($id);

        return response()->json([
            'status' => TRUE,
            'data' => $galery
        ], 200);
    }

    public function editDetail($id)
    {
        $galery = GaleriDetail::findOrFail($id);

        return response()->json([
            'status' => TRUE,
            'data' => $galery
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(GaleriRequest $request)
    {
        $id = $request->id;
        $judul = $request->judul;
        $deskripsi = $request->deskripsi;
        DB::beginTransaction();
        try {
            $centerAlbum = GaleriAlbum::findOrFail($id);
            $centerAlbum->judul = $judul;
            $centerAlbum->deskripsi = $deskripsi;
            $centerAlbum->save();

            $blast = Blast::where(['parent_id' => $id, 'table_source' => (new CMSMkksGaleriAlbum)->getTable()])
                ->get();

            $ex = [];
            foreach ($blast as $key => $value) {
                array_push($ex, $value->external_id);
            }
            $cmsAlbum = CMSMkksGaleriAlbum::whereIn('id', $ex)->update([
                'judul' => $judul,
                'deskripsi' => $deskripsi,
            ]);

            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Galeri berhasil dirubah !";

            DB::commit();
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Galeri gagal dirubah !";

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            \Log::error($e->getMessage());

            DB::rollback();
        }

        return $this->json();
    }

    public function updateDetail(GaleriRequest $request)
    {
        $id = $request->id;
        $judul = $request->judul;
        $deskripsi = $request->deskripsi;
        DB::beginTransaction();

        try {
            $centerDetail = GaleriDetail::findOrFail($id);
            $centerDetail->judul = $judul;
            $centerDetail->deskripsi = $deskripsi;
            $centerDetail->save();

            $blast = Blast::where(['parent_id' => $id, 'table_source' => (new CMSMkksGaleriDetail)->getTable()])
                ->get();

            $ex = [];
            foreach ($blast as $key => $value) {
                array_push($ex, $value->external_id);
            }
            $cmsAlbum = CMSMkksGaleriDetail::whereIn('id', $ex)->update([
                'judul' => $judul,
                'deskripsi' => $deskripsi,
            ]);

            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Galeri berhasil dirubah !";

            DB::commit();
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Galeri gagal dirubah !";

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            \Log::error($e->getMessage());

            DB::rollback();
        }

        return $this->json();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(GaleriRequest $request)
    {
        try {
            $album = GaleriAlbum::with('galeriDetail')->findOrFail($request->id);
            $blast = Blast::where(['parent_id' => $request->id, 'table_source' => (new CMSMkksGaleriAlbum)->getTable()]);
            
            foreach ($album->galeriDetail as $key => $value) {
                \File::delete("storage/galery-mkks/" . $value['gambar']);
            }

            //delete Konten CMS Mkks
            foreach ($blast->get() as $key => $d) {
                $cmsAlbum = CMSMkksGaleriAlbum::find($d->external_id);
                $cmsDetail = CMSMkksGaleriDetail::where('galeri_album_id', $cmsAlbum->id);
                foreach ($cmsDetail->get() as $index => $row) {
                    Blast::where(['external_id' => $row->id, 'table_source' => (new CMSMkksGaleriDetail)->getTable()])->delete();
                }
                $cmsDetail->delete();
                $cmsAlbum->delete();
            }
            
            GaleriDetail::where('galeri_album_id', $album->id)->delete();
            $album->delete();
            $blast->delete();

            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Galeri berhasil dihapus !";
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Galeri gagal dihapus !";

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            \Log::error($e->getMessage());
        }
        return $this->json();
    }

    public function destroyDetail(GaleriRequest $request)
    {
        try {
            $id = $request->id;
            $gambar = GaleriDetail::findOrFail($id);
            
            //cek cover
            $cover = false;
            if ($gambar->cover == 1)
                $cover = true;

            // cek lebih dari 1
            $countGambar = GaleriDetail::where('galeri_album_id', $gambar->galeri_album_id)
                ->get()->count();

            if ($countGambar > 1 && $cover == false) {
                $blast = Blast::where(['parent_id' => $id, 'table_source' => (new CMSMkksGaleriDetail)->getTable()]);
                    
                \File::delete("storage/galery-mkks/" . $gambar->gambar);
    
                foreach ($blast->get() as $key => $d) {
                    $cmsGambar = CMSMkksGaleriDetail::find($d->external_id)->delete();
                }
    
                $gambar->delete();
                $blast->delete();
    
                $this->code = \Illuminate\Http\Response::HTTP_OK;
                $this->status = true;
                $this->data = "Gambar berhasil dihapus !";
            } else {
                $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
                $this->status = false;
                $this->data = "Gambar Album tidak boleh kurang dari 1 !";
                if ($cover == true)
                    $this->data = "Tidak boleh menghapus cover silahkan ganti cover ke gambar lain !";
            }
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Gambar gagal dihapus !";

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            \Log::error($e->getMessage());
        }
        return $this->json();
    }

    //update Moderator
    public function moderator(GaleriRequest $request)
    {
        $id = $request->id;
        try {
            $centerGaleriAlbum = GaleriAlbum::find($id);

            $moderator = GaleriAlbum::TRUE;
            if ($centerGaleriAlbum->moderator == "1")
                $moderator = GaleriAlbum::FALSE;

            $centerGaleriAlbum->moderator = $moderator;
            $centerGaleriAlbum->save();

            $blast = Blast::where(['parent_id' => $id, 'table_source' => (new CMSMkksGaleriAlbum)->getTable()])
                ->get();
            
            //rubah di masing2 domain di cms mkks
            foreach ($blast as $key => $v) {
                $cmsGaleriAlbum = CMSMkksGaleriAlbum::whereId($v->external_id)
                    ->where([
                        'domain_id' => $v->domain_id
                    ])
                    ->first();
                if (!empty($cmsGaleriAlbum)) {
                    $cmsGaleriAlbum->moderator = $moderator;
                    $cmsGaleriAlbum->save();
                }
            }

            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Galeri berhasil dirubah !";
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Galeri gagal dirubah !";

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            \Log::error($e->getMessage());
        }

        return $this->json();
    }

    //langsung kirim
    public function kirim_form(Request $request)
    {
        // return $request->all();
        $validator = Validator::make($request->all(), [
            'judul' => 'required',
            'deskripsi' => 'required',
            'foto.*.judul' => 'required',
            'foto.*.deskripsi' => 'required',
            'foto.*.file' => 'required|mimes:jpeg,jpg,gif,bmp,png',
            'cover' => 'required'
        ], [
            'required' => 'Form :attribute wajib diisi'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => FALSE,
                'message' => $validator->errors()->all()
            ], 200);
        }

        if ($request->jadwal_tayang == "") {
            $request->jadwal_tayang = Carbon::now();
        }


        $album = new Galeri;
        $album->judul = $request->judul;
        $album->deskripsi = $request->deskripsi;
        $album->status_konten = 2;
        $album->type = $request->type;
        $album->jadwal_tayang = $request->jadwal_tayang;
        $album->dibuat_oleh = Auth::user()->id;
        if ($request->domain == "") {
            $album->status = 1;
        } else {
            $album->status = 0;
        }
        $album->save();

        // simpan foto
        // $simpan_foto = [];
        // $simpan_foto['id_foreign_galeri_sekolah'] = $album->id;
        foreach ($request->foto as $key => $value) {
            if ($key == $request->cover) {
                $cover = 1;
            } else {
                $cover = 0;
            }
            // $cover = !empty($value['cover']) ? 1 : 0;

            $foto = new GaleriDetail;
            $foto->judul = $value['judul'];
            $foto->konten_galeri_album_id = $album->id;
            $foto->deskripsi = $value['deskripsi'];
            $gambar = $value['file']->store('/galery', 'public');
            $foto->gambar = pathinfo($gambar)['basename'];
            $foto->tayang = 1;
            $foto->cover = 1;
            $foto->dibuat_oleh = 1;
            $foto->save();

            // log konten
            // event(new \App\Events\LogKonten\RecordLog($foto->id));

            // // simpan news
            // $simpan_news['id_galeri_detail_sekolah'][] = $foto->id;
            // $simpan_news['judul'][] = $foto->judul;
            // $simpan_news['keterangan'][] = $foto->deskripsi;
            // $simpan_news['foto'][] = $foto->gambar;
            // $simpan_news['cover'][] = $foto->cover;
        }

        if ($request->domain) {
          
            Helper::blas($request->domain,$album->id,1);

        }
        // kirim ke news
        // event(new \App\Events\Galeri\GaleriDetailCreated($simpan_news));

        return response()->json([
            'status' => TRUE,
            'message' => 'Album successfully sent'
        ], 200);
    }

    //data api domain
    public function domain(Request $request)
    {
        $domains = MDomain::select('id AS id', 'domain AS text')->get();

        return response()->json(['data' => $domains]);
    }

    //kirim pada option send
    public function kirim_langsung(Request $request)
    {
        $album = Galeri::findOrFail($request->id);
        $album->status_konten = 2;
        $album->save();

        foreach ($album->foto as $key => $value) {
            $foto = GaleriDetail::findOrFail($value['id']);
            $foto->tayang = 1;
            $foto->save();
        }
        return response()->json([
            'status' => TRUE,
            'message' => 'Album successfully send'
        ], 200);
    }
}

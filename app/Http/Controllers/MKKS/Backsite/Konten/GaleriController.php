<?php

namespace App\Http\Controllers\MKKS\Backsite\Konten;

use App\Http\Controllers\Controller;
use App\Http\Requests\BacksiteMkks\Konten\GaleriRequest;
use App\Models\CenterMkks\Blast;
use App\Models\CenterMkks\GaleriAlbum;
use App\Models\CenterMkks\GaleriDetail;
use App\Models\CMSMkks\AnggotaSekolah;
use App\Models\CMSMkks\GaleriAlbum as CMSMkksGaleriAlbum;

use App\Models\CMSMkks\GaleriDetail as CMSMkksGaleriDetail;
use App\Models\CMSMkks\MDomain as CMSMkksMDomain;
use App\Models\Content\Galeri;
use App\Models\Report\Mdomain;
use App\Traits\AjaxTrait;
use Auth;
use Carbon\Carbon;
use Helper;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Ixudra\Curl\Facades\Curl;
use Validator;
use Yajra\DataTables\Facades\DataTables;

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
            ->orderBy('dibuat_tgl', 'desc');

        return DataTables::of($galeri)
            // ->editColumn('status_konten', function ($data) {
            //     return GaleriAlbum::STATUS_KONTEN[$data->status];
            // })
            ->make(true);
    }

    public function datatableLog(GaleriRequest $request)
    {
        $id = $request->id;
        $status = CMSMkksGaleriAlbum::STATUS[$request->type ?? 'pending'];
        $blast = CMSMkksGaleriAlbum::with('domain')->where(['external_id' => $id, 'galeri_album.status' => $status])
            ->select('galeri_album.*')
            ->get();

        return DataTables::of($blast)
            ->addIndexColumn()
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
        $domain = $request->domain;
        $custom_domain = $request->custom_domain;
        $statusKonten = $request->status_konten;
        $type = $request->type;
        $jadwalTayang = $request->jadwal_tayang;
        $getHost = request()->getHost();

        if (empty($jadwalTayang))
            $jadwalTayang = Carbon::now();

        $status = 'approve';
        if ($type == 0) //jika approval maka diset pending ke cms mkks
            $status = 'pending';


        DB::beginTransaction();
        try {
            $centerAlbum = new GaleriAlbum;
            $centerAlbum->anggota_sekolah_id = $request->domain[0];
            $centerAlbum->judul = $judul;
            $centerAlbum->deskripsi = $deskripsi;
            $centerAlbum->dibuat_oleh = Auth::user()->id;
            $centerAlbum->tayang = 1;
            $centerAlbum->moderator = 1;
            $centerAlbum->status = $statusKonten;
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
                // $domain = CMSMkksMDomain::whereIn('id', $domain)->get();
                $domain = AnggotaSekolah::whereIn('id', $domain)->get();
            } else {
                // $domain = CMSMkksMDomain::all();
                $getMainDomain = MDomain::where('domain', $getHost)->first();
                $domain = AnggotaSekolah::where('domain_id', $getMainDomain->id)->get();
            }

            foreach ($domain as $key => $d) {
                if ($statusKonten != 0) { //jika bukan draf
                    $cmsAlbum = new CMSMkksGaleriAlbum;
                    $cmsAlbum->domain_id = $d->id;
                    $cmsAlbum->judul = $centerAlbum->judul;
                    $cmsAlbum->deskripsi = $centerAlbum->deskripsi;
                    $cmsAlbum->external_id = $centerAlbum->id;
                    $cmsAlbum->tayang = 1;
                    $cmsAlbum->moderator = 1;
                    $cmsAlbum->by_cms_center = CMSMkksGaleriAlbum::TRUE;
                    $cmsAlbum->type = $type;
                    $cmsAlbum->status = $status;
                    $cmsAlbum->save();
                }

                $blastAlbum = new Blast;
                $blastAlbum->domain_id = $d->id;
                $blastAlbum->parent_id = $centerAlbum->id;
                $blastAlbum->external_id = $cmsAlbum->id ?? null;
                $blastAlbum->table_source = Blast::GALERI_ALBUM;
                $blastAlbum->save();

                foreach($fotoAll as $index => $item) {
                    if ($statusKonten != 0) { //jika bukan draf
                        $cmsFoto = new CMSMkksGaleriDetail;
                        $cmsFoto->domain_id = $d->id;
                        $cmsFoto->galeri_album_id = $cmsAlbum->id;
                        $cmsFoto->external_id = $item->id;
                        $cmsFoto->judul = $item->judul;
                        $cmsFoto->deskripsi = $item->deskripsi;
                        $cmsFoto->tayang = $item->tayang;
                        $cmsFoto->gambar = $item->gambar;
                        // $cmsFoto->moderator = $item->moderator;
                        $cmsFoto->by_cms_center = CMSMkksGaleriDetail::TRUE;
                        $cmsFoto->type = $type;
                        $cmsFoto->save();
                    }

                    $blastFoto = new Blast;
                    $blastFoto->domain_id = $d->id;
                    $blastFoto->parent_id = $item->id;
                    $blastFoto->external_id = $cmsFoto->id ?? null;
                    $blastFoto->table_source = Blast::GALERI_DETAIL;
                    $blastFoto->save();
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

    public function publish(GaleriRequest $request)
    {
        $id = $request->id;
        $centerAlbum = GaleriAlbum::find($id);

        DB::beginTransaction();
        try {
            if ($centerAlbum->status_konten == GaleriAlbum::TRUE) {
                $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
                $this->status = false;
                $this->data = "Galeri sebelumnya sudah terpublish !";
            } else {
                // Album Blast
                $centerAlbum->status_konten = GaleriAlbum::TRUE;
                $centerAlbum->save();
                $blastA = Blast::where(['parent_id' => $id, 'table_source' => (new CMSMkksGaleriAlbum)->getTable()])->get();
                foreach ($blastA as $bl) {
                    $cmsAlbum = new CMSMkksGaleriAlbum;
                    $cmsAlbum->domain_id = $bl->domain_id;
                    $cmsAlbum->judul = $centerAlbum->judul;
                    $cmsAlbum->deskripsi = $centerAlbum->deskripsi;
                    $cmsAlbum->external_id = $centerAlbum->id;
                    $cmsAlbum->tayang = $centerAlbum->tayang;
                    $cmsAlbum->moderator = $centerAlbum->moderator;
                    $cmsAlbum->by_cms_center = CMSMkksGaleriAlbum::TRUE;
                    $cmsAlbum->type = $centerAlbum->type;
                    $cmsAlbum->status = $centerAlbum->status;
                    $cmsAlbum->save();

                    $blastAlbum = Blast::find($bl->id);
                    $blastAlbum->external_id = $cmsAlbum->id;
                    $blastAlbum->save();

                    // Detail Blast
                    $foto = GaleriDetail::where('galeri_album_id', $id)->get();
                    $fotoAll = [];
                    foreach ($foto as $index => $row) {
                        array_push($fotoAll, $row->id);
                    }
                    $blastB = Blast::where([
                            'table_source' => (new CMSMkksGaleriDetail)->getTable(),
                            'domain_id' => $bl->domain_id
                        ])
                        ->whereIn('parent_id', $fotoAll)
                        ->get();

                    foreach ($blastB as $item) {
                        $centerFoto = GaleriDetail::find($item->parent_id);

                        $cmsFoto = new CMSMkksGaleriDetail;
                        $cmsFoto->domain_id = $item->domain_id;
                        $cmsFoto->galeri_album_id = $cmsAlbum->id;
                        $cmsFoto->external_id = $centerFoto->id;
                        $cmsFoto->judul = $centerFoto->judul;
                        $cmsFoto->deskripsi = $centerFoto->deskripsi;
                        $cmsFoto->tayang = $centerFoto->tayang;
                        $cmsFoto->gambar = $centerFoto->gambar;
                        // $cmsFoto->moderator = $item->moderator;
                        $cmsFoto->by_cms_center = CMSMkksGaleriDetail::TRUE;
                        $cmsFoto->type = $centerFoto->type;
                        $cmsFoto->save();

                        $blastFoto = Blast::find($bl->id);
                        $blastFoto->external_id = $cmsFoto->id;
                        $blastFoto->save();
                    }
                }

                $this->code = \Illuminate\Http\Response::HTTP_OK;
                $this->status = true;
                $this->data = "Galeri berhasil dipublish !";
                DB::commit();
            }
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Galeri gagal dipublish !";

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            \Log::error($e->getMessage());
            DB::rollBack();
        }

        return $this->json();
    }

    public function storeDetail(GaleriRequest $request)
    {
        // cek album
        $id = $request->id_galeri;

        DB::beginTransaction();
        try {
            $album = GaleriAlbum::where(['id' => $id])->first();
            $blast = Blast::where(['parent_id' => $album->id, 'table_source' => (new CMSMkksGaleriAlbum)->getTable()])
                ->get();

            // simpan ke news
            foreach ($request->foto as $key => $value) {
                $gambar = $value['file']->store('/galery-mkks', 'public');

                $foto = new GaleriDetail;
                $foto->galeri_album_id = $album->id;
                $foto->judul = $value['judul'];
                $foto->deskripsi = $value['deskripsi'];
                $foto->gambar = pathinfo($gambar)['basename'];
                $foto->cover = 0;
                $foto->tayang = 1;
                // $foto->type = $album->type;
                $foto->dibuat_oleh = 1;
                $foto->save();

                foreach ($blast as $index => $row) {
                    if ($album->status_konten != 0) {
                        $cmsFoto = new CMSMkksGaleriDetail;
                        $cmsFoto->domain_id = $row->domain_id;
                        $cmsFoto->galeri_album_id = $row->external_id;
                        $cmsFoto->judul = $value['judul'];
                        $cmsFoto->deskripsi = $value['deskripsi'];
                        $cmsFoto->gambar = pathinfo($gambar)['basename'];
                        $cmsFoto->cover = 0;
                        $cmsFoto->tayang = 1;
                        $cmsFoto->by_cms_center = CMSMkksGaleriDetail::TRUE;
                        // $cmsFoto->type = $album->type;
                        $cmsFoto->dibuat_oleh = 1;
                        $cmsFoto->save();
                    }

                    $blast = new Blast;
                    $blast->domain_id = $row->id;
                    $blast->parent_id = $foto->id;
                    $blast->external_id = $cmsFoto->id ?? null;
                    $blast->table_source = Blast::GALERI_DETAIL;
                    $blast->save();
                }
            }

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
                if (!empty($cmsAlbum)) {
                    $cmsDetail = CMSMkksGaleriDetail::where('galeri_album_id', $cmsAlbum->id);
                    foreach ($cmsDetail->get() as $index => $row) {
                        Blast::where(['external_id' => $row->id, 'table_source' => (new CMSMkksGaleriDetail)->getTable()])->delete();
                    }
                    $cmsDetail->delete();
                    $cmsAlbum->delete();
                }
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
        DB::beginTransaction();
        try {
            $id = $request->id;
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

    public function tayang(GaleriRequest $request){
        $id = $request->id;
        $type = $request->type;

        DB::beginTransaction();
        try {
            // tayang album dan tayang detail
            if ($type == 'album') {
                $foto = GaleriAlbum::findOrFail($id);
                $blast = Blast::where(['parent_id' => $id, 'table_source' => (new CMSMkksGaleriAlbum)->getTable()])->get();
            } else {
                $foto = GaleriDetail::findOrFail($id);
                $blast = Blast::where(['parent_id' => $id, 'table_source' => (new CMSMkksGaleriDetail)->getTable()])->get();
            }

            //cek dulu
            if ($type == 'detail' && $foto->cover == 1) {
                $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
                $this->status = false;
                $this->data = "Gambar adalah cover !";
            } else {
                if ($foto->tayang == 0){
                    $foto->tayang = 1;
                } else {
                    $foto->tayang = 0;
                }
                $foto->save();

                // blast
                foreach ($blast as $key => $value) {
                    if ($type == 'album') {
                        $cmsGaleri = CMSMkksGaleriAlbum::find($value->external_id);
                    } else {
                        $cmsGaleri = CMSMkksGaleriDetail::find($value->external_id);
                    }
                    $cmsGaleri->tayang = $foto->tayang;
                    $cmsGaleri->save();
                }

                $this->code = \Illuminate\Http\Response::HTTP_OK;
                $this->status = true;
                $this->data = "Galeri berhasil rubah !";
            }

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

    public function cover(Request $request) {
        $id = $request->id;
        $type = $request->type;

        DB::beginTransaction();
        try {
            $foto = GaleriDetail::findOrFail($id);
            if ($foto->tayang == 0) {
                $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
                $this->status = false;
                $this->data = "Gambar adalah tayang, sehingga tidak bisa jadi cover !";
            } else {
                $fotoAll = GaleriDetail::where('galeri_album_id', $foto->galeri_album_id)
                    ->update([
                        'cover' => 0
                    ]);
                $foto->cover = 1;
                $foto->save();

                $blast = Blast::where(['parent_id' => $id, 'table_source' => (new CMSMkksGaleriDetail)->getTable()])->get();

                // blast
                foreach ($blast as $key => $value) {
                    $cmsFoto = CMSMkksGaleriDetail::find($value->external_id);
                    $cmsFotoAll = CMSMkksGaleriDetail::where('galeri_album_id', $cmsFoto->galeri_album_id)
                        ->update([
                            'cover' => 0
                        ]);
                    $cmsFoto->cover = 1;
                    $cmsFoto->save();
                }

                $this->code = \Illuminate\Http\Response::HTTP_OK;
                $this->status = true;
                $this->data = "Galeri berhasil rubah !";
            }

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
}

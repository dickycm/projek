<?php

namespace App\Http\Controllers\SM\Backsite\Content;

use Auth;
use Helper;
use Validator;
use DataTables;
use Carbon\Carbon;
use App\Models\Content\Tag;
use Illuminate\Http\Request;

use Ixudra\Curl\Facades\Curl;
use App\Models\Content\Galery;
use App\Models\Report\Mdomain;
use App\Models\Content\TagDetail;
use App\Http\Controllers\Controller;
use App\Models\Content\GaleryDetail;

class GaleryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $tag = Tag::get();
        return view('pages.backsite.content.galery.index', ['tag' => $tag]);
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
    public function store(Request $request)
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
        if ($request->domain == "") {
            $request->status = 1;
        } else {
            $request->status = 0;
        }

        $album = new Galery;
        $album->judul = $request->judul;
        $album->deskripsi = $request->deskripsi;
        $album->status_konten = 0;
        $album->type = $request->type;
        $album->jadwal_tayang = $request->jadwal_tayang;
        $album->dibuat_oleh = Auth::user()->id;

        $cekDomain = $request->custom_domain;

        if ($cekDomain == "all") {
            $album->status = 1;
        } elseif ($cekDomain == "custom") {
            $album->status = 0;
        } else {
            $tag = TagDetail::where('tag_id', $request->custom_domain)->get();
            $domain = [];
            foreach ($tag as $item) {
                $domain[] = $item->m_domain_id;
            }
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

            $foto = new GaleryDetail;
            $foto->judul = $value['judul'];
            $foto->konten_galeri_album_id = $album->id;
            $foto->deskripsi = $value['deskripsi'];
            $gambar = $value['file']->store('/galery', 'public');
            $foto->gambar = pathinfo($gambar)['basename'];
            $foto->cover = 1;
            $foto->tayang = 0;
            $foto->dibuat_oleh = Auth::user()->id;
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


        if ($request->domain || !empty($domain)) {
            Helper::blas($request->domain ?? $domain, $album->id, 1);
        }
        // kirim ke news
        // event(new \App\Events\Galeri\GaleriDetailCreated($simpan_news));

        return response()->json([
            'status' => TRUE,
            'message' => 'Album successfully saved in draft'
        ], 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {
        $galeri = Galery::where('slug', $slug)->get();
        if ($galeri) {
            return view('pages.backsite.content.galery_detail.index', compact('galeri'));
        } else {
            abort(404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $galery = Galery::where('id', $id)->findOrFail($id);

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
    public function update(Request $request, $id)
    {
        $galeri = Galery::where('id', $id)->findOrFail($id);
        $galeri->judul = $request->judul;
        $galeri->deskripsi = $request->deskripsi;
        $galeri->save();

        return response()->json([
            'status' => TRUE,
            'message' => 'Album successfully updated'
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $album = Galery::where('id', $id)
            ->findOrFail($id);

        // return $album->galeri_detail()->get();
        foreach ($album->galery_detail()->get() as $key => $value) {
            \File::delete("storage/galeri/" . $value['gambar']);
        }
        $album->galery_detail()->delete();
        $album->delete();

        return response()->json([
            'status' => TRUE,
            'message' => 'Album berhasil dihapus'
        ], 200);
    }
    public function data()
    {
        $galeri = Galery::select(['id', 'judul', 'deskripsi', 'status_konten', 'jadwal_tayang', 'dibuat_oleh', 'dibuat_tgl', 'diubah_oleh', 'diubah_tgl', 'moderator', 'slug', 'type'])
            ->with(['galery_detail' => function ($query) {
                $query->select('id', 'konten_galeri_album_id', 'gambar')
                    ->where([
                        'tayang' => 1,
                        'cover' => 1
                    ]);
            }])->orderBy('dibuat_tgl', 'desc')->get();
        return DataTables::of($galeri)->addIndexColumn()
            ->editColumn('status_konten', function ($data) {
                return Galery::STATUS_KONTEN[$data->status_konten];
            })
            ->make(true);
    }

    //update Moderator
    public function update_moderator(Request $request)
    {
        $galery = Galery::findOrFail($request->id);

        //cek dulu
        if ($galery->moderator == 0) {
            $galery->moderator = 1;
        } else {
            $galery->moderator = 0;
        }
        $galery->save();
        return response()->json([
            'status' => TRUE,
            'message' => 'Moderator successfully updated'
        ], 200);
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


        $album = new Galery;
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

            $foto = new GaleryDetail;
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
        $album = Galery::findOrFail($request->id);
        $album->status_konten = 2;
        $album->save();

        foreach ($album->foto as $key => $value) {
            $foto = GaleryDetail::findOrFail($value['id']);
            $foto->tayang = 1;
            $foto->save();
        }
        return response()->json([
            'status' => TRUE,
            'message' => 'Album successfully send'
        ], 200);
    }
}

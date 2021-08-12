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

class GaleriDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.backsite-mkks.konten.galeri_detail.index');
    }

    public function datatable() {
        $galeri = GaleriAlbum::where('slug', $slug)->first();
        $data = GaleriDetail::where('konten_galeri_album_id', $galeri->id)->orderBy('dibuat_tgl', 'desc')->get();

        return DataTables::of($data)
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
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'album' => 'required|exists:konten_galeri_album,slug',
            'foto.*.judul' => 'required',
            'foto.*.deskripsi' => 'required',
            'foto.*.file' => 'required|mimes:jpeg,jpg,gif,bmp,png'
        ],[
            'required' => 'Form :attribute wajib diisi'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => FALSE,
                'message' => $validator->errors()->all()
            ], 200);
        }
        
        // cek album
        $album = Galeri::where(['slug'=>$request->album])->first();

        // simpan ke news
        foreach ($request->foto as $key => $value) {
            $foto = new GaleriDetail;
            $foto->judul = $value['judul'];
            $foto->deskripsi = $value['deskripsi'];
            $gambar = $value['file']->store('/galery', 'public');
            $foto->gambar = pathinfo($gambar)['basename'];
            $foto->dibuat_oleh = 1;
            $album->galery_detail()->save($foto);

        }

        return response()->json([
            'status' => TRUE,
            'message' => 'Foto berhasil ditambahkan'
        ], 200);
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
        $data = GaleriDetail::find($id);

        return response()->json([
            'status' => TRUE,
            'data' => $data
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
        $validator = Validator::make($request->all(), [
            'judul' => 'required',
            'deskripsi' => 'required'
        ],[
            'required' => 'Form :attribute wajib diisi'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => FALSE,
                'message' => $validator->errors()->all()
            ], 200);
        }

        $data = GaleriDetail::find($id);

        $data->judul = $request->judul;
        $data->deskripsi = $request->deskripsi;
        $data->diubah_oleh = 1;
        $data->save();

        // // kirim ke news
        // event(new \App\Events\Galeri\GaleriDetailUpdated($data));

        return response()->json([
            'status' => TRUE,
            'message' => 'Detail foto berhasil diubah'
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
        $foto = GaleriDetail::find($id);

        // hapus file foto
        \File::delete("storage/galery/".$foto->gambar);

        $foto->delete();

        return response()->json([
            'status' => TRUE,
            'message' => 'Foto berhasil dihapus'
        ], 200);
    }
    public function data($slug) {
        $galeri = Galeri::where('slug',$slug)->first();

        $data = GaleriDetail::where('konten_galeri_album_id', $galeri->id)->orderBy('dibuat_tgl', 'desc')->get();

        return DataTables::of($data)
            ->addIndexColumn()
            ->make(true);
    }
    //update tayang
    public function update_tayang(Request $request){
        DB::beginTransaction();
        try {
            $foto = GaleriDetail::findOrFail($request->id);
            //cek dulu
            if ($foto->tayang == 0){
                $foto->tayang = 1;
            } else {
                //cek cover
                if($foto->cover == 1){
                    return response()->json([
                        'status' => FALSE,
                        'message' => 'Foto active as Cover Album'
                    ], 200 ); 
                }
                $foto->tayang = 0;
            }
            $foto->save();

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
    // Update Cover
    public function update_cover(Request $request) {
        $foto = GaleriDetail::findOrFail($request->id);

        $all_foto = GaleriDetail::where(['konten_galeri_album_id' => $foto->konten_galeri_album_id])->get();

        foreach ($all_foto as $key => $value) {
            if ($value['id'] == $request->id) {
                GaleriDetail::where('id', $request->id)->update(['cover' => 1]);
            } else {
                GaleriDetail::where('id', $value['id'])->update(['cover' => 0]);
            }
        }

        return response()->json([
            'status' => TRUE,
            'message' => 'Cover successfully updated'
        ], 200);
    }
    
}
